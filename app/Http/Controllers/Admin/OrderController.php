<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;


class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('user')
           ->orderBy('id', 'desc')
           ->paginate(10); // mỗi trang 10 đơn


        return view('admin.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with('items.book', 'user')->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, $id)
{
    $order = Order::findOrFail($id);
    $order->status = $request->status;
    $order->save();

    return redirect()->back()->with('success', 'Cập nhật đơn hàng thành công!');
}


    // Tính doanh thu hàng tháng
    public function revenueReport(Request $request)
{
    // Chọn tháng (mặc định: tháng hiện tại)
    $month = $request->month ?? now()->format('Y-m');

    [$year, $monthNumber] = explode('-', $month);

    // Lấy tất cả đơn hoàn thành trong tháng
    $orders = Order::whereYear('created_at', $year)
        ->whereMonth('created_at', $monthNumber)
        ->where('status', 'completed')
        ->with('items.book')
        ->get();

    $totalRevenue = 0;
    $totalImportCost = 0;
    $totalTax = 0;
    $totalProfit = 0;

    foreach ($orders as $order) {

        $totalRevenue += $order->total;


        foreach ($order->items as $item) {

            $import = $item->book->import_price * $item->quantity;
            $sell   = $item->price * $item->quantity;

            $tax = $sell * 0.05;
            $profit = $sell - $import - $tax;

            $totalImportCost += $import;
            $totalTax        += $tax;
            $totalProfit     += $profit;
        }
    }

    return view('admin.revenue.index', [
        'month' => $month,
        'totalRevenue' => $totalRevenue,
        'totalImportCost' => $totalImportCost,
        'totalTax' => $totalTax,
        'totalProfit' => $totalProfit,
        'orders' => $orders,
    ]);
}


}

