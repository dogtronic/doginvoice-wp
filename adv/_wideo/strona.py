# Buduje do-publikacji/index.html z listy A i plików <folder>/teksty.md. Filmy i okładki: Cloudflare R2 (najpierw r2.mjs).
# Uruchamiaj w katalogu adv/: python3 _wideo/strona.py
import html,json,re
R2='https://media.doginvoice.com/posty/'
V=json.load(open('do-publikacji/pliki.json')) # sumy plików wysłanych przez r2.mjs
u=lambda f:f'{R2}{f}?v={V[f]}'
A=[('wigilia_2026-12','W Wigilię zwierzęta mówią ludzkim głosem','Czwartek, 24 grudnia 2026','24','grudnia','rano, około 8:00–9:00','Żart działa tylko w Wigilię, najlepiej zanim ludzie odłożą telefony. Lepiej jako zwykły post niż reklama, bo po świętach traci sens.','22 s'),
('postanowienia_2026-12','Postanowienia Borysa','Środa, 30 grudnia 2026','30','grudnia','przed południem','Wtedy wszyscy mówią o postanowieniach. Jeśli termin przepadnie, post jest aktualny do 2 stycznia.','21 s'),
('pokaz_2027-01','Pokaz mody: kolekcja 2.0.6','Wtorek, 5 stycznia 2027','5','stycznia','rano, około 8:00–9:00','Nowości z wersji 2.0.6: cztery role dla współpracowników i nowe opcje na fakturze. Po Nowym Roku ludzie wracają do pracy, ale post można dać też wcześniej, w dniu wysyłki maila o aktualizacji.','23 s'),
('bramkarz_2027-01','Bramkarz','Czwartek, 7 stycznia 2027','7','stycznia','rano, około 8:00–9:00','Od 1 stycznia KSeF obejmuje kolejne firmy, więc temat obcych faktur jest na czasie. Dobry kandydat na reklamę, bo pokazuje konkretną funkcję.','20 s'),
('prognoza_2027-01','Prognoza przelewów','Czwartek, 14 stycznia 2027','14','stycznia','rano, około 8:00–9:00','W połowie stycznia wiele firm czeka na przelewy za grudzień. To też najlepszy kandydat na reklamę: pokazuje konkretny problem i funkcję, która go rozwiązuje.','22 s'),
('nienawidze_2027-01','Nienawidzę zajmować się finansami','Czwartek, 21 stycznia 2027','21','stycznia','rano, około 8:00–9:00','Prawdziwa opinia klienta, Miłosza Gierszewskiego, cytowana dosłownie. Mocny początek zatrzymuje przewijanie, więc nadaje się też na reklamę.','20 s'),
('rozmowa_2027-01','Rozmowa kwalifikacyjna: asystent AI','Wtorek, 26 stycznia 2027','26','stycznia','rano, około 8:00–9:00','Nowość: serwer MCP, czyli Doginvoice w rozmowie z Claude i ChatGPT (plany Professional i Business). Lepiej jako zwykły post: „Claude” i „ChatGPT” to cudze znaki towarowe, do reklamy potrzebna byłaby wersja bez tych nazw.','26 s'),
('asmr_2027-01','ASMR dla przedsiębiorców','Wtorek, 2 lutego 2027','2','lutego','wieczorem, około 20:00','W filmie zamyka się styczeń, więc początek lutego pasuje najlepiej. Wieczorem łatwiej o słuchawki i spokój, a tu najważniejszy jest dźwięk.','22 s'),
('piekarnia_2027-02','Piekarnia o czwartej rano','Czwartek, 4 lutego 2027','4','lutego','rano, około 7:00–8:00','To tłusty czwartek, a post kończy się pytaniem o pączki. Opinia Piekarni Dąbrowscy, cytowana dosłownie.','20 s'),
('excel_2027-02','Drogi Excelu, musimy porozmawiać','Piątek, 12 lutego 2027','12','lutego','rano, około 8:00–9:00','Walentynki wypadają w niedzielę, więc piątek to ostatni dzień, kiedy ludzie siedzą przy arkuszach. Tylko jako zwykły post: „Excel” to cudzy znak towarowy, do reklamy potrzebna byłaby wersja „Drogi Arkuszu”.','29 s'),
('kredki_2027-02','Rysunek kredkami','Czwartek, 18 lutego 2027','18','lutego','po południu, około 16:00–17:00','Ciepły post o czasie po pracy, najlepiej pod koniec dnia. Opinia Eweliny Rupińskiej z Publicznego Przedszkola i Żłobka Kids, cytowana dosłownie.','21 s'),
('mecz_2027-02','Skrót meczu: Przychody kontra Koszty','Poniedziałek, 22 lutego 2027','22','lutego','rano, około 8:00','Film mówi o raporcie, który przychodzi w poniedziałek rano, więc dzień ma znaczenie. Pasuje do każdego poniedziałku, gdyby termin trzeba było przesunąć.','20 s'),
('przyroda_2027-03','Dzika faktura','Środa, 3 marca 2027','3','marca','rano, około 8:00–9:00','To Światowy Dzień Dzikiej Przyrody, a film udaje dokument przyrodniczy. Pokazuje konkretną funkcję, więc po tym dniu nadaje się też na reklamę (bez ostatniego akapitu).','22 s'),
('detektyw_2027-03','Kto zjadł zysk?','Wtorek, 16 marca 2027','16','marca','rano, około 8:00–9:00','Czarno-biały kryminał z Borysem zaczyna się od słów „Był wtorek”, więc najlepiej publikować go we wtorek. Dobry kandydat na reklamę.','22 s'),
('telezakupy_2027-04','Segregator 3000','Czwartek, 1 kwietnia 2027','1','kwietnia','rano, około 8:00','Żart na prima aprilis, działa tylko tego dnia. Lepiej jako zwykły post niż reklama, bo film pokazuje zmyślony produkt, cenę i numer telefonu.','22 s'),
('randka_2027-04','Faktura szuka przelewu','Wtorek, 13 kwietnia 2027','13','kwietnia','wieczorem, około 18:00–19:00','Parodia aplikacji randkowej, więc lepiej pasuje po pracy niż rano. Pokazuje dopasowanie wpłat do faktur. Dobry kandydat na reklamę.','23 s'),
('gra_2027-04','Gra „Koniec miesiąca”','Czwartek, 22 kwietnia 2027','22','kwietnia','rano, około 8:00–9:00','Tuż przed końcem miesiąca, kiedy firmy zbierają faktury. Pasuje do końcówki każdego miesiąca, więc można go powtórzyć.','22 s'),
('majowka_2027-04','Majówka','Czwartek, 29 kwietnia 2027','29','kwietnia','po południu, około 15:00–16:00','Dwa dni przed majówką, zanim ludzie wyjadą. Pokazuje automatyczne przypomnienia o płatnościach.','19 s')]
nav=sec=''
for f,t,d,dn,m,h,w,l in A:
    n=f.split('_')[0]
    x=open(f+'/teksty.md',encoding='utf-8').read().split('LinkedIn)',1)[1]
    x=re.split(r'\n## ',x)[0].strip(); e=html.escape
    s=f'''<a class="btn alt" href="{u(n+'-stories.mp4')}" download="doginvoice-{n}-stories.mp4">Pobierz na Stories (9:16)</a><a class="btn alt" href="{u(n+'-stories.png')}" download="doginvoice-{n}-stories-okladka.png">Okładka na Stories</a>''' if n+'-stories.mp4' in V else ''
    nav+=f'''<a href="#{n}"><img src="{u(n+'.png')}" alt="" width="1080" height="1350"><b>{dn} {m}</b><span>{e(t)}</span></a>'''
    sec+=f'''<section id="{n}">
<video controls playsinline preload="none" poster="{u(n+'.png')}" src="{u(n+'.mp4')}" width="1080" height="1350" aria-label="{e(t)}"></video>
<div><h2>{e(t)}</h2>
<p class="when"><mark>{d}</mark> {h}</p>
<p>{e(w)}</p>
<div class="row"><a class="btn" href="{u(n+'.mp4')}" download="doginvoice-{n}.mp4">Pobierz wideo</a><a class="btn alt" href="{u(n+'.png')}" download="doginvoice-{n}-okladka.png">Pobierz okładkę</a>{s}</div>
<div class="txt"><header><h3>Tekst posta</h3><button type="button" data-copy="t-{n}">Kopiuj tekst</button></header><p id="t-{n}">{e(x)}</p></div>
</div></section>
'''
page='''<!DOCTYPE html>
<html lang="pl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>Posty wideo Doginvoice</title>
<meta name="claude:search" content="Harmonogram osiemnastu postów wideo Doginvoice na social media. Każdy post ma podgląd filmu, sugerowany termin publikacji z uzasadnieniem, pobieranie wideo i okładki oraz tekst do skopiowania. Zielono-kremowa strona w stylu marki. Inaczej: plan publikacji, kalendarz contentu, paczka materiałów dla marketingu.">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap">
<style>
:root{color-scheme:light}*{box-sizing:border-box;min-width:0}html{scroll-behavior:smooth}
body{margin:0;background:#f8f7f1;color:#111;font:16px/1.55 Inter,system-ui,sans-serif;overflow-x:clip}
.top{background:linear-gradient(#6ed967,#a8e97f 45%,#f8f7f1)}
.in{max-width:1160px;margin:auto;padding:28px max(4vw,16px)}
h1,h2,h3{font-weight:600;letter-spacing:-.02em;line-height:1.08;margin:0;text-wrap:balance}h1{font-size:clamp(34px,6vw,52px);margin:44px 0 12px}h2{font-size:clamp(28px,4vw,40px)}h3{font-size:18px}
.lead{max-width:60ch;margin:0 0 28px;font-size:17px}
nav{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:22px 14px}
nav a{color:inherit;text-decoration:none}nav img{width:100%;height:auto;display:block;transition:transform .2s}nav a:hover img{transform:translateY(-4px)}nav b{display:block;margin-top:10px;font-weight:600;font-size:18px}nav span{display:block;font-size:14px;line-height:1.35}
section{display:grid;grid-template-columns:minmax(0,5fr) minmax(0,7fr);gap:clamp(24px,4vw,56px);align-items:start;padding:clamp(32px,5vw,60px) 0;border-top:2px solid #111;scroll-margin-top:0}
video{width:100%;height:auto;aspect-ratio:4/5;display:block;background:#000}
.when{font-size:18px;margin:16px 0 8px}mark{background:#ffed00;color:#000;font-weight:600;padding:5px 12px;margin-right:6px;display:inline-block}
.row{display:flex;flex-wrap:wrap;gap:10px;margin:20px 0}
.btn,button{font:600 16px/1.2 Inter,system-ui,sans-serif;min-height:46px;padding:12px 20px;border:2px solid #111;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;background:#111;color:#fff;clip-path:polygon(10px 0,100% 0,100% calc(100% - 10px),calc(100% - 10px) 100%,0 100%,0 10px)}
.alt{background:#4fd15f;color:#111;border-color:#4fd15f}button{background:#ffed00;color:#111;border-color:#ffed00}.btn:hover,button:hover{filter:brightness(.92)}
:focus-visible{outline:3px solid #1f6fd6;outline-offset:3px}.btn:focus-visible,button:focus-visible{clip-path:none}
.txt{background:#fff;padding:18px 20px}.txt header{display:flex;flex-wrap:wrap;gap:10px;justify-content:space-between;align-items:center}.txt>p{white-space:pre-line;margin:14px 0 0;max-width:62ch}
.info{background:#111;color:#fff}.info .in{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:32px;padding-block:44px}.info p{margin:8px 0 14px}.info code{font:500 16px Inter,sans-serif;overflow-wrap:anywhere}
#msg{position:fixed;left:50%;bottom:22px;transform:translateX(-50%);background:#111;color:#fff;border:2px solid #ffed00;padding:12px 20px;width:max-content;max-width:calc(100vw - 32px)}#msg:empty{display:none}
@media(max-width:760px){nav{display:flex;overflow-x:auto;scroll-snap-type:x mandatory;margin-inline:-16px;padding-inline:16px}nav a{flex:0 0 42%;scroll-snap-align:center}section,.info .in{grid-template-columns:minmax(0,1fr)}h1{margin-top:30px}}
@media(prefers-reduced-motion:reduce){*{transition:none!important;scroll-behavior:auto!important}}
</style></head><body>
<div class="top"><div class="in"><img src="logo.svg" alt="Doginvoice" width="180" height="30"><h1>Posty wideo do publikacji</h1><p class="lead">Osiemnaście gotowych filmów na Facebooka, Instagram i LinkedIn. Przy każdym jest podgląd, tekst do skopiowania i sugerowany termin.</p><nav aria-label="Harmonogram">NAV</nav></div></div>
<main class="in">
SEC</main>
<div class="info"><div class="in"><div><h3>Link do rejestracji</h3><p>Do pierwszego komentarza albo na koniec posta.</p><p><code id="link">https://app.doginvoice.com/register</code></p><button type="button" data-copy="link">Kopiuj link</button></div><div><h3>Format</h3><p>Każdy film to MP4 w proporcjach 4:5 (1080 × 1350), z dźwiękiem, 19–29 sekund. Okładkę ustaw przy dodawaniu wideo.</p></div><div><h3>Dźwięk</h3><p>Muzyka i efekty powstały na potrzeby tych filmów, więc nie trzeba wybierać utworu z biblioteki. Przed publikacją obejrzyj film z włączonym dźwiękiem.</p></div></div></div>
<div id="msg" role="status"></div>
<script>{
const msg=document.getElementById('msg');let tm;const say=(s,ms=3500)=>{msg.textContent=s;clearTimeout(tm);if(ms)tm=setTimeout(()=>msg.textContent='',ms)};
document.querySelectorAll('[data-copy]').forEach(b=>b.addEventListener('click',async()=>{const el=document.getElementById(b.dataset.copy);try{await navigator.clipboard.writeText(el.textContent);say('Skopiowano')}catch{const r=document.createRange();r.selectNodeContents(el);const s=getSelection();s.removeAllRanges();s.addRange(r);say('Tekst jest zaznaczony. Naciśnij Ctrl+C albo Cmd+C.',6000)}}));
// Otwarta pod linkiem strona zapisuje pliki przez claude; otwarta z dysku używa zwykłych linków.
let dl;const ready=window.claude?.use?window.claude.use('downloads').then(d=>dl=d,()=>dl=null):null;
const HELP='Tu nie da się pobrać przyciskiem. Kliknij film lub okładkę prawym przyciskiem i wybierz „Zapisz jako”.';
if(ready)document.querySelectorAll('.btn').forEach(a=>a.addEventListener('click',async e=>{e.preventDefault();if(dl===undefined){say('Przygotowuję plik…',0);await Promise.race([ready,new Promise(r=>setTimeout(r,8000))])}if(!dl)return say(HELP,9000);
 try{say('Przygotowuję plik…',0);const r=await fetch(a.getAttribute('href'));if(!r.ok)throw 0;const data=await r.blob();say('Potwierdź zapis pliku',0);await dl.save({filename:a.download,data});say('Plik zapisany')}catch(x){say(x?.code==='declined'?'Anulowano pobieranie':x?.code==='rate_limited'?'Poczekaj chwilę i spróbuj ponownie':HELP,8000)}}));
document.querySelectorAll('video').forEach((v,i,all)=>v.addEventListener('play',()=>all.forEach(o=>o!==v&&o.pause())));
}</script></body></html>'''
open('do-publikacji/index.html','w',encoding='utf-8').write(page.replace('NAV',nav).replace('SEC',sec))
