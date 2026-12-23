let HAT=()=>{},BODY=null,CAPC='#000';
const c=document.getElementById('c').getContext('2d'),W=1080,H=1350,PI=Math.PI;
// PION: wersja 9:16 (adres z #pion); treść z układu 1080×1350 zjeżdża o DY, tła sięgają od -DY do VH-DY
const PION=location.hash=='#pion',VH=PION?1920:H,DY=PION?320:0,PDY=PION?22:0;if(PION)c.canvas.height=VH;
const INK='#1d1e20',YEL='#ffed00',G='#4FD15F',LY=740; // LY = linia, zza której wyskakuje Borys
const cl=x=>x<0?0:x>1?1:x,mix=(a,b,k)=>a+(b-a)*k,P=(t,a,d)=>cl((t-a)/d);
const out=x=>1-Math.pow(1-x,4),inn=x=>x*x*x,io=x=>x<.5?8*x**4:1-Math.pow(-2*x+2,4)/2;
const back=(x,s=1.6)=>1+(s+1)*Math.pow(x-1,3)+s*Math.pow(x-1,2);
const pulse=(t,a,d)=>{const k=(t-a)/d;return k>0&&k<1?Math.sin(k*PI):0};
const LOGO=new Image();LOGO.src='../../../src/assets/images/logo.svg';
for(const k in BORYS)for(const p of BORYS[k])p.p=new Path2D(p.d);
function T(s,x,y,size,col,{w=600,al='left',ls=-.02}={}){c.font=`${w} ${size}px Inter`;c.letterSpacing=ls*size+'px';c.textAlign=al;c.fillStyle=col;c.fillText(s,x,y)}
function tw(s,size,w=600,ls=-.02){c.font=`${w} ${size}px Inter`;c.letterSpacing=ls*size+'px';return c.measureText(s).width}
function cut(x,y,w,h,k){c.beginPath();c.moveTo(x+k,y);c.lineTo(x+w,y);c.lineTo(x+w,y+h-k);c.lineTo(x+w-k,y+h);c.lineTo(x,y+h);c.lineTo(x,y+k);c.closePath()}
function box(x,y,w,h,r=8,fill='#fff',st='#000',lw=6){c.beginPath();c.roundRect(x,y,w,h,r);c.fillStyle=fill;c.fill();if(lw){c.strokeStyle=st;c.lineWidth=lw;c.lineJoin='round';c.stroke()}}
const at=(x,y,r,sx,sy,fn)=>{c.save();c.translate(x,y);if(r)c.rotate(r);c.scale(sx,sy??sx);fn();c.restore()};
const piv=(x,y,r,fn,sx=1,sy=sx)=>at(x,y,r,sx,sy,()=>{c.translate(-x,-y);fn()});
function parts(k,ids){for(const i of ids){const p=BORYS[k][i];c.save();c.transform(...p.m);c.lineCap=c.lineJoin='round';if(p.f){c.fillStyle=p.f;c.fill(p.p)}if(p.s){c.strokeStyle=p.s;c.lineWidth=p.w;c.stroke(p.p)}c.restore()}}
const R=(a,b)=>Array.from({length:b-a+1},(_,i)=>a+i);
function above(y,fn){c.save();c.beginPath();c.rect(-100,-300-DY,W+200,y+300+DY);c.clip();fn();c.restore()}
const pop=(t,a)=>back(P(t,a,.42),1.3),duck=(t,b)=>inn(P(t,b,.24));
const land=(t,a)=>t>a?Math.exp(-(t-a)*8)*Math.sin((t-a)*24)*.09:0;
function frameEdge(k,h=VH){const m=k*13;c.fillStyle='#000';c.beginPath();c.rect(-60,-DY-60,W+120,h+120);const l=25+m,r=1054-m,u=28+m-DY,d=h-24-m-DY,q=75+m*2;c.moveTo(l+q,u);c.lineTo(l,u+q+5);c.lineTo(l,d);c.lineTo(r,d);c.lineTo(r,u);c.closePath();c.fill('evenodd')}
function line(k=1){c.strokeStyle='#000';c.lineWidth=7;c.lineCap='round';c.beginPath();c.moveTo(540-410*k,LY);c.lineTo(540+410*k,LY);c.stroke()}
/* przód: x środek, up 0..1 wysunięcie zza linii, hop px */
function front({x,s=4.95,up=1,hop=0,head=0,ear=0,jaw=0,roll=0,sq=0,hy=0,hat=0,hs=0}){if(up<=0)return;
 above(LY,()=>at(x,LY+(1-up)*620-hop,0,s*(1+sq),s*(1-sq),()=>{c.translate(-43.5,-112.4);parts('front',R(0,7));if(BODY)BODY();
  piv(43.5,56,head,()=>{c.translate(0,hy);
   piv(56,16,-ear,()=>parts('front',[8,9]));piv(35,18,ear,()=>parts('front',[10,11]));
   if(roll>0)piv(45,50,0,()=>parts('front',R(12,21)),roll);else piv(45,42,0,()=>parts('simple',[12]),1+jaw*.35,1+jaw*.75);
   parts('front',R(22,27));if(hat>0)HAT(hat,hs)})}))}
