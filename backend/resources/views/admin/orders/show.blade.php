@extends('layout.admin')

@section('title', 'Order #' . $order->id)

@section('content')
<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <div class="p-6 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-xl font-semibold text-slate-800">Order #{{ $order->id }}</h2>
                <p class="text-sm text-slate-500 mt-1">Placed on {{ $order->created_at?->format('M d, Y H:i') ?? 'N/A' }}</p>
                <p class="text-sm text-slate-500">Customer: <span class="font-medium text-slate-700">{{ $order->user->name ?? 'N/A' }}</span></p>
            </div>
            <div>
                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-semibold
                    {{ $order->status === 'completed' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : '' }}
                    {{ $order->status === 'pending' ? 'bg-amber-50 text-amber-700 border border-amber-200' : '' }}
                    {{ $order->status === 'processing' ? 'bg-blue-50 text-blue-700 border border-blue-200' : '' }}
                    {{ $order->status === 'cancelled' ? 'bg-red-50 text-red-700 border border-red-200' : '' }}">
                    {{ ucfirst($order->status) }}
                </span>
            </div>
        </div>

        <div class="border-t border-slate-100 pt-6">
            <h3 class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-4">Order Items</h3>
            <div class="overflow-x-auto rounded-xl border border-slate-200">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Product</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Qty</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Price</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($order->items as $item)
                        <tr class="hover:bg-slate-50/60 transition duration-150">
                            <td class="px-4 py-3 font-medium text-slate-800">{{ $item->product->name ?? 'Deleted Product' }}</td>
                            <td class="px-4 py-3 text-right text-slate-600">{{ $item->quantity }}</td>
                            <td class="px-4 py-3 text-right font-medium text-slate-800">${{ number_format($item->price, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-slate-50 border-t border-slate-200">
                        <tr>
                            <td colspan="2" class="px-4 py-3 text-right text-sm font-semibold text-slate-700">Total</td>
                            <td class="px-4 py-3 text-right text-lg font-bold text-indigo-600">${{ number_format($order->total_amount, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    <div class="bg-slate-50 px-6 py-4 flex items-center gap-3 border-t border-slate-100">
        <a href="{{ route('admin.orders.index') }}" class="btn-secondary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Orders
        </a>
    </div>
</div>
@endsection
