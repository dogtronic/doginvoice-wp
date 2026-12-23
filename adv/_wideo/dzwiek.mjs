// node dzwiek.mjs <folder> times.json → <folder>/src/sfx.wav. Dźwięki syntezowane, nuty w <folder>/src/nuty.js
import fs from 'fs';import path from 'path';import {execFileSync} from 'child_process';
const lib=import.meta.dirname,here=path.join(path.resolve(process.argv[2]),'src'),{MARKS:M,DUR}=JSON.parse(fs.readFileSync(process.argv[3])),SR=48000,N=Math.round(SR*DUR),L=new Float64Array(N),Rr=new Float64Array(N),wet=new Float64Array(N);
let sd=7;const rnd=()=>(sd=(sd*16807)%2147483647)/2147483647,nz=()=>rnd()*2-1,PI2=Math.PI*2,f=m=>440*2**((m-69)/12);
const add=(t,len,g,fn,pan=0,rv=.25)=>{const i0=Math.round(t*SR),n=Math.round(len*SR),gl=g*Math.cos((pan+1)*Math.PI/4)*1.414,gr=g*Math.sin((pan+1)*Math.PI/4)*1.414;for(let i=0;i<n&&i0+i<N;i++){if(i0+i<0)continue;const v=fn(i/SR,i/n);L[i0+i]+=v*gl;Rr[i0+i]+=v*gr;wet[i0+i]+=v*g*rv}};
const box=(t,m,g=.16,pan=0)=>{const q=f(m);add(t,2.2,g,x=>(Math.sin(PI2*q*x)*Math.exp(-x*2.6)+.45*Math.sin(PI2*q*2.01*x)*Math.exp(-x*5)+.22*Math.sin(PI2*q*5.4*x)*Math.exp(-x*16))*Math.min(1,x*900),pan,.6)};
const pizz=(t,m,g=.2,pan=0)=>{const q=f(m);add(t,.5,g,x=>(Math.sin(PI2*q*x)+.5*Math.sin(PI2*2*q*x)+.2*Math.sin(PI2*3*q*x))*Math.exp(-x*13)*Math.min(1,x*500),pan,.2)};
const bell=(t,g=.3)=>[1,2,2.4,3,4.2,5.4].forEach((r,i)=>add(t,3.2,g/(1+i*.7),x=>Math.sin(PI2*196*r*x)*Math.exp(-x*(1.1+i*.8))*Math.min(1,x*600),0,.7));
const thud=(t,g=.4)=>add(t,.35,g,x=>Math.sin(PI2*(55*x+4*(1-Math.exp(-x*25))))*Math.exp(-x*12),0,.05);
const poof=(t,g=.3,q=420)=>add(t,.14,g,x=>Math.sin(PI2*(q*x+q*2.2*x*x))*Math.sin(Math.PI*x/.14)**.7,0,.15);
const tick=(t,g=.25,q=1900)=>add(t,.05,g,x=>(nz()*.4+Math.sin(PI2*q*x))*Math.exp(-x*150),-.4,.3);
const whoosh=(t,len,g=.8)=>{let a=0;add(t,len,g,(x,k)=>{a+=(.015+.12*Math.sin(Math.PI*k)**2)*(nz()-a);return a*.42*Math.sin(Math.PI*k)**2},0,.1)};
const jingle=(t,g=.1)=>add(t,.16,g,x=>(Math.sin(PI2*5200*x)+Math.sin(PI2*6730*x)+Math.sin(PI2*8110*x))*Math.exp(-x*32)*(.7+.3*nz()),.3,.4);
// „ludzki” głos: sylaby z formantami, wesoły bełkot
const V=[[750,1150],[480,1900],[330,2250],[520,900],[360,780],[620,1700]];
const syl=(t,len,f0,g=.2,v=V[Math.floor(rnd()*6)])=>add(t,len,g,(x,k)=>{const p=f0*(1+.13*Math.sin(Math.PI*k)-.1*k);let s=0;for(let n=1;n<22;n++){const h=n*p,a=Math.exp(-(((h-v[0])/130)**2))+.55*Math.exp(-(((h-v[1])/190)**2))+.16*Math.exp(-h/500);s+=a*Math.sin(PI2*h*x)}return s*Math.min(1,x*70)*Math.min(1,(1-k)*5)*.6},-.15,.12);
const speak=(t,len,f0)=>{const n=Math.max(1,Math.round(len/.125));for(let i=0;i<n;i++)syl(t+i*.125,.115,f0*(1+.16*nz())*(i===n-1?.86:1))};
const woof=(t,f0,len,g)=>add(t,len,g,x=>{const q=f0*(1+.5*Math.exp(-(((x-.05)/.05)**2)))*Math.exp(-x*1.2);let s=nz()*.1;for(let n=1;n<14;n++)s+=Math.sin(PI2*n*q*x)/n**.7*Math.exp(-(((n*q-700)/600)**2));return s*Math.min(1,x*90)*Math.exp(-x*9)},0,.2);
const mel=(t0,b,a,g=.16)=>a.forEach(([m,d,...ch])=>{if(m)box(t0,m,g,.1);ch.forEach((c,i)=>box(t0+(i?b*i*.5:0),c,g*.42,-.25));t0+=d*b});
let DRY=1;
const kc=execFileSync('ffmpeg',['-v','error','-i',path.join(lib,'../../src/assets/audio/ka-ching.mp3'),'-ac','1','-ar',SR+'','-f','f32le','-'],{maxBuffer:1e8}),ka=new Float32Array(kc.buffer.slice(kc.byteOffset,kc.byteOffset+kc.length));let pk=0;for(const v of ka)pk=Math.max(pk,Math.abs(v));
const kasa=(t,g=.3)=>{const i0=Math.round(t*SR);for(let i=0;i<ka.length&&i0+i<N;i++){const v=ka[i]/pk*g;L[i0+i]+=v;Rr[i0+i]+=v}};
eval(fs.readFileSync(path.join(here,'nuty.js'),'utf8'));
// pogłos (Schroeder) i zapis
const rev=(sh)=>{const o=new Float64Array(N);for(const[d,g]of[[1557,.8],[1617,.79],[1491,.81],[1422,.82]]){const D=d+sh,b=new Float64Array(D);let lp=0;for(let i=0;i<N;i++){const y=b[i%D];lp=y*.7+lp*.3;b[i%D]=wet[i]+lp*g;o[i]+=y*.25}}return o};
const a=rev(0),b=rev(37);let mx=0;for(let i=0;i<N;i++){L[i]=Math.tanh((L[i]+a[i]*.5)*1.1);Rr[i]=Math.tanh((Rr[i]+b[i]*.5)*1.1);mx=Math.max(mx,Math.abs(L[i]),Math.abs(Rr[i]))}
const F=Math.round(.35*SR),B=Buffer.alloc(44+N*4);B.write('RIFF',0);B.writeUInt32LE(36+N*4,4);B.write('WAVEfmt ',8);B.writeUInt32LE(16,16);B.writeUInt16LE(1,20);B.writeUInt16LE(2,22);B.writeUInt32LE(SR,24);B.writeUInt32LE(SR*4,28);B.writeUInt16LE(4,32);B.writeUInt16LE(16,34);B.write('data',36);B.writeUInt32LE(N*4,40);
for(let i=0;i<N;i++){const g=.82/mx*Math.min(1,(N-i)/F);B.writeInt16LE(Math.round(L[i]*g*32767),44+i*4);B.writeInt16LE(Math.round(Rr[i]*g*32767),46+i*4)}fs.writeFileSync(path.join(here,'sfx.wav'),B);
