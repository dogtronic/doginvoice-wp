// złość: przester, uderzenia, zgrzyt
const dist=(t,d,q,g,pan=0)=>add(t,d,g,(x,k)=>Math.tanh(5*(Math.sin(PI2*q*x)+.6*Math.sin(PI2*q*1.5*x)+.2*nz()))*Math.min(1,x*200)*Math.min(1,(1-k)*12),pan,.15);
const hit=(t,g=1)=>{thud(t,.6*g);add(t,.18,.35*g,x=>nz()*Math.exp(-x*28),0,.25)};
hit(.02);dist(.02,.48,55,.17);M.SL.slice(1).forEach((t,i)=>{hit(t+.08);dist(t+.08,i==2?1.2:.38,[55,58.3,51.9][i],.17)});
for(let i=0;i<9;i++)add(1.9+i*.11,.06,.16+.015*i,x=>nz()*Math.exp(-x*60),i%2?.5:-.5,.1);
[0,1,2].forEach(i=>{hit(M.S2+i*.33+.05,.8);dist(M.S2+i*.33+.05,.28,[61.7,58.3,55][i],.15)});
add(M.GR-.12,.4,.3,(x,k)=>nz()*k*k,0,.1);hit(M.GR+.15,1.2);dist(M.GR+.15,1.2,41.2,.24);dist(M.GR+.15,1.2,43.7,.14,.4);
add(M.FALL,.95,.14,(x,k)=>Math.sin(PI2*(300*x-120*x*x))*(1-k),0,.3);for(let i=0;i<22;i++){const a=M.FALL+.45+rnd()*.55;add(a,.12,.2,x=>(Math.sin(PI2*(90+i*9)*x)+.4*nz())*Math.exp(-x*32),nz()*.7,.15)}
// cisza, potem ptaki i miękkie dźwięki
whoosh(6.45,.8,.5);const ptak=(t,p)=>{for(let i=0;i<3;i++)add(t+i*.13,.1,.05,(x,k)=>Math.sin(PI2*(3200*x+900*Math.sin(x*60)*x))*Math.sin(Math.PI*k),p,.5)};ptak(7.05,-.6);ptak(8.3,.6);ptak(9.3,-.2);
const pad=(t,d,ch,g=.05)=>ch.forEach((m,i)=>add(t,d,g,(x,k)=>(Math.sin(PI2*f(m)*x)+.4*Math.sin(PI2*f(m)*1.003*x))*Math.sin(Math.PI*k)**.6,(i-1)*.4,.6));
pad(6.9,3.4,[48,55,64]);pad(9.9,2.2,[53,57,65]);pad(11.9,2.2,[55,59,67]);pad(13.8,6.1,[48,55,64,67],.055);
M.WL.forEach((t,i)=>{box(t,[72,76,79,84][i],.16);if(i==3)box(t+.12,88,.1)});
const riff=[60,67,72,67,65,69,72,69,67,71,74,71];for(let i=0;i<16;i++)pizz(M.DASH+.1+i*.24,riff[i%12],.15,i%2?.3:-.3);
for(let t=M.DASH+.1;t<M.STOP;t+=.17)tick(t,.07,2600);[0,1,2].forEach(i=>poof(M.DASH+.35+i*.45,.2,380+i*110));box(M.STOP,91,.15);kasa(M.STOP+.02,.16);
for(let i=0;i<7;i++)poof(M.CUDO+i*.045,.12,420+i*50);[60,64,67,72,76].forEach((m,i)=>{pizz(M.CUDO+.3+i*.05,m,.17);box(M.CUDO+.3+i*.05,m+12,.07)});
for(let t=M.CUDO+.4;t<DUR-.9;t+=.95){thud(t+.02,.34);thud(t+.24,.24)}
[[0,72],[.3,76],[.6,79],[.95,84],[1.5,83],[1.8,79],[2.1,84]].forEach(([d,m])=>{box(M.END+.4+d,m,.12);pizz(M.END+.4+d,m-24,.13)});
