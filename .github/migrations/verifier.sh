#!/usr/bin/env bash
set -euo pipefail

moteur=$1
php=$2
source=$3
cible=$4
case "$moteur" in
  mysql) client=mysql; exporteur=mysqldump ;;
  mariadb) client=mariadb; exporteur=mariadb-dump ;;
  *) printf 'Moteur inconnu : %s\n' "$moteur" >&2; exit 1 ;;
esac

cd "$(dirname "$0")/../.."
travail=$(mktemp -d)
reseau="ligucode-${travail##*.}"
reseau=${reseau,,}
base_source="$reseau-source"
base_cible="$reseau-cible"
web="$reseau-web"
image_web="$reseau:php-$php"
mot_de_passe=ligucode-ci

nettoyer() {
  statut=$?
  if (( statut != 0 )); then
    for conteneur in "$web" "$base_source" "$base_cible"; do
      docker logs "$conteneur" 2>/dev/null || true
    done
  fi
  docker rm -fv "$web" "$base_source" "$base_cible" >/dev/null 2>&1 || true
  docker network rm "$reseau" >/dev/null 2>&1 || true
  docker image rm "$image_web" >/dev/null 2>&1 || true
  rm -rf "$travail"
}
trap nettoyer EXIT

demarrer_base() {
  local conteneur=$1 version=$2
  docker run --detach --name "$conteneur" --network "$reseau" \
    --env MYSQL_ROOT_PASSWORD="$mot_de_passe" --env MYSQL_DATABASE=mrbs_ci \
    --env MYSQL_USER=ligucode_ci --env MYSQL_PASSWORD="$mot_de_passe" \
    "$moteur:$version" >/dev/null
  # Les images officielles initialisent la base sur un serveur temporaire sans TCP.
  for ((tentative = 1; tentative <= 60; tentative++)); do
    if sql "$conteneur" --execute 'SELECT 1' >/dev/null 2>&1; then
      return
    fi
    sleep 2
  done
  printf 'La base %s ne répond pas.\n' "$conteneur" >&2
  return 1
}

sql() {
  local conteneur=$1
  shift
  docker exec -i "$conteneur" "$client" --host=127.0.0.1 --user=root \
    --password="$mot_de_passe" mrbs_ci "$@"
}

mkdir "$travail/app"
cp -- ./*.php "$travail/app/"
cp -r include images styles "$travail/app/"
cat > "$travail/app/include/_inc_parametres.php" <<'PHP'
<?php
$PARAM_HOTE = getenv('LIGUCODE_DB_HOST');
$PARAM_port = '3306';
$PARAM_USER = 'ligucode_ci';
$PARAM_PWD = getenv('LIGUCODE_DB_PASSWORD');
$PARAM_BDD = 'mrbs_ci';
$DELAI_DIGICODE = 3600;
$ADR_MAIL_EMETTEUR = 'migration@example.invalid';
PHP
cat > "$travail/Dockerfile" <<'DOCKERFILE'
ARG PHP_VERSION
FROM php:${PHP_VERSION}-apache
RUN docker-php-ext-install pdo_mysql
COPY app/ /var/www/html/
RUN find /var/www/html -type f -name '*.php' -print0 | xargs -0 -r -n1 php -l
DOCKERFILE
docker build --build-arg "PHP_VERSION=$php" --tag "$image_web" "$travail"

docker network create "$reseau" >/dev/null
demarrer_base "$base_source" "$source"
sql "$base_source" < .github/migrations/mrbs-ci.sql
base=$base_source
if [[ "$source" != "$cible" ]]; then
  docker exec "$base_source" "$exporteur" --user=root --password="$mot_de_passe" \
    --single-transaction --no-tablespaces mrbs_ci > "$travail/mrbs.sql"
  demarrer_base "$base_cible" "$cible"
  sql "$base_cible" < "$travail/mrbs.sql"
  base=$base_cible
fi

docker run --detach --name "$web" --network "$reseau" --publish 127.0.0.1::80 \
  --env LIGUCODE_DB_HOST="$base" --env LIGUCODE_DB_PASSWORD="$mot_de_passe" \
  "$image_web" >/dev/null
url="http://$(docker port "$web" 80/tcp)"
curl --fail --silent --show-error --retry 10 --retry-all-errors --retry-delay 1 \
  --max-time 5 "$url/index.php" \
  --output "$travail/connexion.html"
grep -Fq 'name="txtnom"' "$travail/connexion.html"

curl --fail --silent --show-error --cookie-jar "$travail/session" \
  --data 'txtnom=migration-ci&txtmdp=migration-ci' "$url/index.php?action=connexion" \
  --dump-header "$travail/connexion.headers" --output /dev/null
grep -iq $'^Location: accueil.php\r$' "$travail/connexion.headers"

curl --fail --silent --show-error "$url/reservations.php" \
  --dump-header "$travail/agenda-anonyme.headers" --output /dev/null
grep -iq $'^Location: index.php\r$' "$travail/agenda-anonyme.headers"

curl --fail --silent --show-error --cookie "$travail/session" "$url/accueil.php" \
  --output "$travail/accueil.html"
grep -Fq 'href="reservations.php"' "$travail/accueil.html"
curl --fail --silent --show-error --cookie "$travail/session" \
  "$url/reservations.php?date=2026-03-29" --output "$travail/agenda.html"
grep -Fq '<td>28/03/2026 23:30</td>' "$travail/agenda.html"
grep -Fq '<td>29/03/2026 00:15</td>' "$travail/agenda.html"
[[ $(grep -Fc '<td>Salle Horizon CI</td>' "$travail/agenda.html") == 1 ]]
[[ $(grep -Fc '<td>Salle Atlas CI</td>' "$travail/agenda.html") == 1 ]]
if grep -Fq 'fermeture CI' "$travail/agenda.html"; then
  printf 'Une salle désactivée apparaît dans l’agenda.\n' >&2
  exit 1
fi

curl --fail --silent --show-error --cookie "$travail/session" \
  "$url/reservations.php?date=2026-03-29&salle=12" --output "$travail/agenda-salle.html"
grep -Fq '<td>Salle Atlas CI</td>' "$travail/agenda-salle.html"
if grep -Fq '<td>Salle Horizon CI</td>' "$travail/agenda-salle.html"; then
  printf 'Le filtre par salle affiche une autre salle.\n' >&2
  exit 1
fi

curl --fail --silent --show-error --cookie "$travail/session" "$url/listeDigicodes.php" \
  --output "$travail/digicodes.html"
grep -Fq '<span>1</span><span>2</span><span>A</span><span>B</span><span>3</span><span>4</span>' \
  "$travail/digicodes.html"

curl --fail --silent --show-error --cookie "$travail/session" \
  --data 'idDigicode=42&digiActuel=12AB34&nvDigi1=56CD78&nvDigi2=56CD78' \
  "$url/modifierDigicode.php?action=modification" \
  --dump-header "$travail/modification.headers" --output /dev/null
grep -iq $'^Location: accueil.php\r$' "$travail/modification.headers"
[[ $(sql "$base" --batch --skip-column-names \
    --execute 'SELECT numDigicode FROM mrbs_digicode WHERE id = 42') == 56CD78 ]]
printf 'Connexion, agenda, lecture et modification des digicodes vérifiés avec PHP %s / %s %s.\n' "$php" "$moteur" "$cible"
