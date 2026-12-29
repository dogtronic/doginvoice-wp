// Wysyła filmy i okładki z do-publikacji/ na Cloudflare R2: https://media.doginvoice.com/posty/
// Uruchamiaj w adv/: node _wideo/r2.mjs (nowe i zmienione pliki) albo node _wideo/r2.mjs gra pokaz (wybrane posty)
// Raz na komputer: npx wrangler login. Sumy wysłanych plików są w do-publikacji/pliki.json, z nich strona bierze ?v=.
import fs from 'fs';import path from 'path';import {createHash} from 'crypto';import {spawn} from 'child_process';
// Windows: spawn nie uruchamia npx.cmd, więc npx idzie przez node
const NPX=process.platform==='win32'?[process.execPath,path.join(path.dirname(process.execPath),'node_modules/npm/bin/npx-cli.js')]:['npx'];
const BUCKET='doginvoice-media',KAT='posty',dir='do-publikacji',spis=path.join(dir,'pliki.json');
const P=fs.existsSync(spis)?JSON.parse(fs.readFileSync(spis,'utf8')):{},tylko=process.argv.slice(2);
const kolejka=fs.readdirSync(dir).filter(f=>/\.(mp4|png)$/.test(f)&&(!tylko.length||tylko.includes(f.replace(/(-stories)?\.\w+$/,''))))
 .map(f=>({f,v:createHash('md5').update(fs.readFileSync(path.join(dir,f))).digest('hex').slice(0,8)})).filter(({f,v})=>P[f]!==v);
const slij=({f,v})=>new Promise(ok=>{const nazwa='doginvoice-'+(f.endsWith('.png')?f.replace('.png','-okladka.png'):f);let log='';
 const p=spawn(NPX[0],[...NPX.slice(1),'--yes','wrangler@4','r2','object','put',`${BUCKET}/${KAT}/${f}`,'--remote','--file',path.join(dir,f),'--content-type',f.endsWith('.mp4')?'video/mp4':'image/png','--content-disposition',`attachment; filename="${nazwa}"`,'--cache-control','public, max-age=604800'],{env:{...process.env,WRANGLER_HIDE_BANNER:'true',WRANGLER_SEND_METRICS:'false'}});
 p.stdout.on('data',d=>log+=d);p.stderr.on('data',d=>log+=d);p.on('close',c=>{if(c){process.exitCode=1;console.error('BŁĄD',f,log.slice(-400))}else{P[f]=v;console.log('wysłane',f)}ok()})});
console.log(kolejka.length,'plików do wysłania');
await Promise.all(Array.from({length:6},async()=>{while(kolejka.length)await slij(kolejka.shift())}));
fs.writeFileSync(spis,JSON.stringify(Object.fromEntries(Object.entries(P).sort()),null,1)+'\n');
