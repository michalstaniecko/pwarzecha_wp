# Lekki CI w GitHub Actions na każdym PR, pełny zestaw testów tylko na `develop`, etykietę lub tag

Zastępuje sekcję „Testy uruchamiamy lokalnie, nie w GitHub Actions” z ADR 0005 i punkt „GitHub Actions tylko na tag `v*` / `workflow_dispatch`” z rozwiązania #12. Reszta ADR 0005 (TDD, warstwy testów, `npm run check` jako jedna komenda, lefthook) obowiązuje.

ADR 0005 zakładał, że workflowy nie startują na push ani na PR, bo darmowa pula minut (repo prywatne, plan Free: ok. 2000 min Linux/mies.) skończyłaby się przy wielu commitach. Teraz motyw buduje agent w wielu równoległych gałęziach i PR-ach, a Michał chce widzieć w PR obiektywny wynik testów, zanim scali zmianę. Sam lokalny `npm run check` nie wystarcza jako bramka: agent może go pominąć, a wynik nie zostaje w PR.

Wybieramy podział według kosztu testu:

- **`ci.yml` na `pull_request` (do `develop` i `main`)**: tylko szybkie warstwy. Analiza statyczna (PHPCS, PHPStan, ESLint, Stylelint, walidacja `theme.json`), Vitest, `node --test tools/`, PHPUnit unit (Brain Monkey) i integracja (WP test suite) na WordPress Playground CLI, bez Dockera. Joby wybiera `dorny/paths-filter` (zmiana tylko w `docs/` nie uruchamia nic poza strażnikiem). Szkice PR są pomijane, `concurrency` anuluje poprzedni przebieg tego samego PR. Cel: ≤ 5 min rozliczanych na przebieg.
- **`full.yml` na push do `develop`, na etykietę `ci:full` w PR i ręcznie**: e2e Playwright, w tym jeden spec po stronie styleguide (wizualna regresja i axe dla wszystkich bloków naraz), edytor (wstawianie, duplikowanie i przesuwanie Sekcji, Szablon oferty) i Lighthouse CI (tylko ręcznie i na PR z etykietą `ci:full`; nie na push do `develop` ani z `release.yml`). E2E biega w kontenerze `mcr.microsoft.com/playwright:v1.65.1-noble`, więc baseline'y zrzutów są stabilne i nie trzeba cache'ować przeglądarek.
- **`release.yml` na tag `v*`**: wszystko z powyższych przez `workflow_call`, dodatkowo PHPUnit na MariaDB w wp-env (zgodność z bazą produkcyjną, ADR 0011), Theme Check i budowa ZIP z walidacją i GitHub Release.
- **Stage** dalej buduje Coolify z `develop` (ADR 0006), 0 minut Actions.

Odrzuciliśmy: pełny zestaw na każdym PR (e2e i Lighthouse to 10+ min, pula skończyłaby się w 2–3 tygodnie intensywnej pracy), brak CI na PR (status quo ADR 0005, bez widocznej bramki) i self-hosted runner (kolejna maszyna do utrzymania).

## Budżet minut (szacunek miesięczny przy intensywnej budowie)

| Workflow | Przebiegi/mies. | Min/przebieg | Razem |
|---|---|---|---|
| `ci.yml` (PR) | 80 | 4 | 320 |
| `full.yml` (push `develop`) | 35 | 19 | 665 |
| `full.yml` (etykieta `ci:full`) | 10 | 20 | 200 |
| `release.yml` | 4 | 24 | 96 |
| **Razem** | | | **~1280 z ~2000** |

Zapas pokrywa ponowne uruchomienia. Pierwotny szacunek (`full.yml` 10 min, razem ~840) nie przetrwał pomiaru: przy ~85 testach e2e job `e2e` trwa 8–14 min na 2 workerach Playwrighta (#118), `lighthouse` 5–7 min, `fast` ok. 7 min rozliczanych (4 joby, każdy zaokrąglany w górę do pełnej minuty); wartości w tabeli to typowy przebieg z #118/#119 (5 runów: 22–29 min, po #119 25 min i ok. 15 min zegarowo zamiast ok. 25), `release.yml` to szacunek (`full.yml` + MariaDB, Theme Check, ZIP). Od #119 `lighthouse` biegnie obok `e2e` (oba `needs: fast`), co skraca czas zegarowy, nie rozliczany. Od #120 `lighthouse` biegnie tylko przy przebiegu ręcznym i na PR z `ci:full` (push do `develop` i `release.yml` bez niego, ok. 5–7 min rozliczanych mniej; PR z `ci:full` o tyle więcej), stąd 19 min dla push, 20 dla `ci:full` i 24 dla `release.yml`; przebieg ręczny zostaje przy 22–29 min. Gdy job `e2e` regularnie przekracza ~12 min, dzielimy go na shardy (`tests/README.md`, decyzja w #120). Limit wydatków na Actions ustawiamy na 0 USD, więc przekroczenie zatrzymuje workflowy zamiast generować koszt; wtedy wracamy do samego `npm run check` lokalnie.

## Konsekwencje

- Wszystkie workflowy: `runs-on: ubuntu-26.04` (pin), Node z `.nvmrc` (26) przez `actions/setup-node@v7` z `cache: npm`, PHP 8.4 przez `shivammathur/setup-php@v2`, Composer przez `ramsey/composer-install@4`, `permissions: contents: read` (zapis tylko w jobie release), `timeout-minutes` na każdym jobie, artefakty (raport, trace, diff zrzutów) tylko przy porażce, `retention-days: 7`.
- `npm run check` nadal jest lokalną bramką przed pushem i odpowiada zakresowi `ci.yml`. `npm run check:full` odpowiada `full.yml`.
- Testy wizualne nie działają na macOS bez Dockera. Baseline'y aktualizuje się w tym samym kontenerze (`npm run test:visual:update`) albo przez `workflow_dispatch` z wejściem `update_snapshots`, które zwraca nowe zrzuty jako artefakt.
- Dodajemy etykietę `ci:full` w repo.
- Jedyne miejsce testów wizualnych i a11y wszystkich bloków to strona styleguide. Testy stron (Lighthouse, smoke szablonów) są celowo nieliczne.
