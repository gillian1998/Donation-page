<?php

namespace App\Services;

use App\Models\Donation;
use App\Repositories\IDonationRepository;
use App\Repositories\DonationRepository;

class DonationService implements IDonationService
{
    private IDonationRepository $repository;

    public function __construct()
    {
        $this->repository = new DonationRepository();
    }

    /** @return Donation[] */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function getById(int $id): ?Donation
    {
        return $this->repository->getById($id);
    }

    /** @return Donation[] */
    public function getByCampaignId(int $campaignId): array
    {
        return $this->repository->getByCampaignId($campaignId);
    }

    /** @return Donation[] */
    public function getByEmail(string $email): array
    {
        return $this->repository->getByEmail($email);
    }

    public function create(Donation $donation): Donation
    {
        return $this->repository->create($donation);
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
