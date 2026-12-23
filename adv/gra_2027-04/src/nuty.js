// chiptune: dwa kanały prostokątne, trójkąt i szum
const sq=(t,m,d,g=.05,w=.25,p=0,sl=0)=>add(t,d,g,(x,k)=>((f(m)*x+sl*x*x)%1<w?1:-1)*(1-k*.5)*Math.min(1,(1-k)*12)*Math.min(1,x*600),p,.04);
const tri=(t,m,d,g=.16)=>add(t,d,g,(x,k)=>(4*Math.abs((f(m)*x)%1-.5)-1)*Math.min(1,(1-k)*14)*Math.min(1,x*600),0,.02);
const szum=(t,d=.05,g=.07,h=1)=>{let v=0,j=0;add(t,d,g,(x,k)=>{if(j++%h==0)v=nz()>0?1:-1;return v*(1-k)**2},0,.02)};
const gra=(a,z,mel,bas,b=.13,g=.05)=>{let i=0;for(let t=a;t<z-.04;t+=b,i++){const m=mel[i%mel.length],q=bas[Math.floor(i/4)%bas.length];if(m){sq(t,m,b*.9,g,.25,.15);sq(t+.02,m-12,b*.9,g*.4,.5,-.3)}tri(t,q+(i%2?12:0),b*.85);if(i%4==0)szum(t,.05,.09,6);if(i%4==2)szum(t,.08,.08,2)}};
const mon=(t,g=.07)=>{sq(t,83,.07,g,.5);sq(t+.07,88,.28,g,.5)};
gra(.05,M.A-.25,[72,0,76,79,84,0,79,76,77,0,81,84,89,0,84,81,79,76,72,0],[36,41,43,36]);
[79,84,91].forEach((m,i)=>sq(M.A-.24+i*.07,m,.07,.07,.5));
gra(M.A+.05,M.B-.2,[76,76,0,76,0,72,76,0,79,0,0,0,67,0,71,0,72,0,67,0,64,0,69,71],[36,43,45,41],.12);
M.JUMP.forEach(t=>sq(t,64,.22,.06,.5,-.1,900));M.HIT.forEach(t=>{thud(t,.4);szum(t,.07,.1,3);[0,.09,.18].forEach(d=>mon(t+.02+d,.045))});
// boss
let z=0;for(let t=M.B+.05;t<M.C-.15;t+=.14,z++){tri(t,[33,33,36,33,39,33,38,36][z%8],.12,.2);if(z%2==0)szum(t,.06,.09,8);sq(t,[57,60,63,60][z%4],.1,.035,.125,.3)}add(M.B+.1,.9,.09,(x,k)=>((90*x+20*Math.sin(x*30)/30)%1<.5?1:-1)*Math.sin(Math.PI*k),0,.2);
szum(M.BH,.35,.17,5);sq(M.BH,76,.6,.07,.5,0,-420);
// game over i odliczanie
[72,67,64,60,57,55,48].forEach((m,i)=>{sq(M.C+.1+i*.13,m,.12,.06,.5);tri(M.C+.1+i*.13,m-24,.12,.18)});for(let i=0;i<8;i++)sq(M.C+.42+i*.238+.0,96,.04,.035,.5,.3);
// wchodzi Borys
sq(M.D+.05,96,.5,.05,.25,0,-900);thud(M.D+.55,.9);szum(M.D+.55,.25,.16,6);woof(M.D+.66,230,.3,.55);woof(M.D+.98,250,.26,.5);
gra(M.D+1.25,M.END-.1,[84,0,88,91,96,0,91,88,86,89,93,0,91,88,84,0],[48,43,45,41],.115,.055);for(let i=0;i<46;i++)sq(M.D+1.1+i*.055,76+(i%24),.035,.028,.5,(i%2?.5:-.5));[84,88,91,96].forEach((m,i)=>sq(M.D+3.45+i*.08,m,.1,.06,.5));
// piksele znikają: z chiptune’u w ciepłe instrumenty
whoosh(M.END-.05,.8,1);[60,64,67,72].forEach((m,i)=>{sq(M.END+i*.09,m+12,.09,.05,.5);box(M.END+.36+i*.09,m+12,.13);pizz(M.END+.36+i*.09,m,.16)});[0,1,2,3].forEach(i=>poof(M.END+.4+i*.14,.13,520+i*70));woof(M.END+1.32,240,.28,.4);
[72,76,79,76,81,79,77,74,72,79].forEach((m,i)=>{box(M.END+1.1+i*.28,m,.13);if(i%2==0)pizz(M.END+1.1+i*.28,[48,43,45,41,43][i/2],.22)});[48,60,64,67,72].forEach(m=>pizz(M.END+4.0,m,.17));box(M.END+4.0,84,.12);mon(M.END+4.05,.03);
