# Wpisy pod `/aktualnosci/%postname%/`, pod tym samym slugiem co strona wpisów

Mapa serwisu (#30) umieszcza Aktualności pod `/aktualnosci/`: tam jest strona wpisów (`page_for_posts`), a pojedyncze wpisy mają adres `/aktualnosci/<slug>/`. Struktura permalinków to więc `/aktualnosci/%postname%/` – prefiks wpisów jest tym samym slugiem, co strona wpisów.

Wygląda to na kolizję (strona `aktualnosci` i reguły wpisów z frontem `aktualnosci/`), ale WordPress ją rozwiązuje: statyczny front w strukturze włącza `use_verbose_page_rules`, więc reguły Stron idą przed regułami wpisów. Sprawdzone na WP 7.1.5: `/aktualnosci/` to lista wpisów, `/aktualnosci/page/2/` to druga strona listy (reguła `(.?.+?)/page/?([0-9]{1,})/?$` → `pagename=aktualnosci&paged=2`, którą WP_Query rozpoznaje jako `page_for_posts`), `/aktualnosci/<slug>/` to wpis, `/aktualnosci/category/<slug>/` to archiwum kategorii. Wcześniejsza teza, że paginacja trafi na stronę główną, była błędna.

Pułapka: zmiana struktury i `flush_rewrite_rules()` w tym samym żądaniu zostawia reguły taksonomii zbudowane ze starym frontem, więc archiwa kategorii dają 404. Strukturę ustawia się, a reguły przebudowuje w osobnym żądaniu/procesie (np. `wp rewrite structure '/aktualnosci/%postname%/' --hard`). Robią to seed, instalacja stage'a i blueprint e2e.

`category_base` zostaje domyślne; kategorie mają adresy `/aktualnosci/category/<slug>/` (UI kategorii jest ukryte).

Odrzuciliśmy `/%postname%/`: prostsze reguły, ale wpisy mieszają się z adresami Stron i nie odzwierciedlają mapy serwisu.

## Konsekwencje

- Zmiana struktury po premierze wymaga przekierowań 301 dla zaindeksowanych wpisów – decyzję zamykamy przed startem produkcji.
- Strona o slugu kolidującym ze slugiem wpisu pod `/aktualnosci/` jest niemożliwa (strony wygrywają), ale Strony nie są zagnieżdżane pod Aktualnościami.
- Produkcja dostaje strukturę migracją bazy ze stage'a.
