@extends('layout.admin')

@section('title', 'Order #' . $order->id)

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <div class="p-6 space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">Order #{{ $order->id }}</h2>
                <p class="text-sm text-gray-500">Placed on {{ $order->created_at?->format('M d, Y H:i') ?? 'N/A' }}</p>
                <p class="text-sm text-gray-500">Customer: {{ $order->user->name ?? 'N/A' }}</p>
            </div>
            <div class="text-right">
                <span class="px-3 py-1 rounded-full text-sm font-medium
                    {{ $order->status === 'completed' ? 'bg-green-100 text-green-700' : '' }}
                    {{ $order->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                    {{ $order->status === 'processing' ? 'bg-blue-100 text-blue-700' : '' }}
                    {{ $order->status === 'cancelled' ? 'bg-red-100 text-red-700' : '' }}">
                    {{ ucfirst($order->status) }}
                </span>
            </div>
        </div>

        <div class="border-t border-gray-100 pt-6">
            <h3 class="text-sm font-medium text-gray-500 uppercase mb-3">Order Items</h3>
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left">Product</th>
                        <th class="px-4 py-2 text-right">Qty</th>
                        <th class="px-4 py-2 text-right">Price</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($order->items as $item)
                    <tr>
                        <td class="px-4 py-3">{{ $item->product->name ?? 'Deleted Product' }}</td>
                        <td class="px-4 py-3 text-right">{{ $item->quantity }}</td>
                        <td class="px-4 py-3 text-right">${{ number_format($item->price, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="text-right mt-4 text-lg font-bold">Total: ${{ number_format($order->total_amount, 2) }}</div>
        </div>
    </div>
    <div class="bg-gray-50 px-6 py-4">
        <a href="{{ route('admin.orders.index') }}" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50">Back to Orders</a>
    </div>
</div>
@endsection
