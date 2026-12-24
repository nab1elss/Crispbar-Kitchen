<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FoodOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $orders = FoodOrder::latest()->get();

        return view('admin.dashboard', [
            'orders' => $orders,
            'stats' => [
                'total' => $orders->count(),
                'new_count' => $orders->where('status', 'new')->count(),
                'food_orders' => $orders->where('type', 'order')->count(),
                'catering' => $orders->where('type', 'catering')->count(),
            ],
        ]);
    }

    public function updateStatus(Request $request, FoodOrder $foodOrder): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,cooking,delivering,completed,cancelled'],
        ]);

        $foodOrder->update(['status' => $validated['status']]);

        return back()->with('status', "Status {$foodOrder->order_code} diperbarui menjadi {$validated['status']}.");
    }

    public function destroy(FoodOrder $foodOrder): RedirectResponse
    {
        $code = $foodOrder->order_code;
        $foodOrder->delete();

        return back()->with('status', "Data {$code} telah dihapus.");
    }
}
