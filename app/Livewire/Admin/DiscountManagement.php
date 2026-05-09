<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Discount;
use App\Models\Menu;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Promo & Diskon — Nyemil Saji')]
class DiscountManagement extends Component
{
    public $discounts;
    public $menus;
    public $showForm = false;
    public $editingId = null;

    public $name;
    public $type = 'percent';
    public $value;
    public $start_date;
    public $end_date;
    public $is_active = true;
    public $selectedMenus = [];
    public $selectAll = false;

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'type' => 'required|in:percent,fixed',
            'value' => 'required|numeric|min:0' . ($this->type === 'percent' ? '|max:100' : ''),
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'selectedMenus' => 'required|array|min:1',
        ];
    }

    public function mount()
    {
        $this->menus = Menu::orderBy('name')->get();
        $this->loadDiscounts();
    }

    public function toggleSelectAll()
    {
        $this->selectAll = !$this->selectAll;
        if ($this->selectAll) {
            $this->selectedMenus = $this->menus->pluck('id')->map(fn($id) => (string) $id)->toArray();
        } else {
            $this->selectedMenus = [];
        }
    }

    public function onTypeChange()
    {
        $this->value = null;
        $this->resetValidation('value');
    }

    public function loadDiscounts()
    {
        $this->discounts = Discount::with('menus')->orderByDesc('created_at')->get();
    }

    public function create()
    {
        $this->resetForm();
        $this->showForm = true;
        $this->editingId = null;
    }

    public function edit($id)
    {
        $discount = Discount::with('menus')->findOrFail($id);
        $this->editingId = $discount->id;
        $this->name = $discount->name;
        $this->type = $discount->type;
        $this->value = $discount->value;
        $this->start_date = $discount->start_date->format('Y-m-d');
        $this->end_date = $discount->end_date->format('Y-m-d');
        $this->is_active = $discount->is_active;
        $this->selectedMenus = $discount->menus->pluck('id')->map(fn($id) => (string) $id)->toArray();
        $this->showForm = true;
    }

    public function save()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'type' => $this->type,
            'value' => $this->value,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'is_active' => $this->is_active,
        ];

        if ($this->editingId) {
            $discount = Discount::findOrFail($this->editingId);
            $discount->update($data);
            $discount->menus()->sync($this->selectedMenus);
            session()->flash('message', 'Diskon berhasil diperbarui.');
        } else {
            $discount = Discount::create($data);
            $discount->menus()->attach($this->selectedMenus);
            session()->flash('message', 'Diskon berhasil dibuat.');
        }

        $this->resetForm();
        $this->loadDiscounts();
    }

    public function toggleActive($id)
    {
        $discount = Discount::findOrFail($id);
        $discount->update(['is_active' => !$discount->is_active]);
        $this->loadDiscounts();
    }

    public function delete($id)
    {
        Discount::findOrFail($id)->delete();
        session()->flash('message', 'Diskon berhasil dihapus.');
        $this->loadDiscounts();
    }

    public function cancel()
    {
        $this->resetForm();
    }

    private function resetForm()
    {
        $this->reset(['showForm', 'editingId', 'name', 'type', 'value', 'start_date', 'end_date', 'is_active', 'selectedMenus']);
        $this->is_active = true;
        $this->type = 'percent';
    }

    public function render()
    {
        return view('livewire.admin.discount-management');
    }
}
