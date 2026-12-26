<?php

namespace App\Console\Commands;

use App\Enums\OrderStatus;
use App\Models\User;
use Illuminate\Console\Command;

class ImportOrders extends Command
{
    protected $signature = 'orders:import';

    protected $description = 'Importa 3 pedidos antiguos que ya se entregaron';

    public function handle(): int
    {
        $user = User::findOrFail(3);

        $orders = [
            ['tracking_number' => 'OLD-1', 'shipped_at' => '2025-03-04'],
            ['tracking_number' => 'OLD-2', 'shipped_at' => '2025-03-11'],
            ['tracking_number' => 'OLD-3', 'shipped_at' => '2025-04-02'],
        ];

        foreach ($orders as $data) {
            $user->orders()->forceCreate([
                'status' => OrderStatus::Shipped,
                'total' => 1500,
                'tracking_number' => $data['tracking_number'],
                'shipped_at' => $data['shipped_at'],
                'status_changed_at' => $data['shipped_at'],
            ]);
        }

        $this->info('Pedidos importados: 3');

        return self::SUCCESS;
    }
}
