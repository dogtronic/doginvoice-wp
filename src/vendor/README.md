# Biblioteki zewnętrzne

Kopie bibliotek serwowane z motywu zamiast z CDN (unpkg, jsDelivr): mniej
połączeń z obcymi domenami i stała wersja. Ładują je `header.php` i `footer.php`.

| Plik | Biblioteka | Wersja | Źródło |
|---|---|---|---|
| `gsap.min.js` | GSAP | 3.12.7 | `cdn.jsdelivr.net/npm/gsap@3.12.7/dist/gsap.min.js` |
| `ScrollTrigger.min.js` | GSAP ScrollTrigger | 3.12.7 | `cdn.jsdelivr.net/npm/gsap@3.12.7/dist/ScrollTrigger.min.js` |
| `barba.umd.js` | Barba | 2.10.3 | `cdn.jsdelivr.net/npm/@barba/core@2.10.3/dist/barba.umd.js` |
| `popper.min.js` | Popper | 2.11.8 | `unpkg.com/@popperjs/core@2.11.8/dist/umd/popper.min.js` |
| `tippy.umd.min.js`, `tippy.css` | Tippy.js | 6.3.7 | `unpkg.com/tippy.js@6.3.7/dist/` (`tippy-bundle.umd.min.js`, `tippy.css`) |
| `swiper-bundle.min.js`, `swiper-bundle.min.css` | Swiper | 11.2.10 | `cdn.jsdelivr.net/npm/swiper@11.2.10/` |
| `lottie.min.js` | lottie-web | 5.12.2 | `cdn.jsdelivr.net/npm/lottie-web@5.12.2/build/player/lottie.min.js` |
| `aos.js`, `aos.css` | AOS | 2.3.1 | `unpkg.com/aos@2.3.1/dist/` |

Aktualizacja: pobrać nowy plik z tego samego adresu z nową wersją i podmienić
wersję w tabeli. Z plików JS usunięte są komentarze `sourceMappingURL` (map nie
ma w motywie).
