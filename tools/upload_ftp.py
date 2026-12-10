#!/usr/bin/env python3
"""
Uploads the site to the hosting via FTP: only the files changed since the last upload.

    bash tools/build_deploy.sh        # first prepare build/htdocs
    python3 tools/upload_ftp.py       # then upload (asks for the FTP password)
    python3 tools/upload_ftp.py --all # upload everything again

Host and user are read from deploy.ini (not in git):
    [ftp]
    host = ftpupload.net
    user = if0_...

It remembers what it uploaded in build/uploaded.json (a fingerprint of every file).
It NEVER deletes anything on the server: storage/ (players and the secret key) stays safe.
"""
import configparser, ftplib, getpass, hashlib, json, os, sys, time

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
SRC = os.path.join(ROOT, 'build', 'htdocs')
MANIFEST = os.path.join(ROOT, 'build', 'uploaded.json')

if not os.path.isdir(SRC):
    sys.exit('Prima prepara i file: bash tools/build_deploy.sh')
cfg = configparser.ConfigParser()
cfg.read(os.path.join(ROOT, 'deploy.ini'))
host = cfg.get('ftp', 'host', fallback=None) or input('FTP host: ')
user = cfg.get('ftp', 'user', fallback=None) or input('FTP utente: ')

def fingerprint(path):
    with open(path, 'rb') as f:
        return hashlib.sha1(f.read()).hexdigest()

# which files changed since the last upload
local = {}
for root, _, names in os.walk(SRC):
    for n in names:
        full = os.path.join(root, n)
        local[os.path.relpath(full, SRC).replace(os.sep, '/')] = fingerprint(full)
done = {} if '--all' in sys.argv or not os.path.exists(MANIFEST) else json.load(open(MANIFEST))
todo = sorted(p for p, h in local.items() if done.get(p) != h)
if not todo:
    sys.exit('Niente da caricare: il server è già aggiornato.')
print(f'File da caricare: {len(todo)}')
for p in todo[:15]: print('  ', p)
if len(todo) > 15: print(f'   ... e altri {len(todo) - 15}')

password = getpass.getpass(f'Password FTP di {user}: ')

def connect():
    f = ftplib.FTP(host, timeout=60)
    f.login(user, password)
    f.cwd('/htdocs')
    return f

ftp = connect()
made = set()
t0 = time.time()
for i, rel in enumerate(todo, 1):
    # create the folders that are missing (one level at a time)
    parts = rel.split('/')[:-1]
    for k in range(1, len(parts) + 1):
        d = '/'.join(parts[:k])
        if d not in made:
            try: ftp.mkd(d)
            except ftplib.error_perm: pass        # already there
            made.add(d)
    for attempt in range(4):
        try:
            with open(os.path.join(SRC, rel), 'rb') as fh:
                ftp.storbinary(f'STOR {rel}', fh)
            done[rel] = local[rel]
            break
        except Exception as e:
            print(f'   riprovo {rel}: {e}')
            time.sleep(2 * (attempt + 1))
            try: ftp.quit()
            except Exception: pass
            ftp = connect()
    else:
        print(f'   NON caricato: {rel}')
    if i % 100 == 0 or i == len(todo):
        print(f'{i}/{len(todo)} ({time.time() - t0:.0f} s)', flush=True)
        json.dump(done, open(MANIFEST, 'w'))      # saved as it goes: if it stops, it resumes from here
ftp.quit()
json.dump(done, open(MANIFEST, 'w'))
print('Fatto.')
