<?php

namespace App\Livewire\Koki;

use Livewire\Component;
use App\Models\OrderDetail;
use App\Models\Menu;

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
    }

    public function startCooking($orderDetailId)
    {
        $item = OrderDetail::find($orderDetailId);
        if ($item && $item->status_koki == 'Pending') {
            $item->update([
                'status_koki' => 'Dimasak',
                'cook_started_at' => now(),
            ]);
            $this->loadItems();
            session()->flash('message', 'Memasak: ' . $item->menu->name);
        }
    }

    public function finishCooking($orderDetailId)
    {
        $item = OrderDetail::find($orderDetailId);
        if ($item && $item->status_koki == 'Dimasak') {
            $item->update([
                'status_koki' => 'Selesai',
                'cook_finished_at' => now(),
            ]);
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
