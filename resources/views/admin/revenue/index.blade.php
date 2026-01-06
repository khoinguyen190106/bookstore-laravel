@extends('admin.layout')

@section('content')

<main class="p-10">

    <h1 class="text-3xl font-bold mb-6">Báo cáo doanh thu tháng {{ $month }}</h1>

    <div class="bg-white p-6 rounded shadow">
        <p><strong>Tổng doanh thu:</strong> {{ number_format($totalRevenue) }} đ</p>
        <p><strong>Tổng tiền nhập hàng:</strong> {{ number_format($totalImportCost) }} đ</p>
        <p><strong>Tổng thuế:</strong> {{ number_format($totalTax) }} đ</p>
        <p><strong>Tổng lợi nhuận:</strong> {{ number_format($totalProfit) }} đ</p>
    </div>

</main>

@endsection
