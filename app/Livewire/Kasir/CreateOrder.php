<?php

namespace App\Livewire\Kasir;

use Livewire\Component;
use App\Models\Table;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Buat Order — Nyemil Saji')]
class CreateOrder extends Component
{
    public $tables;
    public $menus;
    public $selectedTable;
    public $orderItems  = [];
    public $total       = 0;
    public $tax         = 0;
    public $discount    = 0;
    public $grandTotal  = 0;
    public $activeCategory = '';

    public function mount()
    {
        $this->tables = Table::all();
        $this->menus = Menu::with('category')->get();
        $grouped = $this->menus->groupBy('category.name');
        $this->activeCategory = $grouped->keys()->first() ?? '';
    }

    public function addItem($menuId)
    {
        $menu = Menu::find($menuId);
        if (!$menu) return;

        $existing = collect($this->orderItems)->firstWhere('menu_id', $menuId);
        if ($existing) {
            $this->orderItems = collect($this->orderItems)->map(function ($item) use ($menuId) {
                if ($item['menu_id'] == $menuId) {
                    $item['quantity']++;
                    $item['subtotal'] = $item['quantity'] * $item['price'];
                }
                return $item;
            })->toArray();
        } else {
            $this->orderItems[] = [
                'menu_id'  => $menu->id,
                'name'     => $menu->name,
                'price'    => $menu->price,
                'quantity' => 1,
                'subtotal' => $menu->price,
            ];
        }
        $this->calculateTotal();
    }

    public function incrementItem($index)
    {
        if (isset($this->orderItems[$index])) {
            $this->orderItems[$index]['quantity']++;
            $this->orderItems[$index]['subtotal'] = $this->orderItems[$index]['quantity'] * $this->orderItems[$index]['price'];
            $this->calculateTotal();
        }
    }

    public function decrementItem($index)
    {
        if (isset($this->orderItems[$index])) {
            if ($this->orderItems[$index]['quantity'] <= 1) {
                $this->removeItem($index);
                return;
            }
            $this->orderItems[$index]['quantity']--;
            $this->orderItems[$index]['subtotal'] = $this->orderItems[$index]['quantity'] * $this->orderItems[$index]['price'];
            $this->calculateTotal();
        }
    }

    public function removeItem($index)
    {
        unset($this->orderItems[$index]);
        $this->orderItems = array_values($this->orderItems);
        $this->calculateTotal();
    }

    public function calculateTotal()
    {
        $this->total      = collect($this->orderItems)->sum('subtotal');
        $this->tax        = $this->total * 0.1;
        $this->grandTotal = $this->total + $this->tax - $this->discount;
    }

    public function saveOrder()
    {
        $this->validate([
            'selectedTable' => 'required|exists:tables,id',
            'orderItems'    => 'required|array|min:1',
        ]);

        DB::transaction(function () {
            $order = Order::create([
                'order_number'   => 'ORD-' . time(),
                'table_id'       => $this->selectedTable,
                'kasir_id'       => auth()->id(),
                'total'          => $this->total,
                'tax'            => $this->tax,
                'status'         => 'Pending',
                'payment_status' => 'unpaid',
            ]);

            foreach ($this->orderItems as $item) {
                OrderDetail::create([
                    'order_id'    => $order->id,
                    'menu_id'     => $item['menu_id'],
                    'quantity'    => $item['quantity'],
                    'price'       => $item['price'],
                    'subtotal'    => $item['subtotal'],
                    'status_koki' => 'Pending',
                ]);
            }

            Table::find($this->selectedTable)->update(['status' => 'Ditempati']);
        });

        $this->tables = Table::all();

        session()->flash('message', 'Order berhasil dibuat dan dikirim ke dapur!');
        $this->reset(['selectedTable', 'orderItems']);
        $this->calculateTotal();
    }

    public function render()
    {
        return view('livewire.kasir.create-order');
    }
}