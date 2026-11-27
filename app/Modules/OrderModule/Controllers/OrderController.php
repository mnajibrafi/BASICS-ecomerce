<?php

namespace Modules\OrderModule\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Modules\OrderModule\Models\Order;
use Modules\OrderModule\Requests\CheckoutRequest;
use Modules\OrderModule\Services\OrderService;

class OrderController extends Controller
{
    public function index(Request $request): JsonResponse|View
    {
        $orders = $request->user()->orders()
            ->with('items', 'statusHistories')
            ->latest('ordered_at')
            ->paginate(10);

        return $request->expectsJson()
            ? response()->json($orders)
            : view('orders.index', compact('orders'));
    }

    public function show(Request $request, Order $order): JsonResponse|View
    {
        $order = $request->user()->orders()
            ->with('items', 'statusHistories')
            ->findOrFail($order->id);

        return $request->expectsJson()
            ? response()->json($order)
            : view('orders.show', compact('order'));
    }

    public function create(Request $request): View
    {
        $addresses = $request->user()->addresses()->orderByDesc('is_default')->latest()->get();
        $cartItems = $request->user()->cartItems()->with('product')->orderBy('product_id')->get();

        return view('checkout.create', compact('addresses', 'cartItems'));
    }

    public function checkout(CheckoutRequest $request, OrderService $orderService): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();
        $customer = $request->user();
        $address = $customer->addresses()->findOrFail($validated['address_id']);
        $order = $orderService->checkout($customer, $address, $validated['payment_method']);

        return $request->expectsJson()
            ? response()->json($order, 201)
            : redirect()->route('orders.show', $order)->with('success', 'Pesanan berhasil dibuat.');
    }
}
