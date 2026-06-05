@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto mt-8 px-4">

    @if(session('success'))
        <div class="mb-4 px-4 py-3 bg-green-800 border border-green-600 text-green-200 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-white">ประวัติชั่วโมง</h1>
            <p class="text-slate-400 text-sm mt-1">รายการชั่วโมงปฏิบัติงานทั้งหมดของคุณ</p>
        </div>
        <a href="{{ route('student.work_hours.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white text-sm font-medium rounded-lg transition">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            บันทึกชั่วโมง
        </a>
    </div>

    <!-- Table Card -->
    <div class="bg-slate-800 border border-slate-700 rounded-xl overflow-hidden shadow-lg">

        <!-- Table Header Label -->
        <div class="px-6 py-4 border-b border-slate-700 flex items-center gap-2">
            <div class="w-1 h-5 bg-blue-500 rounded-full"></div>
            <h2 class="font-semibold text-white">รายการชั่วโมงปฏิบัติงาน</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-700/40 text-slate-400 text-xs uppercase">
                    <tr>
                        <th class="px-5 py-3 text-left">วันที่ปฏิบัติงาน</th>
                        <th class="px-5 py-3 text-left">ชื่อกิจกรรม</th>
                        <th class="px-5 py-3 text-center">จำนวนชั่วโมง</th>
                        <th class="px-5 py-3 text-left">หลักฐาน</th>
                        <th class="px-5 py-3 text-center">สถานะ</th>
                        <th class="px-5 py-3 text-center">จัดการ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50">
                    @forelse($workHours as $work)
                    <tr class="hover:bg-slate-700/30 transition">

                        <!-- วันที่ -->
                        <td class="px-5 py-4">
                            <p class="text-white font-medium">{{ $work->created_at->format('d') }} {{ $work->created_at->locale('th')->monthName }} {{ $work->created_at->year + 543 }}</p>
                            <p class="text-slate-500 text-xs mt-0.5">{{ $work->scholarship->name ?? '-' }}</p>
                        </td>

                        <!-- กิจกรรม -->
                        <td class="px-5 py-4">
                            <p class="text-white">{{ $work->activity->name ?? '-' }}</p>
                            @if($work->description)
                                <p class="text-slate-500 text-xs mt-0.5 max-w-[200px] truncate" title="{{ $work->description }}">
                                    {{ $work->description }}
                                </p>
                            @endif
                        </td>

                        <!-- ชั่วโมง -->
                        <td class="px-5 py-4 text-center">
                            <span class="inline-flex items-baseline gap-1">
                                <span class="text-blue-400 font-bold text-lg">{{ $work->hours }}</span>
                                <span class="text-slate-500 text-xs">ชม.</span>
                            </span>
                        </td>

                        <!-- หลักฐาน -->
                        <td class="px-5 py-4">
                            @foreach($work->documents as $doc)
                                <a href="{{ asset('storage/'.$doc->file_path) }}"
                                   target="_blank"
                                   class="inline-flex items-center gap-1.5 text-blue-400 hover:text-blue-300 text-xs transition">
                                    @php $ext = pathinfo($doc->original_name, PATHINFO_EXTENSION); @endphp
                                    @if(in_array(strtolower($ext), ['jpg','jpeg','png']))
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    @else
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                        </svg>
                                    @endif
                                    {{ $doc->original_name }}
                                </a>
                            @endforeach
                            @if($work->documents->isEmpty())
                                <span class="text-slate-600 text-xs">ไม่มีไฟล์</span>
                            @endif
                        </td>

                        <!-- สถานะ -->
                        <td class="px-5 py-4 text-center">
                            @if($work->status === 'pending')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-yellow-500/15 text-yellow-400 border border-yellow-500/30 rounded-full text-xs font-medium">
                                    <span class="w-1.5 h-1.5 rounded-full bg-yellow-400 animate-pulse"></span>
                                    รอการตรวจสอบ
                                </span>
                            @elseif($work->status === 'approved')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-green-500/15 text-green-400 border border-green-500/30 rounded-full text-xs font-medium">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-400"></span>
                                    อนุมัติแล้ว
                                </span>
                            @elseif($work->status === 'rejected')
                                <div>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-red-500/15 text-red-400 border border-red-500/30 rounded-full text-xs font-medium">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-400"></span>
                                        ไม่ผ่าน
                                    </span>
                                    @if($work->reject_reason)
                                        <p class="text-red-500 text-xs mt-1">{{ $work->reject_reason }}</p>
                                    @endif
                                </div>
                            @endif
                        </td>

                        <!-- จัดการ -->
                        <td class="px-5 py-4 text-center">
                            @if(in_array($work->status, ['pending', 'rejected']))
                                <div class="flex items-center justify-center gap-2">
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
                                </div>
                            @else
                                <span class="text-slate-600 text-xs">—</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-16 text-center">
                            <svg class="w-12 h-12 text-slate-600 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            <p class="text-slate-500 mb-3">ยังไม่มีรายการ</p>
                            <a href="{{ route('student.work_hours.create') }}"
                               class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white text-sm rounded-lg transition">
                                บันทึกชั่วโมงแรก
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($workHours->count() > 0)
        <div class="px-6 py-3 border-t border-slate-700 text-xs text-slate-500">
            รวม {{ $workHours->count() }} รายการ
        </div>
        @endif
    </div>

</div>
@endsection
