@extends('layout.admin')

@section('title', 'Dashboard')
@section('subtitle', 'Overview of your store')

@section('content')
<div class="space-y-8">
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl border border-slate-200 p-6 hover:shadow-lg transition-all duration-300 group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-indigo-50 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
                <span class="text-xs font-semibold text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-full">Products</span>
            </div>
            <div class="text-3xl font-bold text-slate-800">{{ $productsCount }}</div>
            <div class="text-sm text-slate-500 mt-1">Total Products</div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-6 hover:shadow-lg transition-all duration-300 group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                </div>
                <span class="text-xs font-semibold text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-full">Orders</span>
            </div>
            <div class="text-3xl font-bold text-slate-800">{{ $ordersCount }}</div>
            <div class="text-sm text-slate-500 mt-1">Total Orders</div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-6 hover:shadow-lg transition-all duration-300 group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 014 4V4a4 4 0 014 4v4a4 4 0 01-4 4h-4a4 4 0 01-4-4V8a4 4 0 014-4zm0 0V4m0 4.354v4m0-4a4 4 0 01-4 4v-4a4 4 0 00-4-4H4m16 4h-4a4 4 0 00-4 4v4a4 4 0 004 4h4a4 4 0 004-4v-4a4 4 0 00-4-4z"/></svg>
                </div>
                <span class="text-xs font-semibold text-blue-600 bg-blue-50 px-2.5 py-1 rounded-full">Users</span>
            </div>
            <div class="text-3xl font-bold text-slate-800">{{ $usersCount }}</div>
            <div class="text-sm text-slate-500 mt-1">Total Users</div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-6 hover:shadow-lg transition-all duration-300 group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <span class="text-xs font-semibold text-amber-600 bg-amber-50 px-2.5 py-1 rounded-full">Revenue</span>
            </div>
            <div class="text-3xl font-bold text-slate-800">${{ number_format($totalSales, 2) }}</div>
            <div class="text-sm text-slate-500 mt-1">Total Sales</div>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <h3 class="text-lg font-semibold text-slate-800 mb-2">Quick Stats</h3>
        <p class="text-sm text-slate-500">Admin dashboard is working. Use the sidebar to manage categories, products, orders, and users.</p>
    </div>
</div>
@endsection
