<?php

/**
 * Database Setup Script
 * Run this from the command line to initialize the database
 * 
 * Usage: php setup-db.php
 */

require_once __DIR__ . '/app/src/config.php';

use App\Config;
use App\Services\Database;

try {
    echo "Setting up database for Donation Application...\n";
    echo "Host: " . Config::$dbHost . "\n";
    echo "Database: " . Config::$dbName . "\n\n";

    // Connect to MySQL server (without selecting a database first)
    try {
        $pdo = new PDO(
            'mysql:host=' . Config::$dbHost . ';port=' . Config::$dbPort,
            Config::$dbUser,
            Config::$dbPassword,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]
        );
    } catch (PDOException $e) {
        throw new Exception("Could not connect to MySQL server: " . $e->getMessage());
    }

    // Create database if it doesn't exist
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `" . Config::$dbName . "`");
    echo "✓ Database '" . Config::$dbName . "' exists or created\n";

    // Select the database
    $pdo->exec("USE `" . Config::$dbName . "`");

    // Read and execute the SQL schema file
    $sqlFile = __DIR__ . '/app/src/database.sql';
    if (!file_exists($sqlFile)) {
        throw new Exception("SQL schema file not found: $sqlFile");
    }

    $sql = file_get_contents($sqlFile);
    
    // Execute each statement separately (SQL files can have multiple statements)
    $statements = array_filter(
        array_map('trim', explode(';', $sql)),
        function($stmt) { return !empty($stmt); }
    );

    foreach ($statements as $statement) {
        $pdo->exec($statement);
    }

    echo "✓ Tables created and sample data inserted\n";
    echo "\n✓ Database setup completed successfully!\n";
    echo "\nConnection details:\n";
    echo "  Host: " . Config::$dbHost . "\n";
    echo "  Port: " . Config::$dbPort . "\n";
    echo "  Database: " . Config::$dbName . "\n";
    echo "  User: " . Config::$dbUser . "\n";

} catch (Exception $e) {
    echo "✗ Error setting up database:\n";
    echo "  " . $e->getMessage() . "\n";
    exit(1);
}
