<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$start = '2026-05-01';
$end = '2026-05-31';

$topMenus = \DB::table('order_details')
    ->join('menus', 'order_details.menu_id', '=', 'menus.id')
    ->join('orders', 'order_details.order_id', '=', 'orders.id')
    ->whereDate('orders.created_at', '>=', $start)
    ->whereDate('orders.created_at', '<=', $end)
    ->where('orders.payment_status', 'paid')
    ->select('menus.name', \DB::raw('SUM(order_details.quantity) as total_sold'))
    ->groupBy('menus.id', 'menus.name')
    ->orderByDesc('total_sold')
    ->limit(10)
    ->get();

echo "topMenus count: " . count($topMenus) . "\n";
foreach ($topMenus as $m) {
    echo "  {$m->name}: {$m->total_sold}\n";
}

$orders = App\Models\Order::with('orderDetails.menu')
    ->whereDate('created_at', '>=', $start)
    ->whereDate('created_at', '<=', $end)
    ->where('payment_status', 'paid')
    ->get();

echo "\nOrders count: " . count($orders) . "\n";
foreach ($orders as $o) {
    echo "  #{$o->id}: {$o->created_at} total={$o->total}\n";

    $dailyRevenue = $orders->groupBy(fn($o) => $o->created_at->format('Y-m-d'))
        ->map(fn($day) => $day->sum(fn($o) => $o->total + $o->tax));

    echo "  dailyRevenue:\n";
    foreach ($dailyRevenue as $date => $rev) {
        echo "    $date => $rev\n";
    }
}
