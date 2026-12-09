# Gdynia Vehicle Positions Demo

Minimalna aplikacja demonstracyjna pokazująca, jak pobrać pozycje pojazdów komunikacji miejskiej z otwartego API. Po wybraniu pojazdu panel pokazuje jego ostatnią zgłoszoną pozycję na mapie OpenStreetMap, współrzędne GPS, identyfikator trasy i czas pomiaru.

## Dlaczego jest tu `api.php`?

API odpowiada przez HTTPS, ale obecnie odpowiedzi JSON nie zawierają nagłówka CORS pozwalającego aplikacji działającej w innej domenie odczytać je bezpośrednio przez `fetch()`.

Dlatego przykład korzysta z minimalnego proxy PHP:

```text
przeglądarka -> api.php -> API
```

Proxy obsługuje jeden ustalony endpoint. Przy każdym żądaniu pobiera dane z API i przekazuje otrzymany JSON w oryginalnej postaci. Nie zapisuje danych na serwerze, a nagłówek `Cache-Control: no-store` wyłącza przechowywanie odpowiedzi w pamięci podręcznej.

Samą mapę przeglądarka wczytuje bezpośrednio z OpenStreetMap w elemencie `<iframe>`.

## Wymagania

- Serwer WWW z obsługą PHP, np. PHP 8.x, i włączonym rozszerzeniem cURL.
- Dostęp wychodzący HTTPS z serwera do `api.zdiz.gdynia.pl`.
- Dostęp z przeglądarki do OpenStreetMap, aby wyświetlić mapę.

## Pliki

- `index.html` – interfejs, style i JavaScript aplikacji.
- `api.php` – minimalne proxy do pobierania danych o pozycjach pojazdów.
- `README.md` – opis projektu i instrukcja uruchomienia.

## Uruchomienie

Skopiuj `index.html` i `api.php` do tego samego katalogu na serwerze obsługującym PHP.

```text
/app/pozycje-pojazdow/
  index.html
  api.php
```

Otwórz `index.html` przez HTTP lub HTTPS. Otwarcie pliku z dysku przez `file://` nie uruchomi skryptu PHP.

Aby przetestować demo lokalnie, uruchom w katalogu projektu poniższe polecenie i otwórz <http://localhost:8000>.

```sh
php -S localhost:8000
```

## Endpoint API używany przez przykład

- Adres źródłowy – <https://api.zdiz.gdynia.pl/pt/gdynia-vehiclePositions>
- Adres używany przez panel – `./api.php`

Jedna odpowiedź zawiera pozycje wielu pojazdów. Zmiana pojazdu na liście pokazuje jego dane z ostatniego odczytu, bez dodatkowego zapytania do API.

## Odświeżanie

Domyślnie panel pobiera dane co 30 sekund. Możesz wybrać interwał 15 sekund, 30 sekund, 1 minuty lub 5 minut albo przełączyć panel w tryb „Tylko ręcznie”. Przycisk „Odśwież teraz” działa w każdym trybie.

Po odświeżeniu panel zachowuje wybrany pojazd, dopóki jego identyfikator `vehicle.vehicle.id` występuje w zbiorze. Czas pomiaru pochodzi z pola `vehicle.timestamp` i jest wyświetlany według czasu lokalnego w Gdyni. Jeśli API nadal zwraca ten sam pomiar, czas przy współrzędnych pozostaje taki sam.

## GitHub Pages

Repozytorium może być przechowywane na GitHubie, ale tej wersji demonstracji nie można uruchomić wyłącznie przez GitHub Pages, ponieważ GitHub Pages nie wykonuje PHP.

Działające demo należy opublikować na serwerze obsługującym PHP. Przykład można wypróbować tu: 
<https://otwartedane.gdynia.pl/programy-rozwojowe-przyklady/pozycje-pojazdow-w-gdyni/>
