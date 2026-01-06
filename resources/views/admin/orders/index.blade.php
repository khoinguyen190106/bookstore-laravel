@extends('admin.layout')

@section('content')

    <!-- CONTENT -->
    <main class="flex-1 p-10">

        <h2 class="text-3xl font-bold mb-6 text-gray-800">Quản lý đơn hàng</h2>

        <div class="bg-white shadow-md rounded-xl overflow-hidden border border-gray-200">

            <table class="min-w-full border-collapse">
                <thead class="bg-gray-100 border-b border-gray-300">
                    <tr class="text-gray-700 text-sm uppercase tracking-wide">
                        <th class="py-3 px-4 text-left">ID</th>
                        <th class="py-3 px-4 text-left">Khách hàng</th>
                        <th class="py-3 px-4 text-left">Tổng tiền</th>
                        <th class="py-3 px-4 text-left">Trạng thái</th>
                        <th class="py-3 px-4 text-left">Ngày tạo</th>
                        <th class="py-3 px-4 text-center">Hành động</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($orders as $order)
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="py-3 px-4">{{ $order->id }}</td>

                            <td class="py-3 px-4 font-medium text-gray-800">
                                {{ $order->user->name }}
                            </td>

                            <td class="py-3 px-4 text-red-600 font-semibold">
                                {{ number_format($order->total) }} đ
                            </td>

                            <td class="py-3 px-4">
                                @if ($order->status == 'pending')
                                    <span class="bg-yellow-100 text-yellow-800 text-xs px-3 py-1 rounded-full font-medium">
                                        Đang xử lý
                                    </span>
                                @elseif($order->status == 'completed')
                                    <span class="bg-green-100 text-green-800 text-xs px-3 py-1 rounded-full font-medium">
                                        Hoàn thành
                                    </span>
                                @elseif($order->status == 'cancelled')
                                    <span class="bg-red-100 text-red-800 text-xs px-3 py-1 rounded-full font-medium">
                                        Hủy
                                    </span>
                                @else
                                    <span class="bg-gray-200 text-gray-700 text-xs px-3 py-1 rounded-full">
                                        {{ $order->status }}
                                    </span>
                                @endif
                            </td>

                            <td class="py-3 px-4 text-gray-700">
                                {{ $order->created_at->format('d/m/Y') }}
                            </td>

                            <td class="py-3 px-4 text-center">
                                <a href="{{ route('admin.orders.show', $order->id) }}"
                                    class="px-4 py-2 text-white bg-blue-600 hover:bg-blue-700 rounded-lg shadow text-sm transition">
                                    Xem
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>

            <!-- PAGINATION -->
            <div class="py-4 bg-white">
                <div class="flex justify-center">
                    {{ $orders->links('pagination::tailwind') }}
                </div>
            </div>

        </div>

    </main>

@endsection
