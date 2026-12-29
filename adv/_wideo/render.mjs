// node render.mjs <folder> [sekundy…] → podgląd klatek i times.json w $OUT; bez sekund: pełny render <folder>/<nazwa>_1080x1350.mp4
// PION=1: wersja 9:16 (1080×1920), jeśli film ją obsługuje (adres z #pion)
// OD/DO + OUT z klatkami: render tylko wybranych klatek
import {createRequire} from 'module';import {spawn} from 'child_process';import fs from 'fs';import path from 'path';import os from 'os';import {pathToFileURL} from 'url';
const dir=path.resolve(process.argv[2]),here=path.join(dir,'src'),nazwa=path.basename(dir).split('_')[0],lib=import.meta.dirname,npx=path.join(os.homedir(),'.npm/_npx');
// puppeteer-core: z adv/_wideo/node_modules (npm install), a awaryjnie z cache npx
const pc=[path.join(lib,'node_modules/puppeteer-core'),...(fs.existsSync(npx)?fs.readdirSync(npx).map(d=>path.join(npx,d,'node_modules/puppeteer-core')):[])].find(p=>fs.existsSync(p));
const chrome=[process.env.CHROME,'/Applications/Google Chrome.app/Contents/MacOS/Google Chrome','C:/Program Files/Google/Chrome/Application/chrome.exe','/usr/bin/google-chrome','/usr/bin/chromium'].find(p=>p&&fs.existsSync(p));
if(!chrome)throw new Error('Brak Chrome: podaj ścieżkę w zmiennej CHROME');
if(!pc)throw new Error('Brak puppeteer-core: uruchom `npm install` w adv/_wideo');
const pp=createRequire(import.meta.url)(pc),puppeteer=pp.default??pp;
const b=await puppeteer.launch({executablePath:chrome,headless:true,args:['--allow-file-access-from-files','--hide-scrollbars','--force-color-profile=srgb']});
const pion=!!process.env.PION,VH=pion?1920:1350;
const open=async()=>{const p=await b.newPage();p.on('pageerror',e=>console.error('PAGE',e.message));await p.setViewport({width:1080,height:VH});
 await p.goto(pathToFileURL(path.join(here,'index.html')).href+(pion?'#pion':'#r'));await p.evaluate(()=>window.ready);return p};
const out=process.env.OUT||fs.mkdtempSync(path.join(os.tmpdir(),'wigilia-'));fs.mkdirSync(out,{recursive:true});
const ts=process.argv.slice(3).map(Number);
if(ts.length){const p=await open();for(const t of ts){await p.evaluate(t=>frame(t),t);await p.screenshot({path:path.join(out,`t${t.toFixed(2).padStart(5,'0')}.png`)})}
 fs.writeFileSync(path.join(out,'times.json'),JSON.stringify(await p.evaluate(()=>({MARKS,DUR}))));await b.close()}
else{const FPS=60,p0=await open(),N=Math.round(await p0.evaluate(()=>DUR)*FPS);await p0.close();let next=+(process.env.OD||0);const M=+(process.env.DO||N);
 await Promise.all(Array.from({length:5},async()=>{const p=await open();while(next<M){const i=next++;await p.evaluate(t=>frame(t),i/FPS);await p.screenshot({path:path.join(out,String(i).padStart(5,'0')+'.jpg'),type:'jpeg',quality:97})}}));await b.close();
 const a=path.join(here,'sfx.wav'),au=fs.existsSync(a)?['-i',a,'-af','volume=-0.5dB','-ar','48000','-c:a','aac','-b:a','256k']:[];
 const r=spawn('ffmpeg',['-y','-v','error','-framerate',FPS,'-i',path.join(out,'%05d.jpg'),...au,'-vf','scale=out_color_matrix=bt709:out_range=tv,format=yuv420p','-c:v','libx264','-preset','slow','-crf','15','-colorspace','bt709','-color_primaries','bt709','-color_trc','bt709','-movflags','+faststart',path.join(here,`../${nazwa}_1080x${VH}.mp4`)].map(String),{stdio:'inherit'});
 await new Promise(r2=>r.on('close',c=>{process.exitCode=c;console.log('ffmpeg',c,N,'klatek');r2()}))}

process.exit(process.exitCode??0);
