# putlodz.pl — widoki WordPress w repo

W repozytorium trzymamy **tylko motyw** (`wp-content/themes/putlodz`) i skrypty startowe.  
**Nie** commitujemy core WordPressa, wtyczek ani uploadów.

Po sklonowaniu odpalasz lokalny WordPress (najprościej przez Docker) i edytujesz widoki w motywie.

## Szybki start (zalecane: Docker)

Wymagania: [Docker](https://docs.docker.com/get-docker/) + Compose v2.

```bash
git clone https://github.com/bitjanisz/putlodz.git
cd putlodz
./scripts/setup-docker.sh
```

| | |
|---|---|
| Strona | http://127.0.0.1:8080 |
| Admin | http://127.0.0.1:8080/wp-admin |
| Login / hasło | `admin` / `putlodz_admin_local` |

Zatrzymanie: `docker compose down`  
Reset bazy/wolumenów: `docker compose down -v`

Port: `WP_PORT=8090 ./scripts/setup-docker.sh`

## Co jest w gicie

```
wp-content/themes/putlodz/   ← widoki (front-page, page, single, …)
scripts/                     ← setup-docker, setup-native, start
docker-compose.yml
README.md
```

Core WP ląduje w wolumenie Dockera (albo lokalnie po `setup-native`) i jest w `.gitignore`.

## Rozwój widoków

Edytuj pliki w `wp-content/themes/putlodz/`:

| Plik | Rola |
|---|---|
| `front-page.php` | Strona główna (wizytówka) |
| `page.php` | Zwykłe strony |
| `single.php` | Pojedynczy wpis |
| `header.php` / `footer.php` | Ramka layoutu |
| `assets/css/main.css` | Style |

Motyw jest montowany do kontenera na żywo — zapis pliku = odświeżenie w przeglądarce.

## Alternatywa bez Dockera (PHP + MySQL)

```bash
# MariaDB z bazą wordpress (user wp / wp_local_pass), PHP 8.3+, WP-CLI
./scripts/setup-native.sh
./scripts/start-wordpress.sh
```

## Wdrożenie na produkcję (CyberFolks)

Instrukcja krok po kroku: **[DEPLOY.md](DEPLOY.md)** — wgranie motywu na WordPress na hostingu CyberFolks (panel WP, Menadżer plików albo FTP).

## Uwagi

- Dane admina są **tylko lokalne** — nie używaj ich na produkcji.
- Wtyczek nie trzymamy w repo; instalujesz je lokalnie w adminie / WP-CLI według potrzeby.
