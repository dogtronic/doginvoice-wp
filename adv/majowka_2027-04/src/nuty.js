// ukulele, gwizdanie, skwierczenie, ptaki, a nocą świerszcze
const uke=(t,ch,g=.075,up=0)=>(up?[...ch].reverse():ch).forEach((m,i)=>add(t+i*.016,.35,g,x=>{let s=0;for(let n=1;n<6;n++)s+=Math.sin(PI2*f(m)*n*x)*Math.exp(-x*(9+n*4))/n;return s*Math.min(1,x*600)},(i-1.5)*.18,.15));
const gw=(t,m,d,g=.055)=>add(t,d,g,(x,k)=>{const q=f(m)*(1-.03*Math.exp(-x*30));return (Math.sin(PI2*q*x+.35*Math.sin(x*34)*Math.min(1,x*5))+.04*nz())*Math.min(1,x*22)*Math.min(1,(1-k)*7)},.2,.35);
const AK=[[67,60,64,72],[67,62,65,71],[69,60,65,72],[67,62,65,71]],b=.24;
const graj=(a,z)=>{let i=0;for(let t=a;t<z-.1;t+=b,i++){const c=AK[Math.floor(i/8)%4],s=i%8;if([0,2,3,5,6,7].includes(s))uke(t,c,s%4==0?.085:.055,s%2);if(s%4==0)pizz(t,[36,43,41,43][Math.floor(i/8)%4]+(s?7:0),.24)}};
graj(.05,DUR-1.3);
const mel=(t0,a)=>a.forEach(([m,l],i)=>{const t=t0+a.slice(0,i).reduce((s,q)=>s+q[1],0)*b;if(m)gw(t,m,l*b*.95)});
mel(.3,[[84,1],[86,1],[88,2],[84,1],[81,1],[79,3],[0,1],[81,1]]);mel(M.B+.1,[[79,1],[81,1],[83,2],[79,1],[77,1],[76,2]]);mel(M.END+.1,[[84,1],[86,1],[88,2],[91,2],[88,1],[86,1],[84,2],[81,1],[83,1],[84,4]]);
// grill
let s1=0;add(0,DUR,.16,x=>{s1+=.6*(nz()-s1);return (nz()-s1)*.5*(.6+.4*Math.sin(x*5.3))*Math.min(1,x*3)},.05,.05);for(let i=0;i<60;i++)add(rnd()*(DUR-.3),.02,.05+.06*rnd(),x=>nz()*Math.exp(-x*300),.1,.1);
M.SAUS.forEach(t=>{whoosh(t,.35,.55);poof(t,.12,500);add(t+.7,.5,.3,(x,k)=>(nz()-.3*nz())*.5*Math.exp(-x*7),.05,.1);thud(t+.7,.25)});
// ptaki w dzień, świerszcze w nocy
[.7,2.6,5.4,11.2,12.6,15.0,17.2].forEach((t,i)=>{for(let j=0;j<3;j++)add(t+j*.13,.1,.04,(x,k)=>Math.sin(PI2*((2900+i*90)*x+900*Math.sin(x*60)*x))*Math.sin(Math.PI*k),i%2?.7:-.7,.5)});
const swr=t=>{for(let j=0;j<4;j++)add(t+j*.045,.03,.05,(x,k)=>Math.sin(PI2*4300*x)*Math.sin(Math.PI*k),-.6,.3)};for(let i=0;i<3;i++)swr(M.A+(i+.35)*(M.P1-M.A)/3);for(let i=0;i<4;i++)swr(M.B+(i+.35)*(M.P2-M.B)/4);
// dni, przypomnienia, zapłata
[1,2,3].forEach(i=>tick(M.A+(M.P1-M.A)*i/3.99,.25,1500));[1,2,3,4].forEach(i=>tick(M.B+(M.P2-M.B)*i/4.99,.25,1500));
[M.P1,M.P2].forEach((t,i)=>{box(t-.06,79,.15);box(t+.04,84,.15);whoosh(t,.9,1);poof(t+.95,.2,700);tick(t+.98,.3,2300)});speak(M.P1+1.1,.6,150);speak(M.P2+1.05,.5,210);
whoosh(M.PAY,.7,.7);kasa(M.PAY+.72,.32);woof(M.PAY+.85,240,.28,.4);[72,76,79,84].forEach((m,i)=>box(M.PAY+.8+i*.07,m,.13));woof(M.END+1.25,240,.26,.3);
uke(DUR-1.2,[60,64,67,72,76],.11);pizz(DUR-1.2,36,.3);box(DUR-1.2,84,.1);
