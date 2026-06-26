<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $productsCount = Product::count();
        $ordersCount = Order::count();
        $usersCount = User::count();
        $totalSales = Order::whereIn('status', ['pending', 'processing', 'completed'])->sum('total_amount');

        if (request()->wantsJson()) {
            return response()->json([
                'productsCount' => $productsCount,
                'ordersCount' => $ordersCount,
                'usersCount' => $usersCount,
                'totalSales' => $totalSales,
            ]);
        }

        return view('admin.dashboard.index', compact(
            'productsCount',
            'ordersCount',
            'usersCount',
            'totalSales'
        ));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
}
