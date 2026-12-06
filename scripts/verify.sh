#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"

echo "== PHP lint =="
docker run --rm \
    -v "$ROOT_DIR/safe:/app" \
    -w /app \
    php:8.3-cli \
    sh -c 'for f in $(find . -name "*.php"); do php -l "$f" >/dev/null || exit 1; done'
echo "PHP OK"

echo "== Python compile =="
python3 -m py_compile \
    "$ROOT_DIR/apiSafe/main.py" \
    "$ROOT_DIR/apiSafe/repository.py" \
    "$ROOT_DIR/apiSafe/schemas.py" \
    "$ROOT_DIR/apiSafe/dbconexion.py"
echo "Python OK"

echo "== API tests =="
if ! docker image inspect api-python:v1 >/dev/null 2>&1; then
    docker build -t api-python:v1 "$ROOT_DIR/apiSafe"
fi

docker run --rm \
    --user root \
    -v "$ROOT_DIR/apiSafe:/app" \
    -w /app \
    api-python:v1 \
    sh -c 'pip install --no-cache-dir -q pytest httpx && python -m pytest -q'
echo "Tests OK"
