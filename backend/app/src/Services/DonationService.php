<?php

namespace App\Services;

use App\Models\Donation;
use App\Repositories\IDonationRepository;
use App\Repositories\DonationRepository;
use App\Repositories\CampaignRepository;

class DonationService implements IDonationService
{
    private IDonationRepository $repository;
    private CampaignRepository $campaignRepository;

    public function __construct()
    {
        $this->repository = new DonationRepository();
        $this->campaignRepository = new CampaignRepository();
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

    public function getAllPaginated(int $page = 1, int $limit = 10, ?int $campaignId = null): array
    {
        return $this->repository->getAllPaginated($page, $limit, $campaignId);
    }

    public function create(Donation $donation): Donation
    {
        // Save the donation to database
        $created = $this->repository->create($donation);

        // After a successful donation, add the amount to the campaign's total
        // This keeps the campaign's current_amount in sync with donations received
        try {
            $campaign = $this->campaignRepository->getById($donation->campaign_id);
            if ($campaign) {
                // Increment campaign total by donation amount
                $campaign->current_amount += (float)$donation->amount;
                $this->campaignRepository->update($campaign);
            }
        } catch (\Exception $e) {
            // Log error but don't fail the donation - it's already saved
            error_log("DonationService: Failed to update campaign total - " . $e->getMessage());
        }

        return $created;
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
