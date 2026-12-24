<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FoodOrder;
use App\Services\CrispbarCatalogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(
        private readonly CrispbarCatalogService $catalog
    ) {}

    public function menu(): JsonResponse
    {
        return response()->json([
            'menu' => $this->catalog->getMenuItems(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:order,catering'],
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'delivery_mode' => ['nullable', 'string', 'max:40'],
            'address' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1200'],
            'items' => ['nullable', 'array'],
        ]);

        $total = 0;
        if (! empty($validated['items'])) {
            $total = collect($validated['items'])->sum(fn (array $i) => ((int) ($i['price'] ?? 0)) * ((int) ($i['qty'] ?? 1)));
        }

        $next = (FoodOrder::max('id') ?? 0) + 1;
        $code = sprintf('CRS-%04d', $next);

        $order = FoodOrder::create([
            'order_code' => $code,
            'type' => $validated['type'],
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'phone' => $validated['phone'] ?? null,
            'delivery_mode' => $validated['delivery_mode'] ?? ($validated['type'] === 'order' ? 'Delivery' : 'Catering'),
            'address' => $validated['address'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'total_amount' => $total,
            'items_json' => $validated['items'] ?? null,
            'status' => 'new',
        ]);

        return response()->json([
            'status' => 'ok',
            'order_code' => $order->order_code,
            'message' => $order->type === 'catering'
                ? "Permintaan catering diterima ({$order->order_code}). Tim Crispbar Purwokerto akan menghubungi Anda."
                : "Pesanan diterima ({$order->order_code}). Dapur kami segera menggoreng pesanan Anda!",
        ], 201);
    }
}
