# Stage na Coolify z treściami klienta, produkcja na Zenboxie z ręcznym zipem

Mamy dwa różne cele wdrożenia. **Produkcja** to współdzielony hosting Zenbox bez deployu z Git: motyw wgrywamy ręcznie jako zip zbudowany z tagu `vX.Y.Z` (GitHub Release). **Stage** to Coolify: obraz Dockera budowany z `Dockerfile` i `compose.yml` z repo, auto-deploy z gałęzi `develop`. Stage nie jest tylko podglądem. To na nim Zleceniodawca wprowadza docelowe treści przed premierą, a na Zenbox przenosimy je wtyczką migracyjną (UpdraftPlus lub podobną), bez własnych skryptów migracji.

Zenbox to hosting wybrany przez klienta i tam zostaje produkcja. Coolify daje stały, odtwarzalny z repo stage, który nie zużywa minut GitHub Actions (obraz buduje się na serwerze Coolify). Odrzuciliśmy wariant „produkcja w trybie wkrótce jako staging”, bo po premierze nie byłoby gdzie bezpiecznie pokazywać zmian.

## Konsekwencje

- Stage jest chroniony bramką tokenu podglądu (mu-plugin `pw-preview-mode.php` obecny tylko w obrazie Coolify), nie basic auth. Noindex i wyłączenie analityki wynikają z `WP_ENVIRONMENT_TYPE`, nigdy z opcji `blog_public`, bo opcje z bazy przechodzą migracją na produkcję.
- Seed treści przykładowych uruchamia się tylko na pustej bazie, a redeploy nie dotyka wolumenów bazy i uploads.
- Od chwili, gdy na stage'u są treści klienta, każda zmiana atrybutów bloku musi być wstecznie zgodna (migracja w kodzie i test PHPUnit na starym kształcie).
- Coolify nie robi backupów. Jedyną kopią treści przed premierą jest to, co wykona wtyczka migracyjna.
- Cały kod projektu, łącznie z modelem danych, jest w motywie (ADR 0007), więc wdrożenie to jeden zip.

## Zmiany

- Szczegóły obrazu stage'a (motyw poza wolumenem `/var/www/html`): [ADR 0011](0011-trzy-srodowiska-wordpress.md).
- Noindex i analityka (#83): `pw_is_production()` z `WP_ENVIRONMENT_TYPE`; GTM przez wtyczkę GTM4WP z identyfikatorem kontenera tylko w `wp-config.php` produkcji (`GTM4WP_HARDCODED_GTM_ID`), motyw wycina jej wyjście poza produkcją. Motyw nie wstawia `gtag.js`. Wartości w środowiskach i szczegóły: `CLAUDE.md`, sekcja Środowiska.
- `blog_public` na produkcji (#83): motyw wymusza 1, bo opcja z bazy przechodzi migracją ze stage'a i mogłaby ukryć produkcję. Checkbox „Proś wyszukiwarki o nieindeksowanie” na produkcji nie działa; czasowe ukrycie produkcji to `WP_ENVIRONMENT_TYPE` = `staging` w `wp-config.php` Zenboxa (plik, nie baza – migracja go nie nadpisze).
- Poczta na stage'u: WP Mail SMTP konfigurowany wyłącznie stałymi `WPMS_*` w `wp-config.php` (w `compose.yml` ze zmiennych `PW_SMTP_*`), nie opcjami w bazie, z tego samego powodu co GTM4WP. Szczegóły: `CLAUDE.md`, sekcja Środowiska.
