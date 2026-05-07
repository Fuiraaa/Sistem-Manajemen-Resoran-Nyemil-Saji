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
        $this->restaurantName = config('app.name');
    }

    public function saveSettings()
    {
        $this->validate([
            'restaurantName'      => 'required|string|max:255',
            'taxPercentage'       => 'required|numeric|min:0|max:100',
            'lowStockThreshold'   => 'required|integer|min:0',
        ]);

        session()->flash('message', 'Pengaturan berhasil disimpan!');
    }

    public function render()
    {
        return view('livewire.admin.system-settings');
    }
}
