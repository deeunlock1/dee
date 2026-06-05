@extends('layouts.app')

@section('content')

<!-- Header -->
<div class="mb-8">
    <h1 class="text-2xl font-bold text-white">สวัสดี, {{ auth()->user()->name }} 👋</h1>
    <p class="text-slate-400 text-sm mt-1">ติดตามสถานะชั่วโมงทุนของคุณ</p>
</div>

<!-- Stat Cards -->
<div class="grid grid-cols-3 gap-5 mb-8">

    <div class="bg-slate-800 border border-green-600/30 rounded-xl p-5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-green-500/15 flex items-center justify-center text-2xl flex-shrink-0">🎓</div>
        <div>
            <p class="text-slate-400 text-xs mb-1">จำนวนทุนที่อนุมัติ</p>
            <p class="text-3xl font-bold text-green-400">{{ $approvedApplications }}</p>
            <p class="text-slate-500 text-xs mt-0.5">ทุน</p>
        </div>
    </div>

    <div class="bg-slate-800 border border-blue-600/30 rounded-xl p-5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-blue-500/15 flex items-center justify-center text-2xl flex-shrink-0">✅</div>
        <div>
            <p class="text-slate-400 text-xs mb-1">ชั่วโมงที่ครบแล้ว</p>
            <p class="text-3xl font-bold text-blue-400">{{ $totalApprovedHours }}<span class="text-lg ml-1">ชม.</span></p>
        </div>
    </div>

    <div class="bg-slate-800 border border-yellow-600/30 rounded-xl p-5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-yellow-500/15 flex items-center justify-center text-2xl flex-shrink-0">⏳</div>
        <div>
            <p class="text-slate-400 text-xs mb-1">ชั่วโมงยังไม่ครบ</p>
            <p class="text-3xl font-bold text-yellow-400">{{ $totalRemainingHours }}<span class="text-lg ml-1">ชม.</span></p>
        </div>
    </div>

</div>

<!-- ภาพรวมสถานะทุน -->
<div class="bg-slate-800 border border-slate-700 rounded-xl overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-700 flex items-center gap-2">
        <div class="w-1 h-5 bg-blue-500 rounded-full"></div>
        <h2 class="font-semibold text-white">ภาพรวมสถานะทุนการศึกษา</h2>
    </div>

    @if($allWorks->isNotEmpty())
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-700/40 text-slate-400 text-xs uppercase">
                <tr>
                    <th class="px-5 py-3 text-left">ชื่อทุนการศึกษา</th>
                    <th class="px-5 py-3 text-center">ชั่วโมงที่ต้องเก็บ</th>
                    <th class="px-5 py-3 text-center">ชั่วโมงที่สะสมแล้ว</th>
                    <th class="px-5 py-3 text-center">ชั่วโมงคงเหลือ</th>
                    <th class="px-5 py-3 text-center">สถานะ</th>
                    <th class="px-5 py-3 text-center">การจัดการ</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-700/50">
                @foreach($allWorks as $s)
                <tr class="hover:bg-slate-700/30 transition">
                    <td class="px-5 py-4 text-white font-medium">{{ $s['scholarship']->name ?? '-' }}</td>
                    <td class="px-5 py-4 text-center text-slate-300">
                        {{ $s['totalRequired'] > 0 ? $s['totalRequired'].' ชม.' : '-' }}
                    </td>
                    <td class="px-5 py-4 text-center">
                        <span class="text-{{ $s['remaining'] == 0 ? 'green' : 'blue' }}-400 font-semibold">
                            {{ $s['approvedHours'] }} ชม.
                        </span>
                        @if($s['pendingCount'] > 0)
                            <span class="text-yellow-500 text-xs block">(รอตรวจสอบ {{ $s['pendingCount'] }} รายการ)</span>
                        @endif
                    </td>
                    <td class="px-5 py-4 text-center text-slate-300">
                        {{ $s['remaining'] > 0 ? $s['remaining'].' ชม.' : '0 ชม.' }}
                    </td>
                    <td class="px-5 py-4 text-center">
                        @if($s['remaining'] == 0)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-green-500/15 text-green-400 border border-green-500/30 rounded-full text-xs font-medium">
                                ✅ ผ่านเกณฑ์
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-amber-500/15 text-amber-400 border border-amber-500/30 rounded-full text-xs font-medium">
                                ⏳ กำลังสะสม
                            </span>
                        @endif
                    </td>
                    <td class="px-5 py-4 text-center">
                        <a href="{{ route('student.status.detail', $s['scholarship']->id) }}"
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-600/20 hover:bg-blue-600/40 text-blue-400 border border-blue-500/30 rounded-lg text-xs transition">
                            🔍 ดูรายละเอียด
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="px-6 py-12 text-center text-slate-500">
        <p>ยังไม่มีข้อมูลชั่วโมงทุน</p>
        <a href="{{ route('student.scholarships.index') }}"
           class="inline-block mt-3 px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white text-sm rounded-lg transition">
            บันทึกชั่วโมงทุน
        </a>
    </div>
    @endif
</div>

@endsection
