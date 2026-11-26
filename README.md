# iTally Local — Phase 1 Foundation

Local PHP/MySQL application starter for XAMPP.

## Requirements
- XAMPP (Apache + MySQL)
- PHP 8.x recommended
- MySQL/MariaDB

## Install
1. Extract this folder to `C:\xampp\htdocs\itally`.
2. Start Apache and MySQL in XAMPP.
3. Open phpMyAdmin (`http://localhost/phpmyadmin`).
4. Import `database/schema.sql`.
5. From a command prompt, run the seed script from the project folder: `C:\\xampp\\php\\php.exe database\\seed.php` (this sets the demo password hash).
6. Visit `http://localhost/itally/public/`.
7. Demo login:
   - Email: `admin@itally.local`
   - Password: `password`

The demo account should be changed before real use.

## Configuration
Edit `config/config.php` if your MySQL settings differ.

## Phase 1 scope
- Local application foundation
- Login/logout with password hashing and CSRF token
- Tenant/workspace baseline
- Database foundation for users, roles, branches, branding/settings
- Tenant admin dashboard
- Branding settings saved in database (name, tagline, colors)
- Bootstrap UI shell

Not yet implemented: real SaaS tenant provisioning, subscription billing, POS checkout, inventory workflows, production-grade permission enforcement, email delivery, multi-tenant isolation audit, or cloud deployment.

## Important
This is a local development starter, not production-ready SaaS. Do not expose it publicly until security, tenant isolation, authorization, backups, and deployment configuration are reviewed.

## Clean URL router
Apache mod_rewrite is used through `public/.htaccess`. Routes are:
- `/itally/public/` (home)
- `/itally/public/login`
- `/itally/public/dashboard`
- `/itally/public/settings`
- `/itally/public/logout`

If rewrite URLs do not work, ensure Apache's `mod_rewrite` is enabled and AllowOverride permits `.htaccess`.


## Clean URLs / .php redirect

Apache mod_rewrite must be enabled and AllowOverride All must be set for this directory. Direct page URLs such as `/login.php` redirect to `/login` (excluding router.php/index.php). If Apache's rewrite rules are disabled, clean URLs won't work.
"# itally" 