// ── podpis: czarny nagłówek + żółte zakreślenie, jak w postach ──
const HB=866+PDY,HS=98,YS=46,YH=74;
function cap(t,a,b,title,lines){if(t<a||t>b+.3)return;const o=inn(P(t,b,.26)),hs=Math.min(HS,880/tw(title,100)*100);
 c.save();c.beginPath();c.rect(0,HB-98,W,130);c.clip();T(title,540,HB+(1-out(a<0?1:P(t,a,.45)))*130-o*140,hs,CAPC,{al:'center'});c.restore();
 lines.forEach((seg,i)=>{const full=tw(seg.map(q=>q[0]).join(''),YS),x=540-full/2-18,y=904+PDY+i*64;let w=0;for(const[s,ts]of seg)w+=tw(s,YS)*(ts<0?1:io(P(t,ts,.34)));
  if(w<=0)return;w=w+36*Math.min(1,w/80);const x0=x+w*o;c.save();c.beginPath();c.rect(x0,y,w*(1-o),YH);c.clip();c.fillStyle=YEL;c.fillRect(x,y,w,YH);c.beginPath();c.rect(x,y,w-16,YH);c.clip();T(seg.map(q=>q[0]).join(''),x+18,y+52,YS,'#000');c.restore()})}
function santa(k,sw){at(45.5,7,-.05,k,k,()=>{c.lineJoin='round';c.strokeStyle='#000';c.lineWidth=1.25;
 c.beginPath();c.moveTo(-15.5,-1);c.bezierCurveTo(-13,-15,-5,-23,5,-22);c.bezierCurveTo(15+sw*3,-21,21+sw*5,-13,22+sw*6,-4+Math.abs(sw)*2);c.bezierCurveTo(17+sw*4,-10,14,-11,11.5,-10);c.bezierCurveTo(14,-7,15,-4,15.5,-1);c.closePath();c.fillStyle='#e8382f';c.fill();c.stroke();
 c.beginPath();c.arc(22+sw*6,-2+Math.abs(sw)*2,4.1,0,7);c.fillStyle='#fff';c.fill();c.stroke();
 c.beginPath();c.roundRect(-18,-3.6,36,7.6,3.8);c.fill();c.stroke()})}
