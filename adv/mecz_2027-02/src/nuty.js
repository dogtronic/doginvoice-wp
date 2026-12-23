// trybuny
let tr=0,t2=0;const lvl=t=>{const w=(a,u,d,h)=>t<a-u?0:t<a?h*(t-a+u)/u:h*Math.exp(-(t-a)/d);return .32+w(M.G1,1.2,.9,1)+w(M.G2,.9,.3,.35)+w(M.OK,.6,1,1)+w(M.END+.4,.5,1.2,.6)};
add(0,DUR,1,x=>{tr+=.12*(nz()-tr);t2+=.02*(nz()-t2);return (tr-t2)*lvl(x)*.62*Math.min(1,x*3)*(.9+.1*Math.sin(x*7))},0,.35);
const okrzyk=(t,d,g,up=1)=>{for(let v=0;v<16;v++){const q0=150+rnd()*170,ph=rnd()*6,dl=rnd()*.12;add(t+dl,d*(.75+.25*rnd()),g,(x,k)=>{const q=q0*(1+up*.14*Math.sin(Math.PI*Math.min(1,k*1.4)));let s=0;for(let n=1;n<8;n++){const h=n*q;s+=Math.sin(PI2*h*x+ph*n)*(Math.exp(-(((h-480)/170)**2))+.5*Math.exp(-(((h-850)/200)**2)))}return s*Math.min(1,x*14)*Math.min(1,(1-k)*3)},nz()*.8,.45)}};
const gwizd=(t,d,g=.13)=>add(t,d,g,(x,k)=>Math.sin(PI2*2850*x+5*Math.sin(PI2*38*x))*Math.min(1,x*120)*Math.min(1,(1-k)*12),.1,.4);
const kop=(t,g=.5)=>{add(t,.14,g,x=>(Math.sin(PI2*(150*x-240*x*x))+.35*nz()*Math.exp(-x*90))*Math.exp(-x*24),0,.2)};
const beb=(t,n,b)=>{for(let i=0;i<n;i++)add(t+i*b,.22,.24,x=>Math.sin(PI2*(75*x+3*(1-Math.exp(-x*40))))*Math.exp(-x*15),-.4,.35)};
// sygnał skrótu i doping
[[67,0],[67,.14],[72,.28],[76,.5],[79,.72]].forEach(([m,d])=>{add(.1+d,.3,.1,(x,k)=>{let s=0;for(let n=1;n<8;n++)s+=Math.sin(PI2*f(m)*n*x)/n;return s*Math.min(1,x*60)*(1-k)},-.2,.4);pizz(.1+d,m-12,.18)});beb(1.35,2,.36);beb(2.07,3,.18);gwizd(2.72,.28);
M.KICKS.forEach(t=>kop(t));whoosh(M.G1-.42,.42,1);add(M.G1,.25,.35,x=>nz()*Math.exp(-x*22),.6,.3);okrzyk(M.G1+.05,1.7,.05);kasa(M.G1+.3,.24);
gwizd(M.CARD-.12,.45);thud(M.CARD+.12,.4);okrzyk(M.CARD+.35,1.0,.024,-1);
okrzyk(M.G2+.1,.9,.03,-1.2);[55,54,53,52].forEach((m,i)=>pizz(M.G2+.15+i*.2,m,.2));
// VAR: napięcie i skan
for(let t=M.VAR+.2,i=0;t<13.35;t+=.2,i++){tick(t,.1,1900);if(i%2==0)add(t,.2,.24,x=>Math.sin(PI2*52*x)*Math.exp(-x*16),0,.1)}add(M.VAR+.2,1.7,.06,(x,k)=>Math.sin(PI2*(330*x+60*x*x))*k,0,.4);box(13.42,79,.16);box(13.52,84,.16);
thud(M.OK,.6);add(M.OK,.15,.3,x=>nz()*Math.exp(-x*36),0,.2);gwizd(M.OK+.15,.2);okrzyk(M.OK+.2,1.4,.05);kasa(M.OK+.25,.2);
[0,.35,.7].forEach((d,i)=>gwizd(M.END-.1+d*.8,i==2?.6:.18,.09));
[[67,0],[67,.18],[72,.36],[76,.62],[79,.88],[84,1.3]].forEach(([m,d])=>{add(M.END+1.7+d,d==1.3?.9:.3,.1,(x,k)=>{let s=0;for(let n=1;n<8;n++)s+=(Math.sin(PI2*f(m)*n*x)+.6*Math.sin(PI2*f(m-5+(m==84?-3:0))*n*x))/n;return s*Math.min(1,x*60)*Math.min(1,(1-k)*4)},-.1,.4);pizz(M.END+1.7+d,m-24,.2)});beb(M.END+1.7,8,.17);
