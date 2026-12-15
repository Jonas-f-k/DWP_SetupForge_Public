# SetupForge - 1st semester DWP / CMS project

SetupForge is a small PHP/MySQL photo-sharing site for desk, gaming and workstation setups. This version finishes the original student project without adding messaging, payments, followers or other large features.

## Requirements

- PHP 8.1+ with PDO MySQL and Fileinfo extensions
- MySQL 8+ or compatible MariaDB server
- Apache with .htaccess support
- A writable uploads/ directory

## Installation

1. Create a fresh empty MySQL database. The import script expects you to select it in phpMyAdmin first.
2. Run `sql/setup.sql` once against this *empty* database. **Warning:** it deletes and recreates the project's tables and test data.
3. Copy `config/database.example.php` to `config/database.php`; enter your own database host, name, username and password.
4. Upload the project files to a PHP server. Do not publish the database credentials.
5. The first page is `index.php`; the gallery is `gallery.php`.

### Create the site owner

Register an ordinary account first, then grant this account the owner/admin role in phpMyAdmin:

```sql
UPDATE users SET role = 'admin' WHERE email = 'your-account@example.com';
```

Sign out and back in. The **Admin** link then appears. There is deliberately no built-in admin password. The two demo accounts are *not* usable for login.

## Site functionality

**Member:** register, login, logout, edit profile, upload and edit own images, delete own posts, explore/search/filter pictures, like or unlike posts, add or delete own comments.

**Owner/admin:** protected dashboard with separate Users (default), Posts, Pages, and Settings sections. Users has account search and per-user counts (posts, comments and likes). The owner can clear a user's posts, comments, likes and uploaded files while keeping the account, or delete the entire account and related records. Both actions are confirmed and prevent self-deletion. Posts are shown only on the Posts tab (20 per page). Admins can also hide/feature/sticky posts, ban users, edit information pages and change the site name and accent colour. Recent post changes are logged by database triggers.

**Database:** eight tables (users, categories, posts, likes, comments, content_pages, site_settings, post_history); two views (post_overview, latest_comments); two triggers (post_created, post_updated); two explicit indexes.

## Structure

```text
index.php, gallery.php, post.php, profile.php, admin.php ...
controllers/   Page actions and permission checks
models/        Database, User, Post, Cms classes
views/         Frontend, owner/admin page, shared elements
includes/      Session setup, CSRF, formatting, file upload
assets/        CSS and three example images
uploads/       Uploaded files (not stored in Git)
sql/setup.sql  SQL schema, sample content, views, triggers, indexes
config/        Local database configuration (not stored in Git)
```

## Security notes

Passwords use PHP `password_hash`/`password_verify`. Queries use PDO prepared statements; HTML output is escaped. Login and protected actions check the session and role. POST requests require a CSRF token. Comments have a 15-second database-backed cooldown; repeated failed logins temporarily lock the current session. Uploads allow JPEG/PNG/WebP under 5 MB with dimension and MIME checks. Uploaded files cannot be run as scripts.

This is a course project, not a production-hardened social network.

## Testing

After deployment, manually verify registration, log-in, upload, comments, likes, role separation, bans, admin settings, public pages, sample pictures, and that hidden posts are not publicly visible. SQL code and runtime behavior must be checked on the actual MySQL/PHP host.

## Source and report

Built on the existing DWP_SetupForge_Public structure. The accompanying report explains the sitemap, MVC-style separation, sessions, security, SQL queries, two views, two triggers, 3NF and remaining limitations.


## Important: existing live website and spam-test cleanup

The changes are kept on the `exam-project-completion-2026` Git branch. They are **not deployed** to the public site until merged and uploaded. To use the cleaner admin panel, deploy the updated PHP files and CSS. If the live database is already on the existing SetupForge schema, **do not rerun `sql/setup.sql`**: that setup script uses DROP TABLE and will erase live data. The separate Users tab lets you locate a test account and choose "Clear user's content" (keep login) or "Delete user and all data" (full removal). No data is deleted merely by opening the admin dashboard. Both actions require an authenticated admin, a valid CSRF token and a confirmation click.
