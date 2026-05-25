<?php

namespace App\Models;

use DateTime;

class User
{
    public ?int $id;
    public string $email;
    public string $password;
    public string $role;
    public DateTime $created_at;

    public function __construct(array $data = [])
    {
        $this->id = $data['id'] ?? null;
        $this->role = $data['role'] ?? '';
        $this->email = $data['email'] ?? '';
        $this->password = $data['password_hash'] ?? $data['password'] ?? '';
        $this->created_at = new DateTime($data['created_at'] ?? 'now');
    }
}
