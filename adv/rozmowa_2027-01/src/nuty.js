// same efekty, bez melodii: muzyka jest w ../download.mp4
const robo=(a,d,up=0)=>{const n=Math.round(d/.11);for(let i=0;i<n;i++){const q=f([72,76,69,79,74,67][Math.floor(rnd()*6)]+up);add(a+i*.11,.09,.075,(x,k)=>(Math.sign(Math.sin(PI2*q*x))*.4+Math.sin(PI2*q*x))*Math.min(1,x*200)*Math.min(1,(1-k)*5),.4,.2)}};
M.TB.slice(0,2).forEach(([t,d])=>speak(t,d,158));woof(M.OKK+.02,300,.3,.8);woof(M.END+.12,280,.28,.7);woof(M.END+.45,320,.3,.7);
M.TR.forEach(([t,d],i)=>i==2?[0,.32,.64].forEach((q,j)=>add(M.B+1.75+q,.28,.12,(x,k)=>Math.sin(PI2*(330-j*45-60*x)*x)*Math.sin(Math.PI*k),.4,.3)):robo(t,d,i>2?3:0));
poof(.55,.2,330);thud(.95,.25);poof(M.A+.2,.14,520);poof(M.A+1.65,.14,580);
// cisza po pytaniu: tyka zegar
for(let i=0;i<4;i++)tick(M.B+1.65+i*.42,.32,i%2?1500:1900);
// kabel i podłączenie
thud(M.C+.35,.35);poof(M.C+.6,.14,480);whoosh(M.C+.6,.75,.9);thud(M.PLUG,.6);tick(M.PLUG,.4,2600);
add(M.PLUG,.45,.16,(x,k)=>(Math.sin(PI2*98*x)+nz()*.5)*(Math.sin(PI2*31*x)>0?1:.2)*(1-k),.3,.2);
// lista, suma
[0,1,2].forEach(i=>{poof(M.D+.5+i*.3,.15,500+i*70);tick(M.D+.55+i*.3,.2,2200)});kasa(M.D+1.6,.2);
// szkic, pieczątka, odlot
poof(M.E+.2,.18,420);thud(M.OKK+.45,.55);tick(M.OKK+.45,.3,1200);whoosh(M.OKK+.75,.7,1);
// zatrudniony: uszy, plakietki, przycisk, konfetti
thud(M.END+.75,.3);poof(M.END+.4,.2,360);poof(M.END+.9,.16,520);poof(M.END+1.1,.16,620);poof(M.END+1.7,.16,420);
for(let i=0;i<14;i++)jingle(M.END+.4+i*.09+rnd()*.05,.02);woof(M.END+2.78,300,.26,.45);
