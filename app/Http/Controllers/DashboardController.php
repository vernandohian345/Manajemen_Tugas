<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class DashboardController extends Controller
{
    public function index()
    {

        $data = [
            'title' => 'Dashboard',
            'userName' => Session::get('userName'),
            'menuDashboard' => 'active',
            'jumlahUser' => User::count(),

        ];
        return view('dashboard', $data);
    }
}
