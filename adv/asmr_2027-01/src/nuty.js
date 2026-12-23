// ciepłe, bardzo ciche tło: trzy długie akordy
[[0,8.2,[48,55,64]],[7.8,8.7,[45,52,60]],[16.0,5.6,[41,53,60]]].forEach(([a,d,ch])=>ch.forEach((m,i)=>{const q=f(m);add(a,Math.min(d,DUR-a),.05,(x,k)=>(Math.sin(PI2*q*x)+.5*Math.sin(PI2*q*1.003*x)+.2*Math.sin(PI2*2*q*x))*Math.sin(Math.PI*k)**.5*(.85+.15*Math.sin(x*1.3+i)),(i-1)*.5,.6)}));
// szelest papieru: filtrowany szum z ziarnem
const szelest=(t,d,g,pan)=>{let a=0,b=0,z=1;add(t,d,g,(x,k)=>{a+=.5*(nz()-a);b+=.08*(a-b);if(rnd()<.004)z=.35+rnd()*1.1;return (a-b)*z*Math.sin(Math.PI*k)**1.4},pan,.12)};
// miękki klik przełącznika: dwa krótkie stuknięcia i ciepły ton
const klik=(t,pan,m)=>{for(const[d,q,g]of[[0,1900,.2],[.055,1250,.32]])add(t+d,.05,g,x=>(Math.sin(PI2*q*x)+.5*Math.sin(PI2*q*1.71*x)+.25*nz())*Math.exp(-x*170),pan,.18);add(t+.055,.12,.25,x=>Math.sin(PI2*190*x)*Math.exp(-x*45),pan,.1);box(t+.07,m,.07,pan)};
M.CLICK.forEach((t,i)=>{if(i)szelest(t-.92,.6,.13,0);klik(t,i%2?.45:-.45,[72,76,79,76,79,84][i])});
// kartki spadają raz z lewej, raz z prawej
M.DROP.forEach((t,i)=>{szelest(t-.32,.42,.5,i%2?-.75:.75);add(t+.05,.12,.24,x=>(Math.sin(PI2*120*x)+.3*nz())*Math.exp(-x*42),0,.1)});
// trzy stuknięcia stosu o blat
M.TAP.forEach((t,i)=>{szelest(t-.42,.4,.26,0);add(t,.2,.62-.08*i,x=>(Math.sin(PI2*(105-60*x)*x)+.35*Math.sin(PI2*310*x)*Math.exp(-x*50)+.3*nz()*Math.exp(-x*90))*Math.exp(-x*26),0,.25)});box(M.TAP[2]+.12,79,.07);
// teczka i zatrzask
szelest(M.C-.3,.45,.18,-.6);szelest(M.C+.4,1.0,.36,-.2);add(M.C+1.42,.25,.5,x=>(Math.sin(PI2*82*x)+.2*nz()*Math.exp(-x*60))*Math.exp(-x*20),0,.25);
add(M.LOCK+.1,.06,.3,x=>(Math.sin(PI2*2300*x)+.6*Math.sin(PI2*3900*x)+.3*nz())*Math.exp(-x*120),.3,.35);add(M.LOCK+.19,.1,.4,x=>(Math.sin(PI2*820*x)+.5*Math.sin(PI2*1480*x))*Math.exp(-x*70),.3,.35);[72,79].forEach((m,i)=>box(M.LOCK+.25+i*.12,m,.07));
// Borys śpi: spokojny oddech w rytmie animacji (okres ok. 4 s)
const T0=2*Math.PI/1.55;for(let n=0;n<2;n++){const a=M.E+.7+n*T0*.55;let w=0;add(a,.95,.5,(x,k)=>{w+=.12*(nz()-w);return w*(.75+.25*Math.sin(x*150))*Math.sin(Math.PI*k)**1.5},0,.2);let v=0;add(a+1.1,1.15,.42,(x,k)=>{v+=.06*(nz()-v);return v*Math.sin(Math.PI*Math.sqrt(k))},0,.2)}
[72,67,64,67,72,76].forEach((m,i)=>box(M.E+.9+i*.62,m,.075,i%2?.3:-.3));box(M.E+4.62,60,.08);
