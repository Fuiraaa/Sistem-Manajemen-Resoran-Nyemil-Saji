<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Table;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Manajemen Meja — Nyemil Saji')]
class TableManagement extends Component
{
    public $tables;
    public $number, $capacity, $status = 'Tersedia';
    public $editingTableId = null;

    public function mount()
    {
        $this->loadTables();
    }

    public function loadTables()
    {
        $this->tables = Table::all();
    }

    public function saveTable()
    {
        $this->validate([
            'number'   => 'required|unique:tables,number,' . $this->editingTableId,
            'capacity' => 'required|integer|min:1',
            'status'   => 'required|in:Tersedia,Dipesan,Ditempati',
        ]);

        if ($this->editingTableId) {
            Table::find($this->editingTableId)->update([
                'number'   => $this->number,
                'capacity' => $this->capacity,
                'status'   => $this->status,
            ]);
        } else {
            Table::create([
                'number'   => $this->number,
                'capacity' => $this->capacity,
                'status'   => $this->status,
            ]);
        }

        $this->resetForm();
        $this->loadTables();
        session()->flash('message', 'Meja berhasil disimpan!');
    }

    public function editTable($id)
    {
        $table = Table::find($id);
        $this->editingTableId = $id;
        $this->number   = $table->number;
        $this->capacity = $table->capacity;
        $this->status   = $table->status;
    }

    public function deleteTable($id)
    {
        Table::find($id)->delete();
        $this->loadTables();
        session()->flash('message', 'Meja berhasil dihapus!');
    }

    public function resetForm()
    {
        $this->number         = '';
        $this->capacity       = '';
        $this->status         = 'Tersedia';
        $this->editingTableId = null;
    }

    public function render()
    {
        return view('livewire.admin.table-management');
    }
}
