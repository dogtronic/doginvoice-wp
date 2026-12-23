// kredka po papierze
const kred=(t,d,g=.2,p=0)=>{let a=0;add(t,d,g,(x,k)=>{a+=.35*(nz()-a);return (nz()-a)*.5*(.35+.65*Math.abs(Math.sin(x*42)))*Math.min(1,x*60)*Math.min(1,(1-k)*8)},p,.05)};
// zabawkowe pianinko i cymbałki
const toy=(t,m,g=.16,p=0)=>add(t,.9,g,x=>(Math.sin(PI2*f(m)*x)+.5*Math.sin(PI2*f(m)*3.01*x)*Math.exp(-x*14)+.25*Math.sin(PI2*f(m)*6.2*x)*Math.exp(-x*30))*Math.exp(-x*6)*Math.min(1,x*900),p,.35);
const mel3=(t0,b,a,g=.16)=>a.forEach((m,i)=>{if(m)toy(t0+i*b,m,g,.15);if(i%4==0)pizz(t0+i*b,m?(m%12)+48:48,g*.8,-.2)});
mel3(.1,.24,[72,76,79,76,74,77,81,77,72,76,79,0]);
// faktury: coraz szybsze plaśnięcia i coraz wyżej
M.PAP.forEach((t,i)=>{kred(t,.14,.2,i%2?.4:-.4);add(t,.07,.16,x=>(Math.sin(PI2*(200+i*14)*x)+nz()*.4)*Math.exp(-x*50),i%2?.4:-.4,.1);toy(t,60+[0,1,3,5,6,8,10,12,13,15,17,18,20,22,24,25,27,29,30,32,34,36][i],.07)});kred(M.KS+1.4,.8,.3);
// potwór KSeF
kred(M.PK,.5,.4);const ryk=(t,d,g)=>add(t,d,g,(x,k)=>{const q=(95+25*Math.sin(Math.PI*k))*(1+.04*Math.sin(x*70));let s=0;for(let n=1;n<14;n++)s+=Math.sin(PI2*q*n*x)/n**.8*Math.exp(-(((n*q-620)/520)**2));return Math.tanh(s*1.6)*Math.sin(Math.PI*k)**.6},0,.3);ryk(M.PK+.65,1.0,.24);[48,49,48,49,48,49,48,49].forEach((m,i)=>pizz(M.PK+i*.3,m,.2));for(let i=0;i<9;i++)tick(M.PK+1.5+i*.12,.16,2400+i%2*500);
// odwrócenie kartki
const kartka=t=>{let a=0;add(t,.55,.6,(x,k)=>{a+=.3*(nz()-a);return (nz()-a)*.5*Math.sin(Math.PI*k)**1.5*(.6+.4*Math.sin(x*90))},-.2,.15);whoosh(t,.5,.6)};kartka(M.FLIP);kartka(M.FL2);
kred(M.FLIP+.45,.45,.22);kred(M.FLIP+1,.3,.2,.4);kred(M.FLIP+1.5,.5,.2,-.4);
mel3(M.FLIP+.5,.22,[67,72,76,72,69,72,77,72,71,74,79,74,72,76,79,84]);
for(let i=0;i<3;i++)add(M.FLIP+1.3+i*1.2,.3,.05,(x,k)=>Math.sin(PI2*(900*x+500*x*x*(i%2?-1:1)))*Math.sin(Math.PI*k),.2,.4);
[0,1,2].forEach(i=>add(M.FLIP+1.0+i*1.05,.12,.05,(x,k)=>Math.sin(PI2*(3000*x+1000*Math.sin(x*58)*x))*Math.sin(Math.PI*k),i%2?.7:-.7,.5));
// zegar
kred(M.FL2+.4,.5,.24);kred(M.FL2+.55,.7,.16);for(let t=M.QU+.8,i=0;t<DUR-1;t+=.5,i++)tick(t,.13,i%2?1500:2000);
mel3(M.QU+.3,.25,[72,0,76,0,79,0,84,0,83,79,76,0,72]);
mel3(M.END+.1,.25,[67,72,76,79,77,74,71,74,72,76,79,84]);[48,60,64,67,72].forEach(m=>{pizz(M.END+3.3,m,.16);toy(M.END+3.3,m+12,.07)});
