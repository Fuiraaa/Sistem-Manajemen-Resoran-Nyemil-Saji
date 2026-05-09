<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Pengaturan Sistem — Nyemil Saji')]
class SystemSettings extends Component
{
    public $restaurantName    = 'Nyemil Saji';
    public $restaurantAddress = '';
    public $restaurantPhone   = '';

    public $taxPercentage      = 10;
    public $paymentMethods     = ['Tunai', 'QRIS', 'Kartu'];

    public $openTime           = '08:00';
    public $closeTime          = '22:00';

    public $lowStockThreshold  = 10;

    public function mount()
    {
        $this->restaurantName   = session('restaurant_name', config('app.name'));
        $this->restaurantAddress = session('restaurant_address', '');
        $this->restaurantPhone   = session('restaurant_phone', '');
        $this->taxPercentage     = (float) session('tax_percentage', 10);
        $this->paymentMethods    = session('payment_methods', ['Tunai', 'QRIS', 'Kartu']);
        $this->openTime          = session('open_time', '08:00');
        $this->closeTime         = session('close_time', '22:00');
        $this->lowStockThreshold = (int) session('low_stock_threshold', 10);
    }

    public function saveSettings()
    {
        $this->validate([
            'restaurantName'      => 'required|string|max:255',
            'taxPercentage'       => 'required|numeric|min:0|max:100',
            'lowStockThreshold'   => 'required|integer|min:0',
        ]);

        session([
            'restaurant_name'    => $this->restaurantName,
            'restaurant_address' => $this->restaurantAddress,
            'restaurant_phone'   => $this->restaurantPhone,
            'tax_percentage'     => (float) $this->taxPercentage,
            'payment_methods'    => $this->paymentMethods,
            'open_time'          => $this->openTime,
            'close_time'         => $this->closeTime,
            'low_stock_threshold' => (int) $this->lowStockThreshold,
        ]);

        session()->flash('message', 'Pengaturan berhasil disimpan!');
    }

    public function render()
    {
        return view('livewire.admin.system-settings');
    }
}
