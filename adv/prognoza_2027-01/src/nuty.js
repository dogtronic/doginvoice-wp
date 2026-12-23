// dżingiel pogodowy
const brass=(t,m,d,g=.12,pan=0)=>{const q=f(m);add(t,d,g,(x,k)=>{let s=0;const b=1-Math.exp(-x*22);for(let n=1;n<9;n++)s+=Math.sin(PI2*q*n*x+.3*n)/n*Math.exp(-n*(1-b)*1.2-n*.12);return s*Math.min(1,x*60)*Math.min(1,(1-k)*7)},pan,.35)};
[[67,0,.13],[67,.18,.1],[72,.36,.3],[76,.72,.13],[79,.9,.5]].forEach(([m,d,l])=>{brass(.05+d,m,l,.13,-.2);brass(.05+d,m-5,l,.08,.25)});[48,55,48,55,53,55,48].forEach((m,i)=>pizz(.05+i*.32,m,.17));[72,76,79,84].forEach((m,i)=>box(1.55+i*.09,m,.08));
for(const[a,d]of M.TALK)speak(a+.05,d*.92,158);
// mgła: cichy szum i róg okrętowy
let fz=0;add(M.A,M.F-M.A,1.1,(x,k)=>{fz+=.02*(nz()-fz);return fz*Math.sin(Math.PI*k)},0,.3);whoosh(M.A-.05,.6);[0,1.55].forEach(d=>add(M.A+.35+d,1.15,.16,(x,k)=>{let s=0;for(let n=1;n<6;n++)s+=Math.sin(PI2*98*n*x)/n;return s*Math.sin(Math.PI*k)**.6},.5,.7));
// burza
whoosh(M.F-.1,.6);const grom=(t,g)=>{let a=0,b=0;add(t,1.7,g,x=>{a+=.09*(nz()-a);b+=.012*(nz()-b);return (a*1.6*Math.exp(-x*9)+b*7*Math.exp(-x*2.1))*Math.min(1,x*200)},.2,.7)};grom(M.F+.92,.9);grom(M.F+1.17,.5);
let dz=0;add(M.F,M.N-M.F,.5,(x,k)=>{dz+=.35*(nz()-dz);return dz*.35*Math.sin(Math.PI*k)**.5},0,.1);whoosh(M.F+1.3,1.1,1.1);add(M.F+2.35,.5,.12,x=>Math.sin(PI2*(620*x-420*x*x)),.6,.3);
// front z wymówkami
whoosh(M.N-.1,.5);for(let i=0;i<7;i++)brass(M.N+.15+i*.24,[43,44,43,44,45,46,47][i],.17,.13+.012*i);
[0,1,2].forEach(i=>{poof(M.N+1.05+i*.5,.32,330+i*50);thud(M.N+1.05+i*.5,.2)});
// przypomnienie
woof(M.MAIL+.36,300,.3,.8);poof(M.MAIL+.55,.3,500);add(M.MAIL+.6,M.HIT-M.MAIL-.6,.11,(x,k)=>Math.sin(PI2*(520*x+380*x*x))*Math.sin(Math.PI*k),0,.3);whoosh(M.MAIL+.55,1);
box(M.HIT,84,.2);box(M.HIT+.09,88,.18);thud(M.HIT,.35);
M.CLR.forEach((t,i)=>{[60,64,67].forEach((m,j)=>pizz(t+j*.05,m+[0,5,7][i],.15));box(t+.12,[79,84,91][i],.14);kasa(t+.05,.17+.05*i)});
[60,67,64,67,65,69,67,71].forEach((m,i)=>pizz(M.CLR[2]+.5+i*.24,m,.16,i%2?.3:-.3));for(let i=0;i<9;i++)add(M.CLR[1]+.6+i*.31+rnd()*.1,.12,.045,x=>Math.sin(PI2*(3100*x+5200*Math.sin(x*55)*x))*Math.sin(Math.PI*x/.12),i%2?.7:-.7,.4);
// finał
whoosh(M.END-.15,.5);thud(M.END+.5,.35);poof(M.END+1.3,.16,420);
[[67,0,.13],[67,.18,.1],[72,.36,.3],[76,.72,.13],[79,.9,.3],[84,1.3,.9]].forEach(([m,d,l])=>{brass(M.END+1.95+d,m,l,.12,-.2);brass(M.END+1.95+d,m-5-(m==84?3:0),l,.08,.25)});[48,55,48,55,48].forEach((m,i)=>pizz(M.END+1.95+i*.325,m,.18));thud(M.END+2.84,.2);
