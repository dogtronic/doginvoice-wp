#!/usr/bin/env bash
# GIF z Borysem do maila 2.0.6. Uruchamiaj w adv/: _wideo/gif-borys-role.sh
set -euo pipefail
tmp="$(mktemp -d)"; trap 'rm -rf "$tmp"' EXIT
OUT="$tmp" node _wideo/render.mjs mail-206_borys $(node -p "Array.from({length:108},(_,i)=>(i/15).toFixed(4)).join(' ')")
ffmpeg -y -v error -framerate 15 -pattern_type glob -i "$tmp/t*.png" -vf "crop=1020:480:30:290,split[a][b];[a]palettegen=max_colors=64:stats_mode=full[p];[b][p]paletteuse=dither=none:diff_mode=rectangle" -loop 0 ../src/assets/images/mailing/aktualizacja-2-0-6/borys-role.gif
