#!/bin/sh
set -e

echo "[*] Waiting for MySQL..."

until python3 /python_helpers/initdb.py 2>/dev/null; do
  echo "[*] MySQL not ready, retrying..."
  sleep 2
done

exec apache2-foreground
