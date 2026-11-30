# Obrazy motywu

| Plik | Co to | Status |
|---|---|---|
| `logo.{png,webp}`, `logo@2x.{png,webp}` | Logo (pw/logo) | docelowe |
| `aktualnosc-domyslna-{800x450,1600x900}.{jpg,webp}` | Domyślne zdjęcie Aktualności (#87): karta i nagłówek wpisu bez zdjęcia wyróżniającego; dekoracyjne (`alt=""`) | **tymczasowe [ZL]** – placeholder na tokenach (granat + logo) do czasu dostarczenia zdjęcia przez Zleceniodawcę |

Wymiana domyślnego zdjęcia: te same nazwy plików, 16:9, JPEG i WebP w obu rozmiarach (`pw_news_default_image()` w `inc/helpers/news-card.php`; rozmiary sprawdza `tests/php/integration/NewsThumbnailTest.php`).
