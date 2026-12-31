#!/bin/bash
# ============================================================
# RESTORE OLD UI: mengembalikan tampilan sebelum Bento Grid
# ============================================================
# Tampilan sebelumnya (gelap, glassmorphism) disimpan di git tag: ui-v2-glassmorphism
# Tampilan yang lebih lama lagi ada di tag ui-v1-original.
#
# Cara pakai (di komputer development):
#   bash scripts/restore-old-ui.sh
#   npm run build
# Setelah itu commit, push, unggah isi public/build, lalu deploy seperti biasa.
#
# Yang dikembalikan hanya tampilan: resources/views, resources/css, dan
# tailwind.config.js. Controller, route, dan database tidak disentuh.
# PERHATIAN: perubahan lain di tiga tempat itu setelah tag dibuat ikut hilang.
# Termasuk perbaikan halaman edit template promo: di tampilan lama, menyimpan
# template yang punya lampiran malah menghapus templatenya.
set -e
cd "$(dirname "$0")/.."

TAG="ui-v2-glassmorphism"
UI_PATHS=(resources/views resources/css tailwind.config.js)

echo "=== Restore UI lama dari tag: $TAG ==="

git fetch --tags origin 2>/dev/null || true

if ! git rev-parse -q --verify "refs/tags/$TAG" >/dev/null; then
    echo "ERROR: tag $TAG tidak ditemukan. Jalankan: git fetch --tags origin"
    exit 1
fi

if [ -n "$(git status --porcelain -- "${UI_PATHS[@]}")" ]; then
    echo "ERROR: ada perubahan tampilan yang belum di-commit. Commit atau batalkan dulu:"
    git status --short -- "${UI_PATHS[@]}"
    exit 1
fi

echo ""
echo "[1/3] Menghapus file tampilan yang belum ada di $TAG..."
git diff --name-only --no-renames --diff-filter=A "$TAG" HEAD -- "${UI_PATHS[@]}" | while read -r f; do
    git rm -q -- "$f"
    echo "  removed : $f"
done

echo ""
echo "[2/3] Mengembalikan file tampilan lama..."
git checkout "$TAG" -- "${UI_PATHS[@]}"
git diff --cached --stat -- "${UI_PATHS[@]}" | tail -n 1

echo ""
echo "[3/3] Bersihkan cache view (jika artisan tersedia)..."
php artisan view:clear 2>/dev/null || echo "  (lewati, artisan tidak tersedia di sini)"

echo ""
echo "============================================"
echo "SELESAI. UI lama sudah dipulihkan di working tree."
echo "Langkah berikutnya:"
echo "  npm run build"
echo "  git commit -m 'revert: kembalikan UI lama ($TAG)'"
echo "  git push, unggah isi public/build ke server, lalu deploy: bash ~/pull-vibetool.sh"
echo "============================================"
