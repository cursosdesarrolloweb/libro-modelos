<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'pending' => Order::pending()->count(),
            'paid' => Order::paid()->count(),
            'toShip' => Order::where('status', 'paid')
                ->whereNull('tracking_number')
                ->count(),
        ]);
    }
}
