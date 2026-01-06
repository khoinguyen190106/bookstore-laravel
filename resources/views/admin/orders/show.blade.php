@extends('admin.layout')

@section('content')

    <!-- MAIN CONTENT -->
    <main class="flex-1 p-10">

        <!-- Title -->
        <h1 class="text-3xl font-bold mb-6 text-gray-800">
            Chi tiết đơn hàng #{{ $order->id }}
        </h1>

        <!-- CUSTOMER INFO -->
        <div class="bg-white shadow rounded p-6 mb-8">
            <h2 class="text-xl font-semibold mb-4">Thông tin khách hàng</h2>

            <p class="text-gray-700"><strong>Tên:</strong> {{ $order->user->name }}</p>
            <p class="text-gray-700"><strong>Email:</strong> {{ $order->user->email }}</p>

            <p class="mt-3 text-gray-700">
                <strong>Trạng thái:</strong>

                @php
                    $color =
                        [
                            'pending' => 'bg-yellow-200 text-yellow-800',
                            'processing' => 'bg-blue-200 text-blue-800',
                            'completed' => 'bg-green-200 text-green-800',
                            'cancelled' => 'bg-red-200 text-red-800',
                        ][$order->status] ?? 'bg-gray-200 text-gray-700';
                @endphp

                <span class="px-3 py-1 rounded-full text-sm {{ $color }}">
                    {{ ucfirst($order->status) }}
                </span>
            </p>

            <!-- Update status -->
            <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST"
                class="mt-4 flex items-center gap-3">
                @csrf

                <select name="status" class="border px-3 py-2 rounded focus:ring focus:ring-blue-200">
                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Chờ xử lý</option>
                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Đang xử lý
                    </option>
                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Hoàn thành</option>
                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Hủy</option>
                </select>

                <button class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700 shadow">
                    Cập nhật
                </button>
            </form>
        </div>

        <!-- PRODUCTS -->
        <div class="bg-white shadow rounded p-6">
            <h2 class="text-xl font-semibold mb-4">Sản phẩm trong đơn</h2>

            <div class="space-y-4">
                @foreach ($order->items as $item)
                    @php
                        $img = filter_var($item->book->cover_image, FILTER_VALIDATE_URL)
                            ? $item->book->cover_image
                            : 'http://127.0.0.1:8000/storage/' . $item->book->cover_image;
                    @endphp

                    <div class="flex gap-4 bg-gray-50 p-4 rounded hover:bg-gray-100 transition">
                        <img src="{{ $img }}" class="w-20 h-28 object-cover rounded shadow">

                        <div class="flex flex-col justify-between">
                            <p class="font-semibold text-gray-800">{{ $item->book->title }}</p>
                            <p class="text-gray-600">SL: {{ $item->quantity }}</p>
                            <p><strong>Tổng thanh toán:</strong>
                                <span class="text-red-600 font-bold">{{ number_format($order->total) }} đ</span>
                            </p>

                        </div>


                    </div>
                @endforeach
            </div>
        </div>

    </main>

@endsection
