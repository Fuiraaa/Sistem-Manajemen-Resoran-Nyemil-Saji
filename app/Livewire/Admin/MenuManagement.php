<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Category;
use App\Models\Menu;
use App\Models\StockAdjustment;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Illuminate\Support\Facades\Storage;

#[Layout('layouts.app')]
#[Title('Manajemen Menu & Stok — Nyemil Saji')]
class MenuManagement extends Component
{
    use WithFileUploads;

    public $activeTab = 'menus';

    // Category form
    public $categoryId;
    public $categoryName;
    public $categoryDescription;

    // Menu form
    public $menuId;
    public $menuCategoryId;
    public $menuName;
    public $menuPrice;
    public $menuStock;
    public $menuImage;
    public $existingImage;
    public $menuDescription;
    public $menuCookTime;

    // Stock adjustment
    public $adjustMenuId;
    public $adjustQuantity;
    public $adjustType = 'out';
    public $adjustReason;

    public function render()
    {
        return view('livewire.admin.menu-management', [
            'categories' => Category::with('menus')->orderBy('name')->get(),
            'menus' => Menu::with('category')->orderBy('name')->get(),
            'adjustments' => StockAdjustment::with('menu', 'adjuster')
                ->latest()
                ->take(50)
                ->get(),
        ]);
    }

    // ===== CATEGORY CRUD =====
    public function saveCategory()
    {
        $this->validate([
            'categoryName' => 'required|string|max:255|unique:categories,name,' . $this->categoryId,
        ]);

        Category::updateOrCreate(
            ['id' => $this->categoryId],
            [
                'name' => $this->categoryName,
                'description' => $this->categoryDescription,
            ]
        );

        $this->resetCategoryForm();
        session()->flash('message', 'Kategori berhasil disimpan!');
    }

    public function editCategory($id)
    {
        $cat = Category::find($id);
        $this->categoryId = $cat->id;
        $this->categoryName = $cat->name;
        $this->categoryDescription = $cat->description;
    }

    public function deleteCategory($id)
    {
        Category::find($id)->delete();
        session()->flash('message', 'Kategori berhasil dihapus!');
    }

    public function resetCategoryForm()
    {
        $this->categoryId = null;
        $this->categoryName = '';
        $this->categoryDescription = '';
    }

    // ===== MENU CRUD =====
    public function saveMenu()
    {
        $this->validate([
            'menuCategoryId' => 'required|exists:categories,id',
            'menuName' => 'required|string|max:255',
            'menuPrice' => 'required|numeric|min:0',
            'menuStock' => 'required|integer|min:0',
            'menuCookTime' => 'required|integer|min:1',
            'menuImage' => $this->menuId ? 'nullable|image|max:2048' : 'nullable|image|max:2048',
        ]);

        $data = [
            'category_id' => $this->menuCategoryId,
            'name' => $this->menuName,
            'price' => $this->menuPrice,
            'stock' => $this->menuStock,
            'description' => $this->menuDescription,
            'cook_time' => $this->menuCookTime,
        ];

        if ($this->menuImage) {
            if ($this->existingImage) {
                Storage::disk('public')->delete($this->existingImage);
            }
            $data['image'] = $this->menuImage->store('menus', 'public');
        }

        Menu::updateOrCreate(['id' => $this->menuId], $data);

        $this->resetMenuForm();
        session()->flash('message', 'Menu berhasil disimpan!');
    }

    public function editMenu($id)
    {
        $menu = Menu::find($id);
        $this->menuId = $menu->id;
        $this->menuCategoryId = $menu->category_id;
        $this->menuName = $menu->name;
        $this->menuPrice = (string) $menu->price;
        $this->menuStock = (string) $menu->stock;
        $this->existingImage = $menu->image;
        $this->menuDescription = $menu->description;
        $this->menuCookTime = (string) $menu->cook_time;
    }

    public function deleteMenu($id)
    {
        $menu = Menu::find($id);
        if ($menu->image) {
            Storage::disk('public')->delete($menu->image);
        }
        $menu->delete();
        session()->flash('message', 'Menu berhasil dihapus!');
    }

    public function resetMenuForm()
    {
        $this->menuId = null;
        $this->menuCategoryId = '';
        $this->menuName = '';
        $this->menuPrice = '';
        $this->menuStock = '';
        $this->menuImage = null;
        $this->existingImage = null;
        $this->menuDescription = '';
        $this->menuCookTime = '';
    }

    // ===== STOCK ADJUSTMENT =====
    public function saveAdjustment()
    {
        $this->validate([
            'adjustMenuId' => 'required|exists:menus,id',
            'adjustQuantity' => 'required|integer|min:1',
            'adjustType' => 'required|in:in,out',
            'adjustReason' => 'required|string',
        ]);

        $menu = Menu::find($this->adjustMenuId);

        StockAdjustment::create([
            'menu_id' => $this->adjustMenuId,
            'quantity' => $this->adjustQuantity,
            'type' => $this->adjustType,
            'reason' => $this->adjustReason,
            'adjusted_by' => auth()->id(),
        ]);

        if ($this->adjustType === 'in') {
            $menu->increment('stock', $this->adjustQuantity);
        } else {
            $menu->decrement('stock', $this->adjustQuantity);
        }

        $this->resetAdjustmentForm();
        session()->flash('message', 'Penyesuaian stok berhasil dicatat!');
    }

    public function resetAdjustmentForm()
    {
        $this->adjustMenuId = '';
        $this->adjustQuantity = '';
        $this->adjustType = 'out';
        $this->adjustReason = '';
    }
}
