@extends('layout.admin')

@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="text-sm text-gray-500 mb-1">Total Products</div>
        <div class="text-3xl font-bold text-gray-800">{{ $productsCount }}</div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="text-sm text-gray-500 mb-1">Total Orders</div>
        <div class="text-3xl font-bold text-gray-800">{{ $ordersCount }}</div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="text-sm text-gray-500 mb-1">Total Users</div>
        <div class="text-3xl font-bold text-gray-800">{{ $usersCount }}</div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="text-sm text-gray-500 mb-1">Total Sales</div>
        <div class="text-3xl font-bold text-gray-800">${{ number_format($totalSales, 2) }}</div>
    </div>
</div>
@endsection
