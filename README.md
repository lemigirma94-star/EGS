# Car Rental Management System

A complete Car Rental Management System built with **Laravel 10**, **MySQL**, and **Bootstrap 5** featuring a luxury dark theme with gold accents.

**Login Credentials:** `admin@carrental.com` / `password`

---

## Table of Contents

1. [Features](#features)
2. [Tech Stack](#tech-stack)
3. [Folder Structure](#folder-structure)
4. [Installation & Setup](#installation--setup)
5. [Database Schema & Normalization](#database-schema--normalization)
6. [Database Relationships & ERD](#database-relationships--erd)
7. [System Thinking](#system-thinking)
8. [Git & GitHub Guide](#git--github-guide)
9. [Screenshots](#screenshots)

---

## Features

- **Dashboard** with real-time statistics (Total Cars, Available, Rented, Maintenance, Customers, Bookings, Revenue)
- **Car Management** — Full CRUD (name, model, brand, plate number, price/day, status, image)
- **Customer Management** — Full CRUD (name, email, phone, address)
- **Rental/Booking System** — Create rentals, assign cars to customers
- **Return Car System** — One-click return with automatic status updates
- **Automatic Status Updates** — Cars change between Available, Rented, Maintenance
- **Admin Authentication** — Secure login/logout with Laravel middleware
- **Search & Filter** — Search cars by name/brand/plate, filter by status/brand
- **Responsive Design** — Modern dark luxury theme, mobile-friendly
- **Validation** — Server-side validation on all forms
- **Image Upload** — Car images with Laravel storage

---

## Tech Stack

| Technology | Version | Purpose |
|------------|---------|---------|
| Laravel | 10.x | PHP Framework (Backend) |
| MySQL | 8.0 | Database |
| Bootstrap | 5.3 | CSS Framework (Frontend) |
| PHP | 8.1+ | Server-side Language |
| Blade | — | Laravel Templating Engine |
| Bootstrap Icons | 1.11 | Icon Library |

---

## Folder Structure

```
car-rental-system/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Auth/
│   │       │   └── LoginController.php      # Authentication (login/logout)
│   │       ├── CarController.php            # Car CRUD operations
│   │       ├── CustomerController.php       # Customer CRUD operations
│   │       ├── DashboardController.php      # Dashboard statistics
│   │       └── RentalController.php         # Rental CRUD + Return
│   └── Models/
│       ├── Brand.php                        # Brand model (hasMany Cars)
│       ├── Car.php                          # Car model (belongsTo Brand, hasMany Rentals)
│       ├── Customer.php                     # Customer model (hasMany Rentals)
│       ├── Rental.php                       # Rental model (belongsTo Customer & Car)
│       └── User.php                         # Admin user model
├── database/
│   ├── migrations/
│   │   ├── create_users_table.php           # Admin users
│   │   ├── create_brands_table.php          # Car brands (normalized)
│   │   ├── create_cars_table.php            # Cars with foreign key to brands
│   │   ├── create_customers_table.php       # Customers
│   │   └── create_rentals_table.php         # Rentals with FKs to customers & cars
│   └── seeders/
│       └── DatabaseSeeder.php               # Sample data seeder
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php                # Main layout (sidebar, navbar, theme)
│       ├── auth/
│       │   └── login.blade.php              # Login page
│       ├── dashboard.blade.php              # Dashboard with statistics
│       ├── cars/
│       │   ├── index.blade.php              # Cars list with search/filter
│       │   ├── create.blade.php             # Add new car form
│       │   ├── edit.blade.php               # Edit car form
│       │   └── show.blade.php               # Car details
│       ├── customers/
│       │   ├── index.blade.php              # Customers list with search
│       │   ├── create.blade.php             # Add customer form
│       │   ├── edit.blade.php               # Edit customer form
│       │   └── show.blade.php               # Customer details
│       └── rentals/
│           ├── index.blade.php              # Rentals list with filter
│           ├── create.blade.php             # Create rental form
│           ├── edit.blade.php               # Edit rental form
│           └── show.blade.php               # Rental details
├── routes/
│   └── web.php                              # All application routes
├── .env                                     # Environment configuration
└── README.md                                # This documentation
```

---

## Installation & Setup

### Prerequisites
- PHP 8.1+
- Composer
- MySQL 8.0+
- XAMPP (or any MySQL server)

### Step-by-Step

```bash
# 1. Clone the repository
git clone https://github.com/your-username/car-rental-system.git
cd car-rental-system

# 2. Install PHP dependencies
composer install

# 3. Copy environment file
cp .env.example .env

# 4. Generate application key
php artisan key:generate

# 5. Configure database in .env
# DB_DATABASE=car_rental
# DB_USERNAME=root
# DB_PASSWORD=

# 6. Create the database
mysql -u root -e "CREATE DATABASE car_rental;"

# 7. Run migrations
php artisan migrate

# 8. Seed sample data
php artisan db:seed

# 9. Create storage link (for car images)
php artisan storage:link

# 10. Start the development server
php artisan serve
```

Visit: **http://localhost:8000**
Login: **admin@carrental.com** / **password**

---

## Database Schema & Normalization

### Normalization Applied

#### First Normal Form (1NF)
- All tables have a primary key (`id`)
- All columns contain atomic (single) values
- No repeating groups — each field stores one piece of data

#### Second Normal Form (2NF)
- All non-key attributes are fully dependent on the primary key
- Brand data is separated into its own `brands` table (not stored redundantly in `cars`)
- No partial dependencies exist

#### Third Normal Form (3NF)
- No transitive dependencies
- Brand name depends on `brand_id` → stored in `brands` table, not `cars`
- Customer data is not duplicated across rental records
- Total cost is calculated from `price_per_day × days` and stored for historical accuracy

### Database Tables

#### `users` (Admin Authentication)
| Column | Type | Description |
|--------|------|-------------|
| id | BIGINT (PK) | Primary key |
| name | VARCHAR | Admin name |
| email | VARCHAR (UNIQUE) | Login email |
| password | VARCHAR | Hashed password |
| is_admin | BOOLEAN | Admin flag |
| timestamps | — | created_at, updated_at |

#### `brands` (Normalized from cars — 2NF)
| Column | Type | Description |
|--------|------|-------------|
| id | BIGINT (PK) | Primary key |
| name | VARCHAR (UNIQUE) | Brand name (Toyota, BMW, etc.) |
| timestamps | — | created_at, updated_at |

#### `cars`
| Column | Type | Description |
|--------|------|-------------|
| id | BIGINT (PK) | Primary key |
| name | VARCHAR | Car name |
| model | VARCHAR | Model year |
| brand_id | BIGINT (FK) | References brands.id |
| plate_number | VARCHAR (UNIQUE) | License plate |
| price_per_day | DECIMAL(10,2) | Daily rental price |
| status | ENUM | Available / Rented / Maintenance |
| image | VARCHAR (NULL) | Image file path |
| timestamps | — | created_at, updated_at |

#### `customers`
| Column | Type | Description |
|--------|------|-------------|
| id | BIGINT (PK) | Primary key |
| name | VARCHAR | Customer name |
| email | VARCHAR (UNIQUE) | Email address |
| phone | VARCHAR | Phone number |
| address | TEXT | Full address |
| timestamps | — | created_at, updated_at |

#### `rentals`
| Column | Type | Description |
|--------|------|-------------|
| id | BIGINT (PK) | Primary key |
| customer_id | BIGINT (FK) | References customers.id |
| car_id | BIGINT (FK) | References cars.id |
| rental_date | DATE | Start date |
| return_date | DATE (NULL) | Expected return date |
| actual_return_date | DATE (NULL) | When car was returned |
| total_cost | DECIMAL(10,2) | Calculated total cost |
| status | ENUM | Ongoing / Returned / Overdue |
| notes | TEXT (NULL) | Additional notes |
| timestamps | — | created_at, updated_at |

---

## Database Relationships & ERD

### Entity Relationship Diagram (Text)

```
┌──────────┐       ┌──────────┐       ┌──────────┐       ┌──────────┐
│  BRANDS  │       │   CARS   │       │ RENTALS  │       │CUSTOMERS │
├──────────┤       ├──────────┤       ├──────────┤       ├──────────┤
│ id (PK)  │──1:N──│ id (PK)  │──1:N──│ id (PK)  │──N:1──│ id (PK)  │
│ name     │       │ name     │       │ car_id   │       │ name     │
│          │       │ model    │       │ cust_id  │       │ email    │
│          │       │ brand_id │       │ rental_dt│       │ phone    │
│          │       │ plate_no │       │ return_dt│       │ address  │
│          │       │ price    │       │ cost     │       │          │
│          │       │ status   │       │ status   │       │          │
│          │       │ image    │       │ notes    │       │          │
└──────────┘       └──────────┘       └──────────┘       └──────────┘
```

### Relationships Explained

#### One-to-Many (1:N)

1. **Brand → Cars**: One brand has many cars.
   - `Brand hasMany Car` (e.g., Toyota has Camry, Corolla, RAV4)
   - `Car belongsTo Brand` (each car belongs to one brand)
   - Foreign Key: `cars.brand_id → brands.id`

2. **Car → Rentals**: One car can have many rental records.
   - `Car hasMany Rental` (a car can be rented multiple times)
   - `Rental belongsTo Car` (each rental is for one specific car)
   - Foreign Key: `rentals.car_id → cars.id`

3. **Customer → Rentals**: One customer can have many rentals.
   - `Customer hasMany Rental` (a customer can rent many times)
   - `Rental belongsTo Customer` (each rental belongs to one customer)
   - Foreign Key: `rentals.customer_id → customers.id`

#### Many-to-One (N:1)

- Each **Rental** belongs to exactly **one Customer** AND **one Car**
- The `rentals` table serves as an associative entity connecting customers and cars

### Laravel Eloquent Relationships (Code)

```php
// Brand Model
public function cars(): HasMany {
    return $this->hasMany(Car::class);
}

// Car Model
public function brand(): BelongsTo {
    return $this->belongsTo(Brand::class);
}
public function rentals(): HasMany {
    return $this->hasMany(Rental::class);
}

// Customer Model
public function rentals(): HasMany {
    return $this->hasMany(Rental::class);
}

// Rental Model
public function customer(): BelongsTo {
    return $this->belongsTo(Customer::class);
}
public function car(): BelongsTo {
    return $this->belongsTo(Car::class);
}
```

---

## System Thinking

### System Components

The Car Rental Management System is a **closed-loop feedback system** with interconnected components:

```
┌─────────────────────────────────────────────────────────────────┐
│                    CAR RENTAL MANAGEMENT SYSTEM                  │
│                                                                  │
│  ┌──────────┐    ┌──────────────┐    ┌──────────────┐           │
│  │  INPUTS  │───→│  PROCESSES   │───→│   OUTPUTS    │           │
│  └──────────┘    └──────────────┘    └──────────────┘           │
│       │                                      │                   │
│       │          ┌──────────────┐             │                   │
│       └──────────│   FEEDBACK   │←────────────┘                   │
│                  └──────────────┘                                 │
└─────────────────────────────────────────────────────────────────┘
```

### System Inputs
| Input | Description |
|-------|-------------|
| Car Data | Name, model, brand, plate number, price, status, image |
| Customer Data | Name, email, phone, address |
| Rental Requests | Customer selects a car, rental dates |
| Return Actions | Admin marks a car as returned |
| Search Queries | Filter/search across cars, customers, rentals |

### System Processes
| Process | Description |
|---------|-------------|
| Authentication | Validates admin credentials, manages sessions |
| CRUD Operations | Create, Read, Update, Delete for all entities |
| Rental Processing | Validates car availability, calculates cost, assigns car |
| Return Processing | Updates rental status, frees up the car |
| Status Management | Automatically updates car status (Available ↔ Rented) |
| Dashboard Aggregation | Calculates statistics from database records |

### System Outputs
| Output | Description |
|--------|-------------|
| Dashboard Stats | Real-time counts and totals |
| Car Listings | Filtered, searchable list of all cars |
| Customer Records | Complete customer database |
| Rental Records | History of all rentals with status |
| Success/Error Messages | User feedback on actions |

### System Feedback
| Feedback | Description |
|----------|-------------|
| Car Status Auto-Update | When rented → status = "Rented"; when returned → status = "Available" |
| Dashboard Refresh | Stats update in real-time as data changes |
| Validation Errors | Immediate feedback on invalid form submissions |
| Available Cars Filter | Only available cars shown when creating a rental |

### How Components Interact

```
┌─────────┐     HTTP Request      ┌────────────┐     Query      ┌──────────┐
│  USER   │ ──────────────────→  │  LARAVEL   │ ────────────→  │  MySQL   │
│ (Admin) │                      │ Controllers│                 │ Database │
│         │ ←──────────────────  │  + Blade   │ ←────────────  │          │
└─────────┘     HTML Response     └────────────┘     Results    └──────────┘
                                       │
                                       ↓
                               ┌──────────────┐
                               │  Middleware   │
                               │ (Auth Check) │
                               └──────────────┘
```

1. **User (Browser)** → sends HTTP requests via forms/links
2. **Routes (web.php)** → maps URLs to controller methods
3. **Middleware (auth)** → verifies user is logged in
4. **Controllers** → process business logic, validate data
5. **Models** → interact with the database via Eloquent ORM
6. **Database (MySQL)** → stores all persistent data
7. **Blade Views** → render HTML response with data
8. **User sees the result** → feedback loop completes

---

## Git & GitHub Guide

### Basic Git Commands Used

```bash
# Initialize a new Git repository
git init
# Creates a .git directory to track changes

# Stage all changes for commit
git add .
# Adds all modified/new files to the staging area

# Commit changes with a message
git commit -m "Your descriptive message"
# Saves staged changes to the repository history

# Add remote GitHub repository
git remote add origin https://github.com/username/car-rental-system.git
# Links your local repo to GitHub

# Push changes to GitHub
git push -u origin main
# Uploads commits to the remote repository

# Pull latest changes from GitHub
git pull origin main
# Downloads and merges changes from the remote
```

### Git Workflow Used in This Project

```
1. git init                              → Initialize repository
2. git add .                             → Stage all files
3. git commit -m "Initial commit: ..."   → First commit
4. git remote add origin <url>           → Link to GitHub
5. git push -u origin main               → Push to GitHub
```

### Best Practices Followed
- **Meaningful commit messages** describing what was changed
- **Single responsibility commits** — each commit focuses on one feature
- **.gitignore** properly configured (vendor, .env, node_modules excluded)
- **No secrets committed** — .env is in .gitignore

---

## UI Design

### Color Scheme
| Element | Color | Hex Code |
|---------|-------|----------|
| Background (Primary) | Dark Navy | `#0F172A` |
| Background (Secondary) | Dark Gray | `#111827` |
| Cards | Charcoal | `#1F2937` |
| Accent / Gold | Gold | `#D4AF37` |
| Text (Primary) | Light Gray | `#F1F5F9` |
| Text (Secondary) | Muted Gray | `#94A3B8` |
| Borders | Dark Border | `#374151` |

### Layout Components
- **Sidebar** — Fixed left navigation with icons
- **Top Navbar** — Shows page title, user info, logout
- **Dashboard Cards** — Stat cards with colored icons
- **Responsive Tables** — Hover effects, action buttons
- **Forms** — Dark-themed inputs with gold focus border
- **Badges** — Color-coded status indicators

---

## License

This project is open-source and available under the [MIT License](LICENSE).
