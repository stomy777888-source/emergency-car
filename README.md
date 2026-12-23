# Ambulance Fleet Management System

A web application for registering ambulance vehicles and tracking their service status, with a notes history for each vehicle. Built with **PHP, CodeIgniter 4 and MySQL** using the MVC pattern.

> Team project developed by **Sattam Alharbi** and **[Hind Alzahrani](https://github.com/Hind-Alzahrani)**.

## Features

- Register a vehicle (plate number, vehicle name, model year, status, optional note)
- Vehicles table with the current service status (in service / out of service)
- Vehicle details page with a status update form
- Notes history per vehicle, newest first
- Server-side validation with Arabic error messages (required fields, duplicate plate numbers, valid model year, valid status)
- Output escaping in all views
- Database migrations and a seeder for the status table
- Fleet readiness board showing the status of every vehicle at a glance
- Search by plate number or vehicle name, and filter by service status
- Responsive RTL Arabic interface (desktop and mobile)

## Screenshots

| Fleet dashboard | New vehicle form |
|---|---|
| ![Fleet dashboard](docs/screenshots/01-vehicles-table.png) | ![New vehicle form](docs/screenshots/02-new-vehicle-form.png) |

| Validation errors | Vehicle details and notes |
|---|---|
| ![Validation errors](docs/screenshots/03-validation-errors.png) | ![Vehicle details](docs/screenshots/04-vehicle-details.png) |

### Database schema

![Database schema](docs/screenshots/05-database-schema.png)

## Tech Stack

| Layer        | Technology                                  |
|--------------|---------------------------------------------|
| Backend      | PHP 8.1+, CodeIgniter 4.6                   |
| Database     | MySQL / MariaDB (migrations + seeder)       |
| Frontend     | HTML5, CSS3 (RTL Arabic UI)                 |
| Tooling      | Composer, Git                               |

## Getting Started

### Requirements

- PHP 8.1 or newer with the `intl`, `mbstring`, `mysqli`, `curl`, `gd`, `zip` and `openssl` extensions enabled
- Composer
- MySQL or MariaDB (for example through XAMPP)

> PHP 8.4 was used for development. CodeIgniter 4.6.3 has not been tested with PHP 8.6, which raises warnings that stop the application.

### Installation

```bash
git clone https://github.com/stomy777888-source/emergency-car.git
cd emergency-car
composer install
```

### Configuration

1. Create an empty database:

   ```sql
   CREATE DATABASE emergency_car CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
   ```

2. Create a `.env` file in the project root (see `.env.example`):

   ```ini
   CI_ENVIRONMENT = development

   app.baseURL = 'http://localhost:8080/'

   database.default.hostname = localhost
   database.default.database = emergency_car
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi
   database.default.port = 3306
   ```

3. Create the tables and the default statuses:

   ```bash
   php spark migrate
   php spark db:seed StatusSeeder
   ```

### Run

```bash
php spark serve
```

Open <http://localhost:8080>.

## Routes

| Method | URL                      | Description                                 |
|--------|--------------------------|---------------------------------------------|
| GET    | `/`                      | Redirects to the vehicles table             |
| GET    | `/form`                  | New vehicle form                            |
| POST   | `/form`                  | Validate and save a vehicle                 |
| GET    | `/test`                  | Vehicles table                              |
| GET    | `/car_details/{id}`      | Vehicle details and notes history           |
| POST   | `/update_status/{id}`    | Update vehicle status and add a note        |

## Database

- **`car_status`**: `id`, `CarStatusAr`, `CarStatusEn`
- **`car_details`**: `id`, `plate_no`, `car_type`, `model_year`, `status_id` (foreign key to `car_status.id`), `created_by`, `created_at`
- **`car_notes`**: `id`, `car_detail_id` (foreign key to `car_details.id`, cascade), `note_text`, `created_by`, `created_at`

## Project Structure

```
app/
├── Config/Routes.php          # URL routes
├── Controllers/Home.php       # Request handling and validation
├── Models/                    # Cardetails, CarStatus, Carnotes
├── Views/                     # layout.php + page1 (form), page2 (table), page3 (details)
└── Database/
    ├── Migrations/            # Table definitions
    └── Seeds/StatusSeeder.php # Default statuses
```

## My Contribution

- Designed the relational database schema (`car_status`, `car_details`, `car_notes`) and wrote the migrations, including the foreign keys between the tables.
- Built the user interface pages: the vehicle registration form, the vehicles table, and the vehicle details page (RTL Arabic layout).
- Later improvements (server-side validation, saving notes, a shared layout, and code cleanup) were made with AI assistance, and I reviewed and tested them.

## Roadmap

- User login and roles
- CSRF protection on forms
- Edit and delete vehicles
- Search and filter by status
- Maintenance records and reports
- Automated tests

## License

MIT