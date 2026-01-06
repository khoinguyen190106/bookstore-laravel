@extends('admin.layout')

@section('content')
    <div class="space-y-8">

        <!-- TIÊU ĐỀ -->
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Chào mừng đến Admin Dashboard</h1>
            <p class="text-gray-600 mt-1">Quản lý toàn bộ hệ thống BookShop tại đây.</p>
        </div>

        <!-- THỐNG KÊ NHANH -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- Sách -->
            <div class="p-6 bg-white shadow rounded-lg flex items-center space-x-4 border-l-4 border-blue-500">
                <i class="fa fa-book text-blue-500 text-4xl"></i>
                <div>
                    <p class="text-gray-500 text-sm">Tổng số sách</p>
                    <p class="text-2xl font-bold">{{ $totalBooks ?? 0 }}</p>
                </div>
            </div>

            <!-- Người dùng -->
            <div class="p-6 bg-white shadow rounded-lg flex items-center space-x-4 border-l-4 border-green-500">
                <i class="fa fa-users text-green-500 text-4xl"></i>
                <div>
                    <p class="text-gray-500 text-sm">Người dùng</p>
                    <p class="text-2xl font-bold">{{ $totalUsers ?? 0 }}</p>
                </div>
            </div>

            <!-- Đơn hàng -->
            <div class="p-6 bg-white shadow rounded-lg flex items-center space-x-4 border-l-4 border-yellow-500">
                <i class="fa fa-receipt text-yellow-500 text-4xl"></i>
                <div>
                    <p class="text-gray-500 text-sm">Đơn hàng</p>
                    <p class="text-2xl font-bold">{{ $totalOrders ?? 0 }}</p>
                </div>
            </div>

        </div>


        <!-- GỢI Ý HÀNH ĐỘNG -->
        <div class="bg-white p-6 shadow rounded-lg">
            <h2 class="text-xl font-bold mb-4">Tác vụ nhanh</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                <a href="{{ route('admin.books.index') }}"
                    class="p-4 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-center font-semibold">
                    📚 Quản lý sách
                </a>

                <a href="{{ route('admin.users.index') }}"
                    class="p-4 bg-green-600 text-white rounded-lg hover:bg-green-700 transition text-center font-semibold">
                    👤 Quản lý người dùng
                </a>

                <a href="{{ route('admin.orders.index') }}"
                    class="p-4 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition text-center font-semibold">
                    🧾 Xem đơn hàng
                </a>

                <a href="{{ route('admin.books.create') }}"
                    class="p-4 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition text-center font-semibold">
                    ➕ Thêm sách mới
                </a>

            </div>
        </div>

    </div>
@endsection
