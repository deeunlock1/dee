@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto">

    <!-- Header -->
    <div class="mb-6 flex items-center gap-4">
        <a href="{{ route('admin.user_roles.index') }}"
           class="p-2 rounded-lg bg-slate-800 hover:bg-slate-700 transition text-slate-400">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
        </a>
        <div>
            <h1 class="text-xl font-bold text-white">แก้ไขสิทธิ์ผู้ใช้</h1>
            <p class="text-slate-400 text-sm mt-0.5">{{ $user->name }} — {{ $user->email }}</p>
        </div>
    </div>

    <div class="bg-slate-800 border border-slate-700 rounded-xl p-6">
        <form method="POST" action="{{ route('admin.user_roles.update', $user->id) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1.5">บทบาทในระบบ</label>
                <select name="role"
                        class="w-full bg-slate-900 border border-slate-600 text-white rounded-xl px-4 py-3
                               focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @foreach($roles as $role)
                        <option value="{{ $role }}" {{ $user->role === $role ? 'selected' : '' }}>
                            {{ ucfirst($role) }}
                        </option>
                    @endforeach
                </select>
                @error('role')
                    <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit"
                        class="flex-1 py-3 bg-blue-600 hover:bg-blue-500 text-white font-semibold rounded-xl transition">
                    บันทึก
                </button>
                <a href="{{ route('admin.user_roles.index') }}"
                   class="px-6 py-3 bg-slate-700 hover:bg-slate-600 text-slate-300 rounded-xl transition text-center">
                    ยกเลิก
                </a>
            </div>
        </form>
    </div>

</div>
@endsection
