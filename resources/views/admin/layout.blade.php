<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Admin - Quản lý</title>

    <!-- TailwindCSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>

<body class="bg-gray-100 flex">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-gray-900 text-white min-h-screen p-6 flex flex-col space-y-5">

        <h2 class="text-xl font-bold flex items-center gap-2">
            📚 Admin Panel
        </h2>

        <nav class="space-y-2">
            <p class="mt-2 text-sm text-gray-300">
                Xin chào, {{ Auth::guard('admin')->user()->name }}

            </p>

            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-4 py-2 rounded hover:bg-gray-700">
                <i class="fa fa-home"></i> Dashboard
            </a>

            <a href="{{ route('admin.authors.index') }}"
                class="flex items-center gap-2 px-4 py-2 rounded hover:bg-gray-700">
                <i class="fa fa-user-pen mr-2"></i> Tác giả
            </a>


            <a href="{{ route('admin.books.index') }}"
                class="flex items-center gap-2 px-4 py-2 rounded hover:bg-gray-700">
                <i class="fa fa-book"></i> Quản lý sách
            </a>

            <a href="{{ route('admin.books.create') }}"
                class="flex items-center gap-2 px-4 py-2 rounded hover:bg-gray-700">
                <i class="fa fa-plus"></i> Thêm sách
            </a>

            <a href="{{ route('admin.users.index') }}"
                class="flex items-center gap-2 px-4 py-2 rounded hover:bg-gray-700">
                <i class="fa fa-users"></i> Quản lý người dùng
            </a>

            <a href="{{ route('admin.orders.index') }}"
                class="flex items-center gap-2 px-4 py-2 rounded hover:bg-gray-700">
                <i class="fa fa-receipt"></i> Đơn hàng
            </a>

            <a href="{{ route('admin.revenue') }}" class="flex items-center gap-2 px-4 py-2 rounded hover:bg-gray-700">
                <i class="fa fa-chart-line mr-2"></i> Doanh thu tháng
            </a>

        </nav>

        <!-- Đặt nút Đăng xuất ngay dưới menu -->
        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit"
                class="w-full flex items-center gap-2 px-4 py-2 bg-red-600 hover:bg-red-700 rounded text-left">
                <i class="fa fa-sign-out-alt"></i> Đăng xuất
            </button>
        </form>

    </aside>


    <!-- MAIN CONTENT AREA -->
    <main class="flex-1 p-10">

        <!-- KHUNG NỘI DUNG GIỐNG TRANG QUẢN LÝ SÁCH -->
        <div class="bg-white shadow rounded-lg p-8">

            @yield('content')

        </div>

    </main>

</body>

</html>
