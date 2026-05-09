<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$c = new App\Livewire\Admin\Statistics();
echo "filterPeriod: " . $c->filterPeriod . "\n";
echo "startDate: " . $c->startDate . "\n";
echo "endDate: " . $c->endDate . "\n";
echo "stats count: " . count($c->stats) . "\n";
echo "topMenus count: " . count($c->topMenus) . "\n";
foreach ($c->topMenus as $m) {
    echo "  {$m->name}: {$m->total_sold}\n";
}
echo "peakHours count: " . count($c->peakHours) . "\n";
foreach ($c->peakHours as $h) {
    echo "  {$h->hour}:00 => {$h->count}\n";
}
echo "dailyRevenue count: " . count($c->dailyRevenue) . "\n";
foreach ($c->dailyRevenue as $date => $rev) {
    echo "  $date => $rev\n";
}
