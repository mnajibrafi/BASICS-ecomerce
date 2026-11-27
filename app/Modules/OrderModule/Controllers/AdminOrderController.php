<?php

namespace Modules\OrderModule\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\OrderModule\Enums\OrderStatus;
use Modules\OrderModule\Models\Order;
use Modules\OrderModule\Requests\UpdateOrderStatusRequest;
use Modules\OrderModule\Services\OrderService;

class AdminOrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = Order::query()
            ->with('user')
            ->when(
                $request->filled('status'),
                fn ($query) => $query->where('status', $request->string('status')->toString())
            )
            ->latest('ordered_at')
            ->paginate(15)
            ->withQueryString();
        $statuses = OrderStatus::cases();

        return view('admin.orders.index', compact('orders', 'statuses'));
    }

    public function show(Order $order): View
    {
        return view('admin.orders.show', [
            'order' => $order->load('user', 'items', 'statusHistories.changedBy'),
            'nextStatus' => $order->status->next(),
        ]);
    }

    public function updateStatus(
        UpdateOrderStatusRequest $request,
        Order $order,
        OrderService $orderService
    ): JsonResponse|RedirectResponse {
        $validated = $request->validated();
        $updatedOrder = $orderService->updateStatus(
            $order,
            OrderStatus::from($validated['status']),
            $request->user()->id,
            $validated['notes'] ?? null
        );

        return $request->expectsJson()
            ? response()->json($updatedOrder)
            : redirect()->route('admin.orders.show', $order)->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
