// fajerwerki i odliczanie
[0,.55,1.15,1.7,.9].forEach((d,i)=>{const a=.15+d;if(a>M.BELL-.5)return;add(a,.5,.3,x=>nz()*Math.exp(-x*14)*Math.min(1,x*300),i%2?.5:-.5,.8);thud(a,.32);for(let k=0;k<7;k++)add(a+.12+rnd()*.4,.03,.12,x=>nz()*Math.exp(-x*160),nz(),.5)});
[60,64,67,72].forEach((m,i)=>{pizz(.1+i*.14,m,.16);box(.1+i*.14,m+12,.07)});[65,69,72,77].forEach((m,i)=>pizz(1.2+i*.14,m,.16));pizz(1.76,67,.2);pizz(1.76,55,.2);
poof(M.BELL-.2,.2,700);whoosh(M.BELL-.55,.5);
// dzwonek i heroiczne powstrzymywanie się
const ding=(t,g=.2)=>[[988,0],[784,.32]].forEach(([q,d])=>add(t+d,1.1,g,x=>(Math.sin(PI2*q*x)+.35*Math.sin(PI2*q*2.76*x)*Math.exp(-x*9))*Math.exp(-x*3.6)*Math.min(1,x*500),.45,.5));
ding(M.BELL);ding(M.BELL+1.05,.15);
add(M.BELL+.4,M.BARK-M.BELL-.45,.16,(x,k)=>{const q=230+190*k+9*Math.sin(x*60);return (Math.sin(PI2*q*x)+.3*Math.sin(PI2*2*q*x))*(.35+.65*k)*(.7+.3*Math.sin(x*70))*Math.min(1,x*8)*Math.min(1,(1-k)*20)},-.3,.1);
for(let t=M.BELL+.4,g=.34;t<M.BARK-.05;t+=g){tick(t,.13,1700);g=Math.max(.09,g*.88)}
woof(M.BARK,310,.32,.85);woof(M.BARK+.42,340,.36,.95);
const skresl=t=>{add(t,.13,.22,(x,k)=>nz()*Math.sin(Math.PI*k),.4,.05);add(t+.16,.13,.24,(x,k)=>nz()*Math.sin(Math.PI*k),.4,.05);[196,147].forEach((q,i)=>add(t+.05+i*.2,.34,.16,x=>{let s=0;for(let n=1;n<7;n++)s+=Math.sin(PI2*q*n*x)/n;return s*Math.exp(-x*7)*Math.min(1,x*200)},.2,.2))};
skresl(M.BARK+.6);
// pieróg
add(M.PADA,.42,.13,(x,k)=>Math.sin(PI2*(1500*x-1300*x*x)),0,.2);
const plask=(t,g=.4)=>{add(t,.12,g,x=>(nz()*.35+Math.sin(PI2*150*x))*Math.exp(-x*34),.05,.1)};plask(M.PADA+.42);plask(M.PADA+.71,.2);
for(let i=0;i<4;i++)tick(M.PADA+.85+i*.2,.13,1500);
const mniam=(t,n,g=.2)=>{for(let i=0;i<n;i++)add(t+i*.21,.13,g,(x,k)=>(nz()*.35+Math.sin(PI2*(210+120*Math.sin(PI2*k))*x))*Math.sin(Math.PI*k),-.1,.05)};
whoosh(M.JE,.25,1);plask(M.JE+.18,.35);mniam(M.JE+.28,3);skresl(M.JE+.95);poof(M.JE+1.12,.26,300);
// rok w cztery sekundy
whoosh(M.ROK-.1,.5);{const s=[48,55,52,55,53,57,55,59,60,64,67,71];for(let i=0;i<12;i++){const t=M.MS+i*M.MD;pizz(t,s[i],.2,-.2);pizz(t+M.MD/2,s[i]+12,.13,.2);add(t+.08,.09,.2,(x,k)=>nz()*Math.sin(Math.PI*k),.3,.05);tick(t,.1,2100);thud(t+.12,.14)}}
ding(M.MS+1.5*M.MD,.13);woof(M.BARKS[2],320,.28,.6);const E2=M.EATS[1];plask(E2[0]+.4,.3);plask(E2[1]+.12,.25);mniam(E2[1]+.18,2,.15);
pizz(M.CHK,72,.3);pizz(M.CHK,60,.25);bell(M.CHK,.1);kasa(M.CHK+.03,.3);
// finał
thud(M.END+.45,.35);whoosh(M.END-.15,.5);poof(M.END+.55,.4,520);add(M.END+.55,.25,.4,x=>nz()*Math.exp(-x*22),0,.5);
[[60,0],[64,.14],[67,.28],[72,.42],[76,.62],[72,.82],[79,1.02]].forEach(([m,d])=>{pizz(M.END+.6+d,m,.2);box(M.END+.6+d,m+12,.08)});[48,55,60].forEach(m=>pizz(M.END+1.62,m,.2));
for(let i=0;i<4;i++)pizz(M.END+2.2+i*.22,[67,69,71,72][i],.15);box(M.END+3.08,84,.12);pizz(M.END+3.08,60,.25);pizz(M.END+3.08,48,.25);thud(M.END+1.44,.2);thud(M.END+2.94,.2);
