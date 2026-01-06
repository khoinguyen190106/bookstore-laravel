<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Danh sách người dùng
    public function index()
    {
        $users = User::paginate(20);
        return view('admin.users.index', compact('users'));
    }

    // Chặn tài khoản
    public function block($id)
    {
        $user = User::findOrFail($id);
        $user->is_blocked = 1;
        $user->save();

        return redirect()->back()->with('success', 'Đã chặn tài khoản.');
    }

    // Bỏ chặn tài khoản
    public function unblock($id)
    {
        $user = User::findOrFail($id);
        $user->is_blocked = 0;
        $user->save();

        return redirect()->back()->with('success', 'Đã bỏ chặn tài khoản.');
    }

    // Xóa tài khoản
    public function delete($id)
{
    $user = User::findOrFail($id);

    $user->delete();

    return redirect()->route('admin.users.index')
                     ->with('success', 'Xóa người dùng thành công!');
}

}
