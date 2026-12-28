#!/usr/bin/env bash
# Deploy website Teratai di server: ambil kode terbaru dari teratai_baru, pasang library,
# build CSS/JS (bila Node.js >= 20 ada), bersihkan cache, lalu cek website.
# Jalankan di server:
#     bash /var/www/terataicookies.com/scripts/deploy-server.sh
# Pemakaian pertama (script belum ada di server):
#     cd /var/www/terataicookies.com && git pull origin teratai_baru && bash scripts/deploy-server.sh
set -euo pipefail

BRANCH="${BRANCH:-teratai_baru}"
# Folder proyek = folder induk script ini (bisa ditimpa dengan variabel FOLDER).
cd "${FOLDER:-$(dirname "$0")/..}"
echo "==> Folder: $(pwd)"

# Perubahan izin file (mis. karena chmod -R 775 storage) bukan perubahan isi: abaikan.
if [ "$(git config --get core.fileMode || echo true)" != "false" ]; then
    git config core.fileMode false
    echo "==> Git diatur untuk mengabaikan perubahan izin file (core.fileMode=false)"
fi

# File yang dilacak Git dan diubah langsung di server akan menghalangi git pull.
if ! git diff --quiet || ! git diff --cached --quiet; then
    echo "GAGAL: ada file yang diubah langsung di server:"
    git status --short --untracked-files=no
    echo "Pindahkan perubahan itu ke komputer Anda lalu commit, kemudian buang di server dengan:"
    echo "    git checkout -- <nama-file>"
    exit 1
fi

echo "==> git pull origin $BRANCH"
git pull --ff-only origin "$BRANCH"

echo "==> composer install"
COMPOSER_ALLOW_SUPERUSER=1 composer install --no-dev --optimize-autoloader --no-interaction --no-progress

# CSS/JS (public/build) tidak ada di Git: build di server bila Node.js >= 20 tersedia.
if command -v node >/dev/null 2>&1 && [ "$(node -p 'process.versions.node.split(".")[0]')" -ge 20 ]; then
    echo "==> Build CSS/JS (npm ci && npm run build)"
    npm ci --no-audit --no-fund --loglevel=error
    npm run build
else
    echo "==> Node.js >= 20 tidak ada di server: CSS/JS tidak di-build di sini."
    echo "    Bila ada perubahan tampilan, jalankan npm run build di komputer lalu unggah folder public/build."
fi

echo "==> Membersihkan & membuat ulang cache"
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan cache:clear

chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true

# Bersihkan OPcache PHP-FPM agar kode lama di memori tidak dipakai
VERSI_PHP="$(php -r 'echo PHP_MAJOR_VERSION.".".PHP_MINOR_VERSION;')"
systemctl reload "php${VERSI_PHP}-fpm" 2>/dev/null && echo "==> php${VERSI_PHP}-fpm di-reload" || true

URL="$(grep -E '^APP_URL=' .env | cut -d= -f2- | tr -d '"' || true)"
if [ -n "$URL" ]; then
    KODE="$(curl -s -o /dev/null -w '%{http_code}' "$URL" || echo 000)"
    echo "==> Cek $URL: HTTP $KODE"
    if [ "$KODE" != "200" ]; then
        echo "PERINGATAN: website tidak menjawab 200. Lihat: tail -30 storage/logs/laravel.log"
        exit 1
    fi
fi
echo "==> Deploy di server selesai"
