<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Livewire\Admin\TableManagement;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }
}
