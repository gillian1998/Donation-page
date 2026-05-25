#!/bin/bash

# Database Setup Script
# This script sets up the database for the donation application

DB_HOST="${DB_HOST:-localhost}"
DB_USER="${DB_USER:-root}"
DB_PASSWORD="${DB_PASSWORD:-secret123}"
DB_NAME="${DB_NAME:-developmentdb}"
DB_PORT="${DB_PORT:-3306}"

echo "Setting up database for Donation Application..."
echo "Host: $DB_HOST"
echo "Database: $DB_NAME"

# Create database if it doesn't exist
mysql -h $DB_HOST -u $DB_USER -p$DB_PASSWORD -e "CREATE DATABASE IF NOT EXISTS $DB_NAME;"

# Import the database schema
mysql -h $DB_HOST -u $DB_USER -p$DB_PASSWORD $DB_NAME < "$(dirname "$0")/app/src/database.sql"

if [ $? -eq 0 ]; then
    echo "✓ Database setup completed successfully!"
    echo "✓ Tables created and sample data inserted"
    echo ""
    echo "Connection details:"
    echo "  Host: $DB_HOST"
    echo "  Port: $DB_PORT"
    echo "  Database: $DB_NAME"
    echo "  User: $DB_USER"
else
    echo "✗ Error setting up database"
    exit 1
fi
