<?php

namespace App\Livewire\Kasir;

use Livewire\Component;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class PaymentProcess extends Component
{
    public $orders;
    public $selectedOrder;
    public $paymentMethod = 'Tunai';
    public $amountPaid = 0;
    public $change = 0;

    public function mount()
    {
        $this->loadOrders();
    }

    public function loadOrders()
    {
        $this->orders = Order::with('table', 'orderDetails.menu')
            ->whereIn('status', ['Selesai'])
            ->where('payment_status', 'unpaid')
            ->orderBy('created_at', 'desc')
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
    }

    public function render()
    {
        return view('livewire.kasir.payment-process');
    }
}