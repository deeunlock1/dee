@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto mt-10 px-4">

    <div class="bg-slate-900 border border-slate-700 rounded-xl shadow-lg overflow-hidden">

        <!-- Header -->
        <div class="bg-slate-800 px-6 py-4 border-b border-slate-700 flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-white">{{ $activity->name }}</h1>
                <p class="text-sm text-slate-400 mt-1">รายละเอียดกิจกรรม</p>
            </div>
            <span class="px-3 py-1 bg-blue-900 text-blue-300 rounded-full text-sm font-semibold">
                {{ $activity->required_hours }} ชม.
            </span>
        </div>

        <!-- Content -->
        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6 text-slate-200">

            <div>
                <p class="text-sm text-slate-400">ทุนการศึกษา</p>
                <p class="font-semibold text-white">{{ $activity->scholarship->name ?? '-' }}</p>
            </div>

            <div>
                <p class="text-sm text-slate-400">หน่วยงาน/ผู้จัด</p>
                <p>{{ $activity->organizer ?? '-' }}</p>
            </div>

            <div>
                <p class="text-sm text-slate-400">ข้อมูลติดต่อ</p>
                <p>{{ $activity->contact_info ?? '-' }}</p>
            </div>

            <div>
                <p class="text-sm text-slate-400">จำนวนชั่วโมงที่ต้องเข้าร่วม</p>
                <p class="text-blue-400 font-semibold">{{ $activity->required_hours }} ชั่วโมง</p>
            </div>

            <div class="md:col-span-2">
                <p class="text-sm text-slate-400">วัตถุประสงค์/รายละเอียด</p>
                <p class="whitespace-pre-line mt-1">{{ $activity->description ?? '-' }}</p>
            </div>

            <div>
                <p class="text-sm text-slate-400">วันที่บันทึก</p>
                <p>{{ $activity->created_at?->format('d/m/Y H:i') }}</p>
            </div>

        </div>

        <!-- Footer -->
        <div class="px-6 py-4 border-t border-slate-700 flex justify-between">
            <a href="{{ route('staff.activities.index') }}"
               class="px-4 py-2 bg-slate-700 text-white rounded-lg hover:bg-slate-600 text-sm">
                ← กลับรายการ
            </a>
            <a href="{{ route('staff.activities.edit', $activity->id) }}"
               class="px-4 py-2 bg-yellow-700 text-yellow-100 rounded-lg hover:bg-yellow-600 text-sm">
                แก้ไข
            </a>
        </div>

    </div>
</div>
@endsection
