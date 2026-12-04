# The Gables Website

A modern PHP-based website for The Gables.

## Setup Instructions

### Prerequisites
- PHP 8.0 or higher
- MySQL 5.7 or higher
- XAMPP or similar PHP development environment

### Installation

1. Clone the repository:
   ```bash
   git clone [repository-url]
   ```

2. Import the database:
   ```bash
   mysql -u root -p thegables < sql/initial_setup.sql
   ```

3. Configure database connection in `php/db.php`

4. Set up admin credentials in `config/admin.php`

### Development Workflow

1. Create a feature branch:
   ```bash
   git checkout -b feature/your-feature-name
   ```

2. Make your changes and commit:
   ```bash
   git add .
   git commit -m "Your commit message"
   ```

3. Push to staging:
   ```bash
   git push origin feature/your-feature-name
   ```

### Directory Structure
```
.
├── admin/           # Admin panel
├── config/          # Configuration files
├── include/         # Shared PHP files
├── php/            # PHP classes and utilities
├── sql/            # Database scripts
├── img/            # Images
└── js/             # JavaScript files
```
# thegables_php
