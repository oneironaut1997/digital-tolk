# Translation Management Service

A Laravel-based API for managing translations across multiple locales and tags, designed for scalability and performance.

## Overview

This service provides a RESTful API to store, retrieve, update, and search translations. It supports multiple locales (e.g., en, fr, es) and tags for context (e.g., mobile, desktop, web). The JSON export endpoint supplies translations to frontend applications like Vue.js.

## Features

- CRUD operations for translations
- Search by tags, keys, or content
- JSON export grouped by locale and tag
- Token-based authentication using Laravel Sanctum
- Scalable database schema with indexes and constraints
- Performance optimized for <200ms responses on endpoints, <500ms on export
- Command to seed 100k+ records for testing

## Design Choices

- **Architecture**: Follows SOLID principles with a service layer (TranslationService) to encapsulate business logic, separating concerns from controllers.
- **Database**: Uses Eloquent ORM with relationships. Schema includes foreign keys, indexes on key column, and unique constraints to prevent duplicates.
- **Authentication**: Laravel Sanctum for API token authentication, securing CRUD endpoints while keeping export public.
- **Performance**: Eager loading in queries, pagination for listings, optimized export grouping.
- **Testing**: Unit tests for services and models, feature tests for API endpoints, including performance assertions.
- **API Documentation**: Uses Swagger/OpenAPI for interactive API documentation.

## Setup Instructions

### Option 1: Local Development

#### Prerequisites

- PHP 8.1+
- Composer
- Node.js and npm (for frontend assets)
- SQLite or MySQL database

#### Installation

1. Clone the repository:
   ```bash
   git clone <repository-url>
   cd digital-tolk
   ```

2. Install PHP dependencies:
   ```bash
   composer install
   ```

3. Install Node dependencies:
   ```bash
   npm install
   ```

4. Copy environment file:
   ```bash
   cp .env.example .env
   ```

5. Generate application key:
   ```bash
   php artisan key:generate
   ```

6. Run migrations:
   ```bash
   php artisan migrate
   ```

7. Seed initial data:
   ```bash
   php artisan db:seed
   ```

8. (Optional) Seed large dataset for performance testing:
   ```bash
   php artisan translations:seed 100000
   ```

9. Build assets:
   ```bash
   npm run build
   ```

10. Start the server:
    ```bash
    php artisan serve
    ```

### Option 2: Docker Setup

#### Prerequisites

- Docker
- Docker Compose (optional, for multi-container setup)

#### Installation

1. Clone the repository:
   ```bash
   git clone <repository-url>
   cd digital-tolk
   ```

2. Build the Docker image:
   ```bash
   docker build -t digital-tolk .
   ```

3. Run the container:
   ```bash
   docker run -p 8080:80 -v $(pwd):/var/www digital-tolk
   ```

4. Access the application at `http://localhost:8080`.

#### Notes

- The Docker setup includes PHP 8.1, Composer, and Nginx.
- Database is configured for SQLite by default; update `.env` for MySQL if needed.
- For production, consider using Docker Compose with separate containers for app, database, and nginx.

### API Usage

- **Authentication**: Obtain a token by posting email/password to `POST /api/login`. Use the returned token in `Authorization: Bearer {token}` header for protected endpoints.
- **Endpoints**:
  - `POST /api/login` - Authenticate and get token
  - `GET /api/translations` - List translations (paginated, requires auth)
  - `POST /api/translations` - Create translation (requires auth)
  - `GET /api/translations/{id}` - Show translation (requires auth)
  - `PUT /api/translations/{id}` - Update translation (requires auth)
  - `DELETE /api/translations/{id}` - Delete translation (requires auth)
  - `GET /api/translations/search` - Search translations (requires auth)
  - `GET /api/translations/export` - Export JSON (public)

### API Documentation

The API is documented using Swagger/OpenAPI. Access the interactive documentation at `/api/documentation` after starting the server.

The OpenAPI specification is stored in `storage/api-docs/api-docs.yaml`.

For example, if running locally on port 8000, visit `http://localhost:8000/api/documentation`.

Use the "Authorize" button to enter your Bearer token for protected endpoints.

### Testing

Run tests:
```bash
php artisan test
```

## License

MIT License
