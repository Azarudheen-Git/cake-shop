
# Custom Cake Order Configurator (Laravel Backend + Vanilla JS)

A bespoke made-to-order e-commerce configurator engine designed to handle custom cake builds. The system manages complex cascading multi-field dependencies (downstream invalidation), maintains server authority over core calculations, prevents floating-point monetary drift, and centralizes business rules into a single extensible engine.

---

## Requirements

*   PHP >= 8.2
*   Composer
*   SQLite / MySQL (Default configured for an efficient file-based SQLite database)

---

## Installation & Setup Steps

Follow these steps to run the application locally from scratch:

### 1. Clone and Navigate to the Repository
```bash
git clone <your-repository-url>
cd custom-cake-configurator
```

### 2. Install Project Dependencies
Run composer to install the vendor classes and underlying test harnesses:
```bash
composer install
```

### 3. Setup the Environment File
Copy the example environment template file to create your active configurations:
```bash
cp .env.example .env
```

### 4. Generate Application Encryption Key
```bash
php artisan key:generate
```

### 5. Configure & Initialize the Local Database
Create a local empty file to serve as your SQLite database target:
```bash
touch database/database.sqlite
```
Open your `.env` file and set your DB driver block to point directly to SQLite:
```ini
DB_CONNECTION=mysql
# Remove or comment out DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD fields
```

### 6. Run Database Migrations
Create your core tracking tables and schema mappings:
```bash
php artisan migrate
```

### 7. Launch the Local Development Server
Boot up your PHP built-in server instance:
```bash
php artisan serve
```
Open your browser and navigate directly to your local runtime address: **`http://127.0.0.1:8000`**

---



## Project Structure Reference

For quick assessment, your core solution components are located here:

*   **Centralized Business Rules**: `app/Services/CakeOrderEngine.php`
*   **Form Request Validation**: `app/Http/Requests/StoreCakeOrderRequest.php`
*   **Request Controller Routing Grid**: `app/Http/Controllers/CakeOrderController.php`
*   **Interactive Frontend Blade View**: `resources/views/cake_configurator.blade.php`

