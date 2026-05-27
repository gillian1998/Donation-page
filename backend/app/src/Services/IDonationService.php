<?php

namespace App\Services;

use App\Models\Donation;

interface IDonationService
{
    /** @return Donation[] */
    public function getAll(): array;

    public function getById(int $id): ?Donation;

    /** @return Donation[] */
    public function getByCampaignId(int $campaignId): array;

    /** @return Donation[] */
    public function getByEmail(string $email): array;

    public function create(Donation $donation): Donation;

    public function delete(int $id): bool;
}
