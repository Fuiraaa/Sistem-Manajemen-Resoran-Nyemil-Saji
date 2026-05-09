<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Menu;
use App\Models\Table;
use App\Models\Order;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Dashboard Admin — Nyemil Saji')]
class Dashboard extends Component
{
    public $totalMenus;
    public $menus;
    public $threshold = 10;
    public $alertCount = 0;
    public $warningCount = 0;
    public $totalTables;

    // Stats properties
    public $startDate;
    public $endDate;
    public $filterPeriod = 'bulan';
    public $topMenus = [];
    public $peakHours = [];
    public $stats = [];
    public $recentTransactions;

    public function mount()
    {
        $this->threshold = (int) session('low_stock_threshold', 10);
        $this->applyFilterPeriod();
    }

    public function loadData()
    {
        $this->totalMenus = Menu::count();
        $this->totalTables = Table::count();

        $this->menus = Menu::with('category')
            ->orderBy('stock')
            ->get()
            ->map(function ($menu) {
                $stock = (int) $menu->stock;
                $threshold = $this->threshold;
                if ($stock <= $threshold) {
                    $menu->stock_class = 'danger';
                    $menu->stock_icon = 'fa-circle-exclamation';
                } elseif ($stock <= $threshold + 5) {
                    $menu->stock_class = 'warning';
                    $menu->stock_icon = 'fa-triangle-exclamation';
                } else {
                    $menu->stock_class = 'safe';
                    $menu->stock_icon = 'fa-circle-check';
                }
                return $menu;
            });

        $this->alertCount = $this->menus->where('stock_class', 'danger')->count();
        $this->warningCount = $this->menus->where('stock_class', 'warning')->count();

        $this->recentTransactions = \App\Models\Order::with('table')
            ->where('payment_status', 'paid')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
    }

    public function updatedFilterPeriod()
    {
        $this->applyFilterPeriod();
        $this->generateStats();
    }

    public function generateStats()
    {
        $this->validate([
            'startDate' => 'required|date',
            'endDate'   => 'required|date|after_or_equal:startDate',
        ]);

        $orders = Order::with('orderDetails.menu')
            ->whereDate('created_at', '>=', $this->startDate)
            ->whereDate('created_at', '<=', $this->endDate)
            ->where('payment_status', 'paid')
            ->get();

        $this->topMenus = \DB::table('order_details')
            ->join('menus', 'order_details.menu_id', '=', 'menus.id')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->whereDate('orders.created_at', '>=', $this->startDate)
            ->whereDate('orders.created_at', '<=', $this->endDate)
            ->where('orders.payment_status', 'paid')
            ->select('menus.name', \DB::raw('SUM(order_details.quantity) as total_sold'))
            ->groupBy('menus.id', 'menus.name')
            ->orderByDesc('total_sold')
            ->limit(10)
            ->get();

        $this->peakHours = Order::whereDate('created_at', '>=', $this->startDate)
            ->whereDate('created_at', '<=', $this->endDate)
            ->where('payment_status', 'paid')
            ->select(\DB::raw('HOUR(created_at) as hour'), \DB::raw('COUNT(*) as count'))
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();

        $this->stats = [
            'total_revenue' => $orders->sum('total') + $orders->sum('tax'),
            'total_orders'  => $orders->count(),
            'avg_cook_time' => \DB::table('order_details')
                ->join('orders', 'order_details.order_id', '=', 'orders.id')
                ->whereDate('orders.created_at', '>=', $this->startDate)
                ->whereDate('orders.created_at', '<=', $this->endDate)
                ->whereNotNull('cook_finished_at')
                ->select(\DB::raw('AVG(TIMESTAMPDIFF(minute, cook_started_at, cook_finished_at)) as avg_time'))
                ->first()->avg_time ?? 0,
        ];
    }

    private function applyFilterPeriod()
    {
        if ($this->filterPeriod === 'custom') {
            return;
        }
        switch ($this->filterPeriod) {
            case 'hari':
                $this->startDate = Carbon::now()->format('Y-m-d');
                $this->endDate   = Carbon::now()->format('Y-m-d');
                break;
            case 'tahun':
                $this->startDate = Carbon::now()->startOfYear()->format('Y-m-d');
                $this->endDate   = Carbon::now()->endOfYear()->format('Y-m-d');
                break;
            case 'bulan':
            default:
                $this->startDate = Carbon::now()->startOfMonth()->format('Y-m-d');
                $this->endDate   = Carbon::now()->endOfMonth()->format('Y-m-d');
                break;
        }
    }

    public function render()
    {
        $this->loadData();
        $this->generateStats();
        return view('livewire.admin.dashboard');
    }
}
