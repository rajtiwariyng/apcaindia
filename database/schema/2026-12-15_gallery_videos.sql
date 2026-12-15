-- Gallery videos (2026-12-15). The five YouTube videos of the live site's Video Gallery page
-- (https://www.apcaindia.com/videos-gallery.html), in the same order. They show in the
-- "Videos" tab of /gallery and are managed in Admin > Gallery (category "Videos (YouTube)").
-- No table change: tbl_gallery already has `videourl` (stores the YouTube video id).
-- Safe to run twice. Back up tbl_gallery first on any server.
INSERT INTO tbl_gallery (uniqueid, title, category, image, status, created_at, ip, view_count, videourl, caption)
SELECT v.uniqueid, NULL, 'videos', NULL, 1, NOW(), '', 1, v.videourl, v.caption
FROM (
  SELECT 'galvideo000001' AS uniqueid, '_M4oRbg0wIc' AS videourl, 'Academy of Pastry Arts - Mumbai | Best Pastry and Culinary Institute' AS caption
  UNION ALL SELECT 'galvideo000002', 'bB58xTY5l9s', 'Shubhangi at Academy of Pastry Arts | Best Pastry Institute'
  UNION ALL SELECT 'galvideo000003', 'awi8qmCcPKM', 'Inside a Pastry Kitchen | Best Pastry Institute'
  UNION ALL SELECT 'galvideo000004', 'U7lofWmwNXE', 'Tripti Arora at Academy of Pastry Arts - Best Pastry School'
  UNION ALL SELECT 'galvideo000005', 'n0R6LferKRQ', 'Simple Hacks with Chef Nathaneal Boney | PART 1'
) v
WHERE NOT EXISTS (SELECT 1 FROM tbl_gallery g WHERE g.uniqueid = v.uniqueid);
