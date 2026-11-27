<?php
namespace Modules\OrderModule\Events;

use Modules\OrderModule\Models\Order;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
class OrderCreated
{
    use Dispatchable, SerializesModels;
    public function __construct(
        public Order $order
    ) {
    }
}