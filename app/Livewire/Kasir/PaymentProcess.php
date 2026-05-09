<?php

namespace App\Livewire\Kasir;

use Livewire\Component;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Menu;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Proses Pembayaran — Nyemil Saji')]
class PaymentProcess extends Component
{
    public $orders;
    public $selectedOrder;
    public $paymentMethod = 'Tunai';
    public $amountPaid = 0;
    public $change = 0;
    public $paidOrders;

    public function mount()
    {
        $this->loadOrders();
        $this->loadPaidOrders();
    }

    public function loadOrders()
    {
        $this->orders = Order::with('table', 'orderDetails.menu')
            ->whereIn('status', ['Selesai'])
            ->where('payment_status', 'unpaid')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function loadPaidOrders()
    {
        $this->paidOrders = Order::with('table')
            ->where('payment_status', 'paid')
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();
    }

    public function selectOrder($orderId)
    {
        $this->selectedOrder = Order::with('table', 'orderDetails.menu', 'payments')
            ->find($orderId);
        $this->amountPaid = $this->selectedOrder->total + $this->selectedOrder->tax;
    }

    public function updatedAmountPaid()
    {
        if ($this->selectedOrder) {
            $total = $this->selectedOrder->total + $this->selectedOrder->tax;
            $this->change = max(0, $this->amountPaid - $total);
        }
    }

    public function processPayment()
    {
        $this->validate([
            'paymentMethod' => 'required|in:Tunai,QRIS,Kartu',
            'amountPaid' => 'required|numeric|min:' . ($this->selectedOrder->total + $this->selectedOrder->tax),
        ]);

        DB::transaction(function () {
            Payment::create([
                'order_id' => $this->selectedOrder->id,
                'amount' => $this->selectedOrder->total + $this->selectedOrder->tax,
                'method' => $this->paymentMethod,
                'change_amount' => $this->change,
            ]);

            // Auto-reduce stock for each item
            foreach ($this->selectedOrder->orderDetails as $detail) {
                $menu = Menu::find($detail->menu_id);
                if ($menu) {
                    $menu->decrement('stock', $detail->quantity);
                }
            }

            $this->selectedOrder->update([
                'payment_status' => 'paid',
                'status' => 'Lunas',
            ]);

            // Update table status to Tersedia
            $this->selectedOrder->table->update(['status' => 'Tersedia']);
        });

        session()->flash('message', 'Pembayaran berhasil! Kembalian: Rp ' . number_format($this->change, 0, ',', '.'));
        $this->reset(['selectedOrder', 'amountPaid', 'change', 'paymentMethod']);
        $this->loadOrders();
        $this->loadPaidOrders();
    }

    public function render()
    {
        return view('livewire.kasir.payment-process');
    }
}