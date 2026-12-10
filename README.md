# LHIAM Online Store

LHIAM is a PHP and MySQL shopping website project. It includes a product catalog with category pages, product details, a shopping cart, checkout and account pages, plus an admin area.

## Requirements

- PHP 8 or later with the `mysqli` extension
- MySQL or MariaDB

## Run locally

1. Start Apache and MySQL with XAMPP, or start a local PHP server while MySQL is running.
2. Import `projectfinal.sql` through phpMyAdmin. The script creates the `projectfinal` database and loads the sample product catalog. It does not include sample customer accounts or order records.
3. Configure the database in `config.php`. It reads `DB_HOST`, `DB_USER`, `DB_PASSWORD` and `DB_NAME` environment variables, with local XAMPP defaults (`localhost`, `root`, empty password). Never put a real production password in Git.
4. Serve this folder from Apache’s document root, or run `php -S 127.0.0.1:8000` from this directory.
5. Open `http://127.0.0.1:8000/` (or the matching local Apache URL).

## Git setup

```bash
git init
git add .
git commit -m "Initial LHIAM project"
```

Create an empty repository on GitHub, then add its URL as `origin` and push the `main` branch.

## Notes

- The SQL file contains the product catalog and schema. User, order and payment tables start empty.
- Image assets used by the site are in `pic/`.
- Personal PDF files from the source folder were excluded from this Git-ready copy.
