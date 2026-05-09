<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Check all orders with payment status
echo "=== ALL ORDERS ===\n";
$orders = App\Models\Order::orderBy('created_at')->get();
foreach ($orders as $o) {
    echo "  #{$o->id}: created={$o->created_at} status={$o->status} payment={$o->payment_status} total={$o->total}\n";
}

echo "\n=== PAID ORDERS ===\n";
$paid = App\Models\Order::where('payment_status', 'paid')->get();
echo "Count: " . $paid->count() . "\n";
foreach ($paid as $o) {
    echo "  #{$o->id}: created={$o->created_at} total={$o->total}\n";
}

echo "\n=== ALL PAYMENTS ===\n";
$payments = App\Models\Payment::all();
echo "Count: " . $payments->count() . "\n";
foreach ($payments as $p) {
    echo "  #{$p->id}: order_id={$p->order_id} amount={$p->amount} method={$p->method}\n";
}