let INKN='#000';
function rays(x,y,a,k,n=3,r=60,sp=.42){if(k<=0||k>=1)return;c.strokeStyle=INKN;c.lineWidth=7;c.lineCap='round';const e=out(k);for(let i=0;i<n;i++){const q=a+(i-(n-1)/2)*sp;c.beginPath();const r0=r+e*34+inn(k)*26,r1=r+e*64;if(r1<=r0)continue;c.moveTo(x+Math.cos(q)*r0,y+Math.sin(q)*r0);c.lineTo(x+Math.cos(q)*r1,y+Math.sin(q)*r1);c.stroke()}}
function star(x,y,s,k){if(k<=0)return;at(x,y,0,k,k,()=>{c.fillStyle='#fff';c.beginPath();for(let i=0;i<8;i++){const r=i%2?s*.28:s,q=i*PI/4;c.lineTo(Math.cos(q)*r,Math.sin(q)*r)}c.closePath();c.fill()})}
const hex=h=>[1,3,5].map(i=>parseInt(h.slice(i,i+2),16));
const ST=[[0,'#6ed967','#07210f'],[160,'#7bdd66','#0c3219'],[280,'#90e36f','#145026'],[400,'#a8e97f','#22793a'],[520,'#c4ef9d','#58b265'],[620,'#d6f3bf','#a3dca2'],[720,'#e7f5e0','#d8efd2'],[820,'#eff6e9','#eef5e8'],[1080,'#f8f7f1','#f8f7f1']].map(([y,a,b])=>[y,hex(a),hex(b)]);
function bg(t,n=0){c.fillStyle='#f8f7f1';c.fillRect(0,-DY,W,VH);c.save();c.translate(0,-DY);c.scale(1,VH/H);c.translate(540+Math.sin(t*.9)*70,Math.sin(t*.7+1)*26-10);c.scale(1/.6,1);const g=c.createRadialGradient(0,0,0,0,0,1080);
 for(const[y,a,b]of ST)g.addColorStop(y/1080,`rgb(${a.map((v,i)=>Math.round(mix(v,b[i],n))).join()})`);c.fillStyle=g;c.fillRect(-900,-100,1800,1500);c.restore();INKN=n>.5?'#fff':'#000'}
const rnd=i=>{const x=Math.sin(i*127.1+11.7)*43758.5453;return x-Math.floor(x)};
function moon(t,n=1){if(n<=0)return;c.save();c.globalAlpha=n;at(905,190,-.35,1,1,()=>{c.fillStyle='#fff6b0';c.beginPath();c.arc(0,0,58,.478,4.877);c.arc(28,-14,47,4.308,1.047,true);c.closePath();c.fill()});c.globalAlpha=1;c.restore();[[150,140,15],[330,110,9],[760,120,11],[985,330,10],[110,420,9],...(PION?[[230,-90,12],[560,-50,9],[820,-120,14],[640,-190,8],[960,-40,9],[390,-170,10]]:[])].forEach(([x,y,s],i)=>star(x,y,s*(1+.25*Math.sin(t*3+i*2)),n))}
function say(t,a,b,x,y,ls,{sz=42,r=0,tip,fill='#fff',col='#000',w=600,big=1}={}){if(t<a||t>b+.2)return;const k=back(P(t,a,.26),2)*(1-inn(P(t,b,.18)));if(k<=0)return;
 const tw0=Math.max(...ls.map(s=>tw(s,sz,w))),bw=tw0+64,lh=sz*1.2,bh=ls.length*lh+44;
 at(x,y,r+Math.sin(t*2.3+x)*.008,k*big,undefined,()=>{c.beginPath();c.lineJoin='round';const p=new Path2D();p.roundRect(-bw/2,-bh/2,bw,bh,12);
  if(tip){const dx=tip[0]-x,dy=tip[1]-y,q=new Path2D(),side=Math.abs(dx)/bw>Math.abs(dy)/bh;if(side){const sx=Math.sign(dx)*(bw/2);q.moveTo(sx,-4+cl(.5+dy/300)*20-20);q.lineTo(dx,dy);q.lineTo(sx,30)}else{const sy=Math.sign(dy)*(bh/2),m=Math.max(-bw/2+40,Math.min(bw/2-60,dx*.5));q.moveTo(m-22,sy);q.lineTo(dx,dy);q.lineTo(m+26,sy)}
   c.strokeStyle='#000';c.lineWidth=12;c.stroke(p);c.stroke(q);c.fillStyle=fill;c.fill(p);c.fill(q)}
  else{c.strokeStyle='#000';c.lineWidth=12;c.stroke(p);c.fillStyle=fill;c.fill(p)}
  ls.forEach((s,i)=>T(s,0,-bh/2+22+lh*(i+.77),sz,col,{al:'center',w}))})}

