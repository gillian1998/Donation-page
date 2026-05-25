<?php

namespace App\Services;

use App\Config;
use PDO;
use PDOException;

class Database
{
    private static ?PDO $connection = null;

    /**
     * Get or create database connection
     */
    public static function connect(): PDO
    {
        if (self::$connection !== null) {
            return self::$connection;
        }

        try {
            $dsn = "mysql:host=" . Config::$dbHost . ";port=" . Config::$dbPort . ";dbname=" . Config::$dbName . ";charset=utf8mb4";
            self::$connection = new PDO(
                $dsn,
                Config::$dbUser,
                Config::$dbPassword,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
        } catch (PDOException $e) {
            throw new PDOException("Database connection failed: " . $e->getMessage());
        }

        return self::$connection;
    }

    /**
     * Close the database connection
     */
    public static function disconnect(): void
    {
        self::$connection = null;
    }
}
