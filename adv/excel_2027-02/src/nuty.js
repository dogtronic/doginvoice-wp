// klawiatura: każdy znak to stuknięcie, lekko nierówne
const key=(t,g=.16)=>{const q=1300+rnd()*900,p=nz()*.35;add(t,.045,g*(.7+.6*rnd()),x=>(nz()*.7+.5*Math.sin(PI2*q*x))*Math.exp(-x*150),p,.12);add(t+.004,.06,g*.9,x=>Math.sin(PI2*170*x)*Math.exp(-x*70),p,.05)};
for(const[a,n,d]of M.KEYS){for(let i=0;i<n;i++)key(a+i*d+rnd()*.008);key(a+n*d+.09,.26)}
for(let i=0;i<M.BKN;i++)add(M.BKS+i*M.BKD,.03,.15,x=>(nz()*.5+Math.sin(PI2*(900-i*22)*x))*Math.exp(-x*170),0,.05);
// smutny walc pozytywki pod listem
const walc=(t0,b,seq,g)=>seq.forEach(([ba,a1,a2,m1,m2],i)=>{const t=t0+i*b*3;pizz(t,ba,g*1.1,-.2);[1,2].forEach(k=>{pizz(t+k*b,a1,g*.5,.25);pizz(t+k*b,a2,g*.5,.25)});if(m1)box(t,m1,g*.6,.1);if(m2)box(t+2*b,m2,g*.5,.1)});
walc(.1,.36,[[45,57,60,76,72],[45,57,60,69,71],[41,57,60,72,69],[41,57,60,65,69],[38,57,62,74,69],[38,57,62,65,62],[40,56,59,71,68],[40,56,59,64,0],[45,57,60,76,72],[45,57,60,69,71],[41,57,60,72,69],[41,57,60,77,76],[38,57,62,74,69],[40,56,59,71,68],[45,57,60,69,0]],.15);
// przewijanie arkusza
M.PG.slice(1).forEach(t=>{whoosh(t-.05,.5);for(let i=0;i<8;i++)tick(t+.08+i*.04,.07,2300)});
// 3.12 zmienia się w grudzień
const buzz=(t,q,len,g)=>add(t,len,g,x=>{let s=0;for(let n=1;n<9;n++)s+=Math.sin(PI2*q*n*x)/n;return s*Math.exp(-x*5)*Math.min(1,x*200)},0,.2);
buzz(M.FLIP,196,.18,.16);buzz(M.FLIP+.16,139,.4,.18);thud(M.FLIP,.35);
// zwężanie kolumny i płotki
add(M.SHR,.26,.2,(x,k)=>Math.sin(PI2*(900*x-1300*x*x))*Math.sin(Math.PI*k),0,.1);thud(M.SHR+.24,.4);for(let i=0;i<4;i++)add(M.SHR+.27+i*.05,.09,.22,x=>(Math.sin(PI2*(420-i*30)*x)+nz()*.4)*Math.exp(-x*50),.3,.15);
// kolejne pliki
M.FT.forEach((t,i)=>{poof(t,.24,300+i*55);add(t+.1,.09,.2,x=>nz()*Math.exp(-x*45),i%2?.4:-.4,.1);thud(t+.1,.15)});
// #ARG!, serce rośnie i pęka
for(let i=0;i<10;i++)box(M.PG[5]+.45+i*.055,60+[0,3,7,12,15,19,24,27,31,36][i],.05);
buzz(M.ARG,185,.6,.2);buzz(M.ARG,131,.6,.16);thud(M.ARG,.3);
add(M.CRK,.3,.55,x=>nz()*(Math.exp(-x*60)+.6*Math.exp(-Math.abs(x-.07)*160)+.4*Math.exp(-Math.abs(x-.13)*200)),0,.3);thud(M.CRK,.5);
for(let i=0;i<16;i++){const a=M.CRK+.75+rnd()*.7;add(a,.12,.09,x=>(Math.sin(PI2*(500+rnd()*0+i*70)*x)+.3*nz())*Math.exp(-x*40),nz()*.7,.3)}
add(M.CRK+.3,.75,.09,(x,k)=>Math.sin(PI2*(560*x-250*x*x))*Math.sin(Math.PI*k),0,.4);
// okno i kliknięcie
box(M.DLG,72,.14);box(M.DLG+.12,67,.14);for(let t=M.DLG+.6,i=0;t<M.CLK-.15;t+=.27,i++)tick(t,i%2?.09:.14,i%2?1300:1700);
for(const[d,q]of[[0,2100],[.07,1500]])add(M.CLK+d,.05,.45,x=>(Math.sin(PI2*q*x)+.5*nz())*Math.exp(-x*140),.2,.15);
// arkusz gaśnie jak stary telewizor
add(M.OFF,.46,.2,(x,k)=>Math.sin(PI2*(1500*x-1500*x*x))*(1-k)*Math.min(1,x*60),0,.2);thud(M.OFF+.24,.45);
// nowy związek: ten sam motyw, ale w dur i w tempie
const B=.24,go=[[60,72],[64,76],[67,79],[64,0],[65,77],[69,81],[67,79],[64,76],[60,72],[64,76],[67,84],[64,0],[62,74],[67,79],[71,83]];go.forEach(([a,m],i)=>{const t=M.NEW+.05+i*B;pizz(t,a,.17,-.25);if(i%4==0)pizz(t,[36,41,36,43][i/4|0]+12,.24);if(m)box(t,m,.075,.2);tick(t+B/2,.05,2600)});
M.RT.forEach((t,i)=>{whoosh(t-.05,.35,.6);add(t+.3,.08,.2,x=>(Math.sin(PI2*170*x)+.3*nz())*Math.exp(-x*50),0,.1);box(t+.78,[79,83,86][i],.12);poof(t+.75,.14,600)});kasa(M.RT[2]+.8,.2);
whoosh(M.FIN-.1,.8);for(let i=0;i<14;i++)pizz(M.FIN+.15+i*.045,60+[0,2,4,5,7,9,11,12,14,16,17,19,21,23][i],.08,(i%2?.5:-.5));
[48,60,64,67,72].forEach((m,i)=>pizz(M.FIN+.95+i*.02,m,.17));box(M.FIN+1,84,.14);box(M.FIN+1.12,88,.1);
for(let i=0;i<3;i++){const t=M.FIN+1+i*1.05;thud(t+.02,.4);thud(t+.26,.28)}
[[1.5,76],[1.75,79],[2.05,84],[2.4,83],[2.65,79],[2.95,84]].forEach(([d,m])=>{box(M.FIN+d,m,.1);pizz(M.FIN+d,m-12,.12)});
