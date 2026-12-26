<?php

namespace App\Console\Commands;

use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Console\Command;

class CancelUnpaidOrders extends Command
{
    protected $signature = 'orders:cancel-unpaid';

    protected $description = 'Cancela los pedidos que llevan 7 días sin pagar';

    public function handle(): int
    {
        $cancelled = Order::pending()
            ->where('created_at', '<', now()->subDays(7))
            ->update([
                'status' => OrderStatus::Cancelled,
                'status_changed_at' => now(),
            ]);

        $this->info("Pedidos cancelados: {$cancelled}");

        return self::SUCCESS;
    }
}
