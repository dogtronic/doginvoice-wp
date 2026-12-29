#!/usr/bin/env bash
# GIF z Borysem do maila o MCP. Uruchamiaj w adv/: _wideo/gif-borys-mcp.sh, potem wyślij plik na R2 (mailing/mcp/borys-mcp.gif)
set -euo pipefail
tmp="$(mktemp -d)"; trap 'rm -rf "$tmp"' EXIT
OUT="$tmp" node _wideo/render.mjs mail-mcp_borys $(node -p "Array.from({length:80},(_,i)=>(i/10).toFixed(4)).join(' ')")
i=0; for f in "$tmp"/t*.png; do mv "$f" "$tmp/$(printf 'k%03d' $i).png"; i=$((i+1)); done
ffmpeg -y -v error -framerate 10 -i "$tmp/k%03d.png" -vf "crop=1020:480:30:290,split[a][b];[a]palettegen=max_colors=32:stats_mode=full[p];[b][p]paletteuse=dither=none:diff_mode=rectangle" -loop 0 mail-mcp_borys/borys-mcp.gif
