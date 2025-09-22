<?php

namespace App\Repositories;

use App\Models\Lead;

class LeadRepository
{
    public function createForTenant(int $tenantId, array $data): Lead
    {
        $data['tenant_id'] = $tenantId;
        return Lead::create($data);
    }

    public function listWithMediaByTenant(int $tenantId)
    {
        return Lead::where('tenant_id',$tenantId)
            ->with('media')
            ->orderByDesc('id')
            ->get();
    }

    public function findByIdForTenant(int $id, int $tenantId): Lead
    {
        return Lead::where('tenant_id',$tenantId)->where('id',$id)->firstOrFail();
    }
}
