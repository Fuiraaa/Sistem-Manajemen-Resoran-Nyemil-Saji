<?php

namespace App\Livewire\Koki;

use Livewire\Component;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Menu;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Kitchen Display — Nyemil Saji')]
class KitchenDisplay extends Component
{
    public $pendingItems;
    public $cookingItems;
    public $finishedItems;

    public function mount()
    {
        $this->loadItems();
    }

    public function loadItems()
    {
        $this->pendingItems = OrderDetail::with('order.table', 'menu')
            ->where('status_koki', 'Pending')
            ->orderBy('created_at')
            ->get();
            
        $this->cookingItems = OrderDetail::with('order.table', 'menu')
            ->where('status_koki', 'Dimasak')
            ->orderBy('cook_started_at')
            ->get();
            
        $this->finishedItems = OrderDetail::with('order.table', 'menu')
            ->where('status_koki', 'Selesai')
            ->whereDate('cook_finished_at', today())
            ->orderBy('cook_finished_at', 'desc')
            ->limit(20)
            ->get();

        $this->syncOrderStatuses();
    }

    private function syncOrderStatuses()
    {
        $orderIds = collect()
            ->merge($this->pendingItems->pluck('order_id'))
            ->merge($this->cookingItems->pluck('order_id'))
            ->merge($this->finishedItems->pluck('order_id'))
            ->unique();

        $orders = Order::with('orderDetails')->whereIn('id', $orderIds)->get();

        foreach ($orders as $order) {
            $statuses = $order->orderDetails->pluck('status_koki')->unique();

            if ($order->status === 'Pending' && $statuses->contains('Dimasak')) {
                $order->update(['status' => 'Diproses']);
            }

            if (in_array($order->status, ['Pending', 'Diproses']) &&
                $statuses->count() === 1 &&
                $statuses->first() === 'Selesai') {
                $order->update(['status' => 'Selesai']);
            }
        }
    }

    public function startCooking($orderDetailId)
    {
        $item = OrderDetail::with('order')->find($orderDetailId);
        if ($item && $item->status_koki == 'Pending') {
            $item->update([
                'status_koki' => 'Dimasak',
                'cook_started_at' => now(),
            ]);

            // Update order status ke Diproses
            if ($item->order->status === 'Pending') {
                $item->order->update(['status' => 'Diproses']);
            }

            $this->loadItems();
            session()->flash('message', 'Memasak: ' . $item->menu->name);
        }
    }

    public function finishCooking($orderDetailId)
    {
        $item = OrderDetail::with('order')->find($orderDetailId);
        if ($item && $item->status_koki == 'Dimasak') {
            $item->update([
                'status_koki' => 'Selesai',
                'cook_finished_at' => now(),
            ]);

            // Cek apakah semua item di order ini sudah selesai dimasak
            $item->order->refresh();
            $item->order->load('orderDetails');
            $allDone = $item->order->orderDetails->every(fn($d) => $d->status_koki === 'Selesai');
            if ($allDone) {
                $item->order->update(['status' => 'Selesai']);
            }

            $this->loadItems();
            session()->flash('message', 'Selesai: ' . $item->menu->name);
        }
    }

    public function render()
    {
        $this->loadItems();
        return view('livewire.koki.kitchen-display');
    }
}
