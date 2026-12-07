"""Build deploy13.zip: go-live fixes (old .html redirects, SEO head tags, page <h1>s, image alt text).

Packs every changed app file (not tests/docs) under files/ plus manifest.txt with
"<path> <md5 of the committed version, CR-stripped | NEW>" so the server can refuse to
overwrite a file that differs from what is in git.
Run from the project root: python docs/deploy/build_demo_package_13.py
"""
import hashlib
import subprocess
import zipfile

changed = subprocess.run(['git', 'diff', '--name-only', 'HEAD'], capture_output=True, text=True, check=True).stdout.split()
untracked = subprocess.run(['git', 'ls-files', '--others', '--exclude-standard'], capture_output=True, text=True, check=True).stdout.split()
skip = ('tests/', 'docs/', 'CLAUDE.md', 'AGENTS.md')
files = sorted(f for f in set(changed + untracked) if not f.startswith(skip))

lines = []
with zipfile.ZipFile('docs/deploy/out/deploy13.zip', 'w', zipfile.ZIP_DEFLATED) as z:
    for f in files:
        if f in untracked:
            before = 'NEW'
        else:
            old = subprocess.run(['git', 'show', 'HEAD:' + f], capture_output=True, check=True).stdout
            before = hashlib.md5(old.replace(b'\r', b'')).hexdigest()[:8]
        lines.append(f'{f} {before}')
        z.write(f, 'files/' + f)
    z.writestr('manifest.txt', '\n'.join(lines) + '\n')
print(f'{len(files)} files')
print('\n'.join(lines))
