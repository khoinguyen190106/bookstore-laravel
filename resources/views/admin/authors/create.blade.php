@extends('admin.layout')

@section('content')
    <main class="flex-1 p-10">
        <h1 class="text-3xl font-bold mb-6">Thêm tác giả</h1>

        <div class="bg-white shadow p-6 rounded-lg">
            <form action="{{ route('admin.authors.store') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label class="font-semibold">Tên tác giả</label>
                    <input type="text" name="name" class="w-full border px-4 py-2 rounded mt-1" required>
                </div>

                <div>
                    <label class="font-semibold">Ghi chú</label>
                    <textarea name="bio" rows="3" class="w-full border px-4 py-2 rounded mt-1">{{ old('bio') }}</textarea>
                </div>


                <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Lưu tác giả
                </button>
            </form>
        </div>
    </main>
@endsection
