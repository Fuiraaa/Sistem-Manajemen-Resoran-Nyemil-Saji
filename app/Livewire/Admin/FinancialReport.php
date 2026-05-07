<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Order;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Laporan Keuangan — Nyemil Saji')]
class FinancialReport extends Component
{
    public $startDate;
    public $endDate;
    public $reportData = [];

    public function mount()
    {
        $this->startDate = Carbon::now()->startOfMonth()->format('Y-m-d');
        $this->endDate   = Carbon::now()->endOfMonth()->format('Y-m-d');
        $this->generateReport();
    }

    public function generateReport()
    {
        $this->validate([
            'startDate' => 'required|date',
            'endDate'   => 'required|date|after_or_equal:startDate',
        ]);

        $orders = Order::with('orderDetails.menu')
            ->whereBetween('created_at', [$this->startDate, $this->endDate])
            ->where('payment_status', 'paid')
            ->get();

        $totalRevenue = $orders->sum('total') + $orders->sum('tax');
        $totalTax     = $orders->sum('tax');

        $this->reportData = [
            'total_revenue' => $totalRevenue,
            'total_tax'     => $totalTax,
            'total_orders'  => $orders->count(),
            'average_order' => $orders->count() > 0 ? $totalRevenue / $orders->count() : 0,
        ];
    }

    public function exportExcel()
    {
        session()->flash('message', 'Fitur Export Excel akan segera tersedia.');
    }

    public function exportPdf()
    {
        session()->flash('message', 'Fitur Export PDF akan segera tersedia.');
    }

    public function render()
    {
        return view('livewire.admin.financial-report');
    }
}
