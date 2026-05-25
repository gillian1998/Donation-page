<?php

namespace App;

class Config
{
    public static string $secretKey;
    public static string $domain;
    public static int $tokenExpirationHours;
    public static string $dbHost;
    public static string $dbName;
    public static string $dbUser;
    public static string $dbPassword;
    public static int $dbPort;

    public static function init(): void
    {
        self::$secretKey = getenv('SECRET_KEY') ?: $_ENV['SECRET_KEY'] ?? 'your-secret-key-change-this-in-production';
        self::$domain = getenv('DOMAIN') ?: $_ENV['DOMAIN'] ?? 'http://localhost';
        self::$tokenExpirationHours = (int)(getenv('TOKEN_EXPIRATION_HOURS') ?: $_ENV['TOKEN_EXPIRATION_HOURS'] ?? 24);
        self::$dbHost = getenv('DB_HOST') ?: $_ENV['DB_HOST'] ?? 'localhost';
        self::$dbName = getenv('DB_NAME') ?: $_ENV['DB_NAME'] ?? 'donation_db';
        self::$dbUser = getenv('DB_USER') ?: $_ENV['DB_USER'] ?? 'root';
        self::$dbPassword = getenv('DB_PASSWORD') ?: $_ENV['DB_PASSWORD'] ?? '';
        self::$dbPort = (int)(getenv('DB_PORT') ?: $_ENV['DB_PORT'] ?? 3306);
    }
}

Config::init();
