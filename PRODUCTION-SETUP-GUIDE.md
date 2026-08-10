# Production Deployment Guide (Temporary/Staging)

Status: **READY FOR LIMITED PRODUCTION** - Fungsi core sudah matang, tapi masih ada gaps yang perlu diketahui.

---

## 📋 Pre-Deployment Checklist

### A. Persiapan di Local/Staging

- [x] Database schema migrated (semua tables ada)
- [x] Core features tested (auth, KRS, presensi, wisuda, etc)
- [x] 23 automated tests passing
- [x] Git repository initialized with initial commit
- [ ] Production database backup plan defined
- [ ] SMTP/Email configured (optional, bisa pakai log-based untuk sementara)
- [ ] Domain + HTTPS setup ready

### B. Database Setup

```bash
# 1. Backup production DB dulu
mysqldump -u root -p portal_laravel > backup_$(date +%Y%m%d_%H%M%S).sql

# 2. Restore schema dari legacy portal (jika ada real data)
mysql -u root -p portal_laravel < ubh_portal.sql

# 3. Run migrations untuk add new tables/columns
php artisan migrate --force

# 4. Verify database
php artisan tinker
DB::connection()->getPdo(); // Should return connection
DB::table('mhsw')->count(); // Check actual data count
```

### C. Environment Setup

```bash
# 1. Copy template ke production server
cp .env.production.example .env

# 2. Edit .env dengan production values:
# - APP_URL=https://your-real-domain.com
# - DB_HOST, DB_NAME, DB_USER, DB_PASSWORD
# - MAIL_* settings (atau gunakan 'log' untuk sementara)
# - SESSION_SECURE_COOKIE=true (HANYA jika HTTPS ready)

# 3. Generate APP_KEY
php artisan key:generate --force

# 4. Verify environment
php artisan config:show APP_ENV  # Should show: production
php artisan config:show APP_DEBUG # Should show: false
```

### D. Application Optimization

```bash
# 1. Install production dependencies saja
composer install --no-dev --optimize-autoloader

# 2. Cache config, routes, views (CRITICAL - lakukan setiap deploy)
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 3. Storage link (untuk uploads)
php artisan storage:link

# 4. Run tests untuk verify semua jalan
php artisan test
```

### E. File Permissions (Linux/Nginx)

```bash
# Set web server user ownership
chown -R www-data:www-data /path/to/portal-laravel

# Writable directories
chmod -R 775 storage/
chmod -R 775 bootstrap/cache/

# Readable config
chmod 644 .env
```

### F. Web Server Configuration

#### Nginx
```nginx
server {
    listen 443 ssl http2;
    server_name siakad.example.com;
    
    ssl_certificate /path/to/cert.pem;
    ssl_certificate_key /path/to/key.pem;
    
    root /path/to/portal-laravel/public;
    
    add_header Strict-Transport-Security "max-age=31536000" always;
    
    index index.php;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_index index.php;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
    }
    
    location ~ /\.(?!well-known).* {
        deny all;
    }
}

# Redirect HTTP to HTTPS
server {
    listen 80;
    server_name siakad.example.com;
    return 301 https://$server_name$request_uri;
}
```

#### Apache
```apache
<VirtualHost *:443>
    ServerName siakad.example.com
    DocumentRoot /path/to/portal-laravel/public
    
    SSLEngine on
    SSLCertificateFile /path/to/cert.pem
    SSLCertificateKeyFile /path/to/key.pem
    
    <Directory /path/to/portal-laravel/public>
        AllowOverride All
        Require all granted
        
        <IfModule mod_rewrite.c>
            RewriteEngine On
            RewriteCond %{REQUEST_FILENAME} !-f
            RewriteCond %{REQUEST_FILENAME} !-d
            RewriteRule ^ index.php [L]
        </IfModule>
    </Directory>
</VirtualHost>
```

---

## 🚀 Post-Deployment Verification

```bash
# 1. Test login (semua 3 guard types)
curl -X POST https://siakad.example.com/login \
  -d "Login=mhsw_test&password=123456"

# 2. Check logs
tail -f storage/logs/laravel.log

# 3. Verify no sensitive data exposed
# - Trigger 404 → Should NOT show file paths
# - Trigger error → Should NOT show SQL/stack trace

# 4. Check email functionality
php artisan tinker
Mail::raw('Test', function ($m) { 
    $m->to('admin@example.com')->subject('Test'); 
});

# 5. Run tests once more
php artisan test --stop-on-failure
```

---

## ⚠️ Known Limitations (Temporary Setup)

| Gap | Impact | Solution |
|-----|--------|----------|
| No Midtrans billing | Users cannot pay fees | Manual invoicing for now, integrate later |
| No CI/CD pipeline | Manual testing required | Set up GitHub Actions / GitLab CI later |
| No error monitoring | Can't track issues remotely | Check logs manually, add Sentry later |
| MyISAM tables in tests | Test data not rolled back cleanly | Manual cleanup, not critical for users |
| Load testing not done | Unknown peak capacity | Monitor CPU/Memory, scale if needed |

---

## 📊 Test Accounts (For Admin Testing)

| Role | Login | Password |
|------|-------|----------|
| Mahasiswa | `mhsw_test` | `123456` |
| Dosen | `dosen_test` | `123456` |
| Admin | `admin_test` | `123456` |

*(Create real accounts ASAP after go-live)*

---

## 🔄 Maintenance Commands (Regular)

```bash
# Weekly backups
mysqldump -u root -p portal_laravel > backups/portal_laravel_$(date +%Y%m%d).sql

# Clear cache if needed (before deploy)
php artisan cache:clear
php artisan view:clear

# Monitor logs
tail -n 100 storage/logs/laravel.log | grep -i error

# Check disk space
df -h storage/

# Run tests
php artisan test
```

---

## 🛑 Emergency Rollback

```bash
# If something breaks after deploy:
php artisan down  # Put app in maintenance

# Clear caches (might fix many issues)
php artisan cache:clear
php artisan view:clear

# Check last migration
php artisan migrate:status

# Rollback if needed (CAUTION!)
php artisan migrate:rollback

php artisan up
```

---

## 📝 Deployment Record

Keep a log of each deployment:

```
[2026-08-10 11:30] Production deploy v1.0.0
- Database: portal_laravel (migrated from legacy)
- URL: https://siakad.example.com
- Features: Core auth, KRS, Presensi, Wisuda, Reports
- Tests: 23/23 passing
- Issues: None known
- Notes: Temporary setup - Midtrans billing pending
```

---

## 🎯 Next Steps After Go-Live

1. **Week 1-2**: Monitor logs, handle user issues
2. **Week 3-4**: Integrate Midtrans billing
3. **Month 2**: Set up CI/CD pipeline + error monitoring
4. **Month 3**: Performance testing with real load
5. **Month 6**: Migrate legacy system fully (decommission old portal)

---

Generated: 2026-08-10
Last updated by: Claude
