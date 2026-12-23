// klubowy bit 120 bpm, przytłumiony jak zza drzwi, głośniejszy gdy drzwi się otwierają
const open=t=>Math.max(...[M.E0,M.E1].map(a=>t>a-.1&&t<a+1.4?1:0),t>M.END+.2?1:0);
for(let i=0;i*.25<DUR-.6;i++){const t=.05+i*.25,o=open(t),br=(t>M.K1-.35&&t<M.K1+.9)||(t>M.K2-.35&&t<M.K2+1.0);if(br)continue;if(i%2==0)add(t,.2,.42+.12*o,x=>Math.sin(PI2*(48*x+5*(1-Math.exp(-x*30))))*Math.exp(-x*14),0,.05);else{const q=f([33,33,36,31][(i>>3)%4]);add(t,.17,.2+.06*o,x=>(Math.sin(PI2*q*2*x)+.4*Math.sin(PI2*q*4*x))*Math.exp(-x*12)*Math.min(1,x*200),0,.05);if(o||t>M.ASK)add(t,.05,.07+.05*o,x=>nz()*Math.exp(-x*90),.4,.1)}
 if(o&&i%4==1)[57,60,64].forEach(m=>add(t,.2,.05,x=>{let s=0;for(let n=1;n<7;n++)s+=Math.sin(PI2*f(m)*n*x)/n;return s*Math.exp(-x*14)*Math.min(1,x*150)},-.3,.4))}
const kroki=(a,n,d)=>{for(let i=0;i<n;i++)tick(a+i*d,.14,700+rnd()*300)};
for(const a of[M.E0,M.E1]){tick(a-.42,.22,2300);box(a-.35,79,.13);box(a-.25,84,.1);kroki(a+.05,8,.13);whoosh(a-.1,.4,.5);kasa(a+.95,.13)}
kroki(M.BACK+.05,8,.14);for(let i=0;i<4;i++)pizz(M.ASK+.1+i*.3,[52,51,50,49][i],.2);for(let i=0;i<6;i++)pizz(M.BACK+.1+i*.18,[48,51,54,48,51,54][i],.15);
for(const a of[M.K1,M.K2]){add(a-.35,.2,.55,x=>(Math.sin(PI2*110*x)+nz()*.5)*Math.exp(-x*26),0,.2);woof(a-.12,300,.34,1);add(a+.05,.9,.16,(x,k)=>Math.sin(PI2*(500*x+700*x*x-600*x*x*x))*Math.sin(Math.PI*k),-.5,.3);thud(a,.5);add(a+1.25,.3,.2,x=>(nz()*.5+Math.sin(PI2*140*x))*Math.exp(-x*18),-.9,.4)}
[[.6,60],[.75,64],[.9,67],[1.05,72],[1.35,76]].forEach(([d,m])=>{pizz(M.END+d,m,.2);box(M.END+d,m+12,.08)});woof(M.END+3.4,320,.2,.35);
