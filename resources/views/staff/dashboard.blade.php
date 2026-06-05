@extends('layouts.app')

@section('content')

<!-- Header -->
<div class="mb-8">
    <h1 class="text-2xl font-bold text-white">Staff Dashboard</h1>
    <p class="text-slate-400 text-sm mt-1">ภาพรวมการตรวจสอบชั่วโมงกิจกรรม</p>
</div>

<!-- Alert pending -->
@if($pendingCount > 0)
<div class="mb-6 flex items-center justify-between gap-4 p-4 bg-yellow-500/10 border border-yellow-600/40 rounded-xl">
    <div class="flex items-center gap-3">
        <span class="text-xl">🔔</span>
        <p class="text-yellow-300 text-sm font-medium">มีรายการรอตรวจสอบ <strong>{{ $pendingCount }}</strong> รายการ</p>
    </div>
    <a href="{{ route('staff.check_hours') }}"
       class="flex-shrink-0 px-4 py-1.5 bg-yellow-600 hover:bg-yellow-500 text-white text-sm rounded-lg transition">
        ตรวจสอบเลย
    </a>
</div>
@endif

<!-- Stat Cards -->
<div class="grid grid-cols-3 gap-5 mb-8">

    <div class="bg-slate-800 border border-slate-700 rounded-xl p-5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-amber-500/15 flex items-center justify-center text-2xl flex-shrink-0">🎓</div>
        <div>
            <p class="text-slate-400 text-xs mb-1">จำนวนทุน</p>
            <p class="text-3xl font-bold text-amber-400">{{ $totalScholarships }}</p>
            <p class="text-slate-500 text-xs mt-0.5">ทุน</p>
        </div>
    </div>

    <div class="bg-slate-800 border border-yellow-600/30 rounded-xl p-5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-yellow-500/15 flex items-center justify-center text-2xl flex-shrink-0">⏳</div>
        <div>
            <p class="text-slate-400 text-xs mb-1">รอตรวจสอบ</p>
            <p class="text-3xl font-bold text-yellow-400">{{ $pendingCount }}</p>
            <p class="text-slate-500 text-xs mt-0.5">รายการ</p>
        </div>
    </div>

    <div class="bg-slate-800 border border-green-600/30 rounded-xl p-5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-green-500/15 flex items-center justify-center text-2xl flex-shrink-0">✅</div>
        <div>
            <p class="text-slate-400 text-xs mb-1">ดำเนินการแล้ว</p>
            <p class="text-3xl font-bold text-green-400">{{ $approvedCount }}</p>
            <p class="text-slate-500 text-xs mt-0.5">รายการ</p>
        </div>
    </div>

</div>

<!-- Latest Table -->
<div class="bg-slate-800 border border-slate-700 rounded-xl overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-700 flex items-center justify-between">
        <h2 class="font-semibold text-white">รายการล่าสุด</h2>
        <a href="{{ route('staff.check_hours') }}" class="text-xs text-blue-400 hover:underline">ดูทั้งหมด →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-700/50 text-slate-400 text-xs uppercase">
                <tr>
                    <th class="px-5 py-3 text-left">นักศึกษา</th>
                    <th class="px-5 py-3 text-left">ทุน</th>
                    <th class="px-5 py-3 text-center">ชม.</th>
                    <th class="px-5 py-3 text-center">สถานะ</th>
                    <th class="px-5 py-3 text-left">วันที่</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-700/60">
                @forelse($latestWorks as $work)
                <tr class="hover:bg-slate-700/30 transition">
                    <td class="px-5 py-3 text-white font-medium">{{ $work->user->name }}</td>
                    <td class="px-5 py-3 text-slate-400">{{ $work->scholarship->name ?? '-' }}</td>
                    <td class="px-5 py-3 text-center font-bold text-blue-400">{{ $work->hours }}</td>
                    <td class="px-5 py-3 text-center">
                        @if($work->status === 'pending')
                            <span class="px-2.5 py-1 bg-yellow-500/15 text-yellow-400 rounded-full text-xs font-medium">รอตรวจสอบ</span>
                        @elseif($work->status === 'approved')
                            <span class="px-2.5 py-1 bg-green-500/15 text-green-400 rounded-full text-xs font-medium">อนุมัติแล้ว</span>
                        @elseif($work->status === 'rejected')
                            <span class="px-2.5 py-1 bg-red-500/15 text-red-400 rounded-full text-xs font-medium">ไม่ผ่าน</span>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-slate-500">{{ $work->created_at->format('d/m/Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-5 py-10 text-center text-slate-500">ยังไม่มีรายการ</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
