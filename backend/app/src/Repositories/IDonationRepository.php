<?php

namespace App\Repositories;

use App\Models\Donation;

interface IDonationRepository
{
    /**
     * @return Donation[]
     */
    public function getAll(): array;

    public function getById(int $id): ?Donation;

    /**
     * Get all donations for a specific campaign
     * @return Donation[]
     */
    public function getByCampaignId(int $campaignId): array;

    /** @return Donation[] */
    public function getByEmail(string $email): array;

    public function create(Donation $donation): Donation;

    public function update(Donation $donation): bool;

    public function delete(int $id): bool;
}
