@extends('admin.layout')

@section('content')
    <main class="flex-1 p-10">

        <h1 class="text-3xl font-bold text-gray-800 mb-6">Thêm sách mới</h1>

        <div class="bg-white shadow rounded-lg p-8">

            <form method="POST" action="{{ route('admin.books.store') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- TITLE -->
                <div>
                    <label class="font-semibold">Tiêu đề</label>
                    <input type="text" name="title" value="{{ old('title') }}"
                        class="w-full border px-4 py-2 rounded mt-1" required>
                </div>

                <div>
                    <label class="font-semibold">Slug (tùy chọn)</label>
                    <input type="text" name="slug" value="{{ old('slug') }}"
                        class="w-full border px-4 py-2 rounded mt-1">
                </div>

                <!-- PRICE - QUANTITY -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="font-semibold">Giá</label>
                        <input type="number" step="0.01" name="price" value="{{ old('price') }}"
                            class="w-full border px-4 py-2 rounded mt-1" required>
                    </div>

                    <div>
                        <label class="font-semibold">Số lượng</label>
                        <input type="number" name="quantity" min="0" value="{{ old('quantity', 0) }}"
                            class="w-full border px-4 py-2 rounded mt-1">
                    </div>
                </div>

                <!-- IMAGE -->
                <div>
                    <label class="font-semibold">Ảnh upload</label>
                    <input type="file" name="cover_file" class="w-full border px-4 py-2 rounded mt-1">
                </div>



                <!-- CATEGORY - PUBLISHER - AUTHOR -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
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
                        <select name="publisher_id" class="w-full border px-4 py-2 rounded mt-1" required>
                            <option value="">-- Chọn NXB --</option>
                            @foreach ($publishers as $pub)
                                <option value="{{ $pub->id }}" {{ old('publisher_id') == $pub->id ? 'selected' : '' }}>
                                    {{ $pub->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="font-semibold">Tác giả</label>
                        <select name="author_id" class="w-full border px-4 py-2 rounded mt-1" required>
                            <option value="">-- Chọn tác giả --</option>
                            @foreach ($authors as $au)
                                <option value="{{ $au->id }}" {{ old('author_id') == $au->id ? 'selected' : '' }}>
                                    {{ $au->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- MORE INFO -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                    <div>
                        <label class="font-semibold">Đối tượng</label>
                        <input type="text" name="target_audience" value="{{ old('target_audience') }}"
                            class="w-full border px-4 py-2 rounded mt-1">
                    </div>

                    <div>
                        <label class="font-semibold">Kích thước</label>
                        <input type="text" name="size" value="{{ old('size') }}"
                            class="w-full border px-4 py-2 rounded mt-1">
                    </div>

                    <div>
                        <label class="font-semibold">Số trang</label>
                        <input type="number" name="pages" value="{{ old('pages') }}"
                            class="w-full border px-4 py-2 rounded mt-1">
                    </div>
                </div>

                <!-- FORMAT -->
                <div>
                    <label class="font-semibold">Định dạng</label>
                    <select name="format" class="w-full border px-4 py-2 rounded mt-1">
                        <option value="">-- Chọn --</option>
                        <option value="Bìa mềm" {{ old('format') == 'Bìa mềm' ? 'selected' : '' }}>Bìa mềm</option>
                        <option value="Bìa cứng" {{ old('format') == 'Bìa cứng' ? 'selected' : '' }}>Bìa cứng</option>
                    </select>
                </div>

                <!-- DESCRIPTION -->
                <div>
                    <label class="font-semibold">Mô tả</label>
                    <textarea name="description" rows="5" class="w-full border px-4 py-2 rounded mt-1">{{ old('description') }}</textarea>
                </div>



                <!-- SUBMIT -->
                <button type="submit"
                    class="block mt-6 px-6 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700">
                    Lưu sách
                </button>

            </form>
        </div>

    </main>
@endsection
