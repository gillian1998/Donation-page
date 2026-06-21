<?php

namespace App\Services;

use App\Models\Campaign;
use App\Repositories\ICampaignRepository;
use App\Repositories\CampaignRepository;

class CampaignService implements ICampaignService
{
    private ICampaignRepository $repository;

    public function __construct()
    {
        $this->repository = new CampaignRepository();
    }

    /**
     * @return Campaign[]
     */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function getAllPaginated(int $page = 1, int $limit = 10, bool $includeInactive = false, ?string $search = null): array
    {
        return $this->repository->getAllPaginated($page, $limit, $includeInactive, $search);
    }

    public function getById(int $id): ?Campaign
    {
        return $this->repository->getById($id);
    }

    public function create(Campaign $campaign): Campaign
    {
        return $this->repository->create($campaign);
    }

    public function update(Campaign $campaign): bool
    {
        return $this->repository->update($campaign);
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
