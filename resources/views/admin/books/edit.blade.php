@extends('admin.layout')

@section('content')
    <!-- ================= CONTENT ================= -->
    <main class="flex-1 p-10">

        <h1 class="text-3xl font-bold text-gray-800 mb-6">Sửa sách: {{ $book->title }}</h1>

        <div class="bg-white shadow rounded-lg p-8">

            <form method="POST" action="{{ route('admin.books.update', $book->id) }}" enctype="multipart/form-data"
                class="space-y-6">
                @csrf
                @method('PUT')

                <!-- TITLE -->
                <div>
                    <label class="font-semibold">Tiêu đề</label>
                    <input type="text" name="title" value="{{ $book->title }}"
                        class="w-full border px-4 py-2 rounded mt-1" required>
                </div>

                <!-- Slug -->
                <div>
                    <label class="font-semibold">Slug</label>
                    <input type="text" name="slug" value="{{ $book->slug }}"
                        class="w-full border px-4 py-2 rounded mt-1">
                </div>

                <!-- PRICE & QUANTITY -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="font-semibold">Giá</label>
                        <input type="number" step="0.01" name="price" value="{{ $book->price }}"
                            class="w-full border px-4 py-2 rounded mt-1">
                    </div>
                    <div>
                        <label class="font-semibold">Số lượng</label>
                        <input type="number" name="quantity" value="{{ $book->quantity }}"
                            class="w-full border px-4 py-2 rounded mt-1">
                    </div>
                </div>

                <!-- CURRENT COVER -->
                <div>
                    <label class="font-semibold">Ảnh hiện tại</label>
                    <div class="mt-2">

                        @php
                            $img = filter_var($book->cover_image, FILTER_VALIDATE_URL)
                                ? $book->cover_image
                                : 'http://127.0.0.1:8000/storage/' . $book->cover_image;
                        @endphp

                        <img src="{{ $img }}" class="w-20 h-25 object-cover rounded">
                    </div>
                </div>

                <!-- NEW COVER -->
                <div>
                    <label class="font-semibold">Ảnh mới (upload)</label>
                    <input type="file" name="cover_file" class="w-full border px-4 py-2 rounded mt-1">
                </div>

                <!-- SELECTS -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-4">
                    <div>
                        <label class="font-semibold">Danh mục</label>
                        <select name="category_id" class="w-full border px-4 py-2 rounded mt-1" required>
                            <option value="">-- Chọn danh mục --</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="font-semibold">Nhà xuất bản</label>
                        <select name="publisher_id" class="w-full border px-4 py-2 rounded mt-1">
                            @foreach ($publishers as $pub)
                                <option value="{{ $pub->id }}"
                                    {{ $book->publisher_id == $pub->id ? 'selected' : '' }}>
                                    {{ $pub->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- AUTHOR -->
                    <div>
                        <label class="font-semibold">Tác giả</label>
                        <select name="author_id" class="w-full border px-4 py-2 rounded mt-1">
                            @foreach ($authors as $au)
                                <option value="{{ $au->id }}" {{ $book->author_id == $au->id ? 'selected' : '' }}>
                                    {{ $au->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="font-semibold">Định dạng</label>
                        <select name="format" class="w-full border px-4 py-2 rounded mt-1">
                            <option value="">-- Chọn --</option>
                            <option value="Bìa mềm" {{ $book->format == 'Bìa mềm' ? 'selected' : '' }}>Bìa mềm</option>
                            <option value="Bìa cứng" {{ $book->format == 'Bìa cứng' ? 'selected' : '' }}>Bìa cứng</option>
                        </select>
                    </div>

                </div>

                <!-- MORE INFO -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="font-semibold">Đối tượng</label>
                        <input type="text" name="target_audience" value="{{ $book->target_audience }}"
                            class="w-full border px-4 py-2 rounded mt-1">
                    </div>

                    <div>
                        <label class="font-semibold">Kích thước</label>
                        <input type="text" name="size" value="{{ $book->size }}"
                            class="w-full border px-4 py-2 rounded mt-1">
                    </div>

                    <div>
                        <label class="font-semibold">Số trang</label>
                        <input type="number" name="pages" value="{{ $book->pages }}"
                            class="w-full border px-4 py-2 rounded mt-1">
                    </div>

                </div>

                <!-- DESCRIPTION -->
                <div>
                    <label class="font-semibold">Mô tả</label>
                    <textarea name="description" rows="5" class="w-full border px-4 py-2 rounded mt-1">{{ $book->description }}</textarea>
                </div>



                <!-- SUBMIT -->
                <button type="submit"
                    class="block mt-6 px-6 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700">
                    Cập nhật sách
                </button>

            </form>

        </div>



    </main>
@endsection
