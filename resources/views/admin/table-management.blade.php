@extends('layouts.app')

@section('title', 'Manajemen Meja - Nyemil Saji')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-olive-dark mb-6">Manajemen Meja - Nyemil Saji</h1>

        @if (session()->has('message'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('message') }}
            </div>
        @endif

        <!-- Form Tambah/Edit Meja -->
        <div class="bg-white p-6 rounded-lg shadow-md mb-8">
            <h2 class="text-xl font-semibold mb-4">{{ $editingTableId ? 'Edit Meja' : 'Tambah Meja Baru' }}</h2>
            <form wire:submit.prevent="saveTable" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nomor Meja</label>
                        <input type="number" wire:model="number" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-maranara focus:ring-maranara">
                        @error('number') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kapasitas (Orang)</label>
                        <input type="number" wire:model="capacity" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-maranara focus:ring-maranara">
                        @error('capacity') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Status</label>
                        <select wire:model="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-maranara focus:ring-maranara">
                            <option value="Tersedia">Tersedia</option>
                            <option value="Dipesan">Dipesan</option>
                            <option value="Ditempati">Ditempati</option>
                        </select>
                    </div>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="bg-maranara text-white px-4 py-2 rounded hover:bg-maranara-dark transition-colors">{{ $editingTableId ? 'Update' : 'Simpan' }}</button>
                    @if($editingTableId)
                        <button type="button" wire:click="resetForm" class="bg-gray-300 px-4 py-2 rounded">Batal</button>
                    @endif
                </div>
            </form>
        </div>

        <!-- Daftar Meja -->
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
            @foreach($tables as $table)
                <div class="p-4 rounded-lg shadow-md text-center
                    @if($table->status == 'Tersedia') bg-lime text-olive-dark
                    @elseif($table->status == 'Dipesan') bg-salmon text-white
                    @else bg-maranara text-white @endif">
                    <h3 class="text-2xl font-bold">Meja {{ $table->number }}</h3>
                    <p class="text-sm">{{ $table->capacity }} Orang</p>
                    <p class="text-xs mt-2">{{ $table->status }}</p>
                    <div class="flex gap-2 mt-3 justify-center">
                        <button wire:click="editTable({{ $table->id }})" class="bg-white text-olive-dark px-3 py-1 rounded text-sm">Edit</button>
                        <button wire:click="deleteTable({{ $table->id }})" class="bg-red-500 text-white px-3 py-1 rounded text-sm">Hapus</button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection