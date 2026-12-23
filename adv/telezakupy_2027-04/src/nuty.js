// tandetne organy, klaskanie i dżingiel studia
const org=(t,m,d,g=.06)=>add(t,d,g,(x,k)=>{let s=0;[1,2,3,4,6].forEach((n,i)=>s+=Math.sin(PI2*f(m)*n*x+Math.sin(x*42)*.12)*[1,.7,.5,.35,.25][i]);return s*Math.min(1,x*120)*Math.min(1,(1-k)*10)},.15,.2);
const hh=(t,g=.1)=>add(t,.05,g,x=>nz()*Math.exp(-x*90),.3,.05),st=(t,g=.3)=>add(t,.2,g,x=>Math.sin(PI2*(62*x+3*(1-Math.exp(-x*45))))*Math.exp(-x*18),0,.05),sn=(t,g=.2)=>add(t,.14,g,x=>(nz()*.8+Math.sin(PI2*190*x))*Math.exp(-x*30),-.1,.15);
const disco=(a,z,prog,g=1)=>{let i=0;for(let t=a;t<z-.12;t+=.22,i++){const c=prog[Math.floor(i/4)%prog.length];if(i%2==0)st(t,.32*g);if(i%4==2)sn(t,.2*g);hh(t+.11,.09*g);pizz(t,c-12+(i%2?12:0),.26*g);if(i%2)[0,4,7].forEach(q=>org(t,c+12+q,.1,.034*g))}};
const brawa=(t,d,g=.05)=>{for(let i=0;i<d*75;i++)add(t+rnd()*d,.03,g*(.4+.6*rnd()),x=>nz()*Math.exp(-x*150),nz()*.9,.35)};
const dzyn=t=>[84,88,91,96].forEach((m,i)=>box(t+i*.05,m,.12));
disco(.05,M.A-.35,[48,53,55]);[72,72,76,79,0,76,79,84].forEach((m,i)=>m&&org(.05+i*.22,m,.18,.055));for(let i=0;i<14;i++)sn(M.A-.95+i*.065,.05+i*.009);whoosh(M.A-.4,.45,1);
[60,64,67,72,76].forEach(m=>org(M.A+.05,m,.7,.05));dzyn(M.A+.1);brawa(M.A+.1,2.1,.075);disco(M.A+.88,M.B-.1,[48,45,53,55]);thud(M.A+.5,.5);poof(M.A+1.55,.3,700);[79,76,79,84].forEach((m,i)=>org(M.A+1.8+i*.22,m,.18,.05));
// czarno-biała niedola: smutne organy i trzy „uu”
[[0,57],[.5,56],[1,55],[1.5,53]].forEach(([d,m])=>[0,3,7].forEach(q=>org(M.B+.1+d,m+q,.46,.032)));[.55,1.05,1.55].forEach((d,i)=>pizz(M.B+d,[52,50,47][i],.25));
add(M.B+2.2,.75,.12,(x,k)=>{let s=0;for(let n=1;n<9;n++)s+=Math.sin(PI2*(k<.45?311:233)*n*x)/n;return s*Math.min(1,x*40)*Math.min(1,(1-k)*10)*(k>.4&&k<.47?0:1)},0,.15);
disco(M.C+.05,M.D-.1,[53,55,48,45]);thud(M.C+.5,.6);dzyn(M.C+.92);brawa(M.C+.9,1.4,.07);[1.5,2.0,2.5].forEach(d=>{add(M.C+d+.1,.12,.5,x=>(nz()*.7+Math.sin(PI2*240*x))*Math.exp(-x*38),.4,.1);tick(M.C+d+.18,.2,1400)});kasa(M.C+1.2,.25);
// telefon i odliczanie
disco(M.D+.05,M.OFF,[57,53,55,55]);[.1,.87,1.64,2.41].forEach(d=>add(M.D+d,.45,.13,(x,k)=>(Math.sin(PI2*1050*x)+Math.sin(PI2*1320*x))*(Math.sin(PI2*19*x)>0?1:.25)*Math.min(1,(1-k)*8),-.5,.3));for(let i=0;i<9;i++)box(M.D+.5+i*.3125,76+i,.07);
// telewizor gaśnie
add(M.OFF,.42,.16,(x,k)=>Math.sin(PI2*(3200*x-3600*x*x))*(1-k)**1.5,0,.1);add(M.OFF,.05,.5,x=>nz()*Math.exp(-x*110),0,.05);thud(M.OFF+.2,.4);
// muzeum: spokojna pozytywka
[72,76,79,84,83,79,76,79,81,79,76,72].forEach((m,i)=>{box(M.END+.35+i*.27,m,.13);if(i%4==0)pizz(M.END+.35+i*.27,[48,43,41][i/4],.2)});[48,60,64,67,72].forEach(m=>pizz(M.END+3.7,m,.15));box(M.END+3.7,84,.11);
