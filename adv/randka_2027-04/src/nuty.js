// lekka bossa: gitara, bas, szejker; przy „To para!” dzwonki i chórek
const git=(t,ch,g=.07)=>ch.forEach((m,i)=>add(t+i*.012,.42,g,x=>{let s=0;for(let n=1;n<7;n++)s+=Math.sin(PI2*f(m)*n*x)*Math.exp(-x*(6+n*3))/n;return s*Math.min(1,x*500)},(i-1.5)*.15,.2));
const szk=(t,g=.05)=>add(t,.06,g,x=>nz()*Math.exp(-x*60),.35,.1);
const bas=(t,m,g=.24)=>add(t,.4,g,x=>(Math.sin(PI2*f(m)*x)+.35*Math.sin(PI2*2*f(m)*x))*Math.exp(-x*6)*Math.min(1,x*200),0,.05);
const CH=[[60,64,67,71],[57,60,64,67],[62,65,69,72],[55,59,65,69]],b=.215;
const bossa=(a,z)=>{let i=0;for(let t=a;t<z-.05;t+=b,i++){const q=CH[Math.floor(i/8)%4],s=i%8;szk(t,s%2?.03:.06);if([0,3,6].includes(s)||(s==2&&i%16>8))git(t,q);if(s==0)bas(t,q[0]-24);if(s==3||s==4)bas(t,q[0]-17,.17)}};
bossa(.05,M.A-.3);[76,79,83,81,79,76,74,0,76,72].forEach((m,i)=>m&&box(.25+i*.3,m,.12));
bossa(M.A,M.LIKE);
// przesunięcia i „nie”
M.SW.forEach((t,i)=>{const nie=i<3;thud(t-.5,.35);whoosh(t,.42,1);if(nie){[64,60].forEach((m,j)=>add(t-.5+j*.15,.2,.12,(x,k)=>{let s=0;for(let n=1;n<8;n+=2)s+=Math.sin(PI2*f(m-12)*n*x)/n;return s*(1-k)},0,.1));poof(t-.12,.16,300)}});
[M.A,M.B,M.C,M.D].forEach((t,i)=>{poof(t+.02,.12,600+i*60);box(t+.12,72+i*2,.1)});tick(M.B+.9,.3,2600);tick(M.B+1.05,.2,2600);
[0,.36].forEach(d=>{thud(M.D+1+d,.45);thud(M.D+1.14+d,.3)});[76,79,84,88].forEach((m,i)=>box(M.D+1.0+i*.1,m,.13));
// para!
bell(M.M+.05,.13);[72,76,79,84,88,91,96].forEach((m,i)=>box(M.M+.1+i*.06,m,.12));const aa=(t,m,d,g=.035)=>add(t,d,g,(x,k)=>{const q=f(m)*(1+.006*Math.sin(x*32));let s=0;for(let n=1;n<10;n++)s+=Math.sin(PI2*q*n*x)*(Math.exp(-(((n*q-760)/220)**2))+.5*Math.exp(-(((n*q-1200)/260)**2)));return s*Math.min(1,x*9)*Math.min(1,(1-k)*4)},(m%5-2)*.2,.5);
[[60,64,67,72],[65,69,72,77],[67,71,74,79]].forEach((q,i)=>{q.forEach(m=>aa(M.M+.1+i*.9,m,1.0));bas(M.M+.1+i*.9,q[0]-24,.3);bas(M.M+.55+i*.9,q[0]-17,.22)});for(let t=M.M+.1;t<M.END-.1;t+=b)szk(t,.06);[0,.36,.9,1.26,1.8,2.16].forEach(d=>thud(M.M+.5+d,.35));
kasa(M.END+.65,.22);thud(M.END+.7,.4);bossa(M.END+.05,DUR-1.5);[76,79,83,81,79,76,79,84].forEach((m,i)=>box(M.END+.95+i*.32,m,.11));git(DUR-1.4,[60,64,67,71,74],.09);bas(DUR-1.4,36,.3);box(DUR-1.4,84,.12);
