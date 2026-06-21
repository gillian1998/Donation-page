<?php

namespace App\Repositories;

use App\Models\Campaign;

interface ICampaignRepository
{
    /**
     * @return Campaign[]
     */
    public function getAll(): array;

    public function getAllPaginated(int $page = 1, int $limit = 10, bool $includeInactive = false, ?string $search = null): array;

    public function getById(int $id): ?Campaign;

    public function create(Campaign $campaign): Campaign;

    public function update(Campaign $campaign): bool;

    public function delete(int $id): bool;
}