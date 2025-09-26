# Product Import

This project is built with the [Symfony Framework](https://symfony.com/).  
Follow the steps below to set up the project locally.

---

## Getting Started

### 1. Install Dependencies
Run the following command to install all PHP dependencies:

```bash
composer install
```

### 2. Install Dependencies
Create a <code>.env.local</code> file in the root of the project and add the following variables:

```dotenv
# Can be any random string
APP_SECRET=d84a0dabdffd69cf86aa564296c3f50a

# Use your own DB credentials
DB_HOST=127.0.0.1
DB_NAME=app_db
DB_USER=root
DB_PASSWORD=root
```

### 2. Create Storage Directory
Create the following directory in the project root (if it does not exist):

```
mkdir -p var/storage/product
```
This directory will be used to store files for import.

## Import Command
To import data, run the following command:

```
php bin/console product:import file_path [--test]
```

- **file_path** — required. Relative path from the <code>var/storage/product</code> directory.
- **--test** — optional. When passed, the data will not be saved in the database.

Example:

```
php bin/console product:import example.csv --test
```

## Database Setup (Optional)
For quick creation of a test database and schema, you can use the following commands:

```
# Create database if it does not already exist
php bin/console doctrine:database:create --if-not-exists  

# Update the database schema based on Entity metadata
php bin/console doctrine:schema:update --force
```

## Requirements
- PHP 8.2+
- Composer
- MySQL 8
