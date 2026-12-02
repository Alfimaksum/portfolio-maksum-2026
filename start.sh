#!/usr/bin/env sh
set -e

echo "[start.sh] Mempersiapkan direktori storage dan cache Laravel..."
mkdir -p storage/framework/cache/data \
         storage/framework/sessions \
         storage/framework/views \
         storage/logs \
         bootstrap/cache

# Pastikan symlink public/storage tersedia untuk file unggahan Filament
php artisan storage:link --force || true

# Bersihkan config cache lama sebelum migrasi agar env runtime terbaca akurat
php artisan config:clear

echo "[start.sh] Menjalankan migrasi database..."
php artisan migrate --force

echo "[start.sh] Membangun cache konfigurasi, route, dan view produksi..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "[start.sh] Menjalankan server HTTP di 0.0.0.0:${PORT:-8080}..."
exec php artisan serve --host=0.0.0.0 --port="${PORT:-8080}"

