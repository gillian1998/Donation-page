<?php

namespace App\Repositories;

use App\Models\Campaign;
use App\Services\Database;

class CampaignRepository implements ICampaignRepository
{
    private const TABLE = 'campaigns';

    /**
     * @return Campaign[]
     */
    public function getAll(): array
    {
        $pdo = Database::connect();
        $stmt = $pdo->query('SELECT * FROM ' . self::TABLE);
        $campaigns = [];

        foreach ($stmt->fetchAll() as $row) {
            $campaigns[] = new Campaign($row);
        }

        return $campaigns;
    }

    public function getById(int $id): ?Campaign
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare('SELECT * FROM ' . self::TABLE . ' WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        return $row ? new Campaign($row) : null;
    }

    public function create(Campaign $campaign): Campaign
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare(
            'INSERT INTO ' . self::TABLE . ' (title, description, goal_amount, current_amount, created_at, is_active) 
             VALUES (?, ?, ?, ?, ?, ?)'
        );

        $stmt->execute([
            $campaign->title,
            $campaign->description,
            $campaign->goal_amount,
            $campaign->current_amount,
            $campaign->created_at->format('Y-m-d H:i:s'),
            (int)$campaign->is_active,
        ]);

        $campaign->id = (int)$pdo->lastInsertId();
        return $campaign;
    }

    public function update(Campaign $campaign): bool
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare(
            'UPDATE ' . self::TABLE . ' 
             SET title = ?, description = ?, goal_amount = ?, current_amount = ?, is_active = ? 
             WHERE id = ?'
        );

        return $stmt->execute([
            $campaign->title,
            $campaign->description,
            $campaign->goal_amount,
            $campaign->current_amount,
            (int)$campaign->is_active,
            $campaign->id,
        ]);
    }

    public function delete(int $id): bool
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare('DELETE FROM ' . self::TABLE . ' WHERE id = ?');
        return $stmt->execute([$id]);
    }
}