<?php

namespace App\Repositories;

use App\Models\Campaign;

interface ICampaignRepository
{
    /**
     * @return Campaign[]
     */
    public function getAll(): array;

    public function getById(int $id): ?Campaign;

    public function create(Campaign $campaign): Campaign;

    public function update(Campaign $campaign): bool;

    public function delete(int $id): bool;
}