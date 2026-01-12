# System Rezerwacji Miejsc w Kinie - Backend

Aplikacja backendowa do zarządzania rezerwacjami miejsc w salach kinowych, oparta na frameworku Symfony 6.4.

## Wymagania

- PHP >= 8.0
- Composer
- MySQL 8.0+ lub MariaDB 10.11+
- OpenSSL (dla kluczy JWT)

## Instalacja

1. Sklonuj repozytorium:
```bash
git clone <repository-url>
cd kino-backend
```

2. Zainstaluj zależności:
```bash
composer install
```

3. Skonfiguruj połączenie z bazą danych w pliku `.env`:
```env
DATABASE_URL="mysql://username:password@127.0.0.1:3306/kino_db?serverVersion=8.0.32&charset=utf8mb4"
```

4. Utwórz bazę danych i wykonaj migracje:
```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

5. Wygeneruj klucze JWT (jeśli nie istnieją):
```bash
php bin/console lexik:jwt:generate-keypair
```

## Struktura API

### Publiczne endpointy (bez autoryzacji)

#### Pobieranie wszystkich sal kinowych
```
GET /api/cinema-halls
```
Zwraca listę wszystkich sal kinowych z informacją o miejscach i ich statusie rezerwacji.

**Przykładowa odpowiedź:**
```json
[
  {
    "id": 1,
    "name": "Sala Kinowa 1",
    "rows": 10,
    "seatsPerRow": 10,
    "totalSeats": 100,
    "seats": [
      {
        "id": 1,
        "row": 1,
        "number": 1,
        "reserved": false
      }
    ]
  }
]
```

#### Pobieranie szczegółów sali
```
GET /api/cinema-halls/{id}
```

#### Tworzenie rezerwacji
```
POST /api/reservations
```

**Przykładowe żądanie:**
```json
{
  "seatIds": [1, 2, 3],
  "customerName": "Jan Kowalski",
  "customerEmail": "jan.kowalski@example.com"
}
```

**Przykładowa odpowiedź:**
```json
[
  {
    "id": 1,
    "seat": {
      "id": 1,
      "row": 1,
      "number": 1
    },
    "customerName": "Jan Kowalski",
    "customerEmail": "jan.kowalski@example.com",
    "createdAt": "2026-01-07 12:00:00"
  }
]
```

### Endpointy administracyjne (wymagają autoryzacji JWT)

Wszystkie endpointy administracyjne wymagają nagłówka:
```
Authorization: Bearer {JWT_TOKEN}
```

#### Logowanie
```
POST /api/login
```

**Żądanie:**
```json
{
  "username": "admin@example.com",
  "password": "password"
}
```

**Odpowiedź:**
```json
{
  "token": "eyJ0eXAiOiJKV1QiLCJhbGc..."
}
```

#### Zarządzanie salami kinowymi

**Lista sal (admin)**
```
GET /api/admin/cinema-halls
```

**Tworzenie sali**
```
POST /api/admin/cinema-halls
```

**Żądanie:**
```json
{
  "name": "Sala VIP",
  "rows": 8,
  "seatsPerRow": 10
}
```

**Aktualizacja sali**
```
PUT /api/admin/cinema-halls/{id}
PATCH /api/admin/cinema-halls/{id}
```

**Usuwanie sali**
```
DELETE /api/admin/cinema-halls/{id}
```

## Tworzenie użytkownika administracyjnego

Możesz utworzyć użytkownika przez konsolę Symfony lub bezpośrednio w bazie danych.

Przykład SQL:
```sql
INSERT INTO user (email, roles, password)
VALUES (
  'admin@example.com',
  '["ROLE_ADMIN"]',
  '$2y$13$hashed_password_here'
);
```

Lub użyj komendy do hashowania hasła:
```bash
php bin/console security:hash-password
```

## Uruchamianie testów

### Testy jednostkowe i integracyjne
```bash
php bin/phpunit
```

### Tylko testy jednostkowe
```bash
php bin/phpunit tests/Service/
```

### Tylko testy integracyjne
```bash
php bin/phpunit tests/Controller/
```

## Funkcjonalności

### Encje

1. **User** - Użytkownik systemu (pracownik kina) z rolami i autoryzacją
2. **CinemaHall** - Sala kinowa z konfiguracją rzędów i miejsc
3. **Seat** - Pojedyncze miejsce w sali
4. **Reservation** - Rezerwacja miejsca przez klienta

### Logika biznesowa

- **ReservationService** - Serwis zawierający logikę tworzenia rezerwacji i kalkulacji cen
  - `createReservations()` - Tworzy rezerwacje dla wielu miejsc w transakcji
  - `calculateTotalPrice()` - Oblicza cenę z uwzględnieniem zniżek (testowana jednostkowo)

### Zabezpieczenia

- Autoryzacja JWT dla endpointów administracyjnych
- Hashowanie haseł użytkowników (bcrypt/argon2)
- Transakcje bazodanowe dla operacji rezerwacji
- Walidacja danych wejściowych

## Architektura

Projekt wykorzystuje następujące wzorce i praktyki:

- **Repository Pattern** - Repozytoria dla encji
- **Service Layer** - Logika biznesowa w serwisach
- **REST API** - Komunikacja JSON
- **Doctrine ORM** - Mapowanie obiektowo-relacyjne
- **PHPUnit** - Testy jednostkowe i integracyjne
- **JWT Authentication** - Bezpieczna autoryzacja

## Struktura katalogów

```
kino-backend/
├── config/              # Konfiguracja aplikacji
│   ├── packages/        # Konfiguracja pakietów
│   └── jwt/            # Klucze JWT
├── migrations/         # Migracje bazy danych
├── public/            # Punkt wejścia aplikacji
├── src/
│   ├── Controller/    # Kontrolery API
│   │   └── Admin/    # Kontrolery administracyjne
│   ├── Entity/       # Encje Doctrine
│   ├── Repository/   # Repozytoria
│   └── Service/      # Serwisy biznesowe
├── tests/
│   ├── Controller/   # Testy integracyjne
│   └── Service/      # Testy jednostkowe
└── vendor/           # Zależności Composer
```

## Technologie

- **Symfony 6.4** - Framework PHP
- **Doctrine ORM** - Mapowanie obiektowo-relacyjne
- **LexikJWTAuthenticationBundle** - Autoryzacja JWT
- **PHPUnit** - Framework testowy
- **Symfony Validator** - Walidacja danych
- **Symfony Serializer** - Serializacja JSON

## Licencja

MIT
