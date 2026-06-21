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
        // Create the donation
        $created = $this->repository->create($donation);

        // Update the campaign's current_amount
        try {
            $campaign = $this->campaignRepository->getById($donation->campaign_id);
            if ($campaign) {
                error_log("DonationService: Before update - campaign_id: " . $campaign->id . ", current: " . $campaign->current_amount . ", adding: " . $donation->amount);
                $campaign->current_amount += (float)$donation->amount;
                error_log("DonationService: After calculation - new amount: " . $campaign->current_amount);

                $success = $this->campaignRepository->update($campaign);
                error_log("DonationService: Update result: " . ($success ? 'success' : 'failed'));
            }
        } catch (\Exception $e) {
            error_log("ERROR: Failed to update campaign amount: " . $e->getMessage());
            error_log("Stack trace: " . $e->getTraceAsString());
        }

        return $created;
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
