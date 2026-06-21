<?php

namespace App\Controllers;

use App\Models\Donation;
use App\Services\IDonationService;
use App\Services\DonationService;
use App\Services\AuthService;
use App\Framework\Controller;

class DonationController extends Controller
{
    private IDonationService $donationService;
    private AuthService $authService;

    public function __construct()
    {
        $this->donationService = new DonationService();
        $this->authService = new AuthService();
    }

    // GET /donations — admin only, returns all donations (optionally filtered by campaign_id)
    public function getAll()
    {
        $this->authService->requireAdmin();

        try {
            // Get pagination parameters
            $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
            $limit = isset($_GET['limit']) ? max(1, min(100, (int)$_GET['limit'])) : 10;
            $campaignId = $_GET['campaign_id'] ?? null;

            // Get paginated results with optional campaign filter
            $result = $this->donationService->getAllPaginated($page, $limit, $campaignId ? (int)$campaignId : null);
            return $this->sendSuccessResponse($result);
        } catch (\Exception $e) {
            return $this->sendErrorResponse('Failed to fetch donations', 500);
        }
    }

    // GET /campaigns/{id}/donations — public, returns donations for a campaign
    public function getByCampaign($vars)
    {
        try {
            $donations = $this->donationService->getByCampaignId((int)$vars['id']);
            return $this->sendSuccessResponse(['donations' => $donations]);
        } catch (\Exception $e) {
            return $this->sendErrorResponse('Failed to fetch donations', 500);
        }
    }

    // POST /campaigns/{id}/donations — public, anyone can donate
    public function create($vars)
    {
        try {
            $data = $this->getPostData();

            if (empty($data['donor_name']) || empty($data['donor_email']) || empty($data['amount'])) {
                return $this->sendErrorResponse('donor_name, donor_email and amount are required', 400);
            }

            // Reject zero or negative amounts (and non-numeric values)
            if (!is_numeric($data['amount']) || (float)$data['amount'] <= 0) {
                return $this->sendErrorResponse('amount must be a positive number', 400);
            }

            $donation = new Donation($data);
            $donation->campaign_id = (int)$vars['id'];
            // Demo project: donations are marked paid directly. In a full implementation
            // this is where a Mollie payment would be created and the status set from its webhook.
            $donation->status = 'paid';

            $created = $this->donationService->create($donation);
            return $this->sendSuccessResponse($created, 201);
        } catch (\Exception $e) {
            return $this->sendErrorResponse('Failed to create donation', 500);
        }
    }

    // GET /donations/my — logged-in user sees their own donations (matched by email)
    public function getMy()
    {
        $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        $token = str_replace('Bearer ', '', $authHeader);

        if (empty($token)) {
            return $this->sendErrorResponse('Unauthorized', 401);
        }

        $user = $this->authService->getUserFromToken($token);

        if (!$user) {
            return $this->sendErrorResponse('Invalid or expired token', 401);
        }

        try {
            $donations = $this->donationService->getByEmail($user->email);
            return $this->sendSuccessResponse(['donations' => $donations]);
        } catch (\Exception $e) {
            return $this->sendErrorResponse('Failed to fetch donations', 500);
        }
    }

    // DELETE /donations/{id} — admin only
    public function delete($vars)
    {
        $this->authService->requireAdmin();

        try {
            $donation = $this->donationService->getById((int)$vars['id']);

            if (!$donation) {
                return $this->sendErrorResponse('Donation not found', 404);
            }

            $success = $this->donationService->delete((int)$vars['id']);

            if (!$success) {
                return $this->sendErrorResponse('Failed to delete donation', 500);
            }

            return $this->sendSuccessResponse(['message' => 'Donation deleted successfully']);
        } catch (\Exception $e) {
            return $this->sendErrorResponse('Failed to delete donation', 500);
        }
    }
}
