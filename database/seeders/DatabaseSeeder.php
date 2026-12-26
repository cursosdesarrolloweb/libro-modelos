<?php

namespace Database\Seeders;

use App\Models\Invoice;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        foreach ([1, 2, 3] as $number) {
            User::factory()->create(['name' => "Cliente {$number}", 'email' => "cliente{$number}@example.com"]);
        }

        // cliente, estado, importe en céntimos, ciudad, días desde el último cambio, seguimiento
        $orders = [
            [1, 'paid', 123450, 'Cádiz', 1, null],
            [1, 'paid', 1999, null, 5, null],
            [2, 'paid', 2500, 'Lugo', 4, null],
            [2, 'paid', 60000, 'Lugo', 1, null],
            [3, 'cancelled', 4999, 'Vigo', 2, null],
            [3, 'pending', 3500, 'Vigo', 10, null],
            [1, 'shipped', 8900, 'Cádiz', 6, 'ES-1007'],
        ];

        foreach ($orders as $order) {
            $this->order(...$order);
        }

        for ($number = 8; $number <= 50; $number++) {
            $this->order(3, 'shipped', $number * 100, 'Vigo', 20 + $number, 'ES-'.(1000 + $number));
        }

        Invoice::create(['order_id' => 1, 'number' => 'F-2026-001', 'total' => 123450]);
    }

    private function order(int $userId, string $status, int $total, ?string $city, int $days, ?string $trackingNumber): void
    {
        $date = now()->subDays($days);

        $id = DB::table('orders')->insertGetId([
            'user_id' => $userId,
            'status' => $status,
            'total' => $total,
            'shipping_address' => $city ? json_encode(['street' => 'Calle Mayor, 1', 'city' => $city]) : null,
            'tracking_number' => $trackingNumber,
            'status_changed_at' => $date,
            'shipped_at' => $trackingNumber ? $date : null,
            'created_at' => $date,
            'updated_at' => $date,
        ]);

        Order::findOrFail($id)->items()->create([
            'product_name' => 'Camiseta',
            'quantity' => 1 + $id % 3,
            'unit_price' => intdiv($total, 1 + $id % 3),
        ]);
    }
}
