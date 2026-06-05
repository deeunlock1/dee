<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = auth()->user();
        $student = $user->hasRole('student') ? $user->student : null;

        return view('profile.edit', compact('user', 'student'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $rules = [
            'name'  => 'required|string|max:255',
            'email' => 'required|email',
        ];

        if ($user->hasRole('student')) {
            $rules += [
                'student_code'  => 'nullable|string|max:13',
                'national_id'   => 'nullable|string|max:13',
                'birth_date'    => 'nullable|date',
                'phone'         => 'nullable|string|max:20',
                'address'       => 'nullable|string',
                'faculty'       => 'nullable|string|max:255',
                'major'         => 'nullable|string|max:255',
                'year'          => 'nullable|integer|min:1|max:4',
                'parent_name'   => 'nullable|string|max:255',
                'parent_phone'  => 'nullable|string|max:20',
                'family_income' => 'nullable|integer|min:0',
            ];
        }

        $request->validate($rules);

        $user->update($request->only('name', 'email'));

        if ($user->hasRole('student')) {
            Student::updateOrCreate(
                ['user_id' => $user->id],
                $request->only([
                    'student_code', 'national_id', 'birth_date', 'phone', 'address',
                    'faculty', 'major', 'year',
                    'parent_name', 'parent_phone', 'family_income',
                ])
            );
        }

        return redirect()->route('profile.edit')
            ->with('success', 'อัปเดตโปรไฟล์เรียบร้อย');
    }

    // หน้าเปลี่ยนรหัสผ่าน (ของตัวเอง)
    public function editPassword()
    {
        return view('profile.change_password');
    }

    // เปลี่ยนรหัสผ่าน (ของตัวเอง)
    public function updatePassword(Request $request)
    {
        $request->validate([
            'password' => 'required|confirmed|min:8',
        ]);

        $user = auth()->user();
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->route('dashboard')
            ->with('success', 'เปลี่ยนรหัสผ่านเรียบร้อยแล้ว');
    }
}
