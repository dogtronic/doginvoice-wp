// kontrabas, szczotki, przytłumiona trąbka i deszcz
const bas=(t,m,g=.3)=>add(t,.55,g,x=>{let s=0;for(let n=1;n<6;n++)s+=Math.sin(PI2*f(m)*n*x)*Math.exp(-x*(3+n*3))/n;return s*Math.min(1,x*250)},0,.12);
const szcz=(t,d=.2,g=.09)=>{let a=0;add(t,d,g,(x,k)=>{a+=.6*(nz()-a);return (nz()-a)*Math.sin(Math.PI*k)**.7},.3,.2)};
const trb=(t,m,d,g=.075)=>add(t,d,g,(x,k)=>{const q=f(m),v=x>.18?Math.sin(x*33)*.1:0;let s=0;for(let n=1;n<12;n++)s+=Math.sin(n*(PI2*q*x+v*2)-n*.8*Math.exp(-x*22))/n**.7*Math.exp(-(((q*n-1500)/1100)**2));return s*Math.min(1,x*16)*Math.min(1,(1-k)*5)},-.2,.5);
const b=.34,linia=[38,41,45,48,46,45,43,41,38,36,33,37];let n=0;
for(let t=.1;t<M.END-.35;t+=b,n++){if(t>M.C+1.5&&t<M.C+2.3)continue;bas(t,linia[n%12]);szcz(t+(n%2?0:.02),.2,n%2?.12:.06);if(n%2)szcz(t+b*.66,.08,.08)}
let r=0;add(0,M.A,.32,(x,k)=>{r+=.5*(nz()-r);return (nz()-r)*.5*Math.min(1,x*4)*Math.min(1,(1-k)*8)},0,.2);for(let i=0;i<26;i++)add(rnd()*M.A,.03,.07,x=>Math.sin(PI2*(1500+i*40)*x)*Math.exp(-x*130),nz()*.8,.3);
let g1=0;add(1.95,2.1,1.6,(x,k)=>{g1+=.02*(nz()-g1);return g1*Math.min(1,x*9)*(1-k)*(1+.5*Math.sin(x*17))},0,.4);
[[.45,69,.5],[.95,68,.2],[1.15,65,.55],[1.9,62,1.1]].forEach(([t,m,d])=>trb(t,m,d));
[[.3,62,.3],[.65,65,.3],[1,68,.8],[2.0,67,.25],[2.3,65,.8]].forEach(([d,m,l])=>trb(M.A+d,m,l,.06));[.55,1.35,2.15].forEach((d,i)=>{box(M.A+d,[81,84,87][i],.1);tick(M.A+d,.14,1700)});
// reflektor
M.SP.forEach((t,i)=>{add(t,.07,.5,x=>(nz()*.6+Math.sin(PI2*170*x))*Math.exp(-x*70),(i-1.5)*.4,.35);trb(t+.05,[62,63,64,68][i],i==3?.9:.3,.06)});for(let i=0;i<5;i++)add(M.SP[3]+.65+i*.16,.06,.09,(x,k)=>Math.sin(PI2*(1300*x+4000*x*x))*Math.sin(Math.PI*k),.6,.3);
// czternaście razy
for(let i=0;i<14;i++){pizz(M.C+.15+i*.09,50+i,.2);tick(M.C+.15+i*.09,.13,1500+i*60)}
[38,50,57,60,63].forEach(m=>trb(M.C+1.65,m+12,1.0,.05));thud(M.C+1.68,.6);bell(M.C+1.68,.1);
[[.2,65,.25],[.45,67,.25],[.7,69,.5]].forEach(([d,m,l])=>trb(M.D+d,m,l,.06));thud(M.D+1.42,.65);add(M.D+1.42,.12,.3,x=>nz()*Math.exp(-x*45),0,.2);
// kolor wraca
whoosh(M.END+.1,.9,1);[[62,66,69,73],[67,71,74,78],[62,66,69,74]].forEach((a,i)=>a.forEach(m=>{box(M.END+.8+i*1.05,m+12,.06);pizz(M.END+.8+i*1.05,m,.13)}));woof(M.END+1.12,230,.32,.3);
[38,42,45,47,43,47,50,47,38,45].forEach((m,i)=>{bas(M.END+.8+i*.3,m,.26);if(i%2)szcz(M.END+.8+i*.3,.15,.09)});[[.9,74,.25],[1.2,78,.25],[1.5,81,.7],[2.5,78,.25],[2.8,74,1.1]].forEach(([d,m,l])=>trb(M.END+d,m,l,.055));
