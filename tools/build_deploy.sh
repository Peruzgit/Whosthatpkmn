#!/usr/bin/env bash
# Prepares the folder to upload to the hosting: build/htdocs/
#
#   bash tools/build_deploy.sh
#
# Then upload the CONTENTS of build/htdocs/ into the hosting's htdocs/ folder (e.g. with FileZilla).
# Left out on purpose: the local players' sessions, the local secret key (the server creates its own),
# the tools, the README and the ddev configuration.
set -euo pipefail
cd "$(dirname "$0")/.."

rm -rf build/htdocs
mkdir -p build/htdocs/storage/sessions

cp .htaccess build/htdocs/
cp -r public src data build/htdocs/
cp storage/.htaccess build/htdocs/storage/
cp storage/.htaccess build/htdocs/storage/sessions/   # same "Require all denied"
# password of the statistics page, if set (tools/admin_password.php)
[ -f storage/admin.hash ] && cp storage/admin.hash build/htdocs/storage/

echo "Ready: build/htdocs ($(find build/htdocs -type f | wc -l) files, $(du -sh build/htdocs | cut -f1))"
