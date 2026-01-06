@extends('admin.layout')

@section('content')

<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Quản lý khách hàng</h1>
    <p class="text-gray-600">Theo dõi, chặn hoặc xóa người dùng.</p>
</div>

<!-- TABLE WRAPPER -->
<div class="bg-white shadow rounded-lg p-6">

    <table class="w-full border-collapse">
        <thead>
            <tr class="bg-gray-100 text-left">
                <th class="px-4 py-3 font-semibold">ID</th>
                <th class="px-4 py-3 font-semibold">Tên</th>
                <th class="px-4 py-3 font-semibold">Email</th>
                <th class="px-4 py-3 font-semibold">Trạng thái</th>
                <th class="px-4 py-3 font-semibold">Ngày tạo</th>
                <th class="px-4 py-3 font-semibold">Hành động</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($users as $user)
            <tr class="border-b hover:bg-gray-50">

                <td class="px-4 py-3">{{ $user->id }}</td>

                <td class="px-4 py-3 font-medium">{{ $user->name }}</td>

                <td class="px-4 py-3">{{ $user->email }}</td>

                <td class="px-4 py-3">
                    @if ($user->is_blocked)
                        <span class="px-3 py-1 text-sm bg-red-100 text-red-600 rounded-full font-medium">
                            Đang bị chặn
                        </span>
                    @else
                        <span class="px-3 py-1 text-sm bg-green-100 text-green-600 rounded-full font-medium">
                            Hoạt động
                        </span>
                    @endif
                </td>

                <td class="px-4 py-3 text-gray-600">
                    {{ $user->created_at->format('d/m/Y') }}
                </td>

                <td class="px-4 py-3 space-x-3">

                    @if ($user->is_blocked)
                        <a href="{{ route('admin.users.unblock', $user->id) }}"
                           class="text-blue-600 hover:underline font-medium">
                            Bỏ chặn
                        </a>
                    @else
                        <a href="{{ route('admin.users.block', $user->id) }}"
                           class="text-yellow-600 hover:underline font-medium">
                            Chặn
                        </a>
                    @endif

                    <a href="{{ route('admin.users.delete', $user->id) }}"
                       onclick="return confirm('Bạn có chắc muốn xóa tài khoản này?')"
                       class="text-red-600 hover:underline font-medium">
                       Xóa
                    </a>
                </td>

            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- PAGINATION -->
    <div class="mt-6">
        {{ $users->links('pagination::tailwind') }}
    </div>

</div>

@endsection
