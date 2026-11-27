<?php
namespace Modules\OrderModule\Events;

use Modules\OrderModule\Models\Order;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
class OrderStatusChanged
{
    use Dispatchable, SerializesModels;
    public function __construct(
        public Order $order,
        public string $oldStatus,
        public string $newStatus
    ) {
    }
}
