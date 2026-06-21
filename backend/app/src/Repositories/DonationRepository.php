<?php

namespace App\Repositories;

use App\Models\Donation;
use App\Services\Database;

class DonationRepository implements IDonationRepository
{
    private const TABLE = 'donations';

    /**
     * @return Donation[]
     */
    public function getAll(): array
    {
        $pdo = Database::connect();
        $stmt = $pdo->query('SELECT * FROM ' . self::TABLE);
        $donations = [];

        foreach ($stmt->fetchAll() as $row) {
            $donations[] = new Donation($row);
        }

        return $donations;
    }

    public function getById(int $id): ?Donation
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare('SELECT * FROM ' . self::TABLE . ' WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        return $row ? new Donation($row) : null;
    }

    /**
     * Get all donations by donor email (for "my donations" page)
     * @return Donation[]
     */
    public function getByEmail(string $email): array
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare('SELECT * FROM ' . self::TABLE . ' WHERE donor_email = ? ORDER BY created_at DESC');
        $stmt->execute([$email]);
        $donations = [];

        foreach ($stmt->fetchAll() as $row) {
            $donations[] = new Donation($row);
        }

        return $donations;
    }

    /**
     * Get all donations for a specific campaign
     * @return Donation[]
     */
    public function getByCampaignId(int $campaignId): array
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare('SELECT * FROM ' . self::TABLE . ' WHERE campaign_id = ? ORDER BY created_at DESC');
        $stmt->execute([$campaignId]);
        $donations = [];

        foreach ($stmt->fetchAll() as $row) {
            $donations[] = new Donation($row);
        }

        return $donations;
    }

    /**
     * Get paginated donations
     */
    public function getAllPaginated(int $page = 1, int $limit = 10, ?int $campaignId = null): array
    {
        $pdo = Database::connect();

        // Build query
        $whereClause = '';
        $params = [];
        if ($campaignId !== null) {
            $whereClause = 'WHERE campaign_id = ?';
            $params[] = $campaignId;
        }

        // Get total count
        $countStmt = $pdo->prepare('SELECT COUNT(*) as total FROM ' . self::TABLE . ' ' . $whereClause);
        $countStmt->execute($params);
        $total = $countStmt->fetch()['total'];

        // Calculate offset
        $offset = ($page - 1) * $limit;

        // Get paginated results
        $query = 'SELECT * FROM ' . self::TABLE . ' ' . $whereClause . ' ORDER BY created_at DESC LIMIT ' . $limit . ' OFFSET ' . $offset;
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $donations = [];

        foreach ($stmt->fetchAll() as $row) {
            $donations[] = new Donation($row);
        }

        return [
            'data' => $donations,
            'pagination' => [
                'page' => $page,
                'limit' => $limit,
                'total' => (int)$total
            ]
        ];
    }

    public function create(Donation $donation): Donation
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare(
            'INSERT INTO ' . self::TABLE . ' (campaign_id, donor_name, donor_email, amount, message, mollie_payment_id, status, created_at) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );

        $stmt->execute([
            $donation->campaign_id,
            $donation->donor_name,
            $donation->donor_email,
            $donation->amount,
            $donation->message,
            $donation->mollie_payment_id,
            $donation->status,
            $donation->created_at->format('Y-m-d H:i:s'),
        ]);

        $donation->id = (int)$pdo->lastInsertId();
        return $donation;
    }

    public function update(Donation $donation): bool
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare(
            'UPDATE ' . self::TABLE . ' 
             SET campaign_id = ?, donor_name = ?, donor_email = ?, amount = ?, message = ?, mollie_payment_id = ?, status = ? 
             WHERE id = ?'
        );

        return $stmt->execute([
            $donation->campaign_id,
            $donation->donor_name,
            $donation->donor_email,
            $donation->amount,
            $donation->message,
            $donation->mollie_payment_id,
            $donation->status,
            $donation->id,
        ]);
    }

    public function delete(int $id): bool
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare('DELETE FROM ' . self::TABLE . ' WHERE id = ?');
        return $stmt->execute([$id]);
    }
}
