<?php

namespace App\Console\Commands;

use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Console\Command;

class SendDailySummary extends Command
{
    protected $signature = 'orders:summary';

    protected $description = 'Muestra el resumen del día para el almacén';

    public function handle(): int
    {
        $orders = Order::where('status', OrderStatus::Paid)
            ->whereNull('tracking_number')
            ->oldest()->get();

        $this->info("Pedidos por enviar: {$orders->count()}");

        return self::SUCCESS;
    }
}
