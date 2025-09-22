<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\Media;
use App\Repositories\MediaRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaService
{
    public function __construct(private MediaRepository $mediaRepo) {}

    /**
     * @param Lead $lead
     * @param UploadedFile[] $files
     * @param int $tenantId
     * @return Media[]
     */
    public function storeForLead(Lead $lead, array $files, int $tenantId): array
    {
        $disk = config('filesystems.default', 'local');
        $out = [];

        foreach ($files as $file) {
            $ext = $file->getClientOriginalExtension();
            $uuid = (string) Str::uuid();
            $path = "tenants/{$tenantId}/leads/{$lead->id}/{$uuid}.{$ext}";

            Storage::disk($disk)->put($path, file_get_contents($file->getRealPath()));

            $out[] = $this->mediaRepo->createForTenant($tenantId, [
                'lead_id'       => $lead->id,
                'disk'          => $disk,
                'path'          => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime'          => $file->getClientMimeType(),
                'size'          => $file->getSize(),
            ]);
        }

        return $out;
    }

    public function url(Media $media): string
    {
        $disk = $media->disk ?? config('filesystems.default', 'local');
        if ($disk === 's3') {
            return Storage::disk('s3')->temporaryUrl($media->path, now()->addMinutes(10));
        }
        return route('media.show', ['media' => $media->id]);
    }
}
