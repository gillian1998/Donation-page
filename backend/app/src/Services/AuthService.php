<?php

namespace App\Services;

use App\Models\User;
use App\Exceptions\UserAlreadyExistsException;
use App\Repositories\IUserRepository;
use App\Repositories\UserRepository;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use App\Config;

class AuthService implements IAuthService
{
    private const JWT_ALGORITHM = 'HS256';
    
    private IUserRepository $userRepository;

    public function __construct()
    {
        $this->userRepository = new UserRepository();
    }

    public function authenticate(string $email, string $password): ?User
    {
        $user = $this->userRepository->getByEmail($email);

        // No account with this email
        if (!$user) {
            return null;
        }

        // Verify the supplied password against the stored hash
        if (!password_verify($password, $user->password)) {
            return null;
        }

        return $user;
    }

    public function generateToken(User $user): string
    {
        $now = time();
        $expiration = $now + (Config::$tokenExpirationHours * 3600);

        // Standard JWT claims (issuer, audience, issued-at, not-before, expiry)
        // plus a data block carrying the user's id, email and role.
        $payload = [
            'iss' => Config::$domain,
            'aud' => Config::$domain,
            'iat' => $now,
            'nbf' => $now,
            'exp' => $expiration,
            'data' => [
                'id'    => $user->id,
                'email' => $user->email,
                'role'  => $user->role,
            ],
        ];

        return JWT::encode($payload, Config::$secretKey, self::JWT_ALGORITHM);
    }

    public function validateToken(string $token): bool
    {
        try {
            $decoded = JWT::decode($token, new Key(Config::$secretKey, self::JWT_ALGORITHM));
            
            // Validate required claims
            if (!isset($decoded->iss) || !isset($decoded->aud) || !isset($decoded->exp)) {
                return false;
            }
            
            // Validate issuer and audience match domain
            if ($decoded->iss !== Config::$domain || $decoded->aud !== Config::$domain) {
                return false;
            }
            
            return true;
        } catch (\Exception $e) {
            return false; // Invalid token
        }
    }

    /**
     * Checks if the current request is made by an admin.
     * Reads the Bearer token from the Authorization header, decodes it,
     * and verifies the role is 'admin'.
     * Exits immediately with 401 or 403 if the check fails —
     * so any method calling this can assume the user is an admin if execution continues.
     */
    public function requireAdmin(): void
    {
        // Get the Authorization header and strip the "Bearer " prefix
        $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        $token = str_replace('Bearer ', '', $authHeader);

        // No token provided at all
        if (empty($token)) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            exit;
        }

        try {
            // Decode and verify the JWT token
            $decoded = JWT::decode($token, new Key(Config::$secretKey, self::JWT_ALGORITHM));

            // Token is valid but the user is not an admin
            if ($decoded->data->role !== 'admin') {
                http_response_code(403);
                echo json_encode(['error' => 'Forbidden']);
                exit;
            }
        } catch (\Exception $e) {
            // Token is invalid or expired
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            exit;
        }
    }

    /**
     * Non-blocking admin check. Returns true only if a valid admin token is present,
     * false otherwise. Unlike requireAdmin() this never exits, so it can be used to
     * conditionally widen a response (e.g. let admins see inactive campaigns).
     */
    public function isAdmin(): bool
    {
        $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        $token = str_replace('Bearer ', '', $authHeader);

        if (empty($token)) {
            return false;
        }

        try {
            $decoded = JWT::decode($token, new Key(Config::$secretKey, self::JWT_ALGORITHM));
            return (($decoded->data->role ?? null) === 'admin');
        } catch (\Exception $e) {
            return false;
        }
    }

    public function getUserFromToken(string $token): ?User
    {
        try {
            $decoded = JWT::decode($token, new Key(Config::$secretKey, self::JWT_ALGORITHM));

            if (isset($decoded->data->id)) {
                return $this->userRepository->getById($decoded->data->id);
            }

            return null;
        } catch (\Exception $e) {
            return null;
        }
    }

    public function register(User $user): User
    {
        // Hash password before storing
        $user->password = password_hash($user->password, PASSWORD_DEFAULT);

        // Check if user already exists
        $existingUser = $this->userRepository->getByEmail($user->email);
        if ($existingUser) {
            throw new UserAlreadyExistsException(); // custom exception
        }

        return $this->userRepository->create($user); // create user
    }
}