## Requirements

- PHP >= 8.1
- Composer
- SQLite (see note below)

> **Important:** Make sure the `pdo_sqlite` and `sqlite3` PHP extensions are enabled.
> In Laragon: **Menu → PHP → PHP extensions → enable `php_pdo_sqlite` and `php_sqlite3`**, then restart Laragon.
> Or uncomment these lines in your `php.ini`:
>
> ```ini
> extension=pdo_sqlite
> extension=sqlite3
> ```

---

## Installation

**1. Clone the repository**

```bash
git clone git remote add origin https://github.com/mahmoudelshenawy/customer-country-code-task.git
cd customer-country-code-task
```

**2. Install dependencies**

```bash
composer install
```

**3. Copy the environment file**

```bash
cp .env.example .env
```

**4. Generate the application key**

```bash
php artisan key:generate
```

**5. Run the install command** ← replaces the old migrate + normalize steps

```bash
php artisan app:install
```

This single command will:

- Import the raw `customer` table and data from `database/customerSample.sql`
- Run all migrations (`countries`, `sessions`, etc.)
- Normalize customers by validating phone numbers and linking country records

---

## Running the Application

```bash
php artisan serve
```

Then visit [http://localhost:8000](http://localhost:8000) in your browser.

---

## Running Tests

```bash
php artisan test
# or
./vendor/bin/pest
```
