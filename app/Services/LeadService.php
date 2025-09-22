<?php

namespace App\Services;

use App\Repositories\LeadRepository;

class LeadService
{
    public function __construct(private LeadRepository $leads) {}

    public function create(array $payload, int $tenantId)
    {
        return $this->leads->createForTenant($tenantId, $payload);
    }
}
