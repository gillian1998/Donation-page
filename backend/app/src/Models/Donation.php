<?php

namespace App\Models;

use DateTime;

class Donation
{
    public ?int $id;
    public int $campaign_id;
    public string $donor_name;
    public string $donor_email;
    public float $amount;
    public ?string $message;
    public ?string $mollie_payment_id;
    public string $status;
    public DateTime $created_at;

    public function __construct(array $data = [])
    {
        $this->id = $data['id'] ?? null;
        $this->campaign_id = $data['campaign_id'] ?? 0;
        $this->donor_name = $data['donor_name'] ?? '';
        $this->donor_email = $data['donor_email'] ?? '';
        $this->amount = $data['amount'] ?? 0.0;
        $this->message = $data['message'] ?? null;
        $this->mollie_payment_id = $data['mollie_payment_id'] ?? null;
        $this->status = $data['status'] ?? 'pending';
        $this->created_at = new DateTime($data['created_at'] ?? 'now');
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'campaign_id' => $this->campaign_id,
            'donor_name' => $this->donor_name,
            'donor_email' => $this->donor_email,
            'amount' => $this->amount,
            'message' => $this->message,
            'mollie_payment_id' => $this->mollie_payment_id,
            'status' => $this->status,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
        ];
    }
}