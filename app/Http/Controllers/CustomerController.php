<?php

namespace App\Http\Controllers;

use App\Models\Builders\OrderBuilder;
use App\Models\User;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(): View
    {
        $users = User::whereHas(
            'orders', fn (OrderBuilder $orders) => $orders->readyToShip()
        )->withCount('ordersToShip')->get();

        return view('customers.index', ['users' => $users]);
    }
}
