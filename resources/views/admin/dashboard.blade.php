@extends('admin.layout')

@section('content')
<div>
    <!-- Breadcrumbs & Title Bar -->
    <div class="flex items-center justify-between mb-6 bg-white p-4 rounded-xl border border-gray-200 shadow-sm">
        <h2 class="text-xl font-bold text-gray-800">Dashboard</h2>
        <div class="text-sm text-gray-500">
            <span>Dashboard</span> / <span class="text-gray-800 font-medium">Home</span>
        </div>
    </div>

    <!-- Welcome Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
        <h3 class="text-lg font-bold text-gray-800 mb-2">Welcome, Admin</h3>
        <p class="text-gray-600 text-sm">Welcome to your dashboard. You can manage your products, images, and details from here.</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-1 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase">Total Products</p>
                <h3 class="text-3xl font-extrabold text-gray-800 mt-1">{{ $productsCount }}</h3>
            </div>
            <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-xl">
                <i class="fa-solid fa-box"></i>
            </div>
        </div>
    </div>
</div>
@endsection