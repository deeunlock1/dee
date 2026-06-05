@extends('layouts.app')

@section('content')
<div class="max-w-full mx-auto mt-6 px-4">

    <!-- Header -->
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">รายงานชั่วโมงกิจกรรม</h1>
            <p class="text-slate-400 text-sm mt-1">สรุปชั่วโมงปฏิบัติงานของนักศึกษาแยกตามทุนและกิจกรรม</p>
        </div>
    </div>

    <!-- Scholarship Selector -->
    <div class="bg-slate-800 border border-slate-700 rounded-xl p-5 mb-6">
        <form method="GET" action="{{ route('staff.report') }}" class="flex flex-wrap gap-4 items-end">
            <div class="flex-1 min-w-64">
                <label class="block text-xs text-slate-400 mb-1.5 font-medium">เลือกทุนการศึกษา</label>
                <select name="scholarship_id"
                        onchange="this.form.submit()"
                        class="w-full rounded-lg bg-slate-700 border border-slate-600 text-white px-3 py-2.5 text-sm focus:outline-none focus:border-blue-500">
                    <option value="">-- เลือกทุน --</option>
                    @foreach($scholarships as $s)
                        <option value="{{ $s->id }}" {{ request('scholarship_id') == $s->id ? 'selected' : '' }}>
                            {{ $s->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            @if($scholarship)
            <div class="flex gap-2">
                <a href="{{ route('staff.report') }}"
                   class="px-4 py-2.5 bg-slate-700 text-slate-300 rounded-lg hover:bg-slate-600 text-sm transition">
                    ล้างตัวกรอง
                </a>
            </div>
            @endif
        </form>
    </div>

    @if(!$scholarship)
        <!-- Empty State -->
        <div class="bg-slate-800 border border-slate-700 rounded-xl px-6 py-16 text-center">
            <div class="w-16 h-16 rounded-full bg-slate-700 flex items-center justify-center mx-auto mb-4 text-3xl">📊</div>
            <p class="text-slate-300 font-medium mb-1">เลือกทุนการศึกษาเพื่อดูรายงาน</p>
            <p class="text-slate-500 text-sm">ข้อมูลจะแสดงเป็นตารางชั่วโมงของนักศึกษาแต่ละคน</p>
        </div>

    @elseif($studentMatrix->isEmpty())
        <!-- No Data -->
        <div class="bg-slate-800 border border-slate-700 rounded-xl px-6 py-16 text-center">
            <div class="w-16 h-16 rounded-full bg-slate-700 flex items-center justify-center mx-auto mb-4 text-3xl">👤</div>
            <p class="text-slate-300 font-medium mb-1">ยังไม่มีนักศึกษาบันทึกชั่วโมงในทุนนี้</p>
            <p class="text-slate-500 text-sm">{{ $scholarship->name }}</p>
        </div>

    @else
        <!-- Summary Bar -->
        <div class="grid grid-cols-3 gap-4 mb-5">
            <div class="bg-slate-800 border border-slate-700 rounded-xl p-4 flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-blue-500/15 flex items-center justify-center text-xl flex-shrink-0">🎓</div>
                <div>
                    <p class="text-slate-400 text-xs">ทุน</p>
                    <p class="text-white font-semibold text-sm">{{ $scholarship->name }}</p>
                </div>
            </div>
            <div class="bg-slate-800 border border-slate-700 rounded-xl p-4 flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-purple-500/15 flex items-center justify-center text-xl flex-shrink-0">👥</div>
                <div>
                    <p class="text-slate-400 text-xs">นักศึกษาที่บันทึกชั่วโมง</p>
                    <p class="text-white font-bold text-2xl">{{ $studentMatrix->count() }}<span class="text-sm font-normal text-slate-400 ml-1">คน</span></p>
                </div>
            </div>
            <div class="bg-slate-800 border border-slate-700 rounded-xl p-4 flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-green-500/15 flex items-center justify-center text-xl flex-shrink-0">✅</div>
                <div>
                    <p class="text-slate-400 text-xs">ผ่านเกณฑ์</p>
                    <p class="text-white font-bold text-2xl">
                        {{ $studentMatrix->where('studentStatus', 'ผ่านเกณฑ์')->count() }}
                        <span class="text-sm font-normal text-slate-400 ml-1">/ {{ $studentMatrix->count() }} คน</span>
                    </p>
                </div>
            </div>
        </div>

        <!-- Matrix Table -->
        <div class="bg-slate-800 border border-slate-700 rounded-xl overflow-hidden shadow-lg">
            <div class="px-5 py-3.5 border-b border-slate-700 flex items-center gap-2">
                <div class="w-1 h-5 bg-blue-500 rounded-full"></div>
                <h2 class="font-semibold text-white text-sm">ตารางชั่วโมงรายนักศึกษา</h2>
                <span class="ml-auto text-xs text-slate-500">ชม.ที่ส่ง / ชม.ที่กำหนด</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-700/50 text-slate-400 text-xs">
                        <tr>
                            <th class="px-4 py-3 text-left whitespace-nowrap border-r border-slate-700">รหัสนักศึกษา</th>
                            <th class="px-4 py-3 text-left whitespace-nowrap border-r border-slate-700">ชื่อ-นามสกุล</th>
                            @foreach($activities as $activity)
                            <th class="px-3 py-3 text-center whitespace-nowrap border-r border-slate-700 max-w-[140px]">
                                <span class="block font-medium text-slate-300 truncate" title="{{ $activity->name }}">{{ $activity->name }}</span>
                                <span class="text-slate-500 font-normal">(กำหนด {{ $activity->required_hours }} ชม.)</span>
                            </th>
                            @endforeach
                            <th class="px-4 py-3 text-center whitespace-nowrap border-r border-slate-700">รวมชั่วโมง</th>
                            <th class="px-4 py-3 text-center whitespace-nowrap">สถานะทุน</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700/60">
                        @foreach($studentMatrix as $row)
                        <tr class="hover:bg-slate-700/30 transition">
                            <!-- รหัสนักศึกษา -->
                            <td class="px-4 py-3 border-r border-slate-700/50 text-slate-400 text-xs whitespace-nowrap">
                                {{ $row['user']->student->student_code ?? '-' }}
                            </td>

                            <!-- ชื่อ-นามสกุล -->
                            <td class="px-4 py-3 border-r border-slate-700/50 whitespace-nowrap">
                                <span class="text-white font-medium">{{ $row['user']->name }}</span>
                            </td>

                            <!-- Activity Cells -->
                            @foreach($row['activityData'] as $cell)
                            <td class="px-3 py-3 text-center border-r border-slate-700/50">
                                @if($cell['submitted'] > 0)
                                    @php
                                        $ratio = $cell['required'] > 0 ? $cell['submitted'] / $cell['required'] : 1;
                                        $cellColor = $ratio >= 1 ? 'text-green-400' : 'text-yellow-400';
                                    @endphp
                                    <span class="{{ $cellColor }} font-semibold">{{ $cell['submitted'] }}</span>
                                    <span class="text-slate-500">/{{ $cell['required'] }}</span>
                                    <span class="text-slate-500 text-xs"> ชม.</span>
                                @else
                                    <span class="text-slate-600 text-xs">-/{{ $cell['required'] }} ชม.</span>
                                @endif
                            </td>
                            @endforeach

                            <!-- รวมชั่วโมง -->
                            <td class="px-4 py-3 text-center border-r border-slate-700/50">
                                <span class="text-blue-400 font-bold">{{ $row['totalHours'] }}</span>
                                <span class="text-slate-500 text-xs"> ชม.</span>
                            </td>

                            <!-- สถานะทุน -->
                            <td class="px-4 py-3 text-center">
                                @if($row['studentStatus'] === 'ผ่านเกณฑ์')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-green-500/15 text-green-400 border border-green-500/30 rounded-full text-xs font-medium whitespace-nowrap">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-400"></span>
                                        ผ่านเกณฑ์
                                    </span>
                                @elseif($row['studentStatus'] === 'ยังไม่ครบ')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-yellow-500/15 text-yellow-400 border border-yellow-500/30 rounded-full text-xs font-medium whitespace-nowrap">
                                        <span class="w-1.5 h-1.5 rounded-full bg-yellow-400 animate-pulse"></span>
                                        ยังไม่ครบ
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-700/50 text-slate-400 border border-slate-600/50 rounded-full text-xs font-medium whitespace-nowrap">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-500"></span>
                                        ยังไม่เริ่ม
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-5 py-3 border-t border-slate-700 text-xs text-slate-500 flex items-center justify-between">
                <span>รวม {{ $studentMatrix->count() }} รายการ</span>
                <div class="flex items-center gap-4">
                    <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-green-400"></span> ผ่านเกณฑ์ {{ $studentMatrix->where('studentStatus','ผ่านเกณฑ์')->count() }} คน</span>
                    <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-yellow-400"></span> ยังไม่ครบ {{ $studentMatrix->where('studentStatus','ยังไม่ครบ')->count() }} คน</span>
                    <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-slate-500"></span> ยังไม่เริ่ม {{ $studentMatrix->where('studentStatus','ยังไม่เริ่ม')->count() }} คน</span>
                </div>
            </div>
        </div>
    @endif

</div>
@endsection
