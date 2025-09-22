<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use App\Http\Requests\StoreLeadRequest;
use App\Repositories\LeadRepository;
use App\Services\LeadService;
use App\Services\MediaService;

class LeadController extends Controller
{
    public function __construct(
        private LeadRepository $leads,
        private LeadService $leadService,
        private MediaService $mediaService
    ) {}

    // POST /api/leads
    public function store(StoreLeadRequest $request)
    {
        $tenantId = (int) $request->attributes->get('tenant_id');
        $lead = $this->leadService->create($request->validated(), $tenantId);
        return ApiResponse::success(
            $lead,
            'Lead information created successfully',
            201
        );
    }

    // GET /api/leads
    public function index()
    {
        $tenantId = (int) request()->attributes->get('tenant_id');
        $items = $this->leads->listWithMediaByTenant($tenantId);

        // attach download_url per media
        $items->each(function ($lead) {
            $lead->media->each(function ($m) {
                $m->download_url = app(\App\Services\MediaService::class)->url($m);
            });
        });

        return ApiResponse::success(
            $items,
            'Lead information retrieved successfully',
            200
        );
    }
}
