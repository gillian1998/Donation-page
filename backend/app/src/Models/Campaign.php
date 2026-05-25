<?php

namespace App\Models;

use DateTime;

class Campaign
{
    public ?int $id;
    public string $title;
    public string $description;
    public float $goal_amount;
    public float $current_amount;
    public DateTime $created_at;
    public bool $is_active;

    public function __construct(array $data = [])
    {
        $this->id = $data['id'] ?? null;
        $this->title = $data['title'] ?? '';
        $this->description = $data['description'] ?? '';
        $this->goal_amount = $data['goal_amount'] ?? 0.0;
        $this->current_amount = $data['current_amount'] ?? 0.0;
        $this->created_at = new DateTime($data['created_at'] ?? 'now');
        $this->is_active = $data['is_active'] ?? false;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'goal_amount' => $this->goal_amount,
            'current_amount' => $this->current_amount,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'is_active' => $this->is_active,
        ];
    }
}
