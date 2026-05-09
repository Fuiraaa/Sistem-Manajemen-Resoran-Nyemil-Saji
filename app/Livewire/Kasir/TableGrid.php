<?php

namespace App\Livewire\Kasir;

use Livewire\Component;
use App\Models\Table;
use App\Models\TableQueue;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Grid Meja & Antrian — Nyemil Saji')]
class TableGrid extends Component
{
    public $tables;
    public $queue;
    public $customerName, $phone, $partySize;

    public function mount()
    {
        $this->loadData();
    }

    public function loadData()
    {
        $this->tables = Table::all();
        $this->queue  = TableQueue::where('status', 'Waiting')
            ->orderBy('position')
            ->get();
    }

    public function addToQueue()
    {
        $this->validate([
            'customerName' => 'required|string',
            'phone'        => 'required',
            'partySize'    => 'required|integer|min:1',
        ]);

        $position = TableQueue::where('status', 'Waiting')->count() + 1;

        TableQueue::create([
            'customer_name' => $this->customerName,
            'phone'         => $this->phone,
            'party_size'    => $this->partySize,
            'position'      => $position,
            'status'        => 'Waiting',
        ]);

        $this->reset(['customerName', 'phone', 'partySize']);
        $this->loadData();
        session()->flash('message', 'Pelanggan berhasil masuk antrian!');
    }

    public function assignTable($queueId)
    {
        $queue = TableQueue::find($queueId);

        $availableTable = Table::where('status', 'Tersedia')
            ->where('capacity', '>=', $queue->party_size)
            ->orderBy('capacity')
            ->first();

        if ($availableTable) {
            $availableTable->update(['status' => 'Dipesan']);
            $queue->update([
                'status'   => 'Assigned',
                'table_id' => $availableTable->id,
            ]);
            $this->loadData();
            session()->flash('message', 'Meja ' . $availableTable->number . ' (' . $availableTable->capacity . ' org) diassign ke ' . $queue->customer_name);
        } else {
            session()->flash('error', 'Tidak ada meja tersedia dengan kapasitas cukup untuk ' . $queue->party_size . ' orang.');
        }
    }

    public function render()
    {
        return view('livewire.kasir.table-grid');
    }
}
