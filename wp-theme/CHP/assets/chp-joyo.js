(() => {
'use strict';
const SPREADSHEET_LIVE_CSV_URL = 'https://docs.google.com/spreadsheets/d/1qFseioIsMgxJI0QrZ902QooBnNxDjcIJ64DkxUxFiiQ/gviz/tq?tqx=out:csv&gid=1020058166&headers=1';
const SPREADSHEET_CSV_URL = 'https://docs.google.com/spreadsheets/d/e/2PACX-1vTXePcIJ6odT24yYOkSvZSf6NrInk_oTjA4sGqNkObxzs3ZGOcKpl6rPOjKY8xW2rmsuLQ7IGlZxWKP/pub?gid=1020058166&single=true&output=csv';
const $ = id => document.getElementById(id);
const page=document.body.dataset.page;
function record(action,where='') {
  // A click is an expression of interest, never a confirmed enquiry.
  if(Array.isArray(window.dataLayer)) window.dataLayer.push({event:'chp_action',action,section:where,source_page:page});
}
const menu=$('toggle');
function menuOpen(open) {
  menu.setAttribute('aria-expanded',String(open));
  menu.setAttribute('aria-label',open?'メニューを閉じる':'メニューを開く');
}
document.addEventListener('click',e=>{
  const a=e.target.closest('a');
  if(e.target.closest('#toggle')) menuOpen(menu.getAttribute('aria-expanded')!=='true');
  else menuOpen(false);
  if(!a)return;
  const event=a.hasAttribute('data-line')?'line_open':a.protocol==='tel:'?'tel_click':
    (a.hostname==='www.google.com'?'map_click':a.hash==='#inquiry'?'business_quote':a.dataset.event);
  const parent=a.closest('section,nav,header,dialog');
  if(event)record(event,parent?.id||parent?.className||'content');
});
document.addEventListener('keydown',e=>{
  if(e.key==='Escape' && menu.getAttribute('aria-expanded')==='true'){menuOpen(false);menu.focus()}
});
document.querySelectorAll('[data-copy]').forEach(btn=>btn.addEventListener('click',async()=>{
  const item=$(btn.dataset.copy),feedback=btn.parentElement.parentElement.querySelector('.feedback')||btn.parentElement.querySelector('.feedback');
  const copyDraft=item.tagName==='TEXTAREA';
  const text=copyDraft?item.value:item.textContent;
  let copied=false;
  try{await navigator.clipboard.writeText(text);copied=true}catch{
    const el=copyDraft?item:document.createElement('textarea');
    if(!copyDraft){el.value=text;btn.after(el)}
    el.focus();el.select();
    try{copied=document.execCommand('copy')}catch{}
    if(!copyDraft)el.remove();
  }
  if(copied){
    feedback.textContent=copyDraft?'コピーしました。LINEを開き、相談文を貼り付けて送信してください。':'住所をコピーしました。';
    record(copyDraft?'quote_copy':'address_copy');
  }else feedback.textContent=copyDraft?'相談文を選択して手動でコピーしてください。':text+' を選択してコピーしてください。';
}));
const key='chp_quote_v1';
if(page==='corporate'){
  // Hand off only the product and quantity in this tab. No quote or personal data in the URL.
  try {
    const transfer=JSON.parse(sessionStorage.getItem(key)||'null');
    sessionStorage.removeItem(key);
    if(location.hash==='#inquiry'&&transfer&&Date.now()-transfer.at<60000&&typeof transfer.label==='string'){
      $('material').value=transfer.label.slice(0,100);
    }
  }catch{}

  function compose(){
    const choice=$('method').value,regular=choice==='定期回収'||choice==='コンテナ設置';
    $('interval').hidden=!regular;
    document.querySelector('.builder .feedback').textContent='このページから自動送信されることはありません。';
    $('draft').value=['ホームページを見ました。金属買取の見積もりをお願いします。',
      '希望方法　'+choice,'品目と量　'+($('material').value.trim()||'写真をご確認ください'),
      ...(regular?['回収頻度　'+$('frequency').value]:[]),'所在地　'+($('area').value.trim()||'後ほどお伝えします')].join('\n');
  }
  document.querySelectorAll('[data-method]').forEach(a=>a.addEventListener('click',()=>{$('method').value=a.dataset.method;compose()}));
  for(const id of ['method','material','area','frequency'])$(id).addEventListener('input',compose);
  window.addEventListener('pageshow',compose);
  compose();return;
}
// Read the public price sheet as data, including quoted commas, newlines and escaped quotes.
function parseSheet(raw) {
  const records=[];let row=[],field='',quoted=false;
  raw=raw.replace(/^\uFEFF/,'').replace(/\r\n?/g,'\n')+'\n';
  for(let i=0;i<raw.length;i++){
    const c=raw[i];
    if(c==='"'){
      if(quoted&&raw[i+1]==='"'){field+='"';i++}else quoted=!quoted;
    }else if(!quoted&&(c===','||c==='\n')){
      row.push(field.trim());field='';
      if(c==='\n'){if(row.some(Boolean))records.push(row);row=[]}
    }else field+=c;
  }
  const header=records.shift()||[],keys=['品目','買取価格','単位','更新日','備考'].map(k=>header.indexOf(k));
  if(quoted||keys.slice(0,4).includes(-1)||!records.length)throw Error('Invalid CSV');
  return records.map(r=>keys.map(i=>r[i]||'')).filter(r=>r[0]);
}
const normal=t=>String(t).normalize('NFKC').toLowerCase().replace(/\s+/g,'').replace(/[ァ-ヶ]/g,c=>String.fromCharCode(c.charCodeAt(0)-96));
const displayNum=n=>n.toLocaleString('ja-JP',{maximumFractionDigits:3});
function number(t){
  const val=String(t).normalize('NFKC').trim();
  if(!/^(?:\d+|\d{1,3}(?:,\d{3})+)(?:\.\d{1,3})?$/.test(val))return null;
  const x=Number(val.replaceAll(',',''));
  return Number.isFinite(x)&&x>=0?x:null;
}
function parse([name,raw,unit,date,note]){
  const rate=unit?number(raw.replace(/円$/,'').trim()):null;
  const group=/線|ケーブル|ｹｰﾌﾞﾙ/.test(name)?'電線・ケーブル':/雑品|モーター|パソコン|家電|バッテリー|機械/.test(name)?'機械・家電':/金属|鉄|銅|アルミ|ステン|真鍮|鉛|ニッケル|クーラーパイプ/.test(name)?'金属':'その他';
  const alias=[[/^鉄/,'てつ 鉄くず 鉄屑 スクラップ'],[/^銅/,'どう 銅線 どうせん'],[/真鍮/,'しんちゅう'],[/ステン/,'SUS'],[/パソコン/,'pc'],[/VA線/,'VVF'],[/バッテリー/,'車載 自動車'],[/線|ケーブル/,'電線 でんせん ケーブル'],[/モーター/,'モータ'],[/クーラーパイプ/,'エアコン 配管']].filter(([re])=>re.test(name)).map(a=>a[1]);
  return {name,raw,rate,unit,date,note,group,tokens:normal([name,note,...alias].join('|'))};
}
const el=(tag,value='',cls='')=>{const e=document.createElement(tag);e.textContent=value;if(cls)e.className=cls;return e};
function paintRate(holder,p){
  holder.replaceChildren();
  if(p.rate===null) holder.textContent=p.raw==='時価'?'時価':'要確認';
  else holder.append(el('b',displayNum(p.rate)),el('i','円/'+p.unit));
}
let data=[],group='すべて',source='',linkPending=true;
const dialog=$('estimate'),picked=$('picked'),amount=$('amount'),query=$('search'),retry=$('retry');
function calculate(){
  const p=data[Number(picked.value)];if(!p)return;
  const qty=number(amount.value),isWhole=/^(台|本|個|点|枚|式|組|箱|セット)$/.test(p.unit);
  const valid=qty!==null&&qty>0&&qty<=10000000&&(!isWhole||Number.isInteger(qty));
  const empty=amount.value.trim()==='';
  amount.setAttribute('aria-invalid',String(!empty&&!valid));
  let msg='数量を入力してください';
  if(p.rate===null)msg=p.raw==='時価'?'時価・個別査定':'単価は要確認';
  else if(!empty&&!valid)msg=isWhole?'正の整数を入力してください':'数量を確認してください';
  else if(valid)msg='約 '+displayNum(Math.round(Number((qty*p.rate).toFixed(6))))+' 円';
  $('total').textContent=msg;
}
function changeItem(reset=true){
  const p=data[Number(picked.value)];if(!p)return;
  if(reset)amount.value='';
  $('basis').textContent=[p.rate!==null?displayNum(p.rate)+'円/'+p.unit:p.raw==='時価'?'時価':'単価要確認',p.date?'更新 '+p.date:'更新日未記載',p.note].filter(Boolean).join('　');
  $('unit').textContent=p.unit;$('amount-label').textContent=p.unit.toLowerCase()==='kg'?'重さ':'数量';
  $('amounts').hidden=p.rate===null;
  $('terms').textContent=source+(p.rate===null?'写真を送って買取金額をご確認ください。':'掲載単価と入力数量から計算した参考額です。端数は円単位で四捨五入します。実際の金額は当日の単価、品物の状態、回収条件により変わります。');
  calculate();
}
function openEstimate(index){
  picked.value=String(index);changeItem();dialog.showModal();
  if(data[index].rate!==null)amount.focus({preventScroll:true});
  record('estimate_open',page);
}
$('transfer').addEventListener('click',e=>{
  if(e.ctrlKey||e.metaKey||e.shiftKey||e.altKey)return;
  const p=data[Number(picked.value)];
  const withAmount=p.rate!==null&&amount.value.trim()!==''&&amount.getAttribute('aria-invalid')==='false';
  const label=p.name+(withAmount?' 約'+displayNum(number(amount.value))+p.unit:'');
  try{sessionStorage.setItem(key,JSON.stringify({label,at:Date.now()}))}catch{}
});
dialog.querySelector('.dismiss').addEventListener('click',()=>dialog.close());
dialog.addEventListener('click',e=>{if(e.target===dialog)dialog.close()});
if(page==='prices'){
  $('all-link').textContent='一覧に戻る';
  $('all-link').addEventListener('click',e=>{e.preventDefault();dialog.close()});
}
picked.addEventListener('change',()=>changeItem());amount.addEventListener('input',calculate);
document.querySelectorAll('.quote').forEach(a=>a.addEventListener('click',e=>{
  if(e.ctrlKey||e.metaKey||e.shiftKey||e.altKey)return;
  const i=data.findIndex(p=>normal(p.name)===normal(a.dataset.metal));
  if(i>=0){e.preventDefault();openEstimate(i)}
}));
function list(){
  const words=query.value.trim().split(/[\s　]+/).map(normal);
  const rows=$('rows');rows.replaceChildren();
  data.forEach((p,i)=>{
    if((group!=='すべて'&&group!==p.group)||!words.every(w=>p.tokens.includes(w)))return;
    const tr=el('tr'),price=el('td'),holder=el('span','','value'),action=el('td');
    paintRate(holder,p);price.append(holder);
    const button=el('button',p.rate===null?'査定相談':'金額を計算','choose');
    button.type='button';button.setAttribute('aria-label',p.name+'の'+button.textContent);
    button.addEventListener('click',()=>openEstimate(i));action.append(button);
    tr.append(el('td',p.name),price,el('td',p.date||'未記載'),el('td',p.note),action);rows.append(tr);
  });
  $('result').hidden=!rows.children.length;$('empty').hidden=!!rows.children.length;
  $('status').textContent=source+(data.length?rows.children.length+'件を表示（全'+data.length+'件）':'');
  $('clear').hidden=!data.length;
}
if(query){
  const chips=document.querySelectorAll('.chip');
  function filter(button){group=button.textContent;chips.forEach(c=>c.setAttribute('aria-pressed',String(c===button)));list()}
  chips.forEach(c=>c.addEventListener('click',()=>filter(c)));
  query.addEventListener('input',list);
  $('clear').addEventListener('click',()=>{query.value='';filter(chips[0]);query.focus()});
  retry.addEventListener('click',()=>load());
}
function render(){
  picked.replaceChildren(...data.map((p,i)=>new Option(p.name,String(i))));
  if(query){
    list();
    const item=new URLSearchParams(location.search).get('item');
    if(item&&linkPending){
      linkPending=false;
      const idx=data.findIndex(p=>normal(item)===normal(p.name));
      if(idx>=0)openEstimate(idx);
    }
  }else{
    document.querySelectorAll('.quote').forEach(a=>{
      const p=data.find(p=>normal(p.name)===normal(a.dataset.metal));
      const v=a.querySelector('.value'),d=a.querySelector('small');
      if(p){paintRate(v,p);d.textContent=p.date?p.date+' 更新':'更新日未記載'}
      else{v.textContent='単価を確認';d.textContent='買取価格一覧'}
    });
    $('quote-note').textContent=source+(data.length?'品目を選ぶと重さから概算を計算できます。相場や品物の状態により金額が変わります。':'お電話・LINEでお問い合わせください。');
  }
}
async function request(url){
  const controller=new AbortController(),timer=setTimeout(()=>controller.abort(),5500);
  try{
    const res=await fetch(url+'&t='+Date.now(),{cache:'no-store',credentials:'omit',signal:controller.signal});
    if(!res.ok)throw Error('HTTP '+res.status);
    const rows=parseSheet(await res.text());
    if(!rows.length)throw Error('Empty CSV');
    return rows.map(parse);
  }finally{clearTimeout(timer)}
}
async function load(){
  const preview=$('preview-prices');
  if(retry){retry.disabled=true;query.disabled=true;document.querySelectorAll('.chip').forEach(c=>c.disabled=true);$('status').textContent='買取価格を確認しています。';$('result').hidden=true;$('empty').hidden=true}
  data=[];source='';
  try{data=await request(SPREADSHEET_LIVE_CSV_URL)}
    catch{
      try{data=await request(SPREADSHEET_CSV_URL);source='予備の価格表を表示中です。更新が遅れる場合があります。'}
      catch{
        if(preview){data=JSON.parse(preview.textContent).map(parse);source='価格表に接続できないため、2026年12月25日の確認用データを表示しています。'}
        else source='価格を取得できませんでした。お電話またはLINEで当日の単価をご確認ください。';
      }
    }
  if(retry){retry.disabled=false;query.disabled=false;document.querySelectorAll('.chip').forEach(c=>c.disabled=false)}
  render();
}
load();
})();
