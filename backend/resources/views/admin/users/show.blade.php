@extends('layout.admin')

@section('title', 'User: ' . $user->name)

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
    <div class="space-y-4">
        <div class="flex justify-between">
            <span class="text-gray-500">Name</span>
            <span class="font-medium">{{ $user->name }}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-gray-500">Email</span>
            <span class="font-medium">{{ $user->email }}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-gray-500">Role</span>
            <span class="font-medium">{{ ucfirst($user->role) }}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-gray-500">Joined</span>
                <span class="font-medium">{{ $user->created_at?->format('M d, Y H:i') ?? 'N/A' }}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-gray-500">Orders</span>
            <span class="font-medium">{{ $user->orders()->count() }}</span>
        </div>
    </div>
</div>
<div class="mt-4">
    <a href="{{ route('admin.users.index') }}" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50">Back to Users</a>
</div>
@endsection
