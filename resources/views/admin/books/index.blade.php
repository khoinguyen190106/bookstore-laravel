@extends('admin.layout')

@section('content')
    <!-- MAIN CONTENT -->
    <main class="flex-1 p-10">

        <div class="bg-white shadow-lg rounded-lg p-8">

            <!-- SEARCH BAR -->
            <form method="GET" action="{{ route('admin.books.index') }}" class="mb-4 flex gap-3">
                <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Tìm kiếm sách..."
                    class="border px-4 py-2 rounded w-64">

                <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Tìm kiếm
                </button>

                @if (request('keyword'))
                    <a href="{{ route('admin.books.index') }}"
                        class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                        Xóa lọc
                    </a>
                @endif
            </form>


            <h2 class="text-3xl font-semibold mb-6 text-gray-800">Danh sách sách</h2>


            <div class="overflow-x-auto">
                <table class="w-full border-collapse bg-white rounded-lg shadow">

                    <thead>
                        <tr class="bg-gray-200 text-gray-700">
                            <th class="p-3 text-left">ID</th>
                            <th class="p-3 text-left">Ảnh</th>
                            <th class="p-3 text-left">Tiêu đề</th>
                            <th class="p-3 text-left">Giá</th>
                            <th class="p-3 text-left">Số lượng</th>
                            <th class="p-3 text-center">Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($books as $book)
                            <tr class="border-b hover:bg-gray-100">
                                <td class="p-3">{{ $book->id }}</td>

                                <td class="p-3">
                                    @php
                                        $img = filter_var($book->cover_image, FILTER_VALIDATE_URL)
                                            ? $book->cover_image
                                            : 'http://127.0.0.1:8000/storage/' . $book->cover_image;
                                    @endphp

                                    <img src="{{ $img }}" class="w-20 h-25 object-cover rounded">



                                </td>

                                <td class="p-3 font-medium">{{ $book->title }}</td>

                                <td class="p-3 text-blue-600 font-semibold">{{ number_format($book->price) }} đ</td>

                                <td class="p-3">
                                    @if ($book->quantity > 0)
                                        <span class="px-2 py-1 bg-green-100 text-green-700 rounded text-sm">
                                            Còn hàng ({{ $book->quantity }})
                                        </span>
                                    @else
                                        <span class="px-2 py-1 bg-red-100 text-red-700 rounded text-sm">
                                            Hết hàng
                                        </span>
                                    @endif
                                </td>

                                <td class="p-3 text-center">

                                    <a href="{{ route('admin.books.edit', $book->id) }}"
                                        class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded mr-2 inline-block">
                                        Cập nhật
                                    </a>

                                    <form action="{{ route('admin.books.destroy', $book->id) }}" method="POST"
                                        class="inline-block" onsubmit="return confirm('Bạn chắc chắn muốn xoá?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">
                                            Xóa
                                        </button>
                                    </form>

                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>

                <div class="mt-6">
                    {{ $books->links('pagination::tailwind') }}
                </div>

            </div>
        </div>

    </main>
@endsection
