<?php

namespace App\Controllers;

use App\Models\Campaign;
use App\Services\ICampaignService;
use App\Services\CampaignService;
use App\Services\AuthService;
use App\Framework\Controller;

class CampaignController extends Controller
{
    private ICampaignService $campaignService;
    private AuthService $authService;

    public function __construct()
    {
        $this->campaignService = new CampaignService();
        // AuthService gives us access to requireAdmin()
        $this->authService = new AuthService();
    }

    public function getAll()
    {
        try {
            // Get pagination parameters from query string
            $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
            $limit = isset($_GET['limit']) ? max(1, min(100, (int)$_GET['limit'])) : 10;

            // Optional search filter (matches title/description)
            $search = isset($_GET['search']) ? trim($_GET['search']) : null;

            // Only admins may include inactive campaigns; the public always sees active only
            $includeInactive = false;
            if (isset($_GET['include_inactive']) && $_GET['include_inactive'] === 'true') {
                $includeInactive = $this->authService->isAdmin();
            }

            $result = $this->campaignService->getAllPaginated($page, $limit, $includeInactive, $search);
            return $this->sendSuccessResponse($result);
        } catch (\Exception $e) {
            return $this->sendErrorResponse('Failed to fetch campaigns', 500);
        }
    }

    public function getById($vars)
    {
        try {
            $campaign = $this->campaignService->getById((int)$vars['id']);

            if (!$campaign) {
                return $this->sendErrorResponse('Campaign not found', 404);
            }

            return $this->sendSuccessResponse($campaign);
        } catch (\Exception $e) {
            return $this->sendErrorResponse('Failed to fetch campaign', 500);
        }
    }

    public function create()
    {
        // Only admins can create campaigns
        $this->authService->requireAdmin();

        try {
            $data = $this->getPostData();

            if (!isset($data['title']) || !isset($data['goal_amount'])) {
                return $this->sendErrorResponse('Title and goal_amount are required', 400);
            }

            $campaign = new Campaign($data);
            $created = $this->campaignService->create($campaign);

            return $this->sendSuccessResponse($created, 201);
        } catch (\Exception $e) {
            error_log('Campaign creation error: ' . $e->getMessage());
            return $this->sendErrorResponse($e->getMessage(), 500);
        }
    }

    public function update($vars)
    {
        // Only admins can update campaigns
        $this->authService->requireAdmin();

        try {
            $campaign = $this->campaignService->getById((int)$vars['id']);

            if (!$campaign) {
                return $this->sendErrorResponse('Campaign not found', 404);
            }

            $data = $this->getPostData() ?? [];

            if (isset($data['title'])) $campaign->title = $data['title'];
            if (isset($data['description'])) $campaign->description = $data['description'];
            if (isset($data['goal_amount'])) $campaign->goal_amount = $data['goal_amount'];
            if (isset($data['current_amount'])) $campaign->current_amount = $data['current_amount'];
            if (isset($data['image_url'])) $campaign->image_url = $data['image_url'];
            if (isset($data['is_active'])) $campaign->is_active = $data['is_active'];

            $success = $this->campaignService->update($campaign);

            if (!$success) {
                return $this->sendErrorResponse('Failed to update campaign', 500);
            }

            return $this->sendSuccessResponse($campaign);
        } catch (\Exception $e) {
            return $this->sendErrorResponse('Failed to update campaign', 500);
        }
    }

    public function delete($vars)
    {
        // Only admins can delete campaigns
        $this->authService->requireAdmin();

        try {
            $campaign = $this->campaignService->getById((int)$vars['id']);

            if (!$campaign) {
                return $this->sendErrorResponse('Campaign not found', 404);
            }

            $success = $this->campaignService->delete((int)$vars['id']);

            if (!$success) {
                return $this->sendErrorResponse('Failed to delete campaign', 500);
            }

            return $this->sendSuccessResponse(['message' => 'Campaign deleted successfully']);
        } catch (\Exception $e) {
            return $this->sendErrorResponse('Failed to delete campaign', 500);
        }
    }
}
