<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserRoleController extends Controller
{
    public function index(Request $request)
    {
        $filterRole = $request->filled('role') && $request->role !== 'all' ? $request->role : null;

        $query = User::with('student');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request, $filterRole) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
                if ($filterRole === 'student') {
                    $q->orWhereHas('student', fn($s) =>
                        $s->where('student_code', 'like', '%' . $request->search . '%')
                    );
                }
            });
        }

        if ($filterRole) {
            $query->where('role', $filterRole);
        }

        $all = $query->get();

        if ($filterRole === 'student') {
            $all = $all->sortBy(function ($u) {
                return [$u->student?->student_code ?? 'zzz', $u->name];
            })->values();
        } else {
            $all = $all->sortBy(function ($u) {
                $rank = match($u->role) { 'student' => 0, 'staff' => 1, default => 2 };
                return [$rank, $u->name];
            })->values();
        }

        $users = new \Illuminate\Pagination\LengthAwarePaginator(
            $all->forPage(request('page', 1), 15),
            $all->count(),
            15,
            request('page', 1),
            ['path' => request()->url(), 'query' => request()->query()]
        );

        return view('admin.user_roles.index', compact('users', 'filterRole'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $roles = ['administrator', 'staff', 'student'];
        return view('admin.user_roles.edit', compact('user', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'role' => 'required|in:administrator,staff,student',
        ]);

        $user = User::findOrFail($id);
        $user->role = $request->role;
        $user->save();

        return redirect()->route('admin.user_roles.index')
            ->with('success', 'อัปเดตสิทธิ์ผู้ใช้เรียบร้อย');
    }

    // ✅ แสดงฟอร์ม
    public function changePasswordForm($id)
    {
        $user = User::findOrFail($id);
        return view('admin.user_roles.change_password', compact('user'));
    }

    // ✅ บันทึกรหัสผ่าน (สำคัญที่สุด)
    public function changePassword(Request $request, $id)
    {
        $request->validate([
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::findOrFail($id);

        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->route('admin.user_roles.index')
            ->with('success', 'เปลี่ยนรหัสผ่านสำเร็จ');
    }

    public function studentProfile($id)
    {
        $user    = User::with('student')->findOrFail($id);
        $student = $user->student;
        return view('admin.user_roles.student_profile', compact('user', 'student'));
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if (auth()->id() === $user->id) {
            return back()->with('error', 'ไม่สามารถลบบัญชีของตัวเองได้');
        }

        $user->delete();

        return redirect()->route('admin.user_roles.index')
            ->with('success', 'ลบผู้ใช้งานเรียบร้อย');
    }
}
