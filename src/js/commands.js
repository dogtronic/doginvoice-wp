// Sekcja „Wytresowaliśmy program do faktur” (template-parts/front-page/commands.php).
// Interaktywna wersja reklamy „Dobry pies”: przycisk = komenda, Borys ją wykonuje.
// Funkcje rysujące pochodzą z adv/dobry-pies_2026-12/src/index.html (czas w sekundach
// jak w filmie). Rysunki Borysa (borys-art.js) dociągają się, gdy sekcja jest blisko.
(function () {
  // Rysowanie. Zwraca funkcje scen dla podanego kontekstu canvasa.
  function createScenes(c, art) {
    const W = 1080, PI = Math.PI, INK = "#171717", MUTED = "rgba(78,86,78,.85)", SKEL = "rgba(23,23,23,.1)", GREEN = "#2fae63", LY = 740;
    for (const k in art) for (const p of art[k]) p.p = p.p || new Path2D(p.d);
    const cl=x=>x<0?0:x>1?1:x,mix=(a,b,k)=>a+(b-a)*k,P=(t,a,d)=>cl((t-a)/d);
    const out=x=>1-Math.pow(1-x,4),inn=x=>x*x*x,io=x=>x<.5?8*x**4:1-Math.pow(-2*x+2,4)/2;
    const back=(x,s=1.6)=>1+(s+1)*Math.pow(x-1,3)+s*Math.pow(x-1,2);
    const pulse=(t,a,d)=>{const k=(t-a)/d;return k>0&&k<1?Math.sin(k*PI):0};
    function T(s,x,y,size,col,{w=600,al='left',ls=-.02}={}){c.font=`${w} ${size}px Inter`;c.letterSpacing=ls*size+'px';c.textAlign=al;c.fillStyle=col;c.fillText(s,x,y)}
    function tw(s,size,w=600,ls=-.02){c.font=`${w} ${size}px Inter`;c.letterSpacing=ls*size+'px';return c.measureText(s).width}
    // karta i plakietka jak w scenkach sekcji „Oferta” (_offer-scenes.scss)
    function lift(fn){const k=c.canvas.width/1000;c.save();c.shadowColor="rgba(23,23,23,.13)";c.shadowBlur=44*k;c.shadowOffsetY=16*k;c.fillStyle="#fff";fn();c.fill();c.restore()}
    function pill(s,x,y,size,bg,col){const w=tw(s,size,500)+size*1.4,h=size*1.9;c.beginPath();c.roundRect(x-w/2,y-h/2,w,h,h/2);c.fillStyle=bg;c.fill();T(s,x,y+size*.36,size,col,{al:"center",w:500})}
    function box(x,y,w,h,r=18){lift(()=>{c.beginPath();c.roundRect(x,y,w,h,r)})}
    const at=(x,y,r,sx,sy,fn)=>{c.save();c.translate(x,y);if(r)c.rotate(r);c.scale(sx,sy??sx);fn();c.restore()};
    const piv=(x,y,r,fn,sx=1,sy=sx)=>at(x,y,r,sx,sy,()=>{c.translate(-x,-y);fn()});
    // oryginalne ścieżki Borysa
    function parts(k,ids){for(const i of ids){const p=art[k][i];c.save();c.transform(...p.m);c.lineCap=c.lineJoin='round';if(p.f){c.fillStyle=p.f;c.fill(p.p)}if(p.s){c.strokeStyle=p.s;c.lineWidth=p.w;c.stroke(p.p)}c.restore()}}
    const R=(a,b)=>Array.from({length:b-a+1},(_,i)=>a+i);
    function above(y,fn){c.save();c.beginPath();c.rect(-100,-300,W+200,y+300);c.clip();fn();c.restore()}
    /* przód: x środek, up 0..1 wysunięcie zza linii, hop px */
    function front({x,s=4.95,up=1,hop=0,head=0,ear=0,jaw=0,roll=0,sq=0,hy=0}){if(up<=0)return;
     above(LY,()=>at(x,LY+(1-up)*620-hop,0,s*(1+sq),s*(1-sq),()=>{c.translate(-43.5,-112.4);parts('front',R(0,7));
      piv(43.5,56,head,()=>{c.translate(0,hy);
       piv(56,16,-ear,()=>parts('front',[8,9]));piv(35,18,ear,()=>parts('front',[10,11]));
       if(roll>0)piv(45,50,0,()=>parts('front',R(12,21)),roll);else piv(45,42,0,()=>parts('simple',[0]),1+jaw*.35,1+jaw*.75);
       parts('front',R(22,27))})}))}
    /* bok, siedzi */
    function sit({x,s=.545,up=1,hop=0,tail=0,ear=0,sq=0,lean=0}){if(up<=0)return;
     above(LY,()=>at(x,LY+(1-up)*640-hop,lean,s*(1+sq),s*(1-sq),()=>{c.translate(-540,-1074);piv(325,985,tail,()=>parts('sit',[0,1]));parts('sit',[2,3,4,5,8,9,10,11]);piv(628,165,ear,()=>parts('sit',[6,7]))}))}
    /* głowa węsząca zza krawędzi (rysunek z telefonem), odwrócona w prawo */
    function peek(x,yl,up,s=5.6){if(up<=0)return;above(yl,()=>at(x,yl+(1.02-up)*24*s,0,-s,s,()=>{c.translate(-166,-119.9);parts('peek',R(0,6))}))}
    function rays(x,y,a,k,n=3,r=60,sp=.42){if(k<=0||k>=1)return;c.strokeStyle=GREEN;c.lineWidth=5;c.lineCap='round';const e=out(k);for(let i=0;i<n;i++){const q=a+(i-(n-1)/2)*sp;c.beginPath();const r0=r+e*34+inn(k)*26,r1=r+e*64;if(r1<=r0)continue;c.moveTo(x+Math.cos(q)*r0,y+Math.sin(q)*r0);c.lineTo(x+Math.cos(q)*r1,y+Math.sin(q)*r1);c.stroke()}}
    // ── kartka faktury ──
    function doc(x,y,s,r,lab){at(x,y,r,s,s,()=>{box(-92,-116,184,232,14);pill(lab,0,-66,29,'#d3f3d8','#1c7a36');c.fillStyle=SKEL;for(const[i,w]of[[0,124],[1,92],[2,124],[3,70]]){c.beginPath();c.roundRect(-62,-14+i*30,w,12,6);c.fill()}})}
    const LAB=['KSeF','E-mail','Zdjęcie'];
    // ── oś czasu (sekundy jak w filmie) ──
    const A=2.3,C=[3.45,4.3,5.15],TOSS=6.05,B=6.2,Z=[7.45,8.2,9.0],V=10.35,HAU=[11.15,11.65],ML=12.2,PAID=14.15,E=14.9,L=E+.5,DUR=19.6;
    const pop=(t,a)=>back(P(t,a,.42),1.3),duck=(t,b)=>inn(P(t,b,.24));
    const land=(t,a)=>t>a?Math.exp(-(t-a)*8)*Math.sin((t-a)*24)*.09:0;
    const ROWS=[['Studio Kwant','1 845,00 zł'],['Kawiarnia Ziarno','615,00 zł'],['Meble Dąb','4 920,00 zł'],['Agencja Fala','2 460,00 zł']];
    function s0(t){const d=0;sit({x:525,up:1-d,hop:0,tail:Math.sin(t*17)*.13,ear:Math.sin(t*3.2)*.035,sq:Math.sin(t*4.2)*.006});}
    function s1(t){const u=pop(t,A+.08)-duck(t,TOSS),m0=C.reduce((v,a)=>v+pulse(t,a-.24,.48)*74,0),held=C.filter(a=>t>=a).length;
     const next=C.findIndex(a=>t<a+.05),look=next<0||t<C[0]-.75?0:(next%2?-1:1)*.12*Math.sin(cl((t-(C[next]-.75))/.8)*PI);
     let sq=land(t,A+.4);for(const a of C)sq+=land(t,a+.24)+pulse(t,a-.36,.14)*.06;
     const roll=held?(.8+held*.09)*(1+.22*Math.max(...C.map(a=>pulse(t,a,.2)))):0;
     front({x:540,up:u,hop:m0,head:look+(held===3?Math.sin((t-C[2])*15)*.05*cl((t-C[2]-.2)*4)*(1-P(t,TOSS-.2,.2)):0),ear:.02*Math.sin(t*6)+m0/74*.16,roll,sq});
     const mx=540+(45-43.5)*4.95,my=LY-(112.4-50)*4.95;
     C.forEach((a,i)=>{rays(540,my-70,0,P(t,a,.42),3,235);rays(540,my-70,PI,P(t,a,.42),3,235)});
     C.forEach((a,i)=>{const k=P(t,a-.95,.95),sd=i%2?-1:1;if(k<=0||t>=a)return;const e=k<.55?out(k/.55)*.5:.5+inn((k-.55)/.45)*.5,x=mix(540+sd*640,mx,e),y=mix(520,my-60,e)-Math.sin(e*PI)*150;
      doc(x,y,mix(1.08,.45,inn(cl((k-.62)/.38))),sd*(.18-.5*inn(cl((k-.5)/.5)))+Math.sin(t*8)*.03,LAB[i])});}
    function s2(t){const x=140,w=800,h=108,st=140,hit=t>=Z[2],dn=inn(P(t,V-.3,.28));
     above(LY,()=>ROWS.forEach((r,i)=>{const k=back(P(t,B+.1+i*.08,.5),1),y=203+i*st+(1-k)*760+dn*640;
      if(i<3){const up=back(P(t,Z[i]-.42,.26),1.3)*(i<2?1-inn(P(t,Z[i]+.2,.16)):1)+(i===2&&hit?.22*back(P(t,Z[2],.25),2.4):0),sn=(t<Z[i]?1:0)*Math.sin(t*50)*4;
       peek(590+sn,y+3,up);
       if(t<Z[i]&&t>Z[i]-.24)for(let j=0;j<2;j++){const q=((t*3.6+j/2)%1);c.globalAlpha=1-q;c.strokeStyle=GREEN;c.lineWidth=4;c.lineCap='round';c.beginPath();c.arc(707+q*22,y-26,9+q*20,-.6,.6);c.stroke();c.globalAlpha=1}
       if(i===2&&hit)rays(590,y-126,-PI/2,P(t,Z[2]+.02,.5),3,40,.6)}
      const al=i===2?back(P(t,Z[2],.3)):0,shk=i===2&&hit?Math.sin(t*60)*9*Math.exp(-(t-Z[2])*7):0;
      at(540+shk,y+h/2,0,1+.03*al,undefined,()=>{c.translate(-540,-h/2);box(x,0,w,h);T(r[0],x+34,48,32,INK);T(r[1],x+34,85,27,MUTED,{w:500});
       const b=i<3?back(P(t,Z[i],.28)):0;if(b<=0){c.fillStyle=SKEL;c.beginPath();c.roundRect(x+w-186,45,152,18,9);c.fill()}
       else{const s=i<2?'Opłacona':'7 dni po terminie',bw=tw(s,27,500)+38;at(x+w-32-bw/2,h/2,0,b,b,()=>pill(s,0,0,27,i<2?'#d3f3d8':'#fdd9d9',i<2?'#1c7a36':'#b3261e'))}})}))}
    function bubble(x,y,w,h,tx,ty){const r=24;lift(()=>{c.beginPath();c.moveTo(x+r,y);c.lineTo(x+w-r,y);c.quadraticCurveTo(x+w,y,x+w,y+r);c.lineTo(x+w,y+h-r);c.quadraticCurveTo(x+w,y+h,x+w-r,y+h);c.lineTo(x+96,y+h);c.lineTo(tx,ty);c.lineTo(x+46,y+h);c.lineTo(x+r,y+h);c.quadraticCurveTo(x,y+h,x,y+h-r);c.lineTo(x,y+r);c.quadraticCurveTo(x,y,x+r,y);c.closePath()})}
    const bark=t=>Math.max(...HAU.map(a=>pulse(t,a,.34)));
    function s3(t){const b=bark(t),pre=pulse(t,HAU[0]-.3,.3),d=duck(t,E-.26),x=312;
     front({x,s:4.75,up:pop(t,V)-d,hop:b*34,head:pre*.06-b*.13,hy:pre*2-b*1,ear:b*.2+.02*Math.sin(t*6),jaw:b,sq:land(t,V+.32)+pre*.04+land(t,HAU[1]+.3)*.6});
     const tr=P(t,ML,.36),g=1-inn(P(t,E-.3,.24));
     if(t>=HAU[0]&&tr<.5){const i=t>=HAU[1]?1:0,k=(i?1+.05*pulse(t,HAU[1],.24):back(P(t,HAU[0],.28),.9))*1;
      at(590,470,-.03+Math.sin(t*30)*.012*b,k*(1-inn(tr*2)),k,()=>{c.translate(-590,-470);bubble(572,240,404,196,560,486);T(i?'HAU HAU!':'HAU!',774,i?366:378,i?72:100,INK,{al:'center',w:600,ls:-.04})});
      HAU.forEach(a=>rays(774,470,-PI/2,P(t,a,.42),5,268,.2))}
     if(tr>=.5&&g>0){const k=out((tr-.5)*2);at(770,470,0,g*mix(.2,1,k),g,()=>{c.translate(-770,-470);bubble(536,214,470,268,538,540);
       const M=['Dzień dobry,','przypominamy o płatności','za fakturę FV 12/2026.','Miłego dnia!'];M.forEach((s,i)=>{const n=Math.floor(P(t,ML+.4+i*.26,.26)*s.length);T(s.slice(0,n),570,270+i*49,31,i?MUTED:INK,{w:i?500:600})});
       const q=back(P(t,ML+.3,.3));if(q>0)at(676,176,0,q,q,()=>pill('tłumaczenie z psiego',0,0,25,'#dbe6ff','#2a4fb0'));
       if(t>PAID){const r=back(P(t,PAID,.35));at(896,482,0,r,r,()=>{lift(()=>{c.beginPath();c.roundRect(-96,-34,192,68,34)});pill('Opłacona',0,0,30,'#d3f3d8','#1c7a36')});c.globalAlpha=1}})}}
    function s4(t){const h=pulse(t,16.7,.34)+pulse(t,18.1,.34);sit({x:525,s:.53,up:pop(t,E+.1),hop:h*52,tail:Math.sin(t*25)*.17,ear:.03*Math.sin(t*4)-h*.12,sq:land(t,L)+land(t,17.04)+land(t,18.44)});
     rays(735,215,-.35,P(t,16.72,.5),3,90);rays(735,215,-.35,P(t,18.12,.5),3,90)}
    // scena: rysunek, start, kadr końcowy, początek i koniec zejścia za linię
    return {
      bark: bark,
      czeka: { draw: s0, from: 0, hold: 4.4, exit: 0, end: 0 },
      aport: { draw: s1, from: A, hold: 5.95, exit: TOSS, end: TOSS + 0.25 },
      szukaj: { draw: s2, from: B, hold: V - 0.32, exit: V - 0.3, end: V },
      glos: { draw: s3, from: V, hold: 14.6, exit: E - 0.26, end: E },
      dobry: { draw: s4, from: E, hold: DUR, exit: 0, end: 0 },
    };
  }

  function loadArt(url) {
    if (window.DI_BORYS) return Promise.resolve(window.DI_BORYS);
    return new Promise(function (resolve, reject) {
      const script = document.createElement("script");
      script.src = url;
      script.onload = function () { resolve(window.DI_BORYS); };
      script.onerror = reject;
      document.head.appendChild(script);
    });
  }

  function initCommands() {
    initCommands.cleanup?.();
    initCommands.cleanup = null;

    const root = document.querySelector("[data-commands]");
    if (!root || !("IntersectionObserver" in window)) return;

    const canvas = root.querySelector("canvas");
    const caption = root.querySelector("[data-commands-caption]");
    const buttons = Array.from(root.querySelectorAll("[data-command]"));
    const reduced = window.matchMedia("(prefers-reduced-motion: reduce)");
    const ctx = canvas.getContext("2d");
    const done = new Set();
    let scenes = null, name = "czeka", next = null, time = 0, last = 0;
    let raf = 0, visible = false, started = false, rewarded = false, dead = false, rewardTimer = 0;

    function draw() {
      const scale = canvas.width / 1000;
      ctx.setTransform(1, 0, 0, 1, 0, 0);
      ctx.clearRect(0, 0, canvas.width, canvas.height);
      const bark = name === "glos" ? scenes.bark(time) : 0;
      ctx.setTransform(scale, 0, 0, scale, (-40 + bark * Math.sin(time * 95) * 3) * scale, -62 * scale);
      ctx.globalAlpha = 1;
      ctx.textBaseline = "alphabetic";
      scenes[name].draw(time);
    }

    function resize() {
      const width = Math.round(canvas.clientWidth * Math.min(window.devicePixelRatio || 1, 2));
      if (!width || width === canvas.width) return;
      canvas.width = width;
      canvas.height = Math.round(width * 0.86);
      if (scenes) draw();
    }

    function show(key) {
      const button = buttons.find((item) => item.dataset.command === key);
      buttons.forEach((item) => item.setAttribute("aria-pressed", String(item === button)));
      caption.textContent = button
        ? button.dataset.caption
        : "Dobry pies. Nie gubi faktur. Ani sierści.";
      name = key;
      next = null;
      time = reduced.matches ? scenes[key].hold : scenes[key].from;
    }

    function finish() {
      if (name !== "czeka" && name !== "dobry") done.add(name);
      // Po wszystkich trzech komendach należy się pochwała.
      if (done.size === buttons.length && !rewarded) {
        rewarded = true;
        rewardTimer = setTimeout(function () { command("dobry"); }, 1800);
      }
    }

    function tick(now) {
      raf = 0;
      if (dead) return;
      // Karta w tle zatrzymuje klatki, więc krok jest ograniczony.
      time += Math.min((now - last) / 1000, 0.05);
      last = now;
      if (next && time >= scenes[name].end) show(next);
      const ended = !next && time >= scenes[name].hold;
      if (ended) time = scenes[name].hold;
      draw();
      if (ended) finish();
      else if (visible) play();
    }

    function play() {
      if (raf || !scenes) return;
      last = performance.now();
      raf = requestAnimationFrame(tick);
    }

    function command(key) {
      if (!scenes || dead) return;
      clearTimeout(rewardTimer);
      if (key !== "dobry" && done.size === buttons.length) rewarded = true;
      if (reduced.matches) {
        show(key);
        draw();
        finish();
        return;
      }
      next = key;
      time = Math.max(scenes[name].exit, 0);
      play();
    }

    function onClick(event) {
      started = true;
      command(event.currentTarget.dataset.command);
    }

    const near = new IntersectionObserver(function (entries) {
      if (!entries.some((entry) => entry.isIntersecting)) return;
      near.disconnect();
      Promise.all([
        loadArt(root.dataset.art),
        document.fonts.load('600 35px "Inter"', "ąłś"),
        document.fonts.load('700 35px "Inter"', "ąłś"),
      ]).then(function (loaded) {
        if (dead) return;
        scenes = createScenes(ctx, loaded[0]);
        resize();
        draw();
        root.classList.add("is-ready");
        buttons.forEach((button) => button.addEventListener("click", onClick));
        start();
      }).catch(function () {});
    }, { rootMargin: "600px 0px" });

    // Pierwsza komenda pada sama, gdy sekcja jest dobrze widoczna. Dalej decyduje odwiedzający.
    function start() {
      if (!scenes || !visible) return;
      if (!started) {
        started = true;
        command("aport");
      } else if (next || time < scenes[name].hold) {
        play();
      }
    }

    const inView = new IntersectionObserver(function (entries) {
      visible = entries[entries.length - 1].isIntersecting;
      start();
    }, { threshold: 0.45 });

    near.observe(canvas);
    inView.observe(canvas);
    const sizes = new ResizeObserver(resize);
    sizes.observe(canvas);

    initCommands.cleanup = function () {
      dead = true;
      cancelAnimationFrame(raf);
      clearTimeout(rewardTimer);
      near.disconnect();
      inView.disconnect();
      sizes.disconnect();
    };
  }

  window.initCommands = initCommands;
  document.addEventListener("DOMContentLoaded", initCommands);
})();
