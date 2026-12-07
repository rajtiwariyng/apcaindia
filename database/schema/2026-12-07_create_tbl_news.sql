-- News module (added 2026-12-07). Additive only: creates one new table, touches no existing data.
-- Run once on each database (local, demo, production) BEFORE deploying the News code:
--   mysql -u<user> -p <database> < database/schema/2026-12-07_create_tbl_news.sql
-- Card link: pdf, else external_url, else the item's own page /news/{slug}.
-- utf8mb4, unlike the legacy latin1 tables, so ₹, emoji and Hindi text can be stored.
CREATE TABLE IF NOT EXISTS `tbl_news` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `uniqueid` varchar(100) NOT NULL,
  `title` varchar(300) NOT NULL,
  `slug` varchar(191) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `source` varchar(150) DEFAULT NULL COMMENT 'publication name for press items',
  `external_url` varchar(1000) DEFAULT NULL COMMENT 'READ MORE link (press article / PDF elsewhere); empty = own page',
  `pdf` varchar(255) DEFAULT NULL COMMENT 'uploaded PDF in assets/upload/news/pdf',
  `news_date` date DEFAULT NULL,
  `short_desc` text DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `img_alt` varchar(300) DEFAULT NULL,
  `metatitle` varchar(300) DEFAULT NULL,
  `metadesc` text DEFAULT NULL,
  `metakeywords` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `ip` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tbl_news_slug_unique` (`slug`),
  UNIQUE KEY `tbl_news_uniqueid_unique` (`uniqueid`),
  KEY `tbl_news_status_date` (`status`, `news_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
