const http=require('http');const fs=require('fs');const WebSocket=require('ws');
const BASE='http://127.0.0.1:'+(process.env.CDP_PORT||9226);
const OUT=__dirname+'/captures';
const SITE=process.env.SITE||'http://127.0.0.1:8000';
const sleep=ms=>new Promise(r=>setTimeout(r,ms));
const get=p=>new Promise((res,rej)=>http.get(BASE+p,r=>{let d='';r.on('data',c=>d+=c);r.on('end',()=>{try{res(JSON.parse(d))}catch(e){rej(e)}})}).on('error',rej));
const shots=[
  {name:'01-accueil-hero',url:'/',w:1440,h:900},
  {name:'02-accueil-parcours',url:'/',w:1440,h:900,scroll:'#lime'},
  {name:'03-entrepreneuriat',url:'/formations',w:1440,h:900},
  {name:'04-edba-presentation',url:'/formations?tab=edba',w:1440,h:900},
  {name:'05-edba-intervenants',url:'/formations?tab=edba',w:1440,h:900,scroll:'.edba-people'},
  {name:'06-a-propos',url:'/a-propos',w:1440,h:900},
  {name:'07-contact',url:'/contact',w:1440,h:900},
  {name:'08-partenaires',url:'/partners',w:1440,h:900},
  {name:'09-galerie',url:'/galerie',w:1440,h:900},
  {name:'10-accueil-mobile',url:'/',w:390,h:844,mobile:true},
  {name:'11-formations-mobile',url:'/formations',w:390,h:844,mobile:true},
  {name:'12-edba-mobile',url:'/formations?tab=edba',w:390,h:844,mobile:true,scroll:'.edba-people'},
];
(async()=>{
  fs.mkdirSync(OUT,{recursive:true});
  const t=(await get('/json/list')).find(x=>x.type==='page');
  const ws=new WebSocket(t.webSocketDebuggerUrl);
  let id=0;const p=new Map();
  await new Promise(r=>ws.once('open',r));
  ws.on('message',raw=>{const m=JSON.parse(raw);if(m.id&&p.has(m.id)){p.get(m.id)(m);p.delete(m.id)}});
  const s=(method,params={})=>new Promise(r=>{const n=++id;p.set(n,r);ws.send(JSON.stringify({id:n,method,params}))});
  const ev=async e=>{const r=await s('Runtime.evaluate',{expression:e,returnByValue:true,awaitPromise:true});return r.result.exceptionDetails?null:r.result.result.value};
  await s('Runtime.enable');await s('Page.enable');
  for(const shot of shots){
    await s('Emulation.setDeviceMetricsOverride',{width:shot.w,height:shot.h,deviceScaleFactor:shot.mobile?2:1,mobile:!!shot.mobile});
    await s('Page.navigate',{url:SITE+shot.url});
    await sleep(1600);
    await ev(`document.fonts.ready.then(()=>true)`);
    await sleep(400);
    if(shot.scroll){
      await ev(`(()=>{const el=document.querySelector('${shot.scroll}');if(el){el.scrollIntoView({block:'start'});return true}return false})()`);
      await sleep(800);
    }
    const r=await s('Page.captureScreenshot',{format:'png',captureBeyondViewport:false,fromSurface:true});
    const file=OUT+'/'+shot.name+'.png';
    fs.writeFileSync(file,Buffer.from(r.result.data,'base64'));
    console.log(shot.name,fs.statSync(file).size+' bytes');
  }
  ws.close();
})().catch(e=>{console.error('ERREUR',e.message);process.exit(1)});
