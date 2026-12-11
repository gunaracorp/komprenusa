#!/bin/bash
# ═══════════════════════════════════════════════════════════════
# KOMPRESA CMS — deploy isi repo → $HOME/public_html
# ═══════════════════════════════════════════════════════════════
# Aman untuk instalasi produksi. TIDAK menyentuh:
#   config.php          (kredensial DB hasil installer)
#   data/*.sqlite*      (database SQLite produksi)
#   data/uploads/ data/logs/ data/backup/  (file runtime)
#   .git/               (repo internal)
# Tanda deploy sukses: $HOME/public_html/.last-deploy.txt
set -euo pipefail

REPO="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
DEST="$HOME/public_html"
cd "$REPO"
mkdir -p "$DEST"

COMMIT="$(git rev-parse --short HEAD 2>/dev/null || echo unknown)"
printf 'KOMPRESA deploy %s | commit %s\n' "$(date '+%Y-%m-%d %H:%M:%S')" "$COMMIT" > "$DEST/.last-deploy.txt"

if command -v rsync >/dev/null 2>&1; then
    rsync -a \
        --exclude='.git/' \
        --exclude='.github/' \
        --exclude='.cpanel/' \
        --exclude='docs/' \
        --exclude='config.php' \
        --exclude='*.sqlite' \
        --exclude='*.sqlite-journal' \
        --exclude='*.sqlite-wal' \
        --exclude='*.sqlite-shm' \
        --exclude='data/uploads/' \
        --exclude='data/logs/' \
        --exclude='data/backup/' \
        --exclude='data/*.log' \
        "$REPO/" "$DEST/"
    MODE="rsync"
else
    # Fallback tanpa rsync: salin EKSPLISIT per item (tanpa wildcard!)
    for item in index.php install.php .htaccess app admin assets data lang; do
        [ -e "$item" ] || continue
        if [ -d "$item" ]; then
            mkdir -p "$DEST/$item"
            cp -a "$item/." "$DEST/$item/"
        else
            cp -a "$item" "$DEST/"
        fi
    done
    MODE="cp-fallback"
fi

echo "DEPLOY OK | mode $MODE | commit $COMMIT | $REPO → $DEST"
