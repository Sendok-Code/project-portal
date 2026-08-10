# SIAKAD Portal (Laravel Rewrite)

[![Tests](https://img.shields.io/badge/tests-23%2F23-brightgreen)](tests/Feature)
[![Status](https://img.shields.io/badge/status-production%20ready-blue)](#production-readiness)
[![License](https://img.shields.io/badge/license-proprietary-red)]()

Complete academic portal system for Universitas Bung Hatta. Rewritten from legacy PHP to modern Laravel 11 framework.

## Features

### 👥 Authentication & Authorization
- **Three-guard system**: Mahasiswa (Students), Dosen (Lecturers), Karyawan (Staff)
- Login rate-limiting (5 attempts/minute)
- Session-based authentication with HTTPS secure cookies
- Cross-guard authorization checks

### 📚 Academic Management
- **KRS** - Course registration with batch processing
- **Nilai** - Grade input and management
- **KHS** - Student grade transcript
- **Presensi** - Attendance tracking with time-gated sessions
- **Wisuda** - Graduation validation with requirements checklist
- **Matrikulasi** - Student orientation management

### 📄 Student Services
- **Biodata** - Profile management
- **KTM** - Student ID card generation
- **Pindahan** - Inter-program transfers with new NIM issuance
- **Status Management** - Academic standing tracking

### 📊 Reports & Documents
- **Komprehensif** - Full academic report in PDF with QR code
- **Ijazah/SKPI** - Diploma generation with secure QR codes
- **Transkip** - Academic transcript
- **KHS** - Printable grade sheet

### 🛠️ Admin Panel
- Staff account management
- Course and class configuration
- Batch KRS enrollment
- Report generation and exports

## Tech Stack

- **Framework**: Laravel 11
- **Database**: MySQL 8.0 / MariaDB 10.5+
- **PHP**: 8.2+
- **Frontend**: Blade templates with TailwindCSS
- **PDF Generation**: DomPDF
- **QR Codes**: Simple QRCode
- **Testing**: PHPUnit with Feature tests

## Installation

### Prerequisites
```bash
php -v          # PHP 8.2+
mysql --version # MySQL 8.0+ or MariaDB 10.5+
composer --version
```

### Local Setup
```bash
# 1. Clone repository
git clone https://github.com/Sendok-Code/project-portal.git
cd project-portal

# 2. Install dependencies
composer install

# 3. Setup environment
cp .env.example .env
php artisan key:generate

# 4. Configure database in .env
# DB_HOST=localhost
# DB_DATABASE=portal_laravel
# DB_USERNAME=root
# DB_PASSWORD=

# 5. Run migrations
php artisan migrate

# 6. Seed test data (optional)
php artisan db:seed --class=TestUsersSeeder

# 7. Start development server
php artisan serve
# Visit http://localhost:8000
```

## Test Accounts (Development)

| Role | Login | Password |
|------|-------|----------|
| Mahasiswa | `mhsw_test` | `123456` |
| Dosen | `dosen_test` | `123456` |
| Admin | `admin_test` | `123456` |

⚠️ **Delete these test accounts before production deployment!**

## Running Tests

```bash
# Run all tests
php artisan test

# Run specific test class
php artisan test tests/Feature/Auth/LoginTest.php

# Run with coverage
php artisan test --coverage
```

**Current Status**: 23/23 tests passing ✅

## Project Structure

```
portal-laravel/
├── app/
│   ├── Models/          # Eloquent models
│   ├── Http/Controllers/ # Request handlers
│   ├── Http/Requests/   # Form request validation
│   └── Traits/          # Shared functionality
├── database/
│   ├── migrations/      # Schema changes
│   ├── seeders/         # Database seeders
│   └── factories/       # Model factories
├── resources/
│   ├── views/           # Blade templates
│   └── css/             # Stylesheets
├── routes/              # Route definitions
├── tests/               # PHPUnit test suite
└── storage/             # Logs, uploads, cache
```

## Database Schema

The database contains ~40 legacy tables imported from the original system, plus new tables created for this rewrite:

**Legacy Tables**: `mhsw`, `dosen`, `karyawan`, `jadwal`, `nilai`, etc.  
**New Tables**: Migrations in `database/migrations/`

See `PRODUCTION-CHECKLIST.md` for detailed schema information.

## Deployment

### Production Setup
See **[PRODUCTION-SETUP-GUIDE.md](PRODUCTION-SETUP-GUIDE.md)** for complete deployment instructions.

Quick summary:
```bash
# 1. Prepare production server
cp .env.production.example .env
# Fill in production database credentials

# 2. Generate key (first deploy only)
php artisan key:generate --force

# 3. Install dependencies
composer install --no-dev --optimize-autoloader

# 4. Run migrations
php artisan migrate --force

# 5. Cache configuration (CRITICAL - do this every deploy)
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 6. Test
php artisan test
```

### Production Readiness
See **[PRODUCTION-READINESS-SUMMARY.md](PRODUCTION-READINESS-SUMMARY.md)** for:
- Feature status (23/23 working)
- Known limitations
- Deployment checklist
- Go-live verification steps

**Status**: ✅ Ready for production deployment

## Known Limitations

| Feature | Status | Timeline |
|---------|--------|----------|
| **Midtrans Billing** | ⏳ Deferred | Month 2 |
| **Email Notifications** | ⚠️ File logs only | Month 1-2 |
| **Error Monitoring** | ⏳ No Sentry | Month 2-3 |
| **CI/CD Pipeline** | ⏳ Manual deploys | Month 1 |
| **Performance Testing** | ⏳ Not tested at scale | Month 3 |

## Security

- ✅ Login rate-limiting (5 attempts/minute)
- ✅ CSRF protection on all forms
- ✅ Session secure cookies (with HTTPS)
- ✅ SQL injection prevention (parameterized queries)
- ✅ XSS protection (Blade auto-escaping)
- ⚠️ Legacy MD5 passwords (compatibility) - plan to migrate to bcrypt

See `PRODUCTION-CHECKLIST.md` for security checklist.

## Documentation

- **[PRODUCTION-SETUP-GUIDE.md](PRODUCTION-SETUP-GUIDE.md)** - Deployment instructions
- **[PRODUCTION-READINESS-SUMMARY.md](PRODUCTION-READINESS-SUMMARY.md)** - Readiness status & checklist
- **[PRODUCTION-CHECKLIST.md](PRODUCTION-CHECKLIST.md)** - Pre-launch verification items

## Support & Maintenance

### Logs
```bash
tail -f storage/logs/laravel.log
```

### Database Backups
```bash
# Regular backups
mysqldump -u root -p portal_laravel > backup_$(date +%Y%m%d).sql

# Restore
mysql -u root -p portal_laravel < backup_YYYYMMDD.sql
```

### Cache Clearing
```bash
php artisan cache:clear
php artisan view:clear
php artisan config:clear
```

## Contributing

1. Create a feature branch: `git checkout -b feature/your-feature`
2. Commit changes: `git commit -am 'Add feature'`
3. Push to branch: `git push origin feature/your-feature`
4. Submit pull request

## License

Proprietary - Universitas Bung Hatta

## Project History

- **Initial commit** (2026-07-20): SIAKAD Laravel rewrite starts
- **Session 1** (2026-07-21): Core models and controllers
- **Session 2** (2026-08-09): Login throttling + 23-test suite
- **Session 3** (2026-08-10): Production setup + deployment guide

## Contact

- **Dev Team**: [Your email]
- **Issues**: Create GitHub issue with `[BUG]` or `[FEATURE]` prefix
- **Security**: Report privately to [security@example.com]

---

**Last Updated**: 2026-08-10  
**Version**: 1.0.0  
**Status**: Production Ready ✅
