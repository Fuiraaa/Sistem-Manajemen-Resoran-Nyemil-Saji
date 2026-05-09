<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Order;
use App\Models\OrderDetail;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;


#[Layout('layouts.app')]
#[Title('Laporan Keuangan — Nyemil Saji')]
class FinancialReport extends Component
{
    public $startDate;
    public $endDate;
    public $filterPeriod = 'bulan';
    public $reportData = [];
    public $chartLabels = [];
    public $chartValues = [];
    public $chartUnit = 'hari';

    public function mount()
    {
        $this->applyFilterPeriod();
        $this->generateReport();
    }

    public function updatedFilterPeriod()
    {
        $this->applyFilterPeriod();
        $this->generateReport();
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

    public function generateReport()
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

        $totalRevenue = $orders->sum('total') + $orders->sum('tax');
        $totalTax     = $orders->sum('tax');

        $this->reportData = [
            'total_revenue' => $totalRevenue,
            'total_tax'     => $totalTax,
            'total_orders'  => $orders->count(),
            'average_order' => $orders->count() > 0 ? $totalRevenue / $orders->count() : 0,
        ];

        $this->buildChartData($orders);
    }

    private function buildChartData($orders)
    {
        $start = Carbon::parse($this->startDate);
        $end   = Carbon::parse($this->endDate);

        $grouped = $orders->groupBy(fn($o) => $o->created_at->format('Y-m-d'))
            ->map(fn($day) => $day->sum(fn($o) => $o->total + $o->tax));

        if ($start->isSameDay($end)) {
            $this->chartUnit = 'jam';
            $this->chartLabels = [];
            $this->chartValues = [];
            for ($h = 0; $h < 24; $h++) {
                $label = str_pad($h, 2, '0', STR_PAD_LEFT) . ':00';
                $this->chartLabels[] = $label;
                $hourTotal = $orders->filter(fn($o) => $o->created_at->format('H:00') === $label)
                    ->sum(fn($o) => $o->total + $o->tax);
                $this->chartValues[] = $hourTotal;
            }
        } elseif ($start->isSameMonth($end) && $start->isSameYear($end)) {
            $this->chartUnit = 'hari';
            $this->chartLabels = [];
            $this->chartValues = [];
            $daysInMonth = $end->daysInMonth;
            for ($d = 1; $d <= $daysInMonth; $d++) {
                $this->chartLabels[] = (string) $d;
                $dayStr = $end->format('Y-m') . '-' . str_pad($d, 2, '0', STR_PAD_LEFT);
                $this->chartValues[] = $grouped->get($dayStr, 0);
            }
        } else {
            $this->chartUnit = 'bulan';
            $monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            $this->chartLabels = [];
            $this->chartValues = [];
            for ($m = 1; $m <= 12; $m++) {
                $this->chartLabels[] = $monthNames[$m - 1];
                $monthKey = $end->format('Y') . '-' . str_pad($m, 2, '0', STR_PAD_LEFT);
                $monthTotal = $orders->filter(fn($o) => $o->created_at->format('Y-m') === $monthKey)
                    ->sum(fn($o) => $o->total + $o->tax);
                $this->chartValues[] = $monthTotal;
            }
        }
    }

    private function getPeriodLabel()
    {
        $start = Carbon::parse($this->startDate)->format('d/m/Y');
        $end   = Carbon::parse($this->endDate)->format('d/m/Y');
        return $start === $end ? $start : "$start — $end";
    }

    private function getOrderData()
    {
        return Order::with('table', 'orderDetails.menu')
            ->whereDate('created_at', '>=', $this->startDate)
            ->whereDate('created_at', '<=', $this->endDate)
            ->where('payment_status', 'paid')
            ->orderBy('created_at')
            ->get();
    }

    public function exportExcel()
    {
        $orders = $this->getOrderData();
        $period = $this->getPeriodLabel();

        $csv = "LAPORAN KEUANGAN NYEMIL SAJI\n";
        $csv .= "Periode: $period\n\n";
        $csv .= "No,Order,Meja,Item,Total,Pajak,Grand Total,Tanggal\n";

        $no = 1;
        foreach ($orders as $order) {
            $items = $order->orderDetails->map(fn($d) => $d->quantity . 'x ' . $d->menu->name)->implode('; ');
            $csv .= implode(',', [
                $no++,
                $order->order_number,
                'Meja ' . ($order->table->number ?? '-'),
                '"' . $items . '"',
                number_format($order->total, 0, ',', '.'),
                number_format($order->tax, 0, ',', '.'),
                number_format($order->total + $order->tax, 0, ',', '.'),
                $order->created_at->format('d/m/Y H:i'),
            ]) . "\n";
        }

        $csv .= "\nRINGKASAN\n";
        $csv .= "Total Pendapatan,Rp " . number_format($orders->sum('total') + $orders->sum('tax'), 0, ',', '.') . "\n";
        $csv .= "Total Pajak,Rp " . number_format($orders->sum('tax'), 0, ',', '.') . "\n";
        $csv .= "Total Order," . $orders->count() . "\n";

        $filename = 'laporan-keuangan-' . $this->startDate . '-sd-' . $this->endDate . '.csv';

        return response()->streamDownload(function () use ($csv) {
            echo $csv;
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    public function exportPdf()
    {
        $orders = $this->getOrderData();
        $period = $this->getPeriodLabel();
        $totalRevenue = $orders->sum('total') + $orders->sum('tax');
        $totalTax = $orders->sum('tax');

        $html = view('exports.financial-report-pdf', [
            'orders' => $orders,
            'period' => $period,
            'totalRevenue' => $totalRevenue,
            'totalTax' => $totalTax,
            'totalOrders' => $orders->count(),
            'averageOrder' => $orders->count() > 0 ? $totalRevenue / $orders->count() : 0,
            'startDate' => $this->startDate,
            'endDate' => $this->endDate,
        ])->render();

        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = 'laporan-keuangan-' . $this->startDate . '-sd-' . $this->endDate . '.pdf';

        return response()->streamDownload(function () use ($dompdf) {
            echo $dompdf->output();
        }, $filename);
    }

    public function render()
    {
        return view('livewire.admin.financial-report');
    }
}
