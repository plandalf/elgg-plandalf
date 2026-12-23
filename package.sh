#!/bin/sh
set -eu
mkdir -p dist .sandbox
stage=$(mktemp -d "$PWD/.sandbox/package.XXXXXX")
trap 'rm -r "$stage"' EXIT
mkdir "$stage/plandalf"
cp -R classes languages views elgg-plugin.php composer.json README.md CHANGELOG.md LICENSE.txt logo.png "$stage/plandalf/"
out="$PWD/dist/elgg-plandalf-1.0.0.zip"
cd "$stage"
zip -Xrq -FS "$out" plandalf -x '*.DS_Store'
