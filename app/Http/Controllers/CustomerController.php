<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(): View
    {
        $users = User::whereHas('orders', fn (Builder $query) => $query
            ->where('status', OrderStatus::Paid)
            ->whereNull('tracking_number')
        )->get();

        return view('customers.index', ['users' => $users]);
    }
}
