#!/usr/bin/env bash
# Démarre le serveur Laravel du site Qui Soli Deo.
# Usage :
#   ./scripts/serve.sh                  -> http://127.0.0.1:8000
#   HOST=0.0.0.0 ./scripts/serve.sh     -> accessible depuis le réseau local (téléphone)
#   PORT=8001 ./scripts/serve.sh        -> autre port
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
APP="$ROOT/quisolideo-laravel"
PHP_BASE="${QUISOLIDEO_PHP_BASE:-$HOME/.local/share/quisolideo}"

HOST="${HOST:-127.0.0.1}"
PORT="${PORT:-8000}"

if [ ! -d "$APP" ]; then
  echo "Erreur : dossier Laravel introuvable ($APP)." >&2
  exit 1
fi

if [ ! -d "$PHP_BASE/php-conf.d" ]; then
  echo "Erreur : extensions PHP locales absentes ($PHP_BASE)." >&2
  echo "Voir la section « Démarrage » du README." >&2
  exit 1
fi

if command -v ss >/dev/null 2>&1 && ss -ltn 2>/dev/null | awk '{print $4}' | grep -qE "[:.]$PORT$"; then
  echo "Le port $PORT est déjà utilisé." >&2
  echo "  -> utilise un autre port : PORT=8001 ./scripts/serve.sh" >&2
  echo "  -> ou arrête l'ancien serveur : pkill -f 'artisan serve'" >&2
  exit 1
fi

cd "$APP"

# Extensions PHP (dom, mbstring, sqlite3, gd, curl...) installées localement,
# sans droits root : on les charge via un dossier de configuration dédié.
export PHPRC=/etc/php/8.5/cli/php.ini
export PHP_INI_SCAN_DIR=/etc/php/8.5/cli/conf.d:"$PHP_BASE/php-conf.d"

echo "Site Qui Soli Deo  ->  http://$HOST:$PORT"
echo "Arrêt : Ctrl+C"
exec php artisan serve --host="$HOST" --port="$PORT"
