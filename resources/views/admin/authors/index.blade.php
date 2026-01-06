@extends('admin.layout')

@section('content')

<h2 class="text-2xl font-bold mb-4">Danh sách tác giả</h2>

<a href="{{ route('admin.authors.create') }}"
   class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">
   + Thêm tác giả
</a>

<table class="w-full border-collapse bg-white rounded shadow">
    <thead>
        <tr class="bg-gray-200 text-left">
            <th class="p-3">ID</th>
            <th class="p-3">Tên tác giả</th>
            <th class="p-3">Ghi chú</th>
            <th class="p-3 text-center">Thao tác</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($authors as $author)
        <tr class="border-b hover:bg-gray-100">
            <td class="p-3">{{ $author->id }}</td>
            <td class="p-3">{{ $author->name }}</td>
            <td class="p-3">{{ Str::limit($author->bio, 50) }}</td>

            <td class="p-3 text-center">
                <a href="{{ route('admin.authors.edit', $author->id) }}"
                   class="bg-blue-500 text-white px-3 py-1 rounded mr-2">
                    Sửa
                </a>

                <form action="{{ route('admin.authors.destroy', $author->id) }}"
                      method="POST" class="inline-block"
                      onsubmit="return confirm('Bạn chắc chắn muốn xóa?')">
                    @csrf
                    @method('DELETE')
                    <button class="bg-red-500 text-white px-3 py-1 rounded">
                        Xóa
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $authors->links() }}

@endsection
