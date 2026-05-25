<?php

namespace App\Models;

class UserDTO
{
    public int $id;
    public string $email;
    public string $role;

    public function __construct(User $user)
    {
        $this->id = $user->id;
        $this->role = $user->role;
        $this->email = $user->email;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'role' => $this->role,
            'email' => $this->email,
        ];
    }
}
