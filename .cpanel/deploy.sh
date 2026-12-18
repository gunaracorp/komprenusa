#!/bin/bash
# ═══════════════════════════════════════════════════════════════
# KOMPRESA CMS — deploy isi repo → $HOME/public_html (v2)
# ═══════════════════════════════════════════════════════════════
# Aman untuk instalasi produksi. TIDAK menyentuh:
#   config.php          (kredensial DB hasil installer)
#   data/*.sqlite*      (database SQLite produksi)
#   data/uploads/ data/logs/ data/backup/  (file runtime)
#   .git/               (repo internal)
# Tanda deploy sukses: $HOME/public_html/.last-deploy.txt
#
# BARU v2 (Roadmap #73 — rollback 1-klik): sebelum menulis rilis baru,
# public_html diarsipkan ke $HOME/kompresa-releases/<YYYYMMDD-HHMMSS>/
# (tanpa folder runtime agar arsip ringkas), retensi 5 rilis.
# Pemulihan: /bin/bash .cpanel/rollback.sh [id]
set -euo pipefail

REPO="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
DEST="$HOME/public_html"
REL="$HOME/kompresa-releases"
cd "$REPO"
mkdir -p "$DEST"

COMMIT="$(git rev-parse --short HEAD 2>/dev/null || echo unknown)"

# ═══ Arsipkan rilis aktif SEBELUM deploy (rollback 1-klik, Roadmap #73) ═══
if [ -d "$DEST/app" ] && [ -f "$DEST/index.php" ]; then
    TS="$(date +%Y%m%d-%H%M%S)"
    SNAP="$REL/$TS"
    mkdir -p "$SNAP"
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
            --exclude='.last-deploy.txt' \
            --exclude='.last-rollback.txt' \
            "$DEST/" "$SNAP/"
    else
        # Fallback tanpa rsync — salin eksplisit per item (tanpa wildcard)
        for item in index.php install.php .htaccess app admin assets data lang migrate.php; do
            [ -e "$DEST/$item" ] || continue
            if [ -d "$DEST/$item" ]; then
                mkdir -p "$SNAP/$item"
                cp -a "$DEST/$item/." "$SNAP/$item/"
            else
                cp -a "$DEST/$item" "$SNAP/$item"
            fi
        done
    fi
    printf 'KOMPRESA arsip rilis %s (sebelum deploy commit %s)\n' "$TS" "$COMMIT" > "$SNAP/.release-info.txt"
    # Retensi: simpan 5 arsip terbaru
    ls -1d "$REL"/20* 2>/dev/null | sort -r | tail -n +6 | while read -r old; do
        rm -rf "$old"
    done
    echo "deploy: rilis aktif diarsipkan → kompresa-releases/$TS (rollback: .cpanel/rollback.sh $TS)"
fi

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
    for item in index.php install.php .htaccess app admin assets data lang migrate.php cek-kompresa.php fix-kompresa.php; do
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
