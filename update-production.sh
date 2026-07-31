# ============================================
# PRODUCTION UPDATE — Pandusolusi (Bagisto)
# ============================================

# Di server via SSH:
cd /var/www/niagahub

# 1. Put maintenance mode
php artisan down --secret="update-2026"

# 2. Pull perubahan
git pull origin main

# 3. Dependencies (kalau ada package baru)
composer install --no-dev --optimize-autoloader --no-interaction

# 4. Migration database
php artisan migrate --force

# 5. Clear semua cache
php artisan optimize:clear

# 6. Rebuild cache production
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 7. Restart worker
supervisorctl restart niagahub-worker:*

# 8. Matikan maintenance
php artisan up

echo "Update selesai!"
