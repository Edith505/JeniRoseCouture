#!/usr/bin/env bash
# Seule la clé publique du destinataire est requise sur le serveur.
set -euo pipefail
umask 077
if [[ $# != 4 ]]; then
    echo "Usage : $0 fichier-client.cnf base dossier-externe empreinte-GPG" >&2
    exit 2
fi
config=$(realpath -e -- "$1")
database=$2
destination=$(realpath -e -- "$3")
recipient=$4
project=$(realpath -- "$(dirname -- "$0")/..")
[[ -f "$config" && -d "$destination" && "$database" =~ ^[A-Za-z0-9_]+$ ]] || exit 2
[[ "$recipient" =~ ^([A-Fa-f0-9]{40}|[A-Fa-f0-9]{64})$ ]] || exit 2
if [[ "$destination" == "$project" || "$destination" == "$project/"* || "$config" == "$project/"* ]]; then
    echo "Utiliser un dossier de sauvegarde et un fichier client hors du projet." >&2
    exit 2
fi
if (( (8#$(stat -c %a -- "$config") & 077) != 0 )); then
    echo "Réserver le fichier client à son propriétaire." >&2
    exit 2
fi
partial=$(mktemp -- "$destination/.jeni-XXXXXXXXXXXX")
trap 'rm -f -- "$partial"' EXIT
mysqldump --defaults-file="$config" --single-transaction --quick --hex-blob \
    --no-tablespaces --set-gtid-purged=OFF --default-character-set=utf8mb4 "$database" |
    gzip -c | gpg --batch --no-auto-key-locate --encrypt --recipient "$recipient" >"$partial"
archive="$destination/jeni-$(date -u +%Y%m%dT%H%M%SZ)-${partial##*.jeni-}.sql.gz.gpg"
ln -- "$partial" "$archive"
printf '%s\n' "$archive"
