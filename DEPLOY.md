# Wdrożenie putlodz.pl na WordPress (CyberFolks)

W repozytorium jest **tylko motyw** WordPress (`wp-content/themes/putlodz`).  
Na CyberFolks wgrywasz ten folder do istniejącej instalacji WP i włączasz motyw — cała landing page (hero, oferta, kontakt, mapa) jest w motywie.

Wymagania: **WordPress ≥ 6.4**, **PHP ≥ 8.1**.

---

## 1. WordPress na hostingu (jeśli jeszcze nie masz)

1. Zaloguj się do [panel.cyberfolks.pl](https://panel.cyberfolks.pl).
2. Wejdź w panel hostingu (direct_Admin / cyber_Admin).
3. Zainstaluj WordPressa: **WordPress i inne aplikacje → Zainstaluj WordPress** (albo **Aplikacje → WordPress**).
4. Wybierz domenę (np. `putlodz.pl`), ustaw **silne** hasło admina i zapisz dane logowania.
5. Włącz SSL dla domeny (Let’s Encrypt), żeby działało `https://`.

Pomoc CyberFolks: [Jak zainstalować WordPress?](https://cyberfolks.pl/pomoc/jak-zainstalowac-wordpress/)

---

## 2. Przygotuj paczkę motywu

Spakuj **sam folder motywu** (nie całe repo):

```bash
cd putlodz
cd wp-content/themes
zip -r putlodz.zip putlodz
```

W ZIP musi być m.in.:

```
putlodz/
  style.css
  functions.php
  front-page.php
  header.php
  footer.php
  assets/css/main.css
  assets/js/main.js
  assets/images/…   ← logo, hero, zdjęcia oferty (ważne!)
  template-parts/…
```

**Nie** wrzucaj do `themes/` plików `docker-compose.yml`, `scripts/` ani README.

---

## 3. Wgraj i włącz motyw

### Opcja A — panel WordPress (najprościej)

1. Wejdź na `https://TWOJA-DOMENA/wp-admin`.
2. **Wygląd → Motywy → Dodaj nowy → Prześlij motyw**.
3. Wybierz `putlodz.zip` → **Zainstaluj teraz** → **Włącz**.

### Opcja B — Menadżer plików CyberFolks

1. W panelu hostingu otwórz **Menadżer plików**.
2. Przejdź do katalogu motywów, zwykle:

   ```
   domains/TWOJA-DOMENA/public_html/wp-content/themes/
   ```

   albo (gdy WP jest w głównym katalogu):

   ```
   public_html/wp-content/themes/
   ```

3. Wgraj `putlodz.zip` i **rozpakuj**, żeby powstał katalog `…/themes/putlodz/` (z `style.css` od razu w środku).
4. Usuń ZIP po rozpakowaniu.
5. W WP: **Wygląd → Motywy** → włącz **putlodz**.

Pomoc: [Menadżer plików](https://cyberfolks.pl/pomoc/obsluga-menadzera-plikow/)

### Opcja C — FTP / SFTP

1. Dane FTP: panel klienta → usługa Hosting → host / login  
   (hasło jak do panelu hostingu albo osobne konto FTP).  
   Port FTP: **21**. SFTP (DirectAdmin): zwykle **222**.  
   Pomoc: [Połączenie FTP](https://cyberfolks.pl/pomoc/jak-polaczyc-sie-z-ftp/)
2. Połącz się (FileZilla / WinSCP) → katalog `wp-content/themes/`.
3. Wgraj **rozpakowany** folder `putlodz/`.
4. W WP włącz motyw **putlodz**.

---

## 4. Konfiguracja po włączeniu

### Statyczna strona główna

Motyw renderuje landing w `front-page.php`. Ustaw:

1. **Strony → Dodaj nową** → np. tytuł „Start” (treść może być pusta) → Opublikuj.
2. **Ustawienia → Czytanie**
3. **Strona główna wyświetla:** „statyczną stronę”
4. **Strona główna:** wybierz „Start” → Zapisz

Menu nawigacji (O nas, Oferta, Kontakt) jest **wbudowane w motyw** (kotwice `#o-nas`, `#oferta`, `#kontakt`) — nie musisz tworzyć osobnych stron ani menu WP.

### Tytuł strony

**Ustawienia → Ogólne** → tytuł np. `PUT` / `putlodz.pl`, krótki opis według uznania.

### PHP

W panelu CyberFolks ustaw dla domeny **PHP 8.1+** (lepiej 8.2/8.3). Motyw wymaga co najmniej 8.1.

### Poczta (opcjonalnie)

W motywie jest obsługa formularza kontaktowego (`wp_mail` → `biuro@putbiuro.com.pl`).  
Jeśli formularz wróci na stronę, na CyberFolks warto mieć skonfigurowaną pocztę domenową / SMTP (np. wtyczka WP Mail SMTP), inaczej maile mogą nie wychodzić.

---

## 5. Checklist

| Krok | OK? |
|------|-----|
| WordPress działa na domenie z HTTPS | |
| Folder `wp-content/themes/putlodz/` na serwerze (ze zdjęciami) | |
| Motyw **putlodz** włączony | |
| Statyczna strona główna ustawiona | |
| PHP ≥ 8.1 | |
| Strona główna wygląda poprawnie (hero, oferta, kontakt, mapa) | |

---

## 6. Aktualizacje później

Po zmianach w repo:

1. Zrób nowy `putlodz.zip` z `wp-content/themes/putlodz/`, **albo**
2. Nadpisz pliki przez FTP / Menadżer plików w `themes/putlodz/`.

Przy pełnej reinstalacji ZIP-em: wyłącz motyw → usuń stary → wgraj nowy → włącz.  
Usunięcie motywu **nie** kasuje treści stron w bazie — tylko pliki motywu.

Lokalne dane z Dockera (`admin` / `putlodz_admin_local`) **nie** używaj na produkcji.

---

## Problemy

| Objaw | Co sprawdzić |
|-------|----------------|
| Motywu nie widać na liście | Zagnieżdżony katalog: musi być `themes/putlodz/style.css`, nie `themes/putlodz/putlodz/…` |
| Biały ekran / błąd krytyczny | PHP &lt; 8.1 → podnieś wersję w panelu CyberFolks |
| Brak stylów / JS | Czy są `assets/css/main.css` i `assets/js/main.js` |
| Brak obrazków | Czy wgrano cały katalog `assets/images/` |
| Strona wygląda jak blog, nie landing | Nie ustawiono statycznej strony głównej (pkt 4) |
