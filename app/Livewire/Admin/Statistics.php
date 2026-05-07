<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Order;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Statistik — Nyemil Saji')]
class Statistics extends Component
{
    public $startDate;
    public $endDate;
    public $topMenus = [];
    public $peakHours = [];
    public $stats = [];

    public function mount()
    {
        $this->startDate = Carbon::now()->startOfMonth()->format('Y-m-d');
        $this->endDate   = Carbon::now()->endOfMonth()->format('Y-m-d');
        $this->generateStats();
    }

    public function generateStats()
    {
        $this->validate([
            'startDate' => 'required|date',
            'endDate'   => 'required|date|after_or_equal:startDate',
        ]);

        $orders = Order::with('orderDetails.menu')
            ->whereBetween('created_at', [$this->startDate, $this->endDate])
            ->where('payment_status', 'paid')
            ->get();

        // Top 10 Menus
        $this->topMenus = \DB::table('order_details')
            ->join('menus', 'order_details.menu_id', '=', 'menus.id')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->whereBetween('orders.created_at', [$this->startDate, $this->endDate])
            ->where('orders.payment_status', 'paid')
            ->select('menus.name', \DB::raw('SUM(order_details.quantity) as total_sold'))
            ->groupBy('menus.id', 'menus.name')
            ->orderByDesc('total_sold')
            ->limit(10)
            ->get();

        // Peak Hours
        $this->peakHours = Order::whereBetween('created_at', [$this->startDate, $this->endDate])
            ->where('payment_status', 'paid')
            ->select(\DB::raw('HOUR(created_at) as hour'), \DB::raw('COUNT(*) as count'))
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();

        // Stats Summary
        $this->stats = [
            'total_revenue' => $orders->sum('total') + $orders->sum('tax'),
            'total_orders'  => $orders->count(),
            'avg_cook_time' => \DB::table('order_details')
                ->join('orders', 'order_details.order_id', '=', 'orders.id')
                ->whereBetween('orders.created_at', [$this->startDate, $this->endDate])
                ->whereNotNull('cook_finished_at')
                ->select(\DB::raw('AVG(TIMESTAMPDIFF(minute, cook_started_at, cook_finished_at)) as avg_time'))
                ->first()->avg_time ?? 0,
        ];
    }

    public function render()
    {
        return view('livewire.admin.statistics');
    }
}
