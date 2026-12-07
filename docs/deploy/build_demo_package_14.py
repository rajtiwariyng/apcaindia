"""Build deploy14_partN.zip: News & Events (tbl_news + 74 images), admin SEO screen, enquiry columns,
gallery/about/courses image paths, course menu from the database, unpublished courses 404.
Includes the three database/schema/2026-12-07_*.sql files (run on the server BEFORE copying the code).

Packs every changed app file (not tests/docs) under files/ plus manifest.txt with
"<path> <md5 of the committed version, CR-stripped | NEW>" so the server can refuse to
overwrite a file that differs from what is in git.
The browser upload tool takes at most 10 MB per file, so the files are spread over
deploy14_partN.zip (each under ~9 MB); part 1 also holds manifest.txt for all parts.
Run from the project root: python docs/deploy/build_demo_package_14.py
"""
import hashlib
import os
import subprocess
import zipfile

OUT = 'docs/deploy/out'
LIMIT = 9_000_000

changed = subprocess.run(['git', 'diff', '--name-only', 'HEAD'], capture_output=True, text=True, check=True).stdout.split()
untracked = subprocess.run(['git', 'ls-files', '--others', '--exclude-standard'], capture_output=True, text=True, check=True).stdout.split()
skip = ('tests/', 'docs/', 'CLAUDE.md', 'AGENTS.md')
files = sorted(f for f in set(changed + untracked) if not f.startswith(skip))

lines, parts, size = [], [[]], 0
for f in files:
    if f in untracked:
        before = 'NEW'
    else:
        old = subprocess.run(['git', 'show', 'HEAD:' + f], capture_output=True, check=True).stdout
        before = hashlib.md5(old.replace(b'\r', b'')).hexdigest()[:8]
    lines.append(f'{f} {before}')
    n = os.path.getsize(f)
    if size + n > LIMIT and parts[-1]:
        parts.append([])
        size = 0
    parts[-1].append(f)
    size += n

for name in os.listdir(OUT):
    if name.startswith('deploy14'):
        os.remove(os.path.join(OUT, name))
for i, part in enumerate(parts, 1):
    path = f'{OUT}/deploy14_part{i}.zip'
    with zipfile.ZipFile(path, 'w', zipfile.ZIP_DEFLATED) as z:
        for f in part:
            z.write(f, 'files/' + f)
        if i == 1:
            z.writestr('manifest.txt', '\n'.join(lines) + '\n')
    print(f'part{i}: {len(part)} files, {os.path.getsize(path)} bytes')
print(f'{len(files)} files in {len(parts)} parts')
