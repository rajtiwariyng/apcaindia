-- 2026-12-14: India wording. Data only, re-runnable.
UPDATE tbl_pages SET title = REPLACE(title, 'Culinary Arts Malaysia (APCA)', 'Culinary Arts India (APCA)') WHERE id = 1;
UPDATE tbl_seo SET page_name = 'Accommodation' WHERE url_slug = 'accomodation' AND page_name = 'Accomodation';
