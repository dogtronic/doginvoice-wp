// pokaz mody: house 120 BPM, wszystko na siatce co 0,5 s
const hat=(t,g=.05,d=.05)=>{let p=0;add(t,d,g,(x,k)=>{const n=nz(),v=n-p;p=n;return v*(1-k)**3},.2,.03)};
const clap=(t,g=.16)=>{let v=0;add(t,.16,g,x=>{v+=.35*(nz()-v);return v*2*Math.exp(-x*26)*(x<.03?Math.abs(Math.sin(x*320)):1)},0,.35)};
const bas=(t,m,d,g=.2)=>add(t,d,g,(x,k)=>{let s=0;for(let n=1;n<8;n++)s+=Math.sin(PI2*n*f(m)*x)/n*Math.exp(-n*x*3.2);return s*Math.min(1,x*300)*Math.min(1,(1-k)*8)},0,.02);
const stab=(t,ch,g=.05,d=.22)=>ch.forEach((m,i)=>add(t,d,g,(x,k)=>{let s=0;for(let n=1;n<7;n++)s+=Math.sin(PI2*n*f(m)*(1+.002*i)*x)/n;return s*Math.exp(-x*9)*Math.min(1,x*400)},(i-1)*.35,.4));
const foto=t=>{tick(t-.02,.22,2600);tick(t+.05,.16,1700);let v=0;add(t,.22,.12,(x,k)=>{v+=.6*(nz()-v);return v*(1-k)**3},0,.4);add(t+.06,.5,.018,(x,k)=>Math.sin(PI2*(4200*x+1500*x*x))*(1-k),0,.2)};
const CH=[[57,60,64],[53,57,60],[55,59,62],[52,55,59]],RT=[33,29,31,28];
for(let i=0,t=0;t<M.RACK-.05;t+=.5,i++){const b=Math.floor(i/4)%4,intro=t<M.LK[0]-.1;
 if(!intro||i>1)thud(t,.62);if(i%2&&!intro)clap(t);hat(t+.25,.09,.07);if(!intro){hat(t+.125,.035);hat(t+.375,.045)}
 bas(t+.25,RT[b],.2,intro?.12:.2);if(!intro)bas(t+.375,RT[b]+12,.1,.12);
 if(i%4==0||i%4==3)stab(t+(i%4==3?.25:0),CH[b].map(m=>m+12),intro?.035:.05)}
M.FL.forEach(foto);
woof(1.27,240,.26,.4);
// wejścia: kurtyna, nazwa roli, ptaszek albo krzyżyk
M.LK.forEach((a,i)=>{whoosh(a-.35,.6,.7);const L=i==3?3.5:3;woof(a+1.12,225+i*12,.24,.42);poof(a+.56,.16,480);[0,1].forEach(j=>{const ok=j==0||i==0;ok?box(a+1.18+j*.35,84+j*3,.13):add(a+1.53,.2,.09,x=>Math.sin(PI2*150*x)*Math.exp(-x*14)*(1+.6*Math.sin(PI2*300*x)),.3,.1)});if(i<3)whoosh(a+L-.45,.35,.5)});
[79,82].forEach((m,i)=>pizz(M.LK[0]+1.6+i*.1,m,.1));
// obserwator się przybliża
add(M.LK[3]+1.75,.5,.07,(x,k)=>Math.sin(PI2*(300*x+500*x*x))*Math.sin(Math.PI*k),0,.3);tick(M.LK[3]+2.25,.25,900);
// wieszak
whoosh(M.RACK-.05,.9,1.1);for(let i=0;i<8;i++)jingle(M.RACK+.15+i*.1,.05*(1-i*.1));
for(let i=0,t=M.RACK+.5;t<M.FIN-.2;t+=.5,i++){thud(t,.5);hat(t+.25,.09,.07);if(i%2)clap(t,.12);bas(t+.25,[29,29,31,31,33][i],.2,.18)}
[72,76,79,84].forEach((m,i)=>{poof(M.RACK+1+i*.25,.16,520+i*60);box(M.RACK+1.02+i*.25,m,.15);pizz(M.RACK+1.02+i*.25,m-12,.14)});whoosh(M.FIN-.4,.6,1);
// finał i brawa
[0,1,2,3].forEach(i=>{poof(M.FIN+.27+i*.13,.2,420+i*70);box(M.FIN+.76+i*.13,[72,76,79,84][i],.12);woof(M.FIN+2.52+i*.16,[205,235,260,290][i],.22,.36)});
{let i=0;for(let t=M.FIN+1.35;t<DUR-1;t+=.022,i++){const e=Math.min(1,(t-M.FIN-1.35)*2)*Math.min(1,(DUR-1-t)/1.1);let v=0;const q=.25+.45*rnd();add(t+rnd()*.02,.05,.055*e*(.4+rnd()),x=>{v+=q*(nz()-v);return v*2*Math.exp(-x*85)},nz()*.9,.25)}}
for(let i=0,t=M.FIN+.5;t<DUR-1;t+=.5,i++){thud(t,.45);hat(t+.25,.07,.06);bas(t+.25,[36,36,41,41,43,43,36,36][i%8],.22,.18);[0,.25].forEach((d,j)=>box(t+d,[[84,79],[88,84],[89,84],[93,89],[91,86],[95,91],[96,91],[88,84]][i%8][j],.075))}
stab(DUR-1,[60,64,67,72],.07,.9);thud(DUR-1,.6);box(DUR-1,84,.14);jingle(DUR-1,.05);
