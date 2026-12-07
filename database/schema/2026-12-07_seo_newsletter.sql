-- 2026-12-07: SEO entry for the new /newsletter page (insert only; does nothing if an entry already exists).
INSERT INTO tbl_seo (url_slug, page_name, seo_title, seo_desc, seo_keywords, created_at)
SELECT 'newsletter', 'Newsletter', 'Newsletter - APCA India',
       'Read the APCA India newsletter: student stories, achievements, events and updates from our pastry and culinary academy.',
       '', NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM tbl_seo WHERE url_slug = 'newsletter');
