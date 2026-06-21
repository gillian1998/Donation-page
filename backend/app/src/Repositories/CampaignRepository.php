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
     * Get paginated campaigns.
     * By default only active campaigns are returned (public view); admins can pass
     * $includeInactive = true to also see inactive ones. An optional $search term
     * filters by title or description.
     */
    public function getAllPaginated(int $page = 1, int $limit = 10, bool $includeInactive = false, ?string $search = null): array
    {
        $pdo = Database::connect();

        // Build the WHERE clause dynamically from the active filter and optional search
        $conditions = [];
        $params = [];

        if (!$includeInactive) {
            $conditions[] = 'is_active = 1';
        }
        if ($search !== null && $search !== '') {
            // Two distinct placeholders: native prepared statements don't allow
            // reusing the same named placeholder twice in one query.
            $conditions[] = '(title LIKE :searchTitle OR description LIKE :searchDesc)';
            $params[':searchTitle'] = '%' . $search . '%';
            $params[':searchDesc'] = '%' . $search . '%';
        }
        $whereSql = $conditions ? (' WHERE ' . implode(' AND ', $conditions)) : '';

        // Count total matching rows (for pagination metadata)
        $countStmt = $pdo->prepare('SELECT COUNT(*) as total FROM ' . self::TABLE . $whereSql);
        $countStmt->execute($params);
        $total = (int)$countStmt->fetch()['total'];

        // Calculate database OFFSET based on page number (page 2, limit 10 => offset 10)
        $offset = ($page - 1) * $limit;

        // Fetch the requested page, newest first. LIMIT/OFFSET are integers so they are safe to inline.
        $sql = 'SELECT * FROM ' . self::TABLE . $whereSql . ' ORDER BY created_at DESC LIMIT ' . (int)$limit . ' OFFSET ' . (int)$offset;
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        $campaigns = [];
        foreach ($stmt->fetchAll() as $row) {
            $campaigns[] = new Campaign($row);
        }

        // Return data with pagination metadata for the frontend to build page controls
        return [
            'data' => $campaigns,
            'pagination' => [
                'page' => $page,
                'limit' => $limit,
                'total' => $total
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
             SET title = ?, description = ?, goal_amount = ?, current_amount = ?, image_url = ?, is_active = ?
             WHERE id = ?'
        );

        return $stmt->execute([
            $campaign->title,
            $campaign->description,
            $campaign->goal_amount,
            $campaign->current_amount,
            $campaign->image_url,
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