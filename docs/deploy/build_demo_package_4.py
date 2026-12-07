"""Demo package #4 (2026-12-07): LeadSquared CRM integration. Code only - no database change.
Builds docs/deploy/out/deploy4.zip (files under files/<project path>). Run from the project root.
The server's .env must contain the LEADSQUARED_* values (filled by the owner, never shipped in this package).
"""
import os
import zipfile

OUT = 'docs/deploy/out'
os.makedirs(OUT, exist_ok=True)
FILES = [
    'app/Services/LeadSquaredService.php',
    'config/leadsquared.php',
    'app/Http/Controllers/Front/ContactusController.php',
    'app/Http/Controllers/Front/FooterController.php',
]
zp = f'{OUT}/deploy4.zip'
with zipfile.ZipFile(zp, 'w', zipfile.ZIP_DEFLATED) as z:
    for f in FILES:
        z.write(f, 'files/' + f)
print(zp, os.path.getsize(zp), 'bytes;', len(FILES), 'files')
