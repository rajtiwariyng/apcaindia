"""Demo package #6 (2026-12-07): go-live blockers 1+2 and missing page titles.
Code: 404 instead of 500 for unknown blog/course/international slugs, working blog search, /categories + /footer -> 404,
/recipes-and-inspiration -> 301, new Industrial Visit page (+26 photos), themed errors/404 + standalone errors/500,
sitemap adds /industrial-visit. SQL: docs/import/apply_seo_missing_pages.sql (insert-only / fill-empty-only).
The server .env change (APP_ENV=production, APP_DEBUG=false) is done separately in the terminal.
Run from the project root: python docs/deploy/build_demo_package_6.py
"""
import glob
import os
import zipfile

OUT = 'docs/deploy/out'
os.makedirs(OUT, exist_ok=True)
FILES = [
    'routes/web.php',
    'app/Http/Controllers/Front/BlogpageController.php',
    'app/Http/Controllers/Front/CoursesController.php',
    'app/Http/Controllers/Front/CategoriesController.php',
    'app/Http/Controllers/Front/FooterController.php',
    'app/Http/Controllers/Front/SitemapController.php',
    'resources/views/aboutus/industrial-visit.blade.php',
    'resources/views/errors/404.blade.php',
    'resources/views/errors/500.blade.php',
] + sorted(glob.glob('public/assets/images/industrial-visit/*'))
zp = f'{OUT}/deploy6.zip'
with zipfile.ZipFile(zp, 'w', zipfile.ZIP_DEFLATED) as z:
    for f in FILES:
        z.write(f, 'files/' + f.replace(os.sep, '/'))
    z.write('docs/import/apply_seo_missing_pages.sql', 'apply_seo_missing_pages.sql')
print(zp, os.path.getsize(zp), 'bytes;', len(FILES), 'files + SQL')
