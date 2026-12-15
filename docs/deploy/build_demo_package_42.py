"""Build deploy42_part1.zip: footer links + copyright year, gallery Videos tab, old .html URLs kept, blog trailing slash. Run from the project root.
"""
import hashlib
import os
import subprocess
import zipfile

OUT = 'docs/deploy/out'
LIMIT = 9_000_000

changed = subprocess.run(['git', 'diff', '--name-only', 'HEAD'], capture_output=True, text=True, check=True).stdout.split()
untracked = subprocess.run(['git', 'ls-files', '--others', '--exclude-standard'], capture_output=True, text=True, check=True).stdout.split()
skip = ('tests/', 'docs/', 'CLAUDE.md', 'AGENTS.md', '.env.example')
on_demo = ('config/centres.php', 'database/schema/2026-12-09_intake_dates.sql')
files = sorted(f for f in set(changed + untracked) if not f.startswith(skip) and f not in on_demo)

deleted = [f for f in files if not os.path.exists(f)]
files = [f for f in files if f not in deleted]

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
    if name.startswith('deploy42'):
        os.remove(os.path.join(OUT, name))
for i, part in enumerate(parts, 1):
    path = f'{OUT}/deploy42_part{i}.zip'
    with zipfile.ZipFile(path, 'w', zipfile.ZIP_DEFLATED) as z:
        for f in part:
            z.write(f, 'files/' + f)
        if i == 1:
            z.writestr('manifest.txt', '\n'.join(lines) + '\n')
            rows = []
            for f in deleted:
                old = subprocess.run(['git', 'show', 'HEAD:' + f], capture_output=True, check=True).stdout
                rows.append(f'{f} {hashlib.md5(old.replace(b"\r", b"")).hexdigest()[:8]}')
            z.writestr('delete.txt', '\n'.join(rows) + '\n')
    print(f'part{i}: {len(part)} files, {os.path.getsize(path)} bytes')
print(f'{len(files)} files in {len(parts)} parts')
