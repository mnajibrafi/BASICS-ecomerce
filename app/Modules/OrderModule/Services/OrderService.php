<?php

namespace Modules\OrderModule\Services;

use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Modules\CatalogModule\Models\Product;
use Modules\CustomerModule\Models\Address;
use Modules\OrderModule\Enums\OrderStatus;
use Modules\OrderModule\Events\OrderCreated;
use Modules\OrderModule\Events\OrderStatusChanged;
use Modules\OrderModule\Models\CartItem;
use Modules\OrderModule\Models\Order;
use Modules\OrderModule\Models\OrderItem;
use Modules\OrderModule\Models\OrderStatusHistory;
use Modules\Shared\Contracts\ProductServiceInterface;

class OrderService
{
    public function __construct(
        private ProductServiceInterface $productService
    ) {
    }

    public function checkout(User $customer, Address $address, string $paymentMethod): Order
    {
        abort_unless($address->user_id === $customer->id, 404);

        $order = DB::transaction(function () use ($customer, $address, $paymentMethod): Order {
            $cartItems = CartItem::query()
                ->where('user_id', $customer->id)
                ->orderBy('product_id')
                ->lockForUpdate()
                ->get();

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Keranjang belanja masih kosong.',
                ]);
            }

            $order = Order::create([
                'user_id' => $customer->id,
                'order_number' => 'ORD-' . Str::upper(Str::random(12)),
                'total_amount' => '0.00',
                'status' => OrderStatus::MenungguPembayaran,
                'payment_method' => $paymentMethod,
                'shipping_address' => implode("\n", [
                    $address->recipient_name,
                    $address->phone,
                    $address->formattedAddress(),
                ]),
                'ordered_at' => now(),
            ]);

            $totalCents = 0;

            foreach ($cartItems as $cartItem) {
                $product = $this->productService->reserveForOrder(
                    $cartItem->product_id,
                    $cartItem->quantity
                );

                if ($product === null) {
                    $exception = new ModelNotFoundException();
                    $exception->setModel(Product::class, [$cartItem->product_id]);

                    throw $exception;
                }

                $priceCents = $this->toCents($product['price']);
                $subtotalCents = $priceCents * $cartItem->quantity;
                $totalCents += $subtotalCents;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product['id'],
                    'product_name' => $product['name'],
                    'price_at_purchase' => $this->fromCents($priceCents),
                    'quantity' => $cartItem->quantity,
                    'subtotal' => $this->fromCents($subtotalCents),
                ]);
            }

            $order->update(['total_amount' => $this->fromCents($totalCents)]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => OrderStatus::MenungguPembayaran->value,
                'notes' => 'Pesanan dibuat.',
                'changed_by' => $customer->id,
            ]);

            CartItem::query()->where('user_id', $customer->id)->delete();

            return $order->load('items', 'statusHistories');
        });

        event(new OrderCreated($order));

        return $order;
    }

    public function updateStatus(
        Order $order,
        OrderStatus $newStatus,
        int $changedBy,
        ?string $notes = null
    ): Order {
        [$updatedOrder, $oldStatus] = DB::transaction(function () use ($order, $newStatus, $changedBy, $notes): array {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);
            $oldStatus = $lockedOrder->status;

            if (!$oldStatus->canTransitionTo($newStatus)) {
                throw ValidationException::withMessages([
                    'status' => "Status pesanan hanya dapat dilanjutkan ke status berikutnya.",
                ]);
            }

            $lockedOrder->update(['status' => $newStatus]);
            OrderStatusHistory::create([
                'order_id' => $lockedOrder->id,
                'status' => $newStatus->value,
                'notes' => $notes,
                'changed_by' => $changedBy,
            ]);

            return [$lockedOrder->load('statusHistories'), $oldStatus];
        });

        event(new OrderStatusChanged($updatedOrder, $oldStatus->value, $newStatus->value));

        return $updatedOrder;
    }

    private function toCents(string $amount): int
    {
        [$whole, $fraction] = array_pad(explode('.', $amount, 2), 2, '0');
        $fraction = str_pad(substr($fraction, 0, 2), 2, '0');

        return ((int) $whole * 100) + (int) $fraction;
    }

    private function fromCents(int $amount): string
    {
        return intdiv($amount, 100) . '.' . str_pad((string) ($amount % 100), 2, '0', STR_PAD_LEFT);
    }
}
