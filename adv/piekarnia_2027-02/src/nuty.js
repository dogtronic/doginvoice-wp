// ogień: trzaski i pomruk
let og=0;add(0,DUR,.55,(x,k)=>{og+=.03*(nz()-og);return og*(.7+.3*Math.sin(x*3.1))*Math.min(1,x*3)},0,.1);for(let i=0;i<70;i++){const a=rnd()*DUR;if(a>M.FL&&a<M.END-.4)continue;add(a,.03,.05+.07*rnd(),x=>nz()*Math.exp(-x*260),nz()*.4,.2)}
// taśma: miarowy stukot, a rytm robi walczyk na akordeon
const acc=(t,m,d,g)=>add(t,d,g,(x,k)=>{const q=f(m);let s=0;for(let n=1;n<9;n++)s+=(Math.sin(PI2*q*n*x)+Math.sin(PI2*q*1.006*n*x))/n*(n%2?1:.6);return s*.5*Math.min(1,x*25)*Math.min(1,(1-k)*8)},-.15,.35);
const b=.3,seq=[[48,60,64,67],[48,60,64,72],[43,59,62,71],[43,59,62,67],[45,60,64,69],[45,60,64,72],[41,60,65,69],[43,59,65,67]],mel2=[[67,72,76],[79,0,76],[74,71,74],[67,0,0],[69,72,76],[81,0,79],[77,74,69],[71,74,79]];
const gra=(t0,n,g=1)=>{for(let i=0;i<n;i++){const t=t0+i*b*3,c=seq[i%8];pizz(t,c[0]-12,.26*g,-.2);acc(t+b,c[1],.16,.05*g);acc(t+b,c[2],.16,.05*g);acc(t+2*b,c[1],.16,.05*g);acc(t+2*b,c[3],.16,.05*g);mel2[i%8].forEach((m,j)=>m&&acc(t+j*b,m,j==0?.3:.24,.075*g))}};
gra(.1,11);
for(let t=.15;t<M.FL;t+=.3)add(t,.05,.09,x=>(nz()*.4+Math.sin(PI2*260*x))*Math.exp(-x*90),.2,.1);
// bochenek wychodzi z pieca co GAP/V sekund
const step=M.GAP/M.V;for(let i=-4;i<16;i++){const t=(760+140+i*M.GAP)/M.V;if(t<.1||t>DUR-.4||(t>M.FL-.1&&t<M.END))continue;box(t,84,.1,.4);poof(t-.05,.13,520)}
// mąka
whoosh(M.FL-.02,.55);thud(M.FL+.42,.5);M.WAVE.forEach((a,i)=>{let s=0;add(a-.05,1,.5,(x,k)=>{s+=.4*(nz()-s);return (nz()-s)*.35*Math.sin(Math.PI*k)**1.2},(i-1)*.3,.2);for(let j=0;j<8;j++)box(a+.1+j*.075,[60,64,67,72,76,79,84,88][j]+[0,2,4][i],.045)});
[60,64,67,72].forEach((m,i)=>{pizz(12.95+i*.06,m,.18);box(12.95+i*.06,m+12,.08)});
whoosh(M.END-.5,.55);
// świt: kogut i finał
const kog=(t,g)=>[[0,.12,520,640],[.16,.12,640,700],[.32,.2,700,900],[.55,.55,900,560]].forEach(([d,l,a,z])=>add(t+d,l,g,(x,k)=>{const q=a*x+(z-a)*x*x/(2*l);let s=0;for(let n=1;n<6;n++)s+=Math.sin(PI2*q*n)/n;return s*Math.sin(Math.PI*k)**.5},.4,.4));kog(M.END+.15,.13);
gra(M.END+1.3,3);[48,60,64,67,72].forEach(m=>pizz(M.END+4.0,m,.16));box(M.END+4.0,84,.12);
