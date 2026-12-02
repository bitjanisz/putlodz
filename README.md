# putlodz.pl — lokalny WordPress

Podstawowa lokalna instalacja WordPressa pod [putlodz.pl](https://putlodz.pl), gotowa do dodawania stron i widoków w panelu admina.

## Wymagania

- PHP 8.3+ (rozszerzenia: `mysqli`, `gd`, `curl`, `mbstring`, `xml`, `zip`)
- MariaDB / MySQL
- [WP-CLI](https://wp-cli.org/) (opcjonalnie, do zarządzania z CLI)

## Szybki start

```bash
# upewnij się, że MariaDB działa i istnieje baza `wordpress`
# (user: wp / hasło: wp_local_pass — lokalne dane deweloperskie)

./scripts/start-wordpress.sh
```

Potem otwórz:

| | |
|---|---|
| Strona | http://127.0.0.1:8080 |
| Panel admina | http://127.0.0.1:8080/wp-admin |

### Konto admina (tylko lokalnie)

- **Login:** `admin`
- **Hasło:** `putlodz_admin_local`

Te dane są wyłącznie do środowiska lokalnego — nie używaj ich na produkcji.

## Pierwsza instalacja na nowej maszynie

Jeśli `wp-config.php` jeszcze nie istnieje:

```bash
wp core download --locale=pl_PL
wp config create --dbname=wordpress --dbuser=wp --dbpass=wp_local_pass --dbhost=127.0.0.1
wp core install \
  --url='http://127.0.0.1:8080' \
  --title='putlodz.pl' \
  --admin_user='admin' \
  --admin_password='putlodz_admin_local' \
  --admin_email='admin@putlodz.pl' \
  --skip-email
./scripts/start-wordpress.sh
```

## Co jest w repozytorium

Zgodnie z `.gitignore` **nie commitujemy** core WordPressa (`wp-admin/`, `wp-includes/`, …) ani `wp-config.php`. W repozytorium trzymamy skrypty i dokumentację; lokalnie pobierasz core przez WP-CLI.

Dalej: logujesz się do `/wp-admin` i dodajesz strony, bloki oraz widoki.
