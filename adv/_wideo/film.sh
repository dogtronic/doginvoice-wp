#!/usr/bin/env bash
# Cały film: dźwięk z nuty.js, klatki i gotowy MP4. Uruchamiaj w adv/: _wideo/film.sh gra_2027-04
set -euo pipefail
f="${1%/}"; n="${f%%_*}"; tmp="$(mktemp -d)"; trap 'rm -rf "$tmp"' EXIT
OUT="$tmp" node _wideo/render.mjs "$f" 0
if [ -f "$f/src/nuty.js" ]; then node _wideo/dzwiek.mjs "$f" "$tmp/times.json"
elif [ -f "$f/src/sfx.mjs" ]; then node "$f/src/sfx.mjs" "$tmp/times.json"; fi
mkdir "$tmp/klatki"; OUT="$tmp/klatki" node _wideo/render.mjs "$f"
echo "Gotowe: $f/${n}_1080x1350.mp4"
