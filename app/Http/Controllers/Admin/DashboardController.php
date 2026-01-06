<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
{
    $totalBooks = \App\Models\Book::count();
    $totalUsers = \App\Models\User::count();
    $totalOrders = \App\Models\Order::count();

    return view('admin.dashboard', compact(
        'totalBooks',
        'totalUsers',
        'totalOrders'
    ));
}

}
