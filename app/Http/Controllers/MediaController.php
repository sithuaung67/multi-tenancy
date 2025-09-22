<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use App\Http\Requests\UploadMediaRequest;
use App\Repositories\LeadRepository;
use App\Repositories\MediaRepository;
use App\Services\MediaService;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function __construct(
        private LeadRepository $leads,
        private MediaRepository $mediaRepo,
        private MediaService $mediaService
    ) {}

    // POST /api/leads/{lead}/media
    public function store(UploadMediaRequest $request, int $lead)
    {
        $tenantId = (int) $request->attributes->get('tenant_id');
        $lead = $this->leads->findByIdForTenant($lead, $tenantId);

        $stored = $this->mediaService->storeForLead($lead, $request->file('files'), $tenantId);

        $payload = collect($stored)->map(function ($m) {
            $m->download_url = app(\App\Services\MediaService::class)->url($m);
            return $m;
        })->values();

        return ApiResponse::success(
            $payload,
            'Media files uploaded successfully',
            201
        );
    }

    // GET /api/media/{media}  -> stream (local), or redirect to signed URL (s3)
    public function show(int $media)
    {
        $tenantId = (int) request()->attributes->get('tenant_id');
        $item = $this->mediaRepo->findByIdForTenant($media, $tenantId);

        $disk = $item->disk ?? config('filesystems.default', 'local');
        $fs   = Storage::disk($disk);

        if (!$fs->exists($item->path)) {
            return ApiResponse::error('File not found', 404);
        }

        if ($disk === 's3') {
            $url = $fs->temporaryUrl($item->path, now()->addMinutes(10), [
                'ResponseContentDisposition' => "attachment; filename=\"{$item->original_name}\"",
                'ResponseContentType'        => $item->mime ?: 'application/octet-stream',
            ]);
            return redirect()->away($url);
        }

        $mime = $item->mime ?: ($fs->mimeType($item->path) ?? 'application/octet-stream');
        return $fs->download($item->path, $item->original_name, [
            'Content-Type'        => $mime,
            'Content-Disposition' => "attachment; filename=\"{$item->original_name}\"",
        ]);
    }

    // GET /api/media/{media}/info -> JSON metadata + safe download URL
    public function info(int $media)
    {
        $tenantId = (int) request()->attributes->get('tenant_id');
        $item = $this->mediaRepo->findByIdForTenant($media, $tenantId);

        $disk = $item->disk ?? config('filesystems.default', 'local');
        $fs   = Storage::disk($disk);

        if (!$fs->exists($item->path)) {
            return ApiResponse::error('File not found', 404);
        }

        $url = $disk === 's3'
            ? $fs->temporaryUrl($item->path, now()->addMinutes(10))
            : route('media.show', ['media' => $item->id]); // this one streams

        return ApiResponse::success([
            'id'            => $item->id,
            'original_name' => $item->original_name,
            'mime'          => $item->mime,
            'size'          => $item->size,
            'download_url'  => $url,
        ], 'Media information retrieved successfully', 200);
    }

}
