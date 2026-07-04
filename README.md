# Platforma Kursów Wideo (Yii2 Advanced)

Kompleksowy system e-learningowy służący do zarządzania i sprzedaży kursów online oraz lekcji wideo. Aplikacja została zbudowana w oparciu o framework **Yii2 (Advanced Application Template)**, dzieląc logicznie projekt na panel administracyjny (backend) oraz portal dla kursantów (frontend).

System posiada zoptymalizowany, autorski mechanizm uploadu klastrowego (chunking), który pozwala na bezproblemowe przesyłanie potężnych plików wideo (300MB+) na dowolny serwer, obchodząc domyślne limity pakietów POST i Upload (np. 40MB w środowiskach XAMPP/FastCGI).

---

## 🛠️ Architektura Systemu i Technologie

* **Framework:** Yii2 Advanced Application Template (PHP 8.x)
* **Baza Danych:** MySQL / MariaDB
* **Frontend:** Bootstrap 5, jQuery, Native JavaScript (Async/XHR)
* **Struktura:**
    * `backend/` - Panel zarządzania dla administratorów i autorów (dodawanie kursów, lekcji, konfiguracja).
    * `frontend/` - Portal użytkownika (przeglądanie oferty, odtwarzanie zakupionych kursów).
    * `common/` - Wspólne modele (np. `Course`, `Lesson`), komponenty i konfiguracja współdzielona między panelami.

---

## 🚀 Główne Funkcjonalności

1.  **Zarządzanie Kursami (`Course`):** Tworzenie katalogów tematycznych, definiowanie tytułów, opisów oraz przypisywanie lekcji.
2.  **Zarządzanie Lekcjami (`Lesson`):** Dynamiczna struktura lekcji wewnątrz kursów, obsługa kolejności sortowania (`sort_order`), oznaczanie lekcji darmowych (jako podgląd) oraz integracja z plikami wideo.
3.  **Klastrowy Upload Wideo (Chunked Upload):**
    * **Klient (JS):** Zamiast tradycyjnego formularza wysyłającego gigantyczny plik, JavaScript za pomocą `file.slice()` kroi wideo na bezpieczne paczki po **10 MB**.
    * **Asynchroniczny Strumień:** Każda kolejna paczka jest wysyłana dopiero po sukcesie poprzedniej, co gwarantuje stabilność na słabszych łączach i eliminuje błędy pamięci serwera.
    * **Integracja z Yii2:** Pełna ochrona za pomocą tokenów CSRF (`_csrf-backend`) oraz automatyczne przekazywanie pól tekstowych przy inicjalizacji wysyłki.
    * **Serwer (PHP):** Kontroler asynchronicznie gromadzi fragmenty w folderze tymczasowym, a przy ostatnim kawałku scala je strumieniowo (`fopen`) w jeden plik i zapisuje rekord w bazie danych.
4.  **UX / Pasek Postępu:** Integracja dynamicznego paska postępu (Bootstrap Progress Bar) pokazującego w czasie rzeczywistym procent wysyłania oraz realną ilość przesłanych megabajtów (np. *Wysłano 140.5 MB z 320.0 MB...*).

---

## 📦 Wdrożenie i Instalacja Krok po Kroku

### 1. Klonowanie i Inicjalizacja Środowiska
Sklonuj repozytorium na lokalny dysk (np. do folderu `C:/xampp/htdocs/platforma-kursow`), otwórz terminal w głównym katalogu projektu i zainicjuj szablony aplikacji:
```bash
composer install
php init
(Wybierz opcję 0 dla środowiska Development i potwierdź yes).

2. Konfiguracja Bazy Danych
Utwórz nową, pustą bazę danych w programie phpMyAdmin (np. o nazwie platforma_kursow).
Otwórz plik common/config/main-local.php i uzupełnij dane dostępowe do bazy:

PHP
'db' => [
    'class' => 'yii\db\Connection',
    'dsn' => 'mysql:host=localhost;dbname=platforma_kursow',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8',
],
3. Migracje i Struktura Tabel
Uruchom migracje w terminalu, aby automatycznie utworzyć wymagane tabele systemowe (w tym tabele użytkowników):

Bash
php yii migrate
Upewnij się, że Twoja struktura tabeli lesson w bazie posiada odpowiednią kolumnę tekstową przeznaczoną na nazwę pliku wideo (zmapowaną w kontrolerze).

4. Wymagane Katalogi na Pliki Wideo
Aby system klastrowego zapisu funkcjonował prawidłowo, w publicznym katalogu frontendu należy upewnić się, że istnieją następujące foldery z uprawnieniami do zapisu dla serwera WWW:

frontend/web/videos/ - Miejsce docelowe na kompletne filmy wideo.

frontend/web/videos/temp/ - Katalog roboczy na tymczasowe części plików.

💻 Uruchamianie Projektu Lokalnie
Aplikacja oparta na szablonie Advanced wymaga skonfigurowania VirtualHostów w serwerze Apache lub uruchomienia wbudowanego serwera PHP.

Aby uruchomić projekt za pomocą wbudowanego serwera PHP, otwórz dwa osobne okna terminala:

Terminal 1 (Dla Kursantów):

Bash
php -S localhost:8080 -t frontend/web
Terminal 2 (Dla Panelu Admina):

Bash
php -S localhost:8081 -t backend/web
Od teraz aplikacja kliencka jest dostępna pod adresem http://localhost:8080, a panel administracyjny umożliwiający masowy upload wideo pod adresem http://localhost:8081.