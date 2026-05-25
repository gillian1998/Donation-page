# Donation API

A RESTful API for managing donation campaigns built with PHP, following MVC architecture patterns with a database backend.

## Project Structure

```
backend/
├── app/
│   ├── public/
│   │   └── index.php          # Entry point and route dispatcher
│   └── src/
│       ├── Controllers/        # Request handlers
│       ├── Services/           # Business logic layer
│       ├── Repositories/       # Data access layer
│       ├── Models/             # Data models
│       ├── Framework/          # Base controller class and framework code
│       ├── Utils/              # Utility classes
│       └── data/               # JSON data storage (legacy)
├── docker-compose.yml          # Docker services configuration
├── nginx.conf                  # Nginx configuration
├── PHP.Dockerfile              # PHP Docker image configuration
├── setup-db.php                # Database setup script (PHP)
├── setup-db.sh                 # Database setup script (Bash)
└── Auth_API.postman_collection.json  # Postman collection for API testing
```

## API Endpoints

### Campaigns

#### Get All Campaigns
```
GET /campaigns
```

#### Get Campaign by ID
```
GET /campaigns/{id}
```

#### Create Campaign
```
POST /campaigns
Content-Type: application/json

{
    "title": "Campaign Title",
    "description": "Campaign description",
    "goal_amount": 50000.00,
    "is_active": true
}
```

#### Update Campaign
```
PUT /campaigns/{id}
Content-Type: application/json

{
    "title": "Updated Title",
    "description": "Updated description",
    "goal_amount": 60000.00,
    "current_amount": 15000.00,
    "is_active": true
}
```

#### Delete Campaign
```
DELETE /campaigns/{id}
```

### Users & Authentication

#### Register
```
POST /auth/register
Content-Type: application/json

{
    "username": "username",
    "email": "user@example.com",
    "password": "password"
}
```

#### Login
```
POST /auth/login
Content-Type: application/json

{
    "email": "user@example.com",
    "password": "password"
}
```

## Getting Started

### Prerequisites

- Docker and Docker Compose
- OR: PHP 8.0+, MariaDB/MySQL, Composer

### Quick Start with Docker

1. Clone the repository:
```bash
cd backend
```

2. Start the Docker containers:
```bash
docker-compose up
```

3. Set up the database (in another terminal):
```bash
docker-compose exec php php setup-db.php
```

The application will be available at:
- **API**: http://localhost
- **phpMyAdmin**: http://localhost:8080

### Manual Setup (Without Docker)

1. Create a `.env` file or set environment variables:
```bash
export DB_HOST=localhost
export DB_NAME=developmentdb
export DB_USER=root
export DB_PASSWORD=secret123
export DB_PORT=3306
export SECRET_KEY=your-secret-key-change-this-in-production
export DOMAIN=http://localhost
```

2. Create the database and import the schema:
```bash
mysql -u root -p < app/src/database.sql
```

3. Or run the PHP setup script:
```bash
php setup-db.php
```

4. Install composer dependencies:
```bash
cd app
composer install
```

### Running the Application

With Docker:
```bash
docker-compose up
```

Without Docker (requires PHP-FPM and nginx):
```bash
php -S localhost:8000 -t app/public
```

## Database

The application uses MariaDB/MySQL with the following default credentials:
- **Host**: localhost
- **Port**: 3306
- **Database**: developmentdb
- **User**: developer
- **Password**: secret123

### Database Tables

- **users**: User accounts and authentication
- **campaigns**: Donation campaigns
- **donations**: Individual donations linked to campaigns

All tables are automatically created by the setup script with sample data.

## Data Migration from JSON

The application has been updated to use database instead of JSON file storage. The `JsonStore` utility is deprecated but still available for reference.

Previous JSON data in `app/src/data/` is no longer used in production. To migrate existing data:

1. Export data from JSON files
2. Transform it to match the database schema
3. Insert into the appropriate tables

## Architecture

### Repositories
- `UserRepository` / `IUserRepository` - User data access
- `CampaignRepository` / `ICampaignRepository` - Campaign data access
- `DonationRepository` / `IDonationRepository` - Donation data access

### Services
- `AuthService` / `IAuthService` - Authentication and token generation
- `UserService` / `IUserService` - User business logic
- `CampaignService` / `ICampaignService` - Campaign business logic
- `Database` - Singleton database connection manager

### Controllers
- `AuthController` - Login and registration
- `CampaignController` - Campaign management
- `UserController` - User management (if needed)

## Configuration

Database connection is configured in `app/src/config.php`:

```php
Config::$dbHost      // Database host
Config::$dbName      // Database name
Config::$dbUser      // Database user
Config::$dbPassword  // Database password
Config::$dbPort      // Database port
```

Set via environment variables or `.env` file.

## Testing the API

Import the `Auth_API.postman_collection.json` file into Postman to test all endpoints.

## Docker Services

- **nginx**: Web server (port 80)
- **php**: PHP-FPM service
- **mysql**: MariaDB database (port 3306)
- **phpmyadmin**: Database management interface (port 8080)

## Troubleshooting

### Database Connection Error
- Verify environment variables are set correctly
- Check MySQL/MariaDB is running
- Ensure database and tables are created with `setup-db.php`

### Permission Denied Error
- Ensure Docker containers have proper permissions
- Run: `docker-compose exec php chmod -R 755 app/`

## Support

For issues with the API or database setup, check the configuration and logs.

