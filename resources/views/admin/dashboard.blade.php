@extends('layouts.app')

@section('content')

<!-- Header -->
<div class="mb-8 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold text-white">Admin Dashboard</h1>
        <p class="text-slate-400 text-sm mt-1">ภาพรวมการจัดการผู้ใช้งานระบบ</p>
    </div>
    <div class="text-xs text-slate-500 bg-slate-800 px-3 py-1.5 rounded-lg">
        {{ now()->locale('th')->translatedFormat('d M Y') }}
    </div>
</div>

<!-- Stat Cards Row 1 -->
<div class="grid grid-cols-3 gap-4 mb-4">
    <div class="bg-slate-800 rounded-xl p-5 border border-slate-700 flex items-center gap-4">
        <div class="w-11 h-11 rounded-lg bg-blue-500/15 flex items-center justify-center text-2xl flex-shrink-0">👥</div>
        <div>
            <p class="text-slate-400 text-xs mb-1">ผู้ใช้ทั้งหมด</p>
            <p class="text-3xl font-bold text-blue-400">{{ $totalUsers ?? 0 }}</p>
        </div>
    </div>
    <div class="bg-slate-800 rounded-xl p-5 border border-slate-700 flex items-center gap-4">
        <div class="w-11 h-11 rounded-lg bg-purple-500/15 flex items-center justify-center text-2xl flex-shrink-0">🧑‍🎓</div>
        <div>
            <p class="text-slate-400 text-xs mb-1">นักศึกษา</p>
            <p class="text-3xl font-bold text-purple-400">{{ $totalStudents ?? 0 }}</p>
        </div>
    </div>
    <div class="bg-slate-800 rounded-xl p-5 border border-slate-700 flex items-center gap-4">
        <div class="w-11 h-11 rounded-lg bg-green-500/15 flex items-center justify-center text-2xl flex-shrink-0">🧑‍💼</div>
        <div>
            <p class="text-slate-400 text-xs mb-1">เจ้าหน้าที่</p>
            <p class="text-3xl font-bold text-green-400">{{ $totalStaff ?? 0 }}</p>
        </div>
    </div>
</div>

<!-- Stat Cards Row 2 -->
<div class="grid grid-cols-3 gap-4 mb-8">
    <div class="bg-slate-800 rounded-xl p-5 border border-slate-700 flex items-center gap-4">
        <div class="w-11 h-11 rounded-lg bg-amber-500/15 flex items-center justify-center text-2xl flex-shrink-0">🎓</div>
        <div>
            <p class="text-slate-400 text-xs mb-1">จำนวนทุน</p>
            <p class="text-3xl font-bold text-amber-400">{{ $totalScholarships ?? 0 }}</p>
        </div>
    </div>
    <div class="bg-slate-800 rounded-xl p-5 border border-yellow-600/30 flex items-center gap-4">
        <div class="w-11 h-11 rounded-lg bg-yellow-500/15 flex items-center justify-center text-2xl flex-shrink-0">🔔</div>
        <div>
            <p class="text-slate-400 text-xs mb-1">รอตรวจสอบ</p>
            <p class="text-3xl font-bold text-yellow-400">{{ $pendingCount ?? 0 }}</p>
        </div>
    </div>
    <div class="bg-slate-800 rounded-xl p-5 border border-slate-700 flex items-center gap-4">
        <div class="w-11 h-11 rounded-lg bg-sky-500/15 flex items-center justify-center text-2xl flex-shrink-0">✅</div>
        <div>
            <p class="text-slate-400 text-xs mb-1">อนุมัติแล้ว</p>
            <p class="text-3xl font-bold text-sky-400">{{ $approvedCount ?? 0 }}</p>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<h2 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-4">เมนูด่วน</h2>
<div class="grid grid-cols-2 gap-5">

    <a href="{{ route('admin.user_roles.index') }}"
       class="group bg-slate-800 hover:bg-slate-750 border border-slate-700 hover:border-blue-600/50 rounded-xl p-5 transition block">
        <div class="w-10 h-10 rounded-lg bg-blue-500/15 flex items-center justify-center text-xl mb-4 group-hover:bg-blue-500/25 transition">👤</div>
        <h3 class="font-semibold text-white mb-1">จัดการผู้ใช้</h3>
        <p class="text-slate-400 text-sm">เพิ่ม / แก้ไข / ลบ ผู้ใช้และสิทธิ์ในระบบ</p>
        <span class="mt-3 inline-flex items-center text-xs text-blue-400 group-hover:underline">ดูทั้งหมด →</span>
    </a>

    <a href="{{ route('profile.edit') }}"
       class="group bg-slate-800 hover:bg-slate-750 border border-slate-700 hover:border-slate-500 rounded-xl p-5 transition block">
        <div class="w-10 h-10 rounded-lg bg-slate-600/40 flex items-center justify-center text-xl mb-4 group-hover:bg-slate-600/60 transition">✏️</div>
        <h3 class="font-semibold text-white mb-1">แก้ไขข้อมูลตัวเอง</h3>
        <p class="text-slate-400 text-sm">แก้ไขชื่อ อีเมล และข้อมูลส่วนตัว</p>
        <span class="mt-3 inline-flex items-center text-xs text-slate-400 group-hover:underline">แก้ไข →</span>
    </a>

</div>

@endsection
