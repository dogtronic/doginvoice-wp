# Filmy Doginvoice: jak je budować

Każdy film to jeden plik `adv/<folder>/src/index.html` (animacja na canvasie, 1080×1350, 60 kl./s) i `src/nuty.js` (dźwięk syntezowany w kodzie, bez licencji). Tekst posta jest w `teksty.md`.

## Przygotowanie komputera (raz)

Potrzebne: Google Chrome, Node 20.11 lub nowszy, ffmpeg, Python 3.

```bash
cd adv/_wideo && npm install
```

Chrome w nietypowym miejscu: ustaw zmienną `CHROME` ze ścieżką do programu.

## Praca nad filmem

Wszystkie polecenia uruchamiaj w katalogu `adv/`.

- **Podgląd na żywo:** otwórz `<folder>/src/index.html` w Chrome. Animacja leci w pętli, bez dźwięku.
- **Wybrane klatki:** `OUT=/tmp/klatki node _wideo/render.mjs gra_2027-04 0 5.3 12` (sekundy), powstają pliki PNG.
- **Cały film z dźwiękiem:** `_wideo/film.sh gra_2027-04`, około 1–2 minut.
- **Wersja 9:16 na Stories:** `PION=1 _wideo/film.sh gra_2027-04`, powstaje plik `_1080x1920.mp4`. Podgląd na żywo: `src/index.html#pion`. Działa dla wszystkich filmów. W kodzie: `PION` (czy pion), `DY` (o ile treść zjeżdża w dół). Tła rysuj od `-DY`, a ważne rzeczy trzymaj w y od -70 do 1260, bo resztę zasłania interfejs Stories.
- **Strona dla marketingu:** 1) skopiuj do `do-publikacji/` film i okładkę jako `<nazwa>.mp4`, `<nazwa>.png`, a wersje pionowe jako `<nazwa>-stories.mp4`, `<nazwa>-stories.png`; 2) wyślij je na Cloudflare: `node _wideo/r2.mjs` (raz na komputer: `npx wrangler login`); 3) dopisz post do listy `A` w `_wideo/strona.py` i uruchom `python3 _wideo/strona.py`; 4) wrzuć na git `index.html` i `pliki.json`.
- **GIF do maila 2.0.6:** `_wideo/gif-borys-role.sh`.
- **GIF do maila z nagraniem webinaru:** `_wideo/gif-borys-webinar.sh`.
- **GIF do maila o MCP:** `_wideo/gif-borys-mcp.sh`, plik leży na R2: `mailing/mcp/borys-mcp.gif`.

Gotowe filmy i okładki leżą na Cloudflare R2, w buckecie `doginvoice-media`, folder `posty/`, np. `https://media.doginvoice.com/posty/gra.mp4`. W repozytorium nie ma plików MP4, WAV ani okładek.

`wigilia_2026-12` to pierwszy film i ma własny dźwięk (`src/sfx.mjs`) i kopię Borysa. `film.sh` działa z nim tak samo.

## Pliki

- `lib.js`: wspólne rysowanie: tło `bg`, podpisy `cap`, przycisk `cta`, Borys `front` (nakrycie głowy w `HAT`), faktura-postać `pap`, dymek `say`, etykieta `chip`, start `go(DUR, znaczniki, rysuj)`.
- `borys.js`: oryginalny rysunek Borysa. Używamy tylko jego, nie rysujemy psa od nowa.
- `dzwiek.mjs`: instrumenty i efekty dla `nuty.js`. Czasy scen są w `M`.
- `render.mjs`: klatki i MP4.
- `r2.mjs`: wysyłka na Cloudflare R2.
- `strona.py`: strona z postami.

## Styl

Czarna ramka ze ściętym rogiem, zielono-kremowy gradient, Inter SemiBold, czarny nagłówek i druga linia na żółtym tle (#ffed00), małe logo na dole, na końcu „Załóż darmowe konto”. Każdy film pokazuje jedną prawdziwą funkcję.
