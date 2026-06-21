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

    /**
     * Get paginated campaigns (only active ones for public view)
     * Filters out inactive campaigns so only live campaigns appear to donors
     */
    public function getAllPaginated(int $page = 1, int $limit = 10): array
    {
        $pdo = Database::connect();

        // Count total active campaigns (for pagination metadata)
        $countStmt = $pdo->query('SELECT COUNT(*) as total FROM ' . self::TABLE . ' WHERE is_active = 1');
        $total = $countStmt->fetch()['total'];

        // Calculate database OFFSET based on page number
        // Example: page 2 with limit 10 = offset 10 (skip first 10 rows)
        $offset = ($page - 1) * $limit;

        // Fetch active campaigns only, sorted by newest first, with limit and offset
        $stmt = $pdo->query('SELECT * FROM ' . self::TABLE . ' WHERE is_active = 1 ORDER BY created_at DESC LIMIT ' . $limit . ' OFFSET ' . $offset);
        $campaigns = [];

        foreach ($stmt->fetchAll() as $row) {
            $campaigns[] = new Campaign($row);
        }

        // Return data with pagination metadata for frontend to build page controls
        return [
            'data' => $campaigns,
            'pagination' => [
                'page' => $page,
                'limit' => $limit,
                'total' => (int)$total
            ]
        ];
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
            'INSERT INTO ' . self::TABLE . ' (title, description, goal_amount, current_amount, image_url, created_at)
             VALUES (?, ?, ?, ?, ?, ?)'
        );

        $stmt->execute([
            $campaign->title,
            $campaign->description,
            $campaign->goal_amount,
            $campaign->current_amount,
            $campaign->image_url,
            $campaign->created_at->format('Y-m-d H:i:s'),
        ]);

        $campaign->id = (int)$pdo->lastInsertId();
        return $campaign;
    }

    public function update(Campaign $campaign): bool
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare(
            'UPDATE ' . self::TABLE . '
             SET title = ?, description = ?, goal_amount = ?, current_amount = ?, image_url = ?
             WHERE id = ?'
        );

        return $stmt->execute([
            $campaign->title,
            $campaign->description,
            $campaign->goal_amount,
            $campaign->current_amount,
            $campaign->image_url,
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