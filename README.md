# Airline Voucher Seat Assignment

A web application for airline crew to randomly assign 3 unique seat numbers to voucher winners per flight.

## Tech Stack

- **Frontend:** React 19 + Vite + Ant Design + Axios
- **Backend:** Laravel 13 + SQLite
- **PHP:** ^8.3
- **Node:** ^18

## Project Structure

```
project/
├── frontend/                    # React (Vite) application
│   └── src/
│       ├── pages/               # Page components
│       ├── services/            # API service layer
│       ├── App.jsx
│       └── main.jsx
├── backend/                     # Laravel API application
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/     # VoucherController
│   │   │   ├── Requests/        # Form Request validation
│   │   │   └── Resources/       # API Resource
│   │   ├── Models/              # Voucher model
│   │   └── Services/            # SeatGeneratorService
│   ├── database/
│   │   └── migrations/          # Vouchers table migration
│   ├── routes/
│   │   └── api.php              # API routes
│   └── tests/
│       └── Feature/             # Feature tests
├── docker-compose.yml           # Docker orchestration
└── README.md
```

## Prerequisites

- PHP 8.2+
- Composer
- Node.js 18+
- NPM

## Backend Setup

```bash
cd backend

# Install dependencies (already done)
composer install

# Copy environment file if not exists
cp .env.example .env

# Generate application key
php artisan key:generate

# Set database path to absolute path for vouchers.db
# Edit .env: DB_DATABASE=/absolute/path/to/backend/database/vouchers.db

# Run migrations
php artisan migrate

# Start development server
php artisan serve
```

The API will be available at `http://localhost:8000`.

### API Endpoints

| Method | Endpoint        | Description                               |
| ------ | --------------- | ----------------------------------------- |
| POST   | `/api/check`    | Check if vouchers exist for a flight+date |
| POST   | `/api/generate` | Generate and store 3 random seats         |

### Running Tests

```bash
cd backend
php artisan test
```

## Frontend Setup

```bash
cd frontend

# Install dependencies (already done)
npm install

# Start development server
npm run dev
```

The frontend will be available at `http://localhost:5173`.

The Vite dev server proxies `/api` requests to `http://localhost:8000`.

## Usage

1. Open the frontend at `http://localhost:5173`
2. Fill in crew name, crew ID, flight number, flight date (DD-MM-YYYY), and aircraft type
3. Click **Generate Vouchers**
4. The system checks if vouchers already exist for that flight+date
5. If not, 3 random unique seats are generated and displayed
6. If vouchers already exist, an error message is shown

## Seat Maps by Aircraft Type

| Aircraft Type  | Row Range | Seats per Row    |
| -------------- | --------- | ---------------- |
| ATR            | 1–18      | A, C, D, F       |
| Airbus 320     | 1–32      | A, B, C, D, E, F |
| Boeing 737 Max | 1–32      | A, B, C, D, E, F |

## Database

SQLite database file: `backend/database/vouchers.db`

## Docker

### Option A — Root docker-compose.yml (Both Services)

Satu `docker-compose.yml` di root project menjalankan backend dan frontend bersamaan.

```bash
# Build dan jalankan kedua service
docker compose up -d --build

# Lihat log
docker compose logs -f

# Hentikan semua service
docker compose down
```

| Service  | URL                     |
| -------- | ----------------------- |
| Backend  | `http://localhost:8000` |
| Frontend | `http://localhost:5173` |

Vite proxy di dalam container otomatis mengarahkan `/api` ke service `backend:8000`.

### Option B — Laravel Sail (Backend Only)

Sail sudah tersedia di project backend (`compose.yaml`). Untuk menjalankan backend sendiri via Sail:

```bash
cd backend
./vendor/bin/sail up -d
```
