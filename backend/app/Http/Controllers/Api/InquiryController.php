<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Services\ArchitectureCatalogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function __construct(
        private readonly ArchitectureCatalogService $catalog
    ) {}

    public function catalog(): JsonResponse
    {
        return response()->json([
            'projects' => $this->catalog->getProjects(),
            'news' => $this->catalog->getNews(),
            'store' => $this->catalog->getStoreItems(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'type' => ['nullable', 'in:consultation,store_order'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:2000'],
            'items' => ['nullable', 'array'],
        ]);

        $inquiry = Inquiry::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'type' => $validated['type'] ?? 'consultation',
            'subject' => $validated['subject'] ?? 'Architectural Inquiry',
            'message' => $validated['message'],
            'items_json' => $validated['items'] ?? null,
        ]);

        return response()->json([
            'status' => 'ok',
            'reference' => sprintf('ARC-%04d', $inquiry->id),
            'message' => 'Thank you. Your inquiry has been received by our studio.',
        ], 201);
    }
}
