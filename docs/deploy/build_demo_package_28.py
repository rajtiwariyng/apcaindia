"""Build deploy28_partN.zip: desktop header logo fix (style.css) and the SEO H1 headings (4 centre views + SQL file).
The SQL file is run on the server after a backup of the courses and tbl_content tables.
Already on the demo since deploy27, so left out: config/centres.php and the intake dates SQL.
Manifest and parts work as in the earlier build scripts. Run from the project root.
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
on_demo = ('config/centres.php', 'database/schema/2026-12-09_intake_dates.sql')
files = sorted(f for f in set(changed + untracked) if not f.startswith(skip) and f not in on_demo)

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
    if name.startswith('deploy28'):
        os.remove(os.path.join(OUT, name))
for i, part in enumerate(parts, 1):
    path = f'{OUT}/deploy28_part{i}.zip'
    with zipfile.ZipFile(path, 'w', zipfile.ZIP_DEFLATED) as z:
        for f in part:
            z.write(f, 'files/' + f)
        if i == 1:
            z.writestr('manifest.txt', '\n'.join(lines) + '\n')
    print(f'part{i}: {len(part)} files, {os.path.getsize(path)} bytes')
print(f'{len(files)} files in {len(parts)} parts')
