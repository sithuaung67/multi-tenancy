<?php

namespace App\Repositories;

use App\Models\Media;

class MediaRepository
{
    public function createForTenant(int $tenantId, array $data): Media
    {
        $data['tenant_id'] = $tenantId;
        return Media::create($data);
    }

    public function findByIdForTenant(int $id, int $tenantId): Media
    {
        return Media::where('tenant_id',$tenantId)->where('id',$id)->firstOrFail();
    }
}
