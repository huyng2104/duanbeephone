<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\ActivityLog;

class UserController extends Controller
{
    public function index()
    {
        $users = User::paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $roles = ['user', 'moderator', 'admin'];
        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:191',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'phone' => 'nullable|string|max:20',
            'role' => 'nullable|string',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'phone' => $validated['phone'] ?? null,
            'role' => $validated['role'] ?? 'user',
        ]);

        ActivityLog::create([
            'user_id' => $user->id,
            'actor_id' => session('admin_id') ?? null,
            'action' => 'created_user',
            'meta' => ['email' => $user->email],
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return redirect('/admin/users')->with('success', 'Tạo người dùng thành công');
    }

    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $roles = ['user', 'moderator', 'admin'];
        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:191',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        if ($request->has('role')) {
            $validated['role'] = $request->input('role');
        }

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $user->update($validated);

        ActivityLog::create([
            'user_id' => $user->id,
            'actor_id' => session('admin_id') ?? null,
            'action' => 'updated_user',
            'meta' => $validated,
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return redirect('/admin/users')->with('success', 'Cập nhật người dùng thành công');
    }

    public function toggleLock(User $user)
    {
        $user->is_locked = ! $user->is_locked;
        $user->save();

        ActivityLog::create([
            'user_id' => $user->id,
            'actor_id' => session('admin_id') ?? null,
            'action' => $user->is_locked ? 'locked_user' : 'unlocked_user',
            'meta' => null,
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return redirect()->back()->with('success', 'Cập nhật trạng thái khóa tài khoản thành công');
    }

    public function resetPassword(User $user)
    {
        $new = Str::random(10);
        $user->password = $new;
        $user->save();

        ActivityLog::create([
            'user_id' => $user->id,
            'actor_id' => session('admin_id') ?? null,
            'action' => 'reset_password',
            'meta' => ['new_password' => $new],
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return redirect()->back()->with('success', 'Mật khẩu đã được reset. Mật khẩu mới: ' . $new);
    }

    public function activities(User $user)
    {
        $logs = ActivityLog::where('user_id', $user->id)->orderByDesc('created_at')->paginate(20);
        return view('admin.users.activities', compact('user', 'logs'));
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect('/admin/users')->with('success', 'Xóa người dùng thành công');
    }
}
