@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto mt-6 px-4">

    <!-- Back -->
    <button onclick="history.back()"
            class="inline-flex items-center gap-2 text-sm text-slate-400 hover:text-white mb-5 transition">
        ← กลับ
    </button>

    <!-- Header -->
    <div class="flex items-start justify-between mb-4">
        <div>
            <h1 class="text-xl font-bold text-white">📊 รายละเอียดชั่วโมงทุน: {{ $scholarship->name }}</h1>
            <div class="flex items-center gap-3 mt-2 text-sm flex-wrap">
                @if($remaining == 0 && $totalRequired > 0)
                    <span class="px-2.5 py-1 bg-green-500/15 text-green-400 border border-green-500/30 rounded-full text-xs">ผ่านเกณฑ์</span>
                @else
                    <span class="px-2.5 py-1 bg-amber-500/15 text-amber-400 border border-amber-500/30 rounded-full text-xs">กำลังสะสม</span>
                @endif
                <span class="text-slate-400">สะสมแล้ว: <span class="text-blue-400 font-semibold">{{ $approvedHours }} ชม.</span></span>
                @if($totalRequired > 0)
                    <span class="text-slate-400">เหลือ: <span class="text-yellow-400 font-semibold">{{ $remaining }} ชม.</span></span>
                    <span class="text-slate-400">เป้าหมาย: <span class="text-white font-semibold">{{ $totalRequired }} ชม.</span></span>
                @endif
            </div>
        </div>
        <a href="{{ route('student.work_hours.create', ['scholarship_id' => $scholarship->id]) }}"
           class="flex-shrink-0 px-4 py-2 bg-green-600 hover:bg-green-500 text-white text-sm font-medium rounded-lg transition">
            + บันทึกชั่วโมงทุนใหม่
        </a>
    </div>

    <!-- Table -->
    <div class="bg-slate-800 border border-slate-700 rounded-xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-700 flex items-center gap-2">
            <div class="w-1 h-5 bg-blue-500 rounded-full"></div>
            <h2 class="font-semibold text-white text-sm">รายการชั่วโมงที่บันทึก</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-700/40 text-slate-400 text-xs uppercase">
                    <tr>
                        <th class="px-5 py-3 text-left whitespace-nowrap">วันที่</th>
                        <th class="px-5 py-3 text-left">ชื่อกิจกรรม</th>
                        <th class="px-5 py-3 text-center whitespace-nowrap">จำนวนชั่วโมง</th>
                        <th class="px-5 py-3 text-center">หลักฐาน</th>
                        <th class="px-5 py-3 text-center whitespace-nowrap">สถานะ</th>
                        <th class="px-5 py-3 text-center whitespace-nowrap">การจัดการ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50">
                    @forelse($works as $work)
                    <tr class="hover:bg-slate-700/30 transition">
                        <td class="px-5 py-3 text-slate-400 text-xs">{{ $work->created_at->format('d/m/Y') }}</td>
                        <td class="px-5 py-3 text-white text-xs">{{ $work->activity?->name ?? '-' }}</td>
                        <td class="px-5 py-3 text-center font-semibold text-blue-400">{{ $work->hours }} ชม.</td>
                        <td class="px-5 py-3 text-center">
                            @php $doc = $work->documents->first(); @endphp
                            @if($doc)
                                <a href="{{ asset('storage/'.$doc->file_path) }}" target="_blank"
                                   class="text-blue-400 hover:text-blue-300 text-xs">{{ $doc->original_name }}</a>
                            @else
                                <span class="text-slate-600 text-xs">-</span>
                            @endif
                        </td>
                        <td class="px-5 py-3 text-center whitespace-nowrap">
                            @if($work->status === 'pending')
                                <span class="px-2.5 py-1 bg-yellow-500/15 text-yellow-400 rounded-full text-xs">รอตรวจสอบ</span>
                            @elseif($work->status === 'approved')
                                <span class="px-2.5 py-1 bg-green-500/15 text-green-400 rounded-full text-xs">อนุมัติแล้ว</span>
                            @elseif($work->status === 'rejected')
                                <span class="px-2.5 py-1 bg-red-500/15 text-red-400 rounded-full text-xs">ไม่ผ่าน</span>
                            @endif
                        </td>
                        <td class="px-5 py-3 text-center whitespace-nowrap">
                            <div class="flex items-center justify-center gap-2">
                                @if(in_array($work->status, ['pending', 'rejected']))
                                    <a href="{{ route('student.work_hours.edit', $work->id) }}"
                                       class="px-3 py-1.5 bg-slate-600 hover:bg-slate-500 text-white text-xs rounded-lg transition">
                                        แก้ไข
                                    </a>
                                    <form method="POST" action="{{ route('student.work_hours.destroy', $work->id) }}"
                                          onsubmit="return confirm('ลบรายการนี้?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1.5 bg-red-600/80 hover:bg-red-600 text-white text-xs rounded-lg transition">
                                            ลบ
                                        </button>
                                    </form>
                                @else
                                    <span class="text-slate-600 text-xs">—</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-10 text-center text-slate-500">ยังไม่มีรายการ</td>
                    </tr>
                    @endforelse
                </tbody>
                @if($works->isNotEmpty())
                <tfoot class="border-t border-slate-700 bg-slate-700/20">
                    <tr>
                        <td colspan="3" class="px-5 py-3 text-slate-400 text-xs">รวมทั้งหมด</td>
                        <td class="px-5 py-3 text-center font-bold text-blue-400">{{ $works->sum('hours') }} ชม.</td>
                        <td colspan="3"></td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>

</div>
@endsection
