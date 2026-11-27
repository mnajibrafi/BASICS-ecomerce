<?php

namespace Modules\CustomerModule\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\View\View;
use Modules\CatalogModule\Models\Category;
use Modules\CatalogModule\Models\Product;
use Modules\OrderModule\Enums\OrderStatus;
use Modules\OrderModule\Models\Order;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $statistics = [
            'totalProducts' => Product::query()->count(),
            'totalCategories' => Category::query()->count(),
            'newOrders' => Order::query()->where('status', OrderStatus::MenungguPembayaran)->count(),
            'completedOrders' => Order::query()->where('status', OrderStatus::SudahSampai)->count(),
        ];

        return view('admin.dashboard', compact('statistics'));
    }
}
