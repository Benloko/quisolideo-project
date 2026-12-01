const http=require('http');const fs=require('fs');const path=require('path');const WebSocket=require('ws');
const BASE='http://127.0.0.1:'+(process.env.CDP_PORT||9226);
const HTML='file://'+path.resolve(__dirname,'presentation.html');
const OUT=path.resolve(__dirname,'..','presentation-quisolideo.pdf');
const sleep=ms=>new Promise(r=>setTimeout(r,ms));
const get=p=>new Promise((res,rej)=>http.get(BASE+p,r=>{let d='';r.on('data',c=>d+=c);r.on('end',()=>{try{res(JSON.parse(d))}catch(e){rej(e)}})}).on('error',rej));
(async()=>{
  const t=(await get('/json/list')).find(x=>x.type==='page');
  const ws=new WebSocket(t.webSocketDebuggerUrl);
  let id=0;const p=new Map();
  await new Promise(r=>ws.once('open',r));
  ws.on('message',raw=>{const m=JSON.parse(raw);if(m.id&&p.has(m.id)){p.get(m.id)(m);p.delete(m.id)}});
  const s=(method,params={})=>new Promise(r=>{const n=++id;p.set(n,r);ws.send(JSON.stringify({id:n,method,params}))});
  const ev=async e=>{const r=await s('Runtime.evaluate',{expression:e,returnByValue:true,awaitPromise:true});return r.result.exceptionDetails?null:r.result.result.value};
  await s('Runtime.enable');await s('Page.enable');
  await s('Emulation.setDeviceMetricsOverride',{width:1400,height:1000,deviceScaleFactor:1,mobile:false});
  await s('Page.navigate',{url:HTML});
  await sleep(2200);
  await ev(`document.fonts.ready.then(()=>true)`);
  await sleep(500);
  const r=await s('Page.printToPDF',{
    landscape:true,
    printBackground:true,
    preferCSSPageSize:true,
    paperWidth:11.69,
    paperHeight:8.27,
    marginTop:0,marginBottom:0,marginLeft:0,marginRight:0,
    displayHeaderFooter:false,
    scale:1
  });
  fs.writeFileSync(OUT,Buffer.from(r.result.data,'base64'));
  console.log(OUT,fs.statSync(OUT).size+' bytes');
  ws.close();
})().catch(e=>{console.error('ERREUR',e.message);process.exit(1)});
