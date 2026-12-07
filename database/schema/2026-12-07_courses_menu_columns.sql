-- APCA Programs menu from the database (2026-12-07). Run ONCE on each database before deploying the code.
-- Additive: adds three columns to `courses`; no existing value is changed except filling the new columns.
--   mysql --default-character-set=utf8mb4 -u<user> -p <database> < database/schema/2026-12-07_courses_menu_columns.sql
SET NAMES utf8mb4;
ALTER TABLE `courses`
  ADD COLUMN `menu_title` varchar(255) DEFAULT NULL COMMENT 'name in the APCA Programs menu; empty = course title',
  ADD COLUMN `show_in_menu` tinyint(1) NOT NULL DEFAULT 0,
  ADD COLUMN `menu_order` int(11) NOT NULL DEFAULT 0;

-- Reproduce the menu as it was hard-coded on 2026-12-07 (same 5 courses, same names, same order).
UPDATE `courses` SET `show_in_menu` = 1, `menu_order` = 1, `menu_title` = 'Advanced Diploma in Pastry & Bakery Arts' WHERE `slug` = 'advanced-diploma-in-pastry-bakery-arts';
UPDATE `courses` SET `show_in_menu` = 1, `menu_order` = 2, `menu_title` = 'Advanced Diploma in Culinary Arts' WHERE `slug` = 'advanced-diploma-in-culinary-arts';
UPDATE `courses` SET `show_in_menu` = 1, `menu_order` = 3, `menu_title` = 'Bachelor Degree – Full Time Course' WHERE `slug` = 'bachelor-degree-with-specialization-in-pastry-culinary-arts';
UPDATE `courses` SET `show_in_menu` = 1, `menu_order` = 4, `menu_title` = 'Weekend Part-Time Pastry Program' WHERE `slug` = 'weekend-part-time-pastry-program';
UPDATE `courses` SET `show_in_menu` = 1, `menu_order` = 5, `menu_title` = 'Weekend Part Time Culinary' WHERE `slug` = 'weekend-part-time-culinary-program';
