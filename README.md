# The Gables Shopping Centre – PHP Website

Official website and admin platform for **The Gables Shopping Centre** (Eswatini).

## Overview

This repository contains the public-facing website and the administrative backend for The Gables Shopping Centre. The site provides:

- Home page with hero video and tenant logo slider
- Events, news, FAQs, promotions and gallery pages
- Tenant / stall directory
- Contact and lease application forms
- Secure admin area for managing events, news, FAQs, team members, tenants and stalls

## Technology Stack

- **Language**: PHP 7.4+ / 8.x
- **Database**: MySQL / MariaDB (via MySQLi)
- **Frontend**: Tailwind CSS, custom CSS, jQuery / Bootstrap components where required
- **Mail**: PHPMailer
- **Admin**: Custom session-based authentication with CSRF protection and idle timeout

## Directory Structure

```
.
├── admin/                 # Protected admin panel
│   ├── events/            # Event CRUD
│   ├── news/              # News CRUD
│   ├── faqs/              # FAQ CRUD
│   ├── team/              # Team members
│   ├── tenants/           # Tenant management
│   ├── stalls/            # Stall management
│   ├── settings/          # Site settings
│   ├── _bootstrap.php     # Admin bootstrap (auth, CSRF, DB)
│   ├── _layout.php        # Admin layout
│   ├── dashboard.php
│   ├── login.php
│   └── logout.php
├── config/                # Application configuration
│   ├── app.php
│   ├── database.php
│   ├── bootstrap.php
│   └── ...
├── include/               # Shared layout partials (head, nav, footer)
├── php/                   # Shared PHP helpers, DB, mailer, image tools
├── css/ / js/ / fonts/    # Static assets
├── filter/                # Additional frontend assets for certain pages
├── sql/                   # SQL scripts
├── tests/                 # PHPUnit tests
├── index.php              # Public home page
├── events.php, news.php, ...  # Public pages
└── README.md
```

## Requirements

- PHP 7.4 or higher (8.x recommended)
- MySQL 5.7+ / MariaDB 10.3+
- Apache or Nginx with PHP-FPM
- Composer (optional, for future dependency management)
- Write permissions on any upload directories used by the admin

## Installation

1. Clone the repository:
   ```bash
   git clone https://github.com/Brightwell-Dlamini/thegables_php.git
   cd thegables_php
   ```

2. Configure the database:
   - Copy or edit `config/database.php` with your MySQL credentials.
   - Import any required schema from the `sql/` directory.

3. Configure application settings in `config/app.php` (timezone, session name, session lifetime, etc.).

4. Point the web server document root to the project root (or a public subdirectory if you restructure later).

5. Ensure the web server user can write to any directories used for image uploads or logs (outside the repository is preferred).

6. Access the admin area at `/admin/login.php`.

## Security Notes

- The admin area uses session-based authentication, CSRF tokens and an idle timeout.
- Never commit real credentials, `.env` files, or database dumps.
- Keep PHP and the database engine updated.
- Restrict access to `admin/` and configuration files via web-server rules where possible.

## Development Workflow

This repository follows an incremental, production-safe approach:

1. Create a feature branch from `main`.
2. Make focused changes (one concern per session when possible).
3. Test locally.
4. Open a pull request for review.
5. Merge only after verification.

## Recent Cleanup (December 2026)

The following items were removed because they were either malicious, sensitive, or unused:

- Malicious Googlebot / geo-redirect script (`wp-index.php`)
- Credential-harvesting toolkit (`i5934/`)
- Leaked browser profile data (`.i5935/`)
- Suspicious reconnaissance / log directories (`i6090/`)
- Adminer, zip archives, log files, backup files and orphan static HTML
- Duplicate PDFs and misspelled orphan files

The entry point `index.php` was updated to remove the require of the malicious script.

## License

Proprietary – The Gables Shopping Centre / project owner. All rights reserved.

## Contact

For questions regarding this codebase, contact the repository owner.
