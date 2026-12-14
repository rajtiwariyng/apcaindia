-- 2026-12-09: update the "Next Intake" lines in the course overviews to the dates the live site (www.apcaindia.com)
-- shows on its centre pages. Data only, no schema change. Re-runnable: each REPLACE only matches the old text.
-- Run: mysql <db> < database/schema/2026-12-09_intake_dates.sql   (back up the `courses` table first)
-- Weekend part-time courses: Mumbai's live date (12 Sep 2026) is already past, so it is left out.
-- Gurgaon part-time dates are "Feb 2027" on live (no day).

-- Advanced Diploma in Pastry & Bakery Arts: Gurgaon/Mumbai 22 Feb 2027, Bangalore 30 Nov 2026
UPDATE courses SET overview = REPLACE(REPLACE(overview,
  '16 February&nbsp;2026 ( Gurgaon/Mumbai Branch)', '22 February&nbsp;2027 ( Gurgaon/Mumbai Branch)'),
  '23 February 2026 ( Bangalore Branch)', '30 November 2026 ( Bangalore Branch)')
WHERE slug = 'advanced-diploma-in-pastry-bakery-arts';

-- Advanced Diploma in Culinary Arts: Gurgaon 24 May 2027, Mumbai 12 Feb 2027, Bangalore 30 Nov 2026
UPDATE courses SET overview = REPLACE(REPLACE(overview,
  '16 February&nbsp;2026 ( Gurgaon/Mumbai Branch)', CONCAT('24 May 2027 ( Gurgaon Branch)<br />', CHAR(10), '12 February 2027 ( Mumbai Branch)')),
  '23 February 2026 ( Bangalore Branch)', '30 November 2026 ( Bangalore Branch)')
WHERE slug = 'advanced-diploma-in-culinary-arts';

-- Bachelor's degree: Gurgaon/Bangalore 23 Aug 2027, Mumbai 17 Aug 2027
UPDATE courses SET overview = REPLACE(overview,
  '17 August 2026', CONCAT('23 August 2027 ( Gurgaon/Bangalore Branch)<br />', CHAR(10), '17 August 2027 ( Mumbai Branch)'))
WHERE slug = 'bachelor-degree-with-specialization-in-pastry-culinary-arts';

-- Weekend Part-Time Pastry: Gurgaon Feb 2027, Bangalore 28 Nov 2026
UPDATE courses SET overview = REPLACE(overview,
  '21 February&nbsp;2026', CONCAT('February 2027 ( Gurgaon Branch)<br />', CHAR(10), '28 November 2026 ( Bangalore Branch)'))
WHERE slug = 'weekend-part-time-pastry-program';

-- Weekend Part-Time Culinary: Gurgaon Feb 2027, Bangalore 20 Feb 2027
UPDATE courses SET overview = REPLACE(overview,
  '<strong>21 February 2026</strong>', CONCAT('<strong>February 2027 ( Gurgaon Branch)<br />', CHAR(10), '20 February 2027 ( Bangalore Branch)</strong>'))
WHERE slug = 'weekend-part-time-culinary-program';
