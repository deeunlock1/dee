@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto mt-10 px-4">

    <div class="bg-slate-800 border border-slate-700 rounded-xl px-6 py-4 mb-6">
        <h1 class="text-xl font-semibold text-white">สถานะชั่วโมงทุนของฉัน</h1>
        <p class="text-sm text-slate-400 mt-1">ภาพรวมการเข้าร่วมกิจกรรมแยกตามทุน</p>
    </div>

    <div class="bg-slate-800 border border-slate-700 rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-700/40 text-slate-400 text-xs uppercase">
                    <tr>
                        <th class="px-5 py-3 text-left">ชื่อทุนการศึกษา</th>
                        <th class="px-5 py-3 text-center">เป้าหมาย</th>
                        <th class="px-5 py-3 text-center">สะสมแล้ว</th>
                        <th class="px-5 py-3 text-center">คงเหลือ</th>
                        <th class="px-5 py-3 text-center">สถานะ</th>
                        <th class="px-5 py-3 text-center">การจัดการ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50">
                    @forelse($byScholarship as $scholarshipId => $works)
                    @php
                        $scholarship   = \App\Models\Scholarship::with('activities')->find($scholarshipId);
                        $totalRequired = $scholarship?->required_hours ?? 0;
                        $approved      = $works->where('status', 'approved')->sum('hours');
                        $remaining     = max(0, $totalRequired - $approved);
                        $passed        = $remaining == 0;
                    @endphp
                    <tr class="hover:bg-slate-700/30 transition">
                        <td class="px-5 py-4">
                            <p class="text-white font-medium">{{ $scholarship->name ?? 'ไม่ระบุ' }}</p>
                            @if($scholarship?->provider_name)
                                <p class="text-slate-500 text-xs mt-0.5">{{ $scholarship->provider_name }}</p>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-center text-slate-300">
                            {{ $totalRequired > 0 ? $totalRequired.' ชม.' : '-' }}
                        </td>
                        <td class="px-5 py-4 text-center font-semibold text-blue-400">
                            {{ $approved }} ชม.
                        </td>
                        <td class="px-5 py-4 text-center text-slate-300">
                            {{ $remaining }} ชม.
                        </td>
                        <td class="px-5 py-4 text-center">
                            @if($passed)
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
                            <a href="{{ route('student.status.detail', $scholarshipId) }}"
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-600/20 hover:bg-blue-600/40 text-blue-400 border border-blue-500/30 rounded-lg text-xs transition">
                                🔍 รายละเอียด
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-12 text-center text-slate-500">
                            ยังไม่มีรายการ —
                            <a href="{{ route('student.scholarships.index') }}" class="text-blue-400 underline">บันทึกชั่วโมงแรก</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
