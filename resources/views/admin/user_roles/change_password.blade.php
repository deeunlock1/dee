@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto mt-12 px-4">

    <!-- Header -->
    <div class="bg-slate-800 border border-slate-700 rounded-t-2xl px-6 py-5">
        <h1 class="text-xl font-semibold text-white flex items-center gap-2">
            🔒 เปลี่ยนรหัสผ่าน
        </h1>
        <p class="text-sm text-slate-400 mt-1">
            ผู้ใช้งาน: <span class="text-slate-200 font-medium">{{ $user->name }}</span>
        </p>
    </div>

    <!-- Card -->
    <div class="bg-slate-900 border border-slate-700 rounded-b-2xl shadow-xl p-6">

        <form action="{{ route('admin.user_roles.update_password', $user->id) }}" method="POST" class="space-y-5">
            @csrf

            <!-- New password -->
            <div>
                <label class="block text-sm text-slate-300 mb-1">
                    รหัสผ่านใหม่ <span class="text-slate-500 text-xs">(อย่างน้อย 8 ตัวอักษร)</span>
                </label>
                <input
                    type="password"
                    name="password"
                    required
                    class="w-full rounded-lg bg-slate-800 border border-slate-600
                           text-white px-3 py-2
                           focus:outline-none focus:ring-2 focus:ring-blue-500
                           @error('password') border-red-500 @enderror">
                @error('password')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Confirm password -->
            <div>
                <label class="block text-sm text-slate-300 mb-1">
                    ยืนยันรหัสผ่านใหม่
                </label>
                <input
                    type="password"
                    name="password_confirmation"
                    required
                    class="w-full rounded-lg bg-slate-800 border border-slate-600
                           text-white px-3 py-2
                           focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-between pt-4">

                <!-- Back button -->
                <a href="{{ route('admin.user_roles.index') }}"
                   class="inline-flex items-center gap-2 text-sm text-slate-300 hover:text-white transition">
                    ← กลับไปหน้าจัดการผู้ใช้
                </a>

                <!-- Save button -->
                <button
                    type="submit"
                    class="px-5 py-2 rounded-lg bg-blue-600 text-white
                           hover:bg-blue-700 transition font-medium shadow">
                    บันทึกการเปลี่ยนแปลง
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