function chip(x,y,s,{fill='#000',col='#fff',sz=40,k=1,r=0,st=null}={}){if(k<=0)return;const w=tw(s,sz)+sz*1.5,h=sz*2;at(x,y,r,k,k,()=>{cut(-w/2,-h/2,w,h,sz*.42);c.fillStyle=fill;c.fill();if(st){c.strokeStyle=st;c.lineWidth=5;c.stroke()}T(s,0,sz*.35,sz,col,{al:'center'})})}
function cta(t,a,{fill='#000',col='#fff',y=1080+PDY}={}){const k=back(P(t,a,.4),1.2);if(k>0){const pr=1-.045*pulse(t,a+1.4,.3);at(540,y,0,k*pr,undefined,()=>{cut(-290,-50,580,100,20);c.fillStyle=fill;c.fill();T('Załóż darmowe konto',0,15,43,col,{al:'center'})})}}
const logo=()=>c.drawImage(LOGO,428,1189+PDY,212,35.3);
function go(DUR,MARKS,draw){window.DUR=DUR;window.MARKS=MARKS;window.frame=t=>{c.setTransform(1,0,0,1,0,DY);c.globalAlpha=1;c.textBaseline='alphabetic';draw(t)};
 window.ready=Promise.all([500,600,700].map(w=>document.fonts.load(w+' 40px Inter','ąłś')).concat([LOGO.decode(),window.LOGOW?LOGOW.decode():0])).then(()=>{frame(0);if(!location.hash||PION&&!navigator.webdriver){const z=performance.now();(function l(){frame((performance.now()-z)/1000%DUR);requestAnimationFrame(l)})()}})}
// faktura-postać: nogi, oczy, opcjonalnie okulary (sh), wąs (mus), pieczątka (stamp)
function pap(x,y,o={}){const{name,amt,ph=0,r=0,mus,sh,s=1,al=1,look=1,stamp}=o;c.save();c.globalAlpha=al;at(x,y,r,s,s,()=>{c.lineCap=c.lineJoin='round';c.strokeStyle='#000';c.lineWidth=9;for(const q of[-1,1]){const a=Math.sin(ph+(q>0?PI:0));c.beginPath();c.moveTo(q*30,-38);c.lineTo(q*30+a*20,-4-Math.max(0,Math.cos(ph+(q>0?PI:0)))*10);c.lineTo(q*30+a*20+13,-4-Math.max(0,Math.cos(ph+(q>0?PI:0)))*10);c.stroke()}
 c.translate(0,-Math.abs(Math.sin(ph))*7);const p=new Path2D('M-78,-246 L44,-246 L78,-212 L78,-36 L-78,-36Z');c.fillStyle='#fff';c.fill(p);c.lineWidth=7;c.stroke(p);c.beginPath();c.moveTo(44,-246);c.lineTo(44,-212);c.lineTo(78,-212);c.stroke();
 if(sh){c.fillStyle='#ffb951';c.beginPath();c.roundRect(-58,-206,50,32,8);c.roundRect(4,-206,50,32,8);c.fill();c.lineWidth=5;c.stroke();c.beginPath();c.moveTo(-8,-196);c.lineTo(4,-196);c.stroke()}else for(const q of[-26,26]){c.fillStyle='#fff';c.beginPath();c.arc(q,-186,15,0,7);c.fill();c.lineWidth=5;c.stroke();c.fillStyle='#000';c.beginPath();c.arc(q+5*look,-184,6.5,0,7);c.fill()}
 c.lineWidth=5;c.beginPath();if(sh||mus){c.moveTo(-12,-148);c.lineTo(14,-150)}else c.arc(0,-160,14,.3,PI-.3);c.stroke();
 if(mus){c.fillStyle='#000';c.beginPath();c.moveTo(0,-166);c.bezierCurveTo(14,-182,34,-172,48,-156);c.bezierCurveTo(30,-150,12,-150,0,-158);c.bezierCurveTo(-12,-150,-30,-150,-48,-156);c.bezierCurveTo(-34,-172,-14,-182,0,-166);c.fill()}
 const z=Math.min(29,130/tw(name,100)*100);T(name,0,-102,z,'#000',{al:'center',w:700});T(amt,0,-66,24,'#5d6a60',{al:'center'});
 if(stamp>0)at(0,-130,-.25,stamp,stamp,()=>{c.strokeStyle='#e8382f';c.lineWidth=6;c.beginPath();c.roundRect(-92,-27,184,54,6);c.fillStyle='rgba(255,255,255,.9)';c.fill();c.stroke();T('ODRZUCONA',0,11,29,'#e8382f',{al:'center',w:700})})});c.restore()}
