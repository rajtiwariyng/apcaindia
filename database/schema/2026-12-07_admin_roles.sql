-- Admin users, roles and permissions (2026-12-07). Additive only: two new tables, three new columns on `users`.
-- Nothing existing is changed or removed; every existing admin user becomes Super Admin (= same access as before).
-- Run ONCE per database (local, demo, live) BEFORE deploying the code that uses it:
--   mysql -u<user> -p <database> < database/schema/2026-12-07_admin_roles.sql
-- Code: app/Support/AdminAccess.php (modules, permission keys, route map).
-- If these tables/columns are missing the code falls back to the old behaviour (every admin = full access).

CREATE TABLE IF NOT EXISTS `admin_roles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `is_system` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1 = Super Admin: always every permission, cannot be edited or deleted',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `admin_roles_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `admin_role_permissions` (
  `role_id` bigint(20) unsigned NOT NULL,
  `permission` varchar(64) NOT NULL COMMENT 'module.action, e.g. blogs.edit, enquiries.download',
  PRIMARY KEY (`role_id`, `permission`),
  CONSTRAINT `admin_role_permissions_role_fk` FOREIGN KEY (`role_id`) REFERENCES `admin_roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `users`
  ADD COLUMN `role_id` bigint(20) unsigned NULL DEFAULT NULL AFTER `password`,
  ADD COLUMN `is_active` tinyint(1) NOT NULL DEFAULT 1 AFTER `role_id`,
  ADD COLUMN `last_login_at` timestamp NULL DEFAULT NULL AFTER `is_active`;

INSERT IGNORE INTO `admin_roles` (`name`, `slug`, `description`, `is_system`, `created_at`, `updated_at`) VALUES
  ('Super Admin', 'super-admin', 'Everything, including users and roles', 1, NOW(), NOW()),
  ('Content Editor', 'content-editor', 'Website content; no enquiries, SEO or users', 0, NOW(), NOW()),
  ('Admissions / Marketing', 'admissions', 'Enquiries (view + download), SEO, read-only content', 0, NOW(), NOW()),
  ('Viewer', 'viewer', 'Read-only, no downloads', 0, NOW(), NOW());

-- Content Editor: view + add/edit + delete on all content modules
INSERT IGNORE INTO `admin_role_permissions` (`role_id`, `permission`)
SELECT r.id, p.perm FROM `admin_roles` r JOIN (
  SELECT 'home.view' perm UNION ALL SELECT 'home.edit' UNION ALL SELECT 'home.delete'
  UNION ALL SELECT 'blogs.view' UNION ALL SELECT 'blogs.edit' UNION ALL SELECT 'blogs.delete'
  UNION ALL SELECT 'news.view' UNION ALL SELECT 'news.edit' UNION ALL SELECT 'news.delete'
  UNION ALL SELECT 'gallery.view' UNION ALL SELECT 'gallery.edit' UNION ALL SELECT 'gallery.delete'
  UNION ALL SELECT 'faqs.view' UNION ALL SELECT 'faqs.edit' UNION ALL SELECT 'faqs.delete'
  UNION ALL SELECT 'pages.view' UNION ALL SELECT 'pages.edit' UNION ALL SELECT 'pages.delete'
  UNION ALL SELECT 'courses.view' UNION ALL SELECT 'courses.edit' UNION ALL SELECT 'courses.delete'
  UNION ALL SELECT 'people.view' UNION ALL SELECT 'people.edit' UNION ALL SELECT 'people.delete'
  UNION ALL SELECT 'international.view' UNION ALL SELECT 'international.edit' UNION ALL SELECT 'international.delete'
) p WHERE r.slug = 'content-editor';

-- Admissions / Marketing: enquiries (view + download), SEO (view + edit), every content module read-only
INSERT IGNORE INTO `admin_role_permissions` (`role_id`, `permission`)
SELECT r.id, p.perm FROM `admin_roles` r JOIN (
  SELECT 'enquiries.view' perm UNION ALL SELECT 'enquiries.download'
  UNION ALL SELECT 'seo.view' UNION ALL SELECT 'seo.edit'
  UNION ALL SELECT 'home.view' UNION ALL SELECT 'blogs.view' UNION ALL SELECT 'news.view' UNION ALL SELECT 'gallery.view'
  UNION ALL SELECT 'faqs.view' UNION ALL SELECT 'pages.view' UNION ALL SELECT 'courses.view' UNION ALL SELECT 'people.view'
  UNION ALL SELECT 'international.view'
) p WHERE r.slug = 'admissions';

-- Viewer: read-only everywhere except users; no enquiry download
INSERT IGNORE INTO `admin_role_permissions` (`role_id`, `permission`)
SELECT r.id, p.perm FROM `admin_roles` r JOIN (
  SELECT 'enquiries.view' perm UNION ALL SELECT 'seo.view'
  UNION ALL SELECT 'home.view' UNION ALL SELECT 'blogs.view' UNION ALL SELECT 'news.view' UNION ALL SELECT 'gallery.view'
  UNION ALL SELECT 'faqs.view' UNION ALL SELECT 'pages.view' UNION ALL SELECT 'courses.view' UNION ALL SELECT 'people.view'
  UNION ALL SELECT 'international.view'
) p WHERE r.slug = 'viewer';

-- Every existing admin keeps full access
UPDATE `users` SET `role_id` = (SELECT id FROM `admin_roles` WHERE slug = 'super-admin') WHERE `role_id` IS NULL;
