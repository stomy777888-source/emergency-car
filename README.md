# Ambulance Fleet Management System

[![Tests](https://github.com/stomy777888-source/emergency-car/actions/workflows/tests.yml/badge.svg)](https://github.com/stomy777888-source/emergency-car/actions/workflows/tests.yml)
![PHP 8.2+](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white)
![CodeIgniter 4.7](https://img.shields.io/badge/CodeIgniter-4.7-EF4223?logo=codeigniter&logoColor=white)
![MySQL 8](https://img.shields.io/badge/MySQL-8-4479A1?logo=mysql&logoColor=white)
![License: MIT](https://img.shields.io/badge/License-MIT-green)

A web app that shows which ambulances are ready, which are out of service and for how long, and what happened to each one. Built with PHP, CodeIgniter 4 and MySQL. The interface is in Arabic (right to left).

> Started as a team project by **Sattam Alharbi** and **[Hind Alzahrani](https://github.com/Hind-Alzahrani)** during co-op training.

![Finding a vehicle, returning it to service, and the board updating](docs/demo.gif)

## Features

- **Readiness board:** how many vehicles are in service, with one coloured block per vehicle
- **Vehicle records:** register, edit and delete a vehicle
- **Automatic history:** every status change is saved with its date, with or without a note
- **Time out of service:** the board shows how long each vehicle has been out
- **Live search and filters:** the table updates while you type a plate number or a name
- **Arabic input:** plates typed with Arabic digits (١٠٢٤) or extra spaces are recognised as the same plate
- **Phone layout:** every page works on small screens

| Vehicle page with its history | Validation messages |
|---|---|
| ![Vehicle page](docs/screenshots/02-vehicle-history.png) | ![Validation messages](docs/screenshots/03-form-errors.png) |

| Readiness board | On a phone |
|---|---|
| ![Readiness board](docs/screenshots/01-board.png) | ![Phone layout](docs/screenshots/04-phone.png) |

## Getting started

You need PHP 8.2 or newer with the `intl`, `mbstring` and `mysqli` extensions, Composer, and MySQL or MariaDB (XAMPP is fine).

```bash
git clone https://github.com/stomy777888-source/emergency-car.git
cd emergency-car
composer install
cp .env.example .env          # on Windows: copy .env.example .env
```

Set the database user and password in `.env`, then create the database, the tables and a demo fleet:

```bash
php spark db:create emergency_car
php spark migrate
php spark db:seed DatabaseSeeder
php spark serve
```

Open <http://localhost:8080>.

The demo vehicles and plate numbers are made up. To start with an empty fleet, seed `StatusSeeder` instead of `DatabaseSeeder`.

## Tests

The tests send real requests to the app and check the result in a separate MySQL database. They cover registering, editing and deleting vehicles, status history, search, validation, CSRF protection and output escaping. GitHub Actions runs them on PHP 8.3 and 8.4 after every push.

```bash
php spark db:create emergency_car_test    # once
vendor/bin/phpunit
```

## Database

```mermaid
erDiagram
    car_status ||--o{ car_details : "current status"
    car_details ||--o{ car_notes : "history"
    car_status |o--o{ car_notes : "new status"

    car_details {
        int id PK
        varchar plate_no UK
        varchar car_type
        varchar model_year
        int status_id FK
        timestamp created_at
    }
    car_status {
        int id PK
        varchar CarStatusAr
        varchar CarStatusEn
    }
    car_notes {
        int id PK
        int car_detail_id FK
        int status_id FK "null when only a note was added"
        text note_text
        timestamp created_at
    }
```

Deleting a vehicle deletes its history (`ON DELETE CASCADE`). A status change and its history entry are saved in one transaction.

## Routes

| Method | URL | Description |
|---|---|---|
| GET | `/vehicles` | Readiness board, search (`?q=`) and filter (`?status=`) |
| GET | `/vehicles/new` | Form for a new vehicle |
| POST | `/vehicles` | Save a new vehicle |
| GET | `/vehicles/{id}` | Vehicle page and history |
| GET | `/vehicles/{id}/edit` | Edit form |
| POST | `/vehicles/{id}` | Save the edits |
| POST | `/vehicles/{id}/status` | Change the status, add a note, or both |
| POST | `/vehicles/{id}/delete` | Delete the vehicle and its history |

## Project structure

```
app/
├── Config/Routes.php           # URLs
├── Controllers/Vehicles.php    # one method per page or action
├── Models/                     # VehicleModel, StatusModel, VehicleLogModel
├── Views/                      # layout.php and vehicles/ (index, form, show)
├── Helpers/ui_helper.php       # Arabic dates, plurals and text cleaning
└── Database/                   # migrations and seeders
public/js/search.js             # live search
tests/                          # feature and unit tests
```

## My contribution

- **In the team project:** I listed the vehicles from the database, added the status and notes tables with their foreign keys, and built the vehicle page with status updates and notes. Hind set up the project, the vehicles table and the first form.
- **After the training:** I added the new design, validation, edit and delete, status history, live search, CSRF protection, tests, and the upgrade to CodeIgniter 4.7. I used an AI assistant (Claude) to help write this part, then reviewed and tested it.

## Roadmap

- Sign-in and roles, so the history also shows who made each change
- Maintenance reports

## License

[MIT](LICENSE)
