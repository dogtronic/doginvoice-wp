// ciepłe smyczki dokumentu, kalimba i odgłosy natury
const pad=(t,ms,d,g)=>ms.forEach((m,j)=>add(t,d,g,(x,k)=>{const q=f(m);let s=0;for(let n=1;n<7;n++)s+=(Math.sin(PI2*q*n*x+Math.sin(x*5)*.12*n)+Math.sin(PI2*q*1.004*n*x))/(n*n*.8);return s*Math.sin(Math.PI*k)**.5},(j-1)*.3,.45));
const kal=(t,m,g=.15,p=.2)=>add(t,.9,g,x=>(Math.sin(PI2*f(m)*x)+.3*Math.sin(PI2*f(m)*5.4*x)*Math.exp(-x*40))*Math.exp(-x*6)*Math.min(1,x*600),p,.35);
const ptak=(t,h,p)=>{for(let i=0;i<3;i++)add(t+i*.13,.1,.045,(x,k)=>Math.sin(PI2*(h*x+900*Math.sin(x*60)*x))*Math.sin(Math.PI*k),p,.5)};
[[.0,[48,55,64],3.7],[M.A,[45,52,60],3.6],[M.B,[53,57,65],3.8],[M.C,[50,57,65],2.7],[M.D+.1,[55,62,71],3.3],[M.END,[48,55,64,72],4.6]].forEach(([t,a,d])=>pad(t,a,d,.032));
const kl=(t,a,b=.3)=>a.forEach((m,i)=>m&&kal(t+i*b,m,.13,i%2?.3:-.2));
kl(.15,[72,0,76,79,0,76,74,0,72,0]);[.5,1.3,2.3,2.9].forEach((t,i)=>ptak(t,2900+i*250,i%2?.7:-.7));add(1.72,.25,.1,(x,k)=>Math.sin(PI2*(700*x-900*x*x))*Math.sin(Math.PI*k),0,.2);pizz(2.2,67,.2);
// pralka
let w=0;add(M.A,M.B-M.A,.9,(x,k)=>{w+=.05*(nz()-w);return (w*(.6+.4*Math.sin(x*21))+.12*Math.sin(PI2*52*x)*(.7+.3*Math.sin(x*46)))*Math.min(1,x*8)*Math.min(1,(1-k)*12)},0,.1);for(let i=0;i<20;i++){const a=M.A+.1+rnd()*3.1,h=300+rnd()*500;add(a,.09,.07,(x,k)=>Math.sin(PI2*(h*x+h*5*x*x))*Math.sin(Math.PI*k),nz()*.6,.2)}[69,68,65,64,62,60].forEach((m,i)=>kal(M.A+.9+i*.32,m,.12));
// stado: tętent i bębny
for(let i=0;i<95;i++){const t=M.B+i*(M.C-M.B-.15)/95;add(t+rnd()*.02,.12,.17+.08*Math.sin(i/95*Math.PI),x=>(Math.sin(PI2*(85+rnd()*2)*x)+nz()*.25)*Math.exp(-x*42),nz()*.7,.15)}[0,.45,.7,.9,1.35,1.8,2.05,2.25,2.7,3.15].forEach((d,i)=>add(M.B+d,.3,.28,x=>Math.sin(PI2*((i%3?120:80)*x+2.5*(1-Math.exp(-x*40))))*Math.exp(-x*13),i%2?.35:-.35,.3));kl(M.B+.45,[77,0,81,84,0,81,79,77],.3);box(M.B+1.55,88,.15);box(M.B+1.65,93,.12);
// skradanie
[48,49,48,50,48,51].forEach((m,i)=>pizz(M.C+.2+i*.4,m,.2));for(let i=0;i<14;i++){let a=0;add(M.C+rnd()*2.4,.2,.14,(x,k)=>{a+=.5*(nz()-a);return (nz()-a)*Math.sin(Math.PI*k)*.6},nz()*.7,.2)}box(M.KL-.25,86,.14);box(M.KL-.14,86,.14);
// migawka i odczyt
add(M.KL,.09,.55,x=>nz()*Math.exp(-x*70),0,.15);add(M.KL+.11,.08,.4,x=>nz()*Math.exp(-x*85),0,.15);thud(M.D+.1,.3);[72,76,79,84].forEach((m,i)=>{box(M.D+.5+i*.28,m,.15);pizz(M.D+.5+i*.28,m-24,.16)});kl(M.D+1.8,[79,76,79,84,0],.25);
// rezerwat
kl(M.END+.1,[72,76,79,76,81,79,76,74,72,76,79,84],.27);[.6,1.7,2.9].forEach((d,i)=>ptak(M.END+d,3000+i*200,i%2?.7:-.7));thud(M.END+.2,.35);[48,60,64,67,72].forEach(m=>pizz(M.END+3.5,m,.16));kal(M.END+3.5,84,.12);
