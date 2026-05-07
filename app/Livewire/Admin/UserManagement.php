<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Manajemen Pengguna — Nyemil Saji')]
class UserManagement extends Component
{
    public $users;
    public $name, $email, $password, $role = 'kasir', $phone;
    public $editingUserId = null;

    public function mount()
    {
        $this->loadUsers();
    }

    public function loadUsers()
    {
        $this->users = User::where('id', '!=', auth()->id())->get();
    }

    public function saveUser()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $this->editingUserId,
            'role' => 'required|in:admin,kasir,koki',
            'phone' => 'nullable|string|max:20',
        ];

        if (!$this->editingUserId || $this->password) {
            $rules['password'] = 'required|min:8';
        }

        $this->validate($rules);

        if ($this->editingUserId) {
            $user = User::find($this->editingUserId);
            $user->name = $this->name;
            $user->email = $this->email;
            $user->role = $this->role;
            $user->phone = $this->phone;
            if ($this->password) {
                $user->password = Hash::make($this->password);
            }
            $user->save();
            
            // Sync Spatie role
            $user->syncRoles([$this->role]);
            session()->flash('message', 'Pengguna berhasil diperbarui!');
        } else {
            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'password' => Hash::make($this->password),
                'role' => $this->role,
                'phone' => $this->phone,
            ]);
            
            // Assign Spatie role
            $user->assignRole($this->role);
            session()->flash('message', 'Pengguna berhasil ditambahkan!');
        }

        $this->resetForm();
        $this->loadUsers();
    }

    public function editUser($id)
    {
        $user = User::find($id);
        $this->editingUserId = $id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->role;
        $this->phone = $user->phone;
        $this->password = ''; // Don't populate password
    }

    public function deleteUser($id)
    {
        User::find($id)->delete();
        $this->loadUsers();
        session()->flash('message', 'Pengguna berhasil dihapus!');
    }

    public function resetForm()
    {
        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->role = 'kasir';
        $this->phone = '';
        $this->editingUserId = null;
    }

    public function render()
    {
        return view('livewire.admin.user-management');
    }
}
