-- 2026-12-09: SEO H1 headings from the "Suggested H1" column of the owner's SEO sheet. Data only, re-runnable.
-- Home H1 is rendered unescaped ({!! !!}), so & is stored as &amp;. Course H1s are escaped on output, so plain &.
-- The centre pages (Bangalore, Gurgaon, Mumbai, Delhi) are code changes (resources/views/aboutus/*.blade.php), not in this file.
SET NAMES utf8mb4;

UPDATE tbl_content SET title = 'Best Culinary &amp; Pastry Arts Academy in India' WHERE id = 1;

UPDATE courses SET title = 'Professional Full Time Culinary Arts Course in India' WHERE slug = 'advanced-diploma-in-culinary-arts';

UPDATE courses SET title = 'India’s Best Institute for Culinary Courses and Chef Training' WHERE slug = 'weekend-part-time-culinary-program';
