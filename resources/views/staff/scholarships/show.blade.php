@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto mt-10 px-4">

    <!-- Card -->
    <div class="bg-slate-900 border border-slate-700 rounded-xl shadow-lg overflow-hidden">

        <!-- Header -->
        <div class="bg-slate-800 px-6 py-4 border-b border-slate-700">
            <h1 class="text-2xl font-bold text-white flex items-center gap-2">
                🔍 รายละเอียดทุนการศึกษา
            </h1>
            <p class="text-sm text-slate-400 mt-1">
                ข้อมูลรายละเอียดของทุน
            </p>
        </div>

        <!-- Content -->
        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6 text-slate-200">

            <!-- ชื่อทุน -->
            <div>
                <p class="text-sm text-slate-400">ชื่อทุน</p>
                <p class="font-semibold text-white">{{ $scholarship->name }}</p>
            </div>

            <!-- สถานะ -->
            <div>
                <p class="text-sm text-slate-400">สถานะ</p>
                @if($scholarship->status === 'open')
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-900 text-green-300">
                        เปิดรับสมัคร
                    </span>
                @else
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-900 text-red-300">
                        ปิดรับสมัคร
                    </span>
                @endif
            </div>

            <!-- หน่วยงานผู้ให้ทุน -->
            <div>
                <p class="text-sm text-slate-400">หน่วยงานผู้ให้ทุน</p>
                <p>{{ $scholarship->provider_name ?? '-' }}</p>
            </div>

            <!-- ข้อมูลติดต่อ -->
            <div>
                <p class="text-sm text-slate-400">ข้อมูลติดต่อ</p>
                <p>{{ $scholarship->contact_info ?? '-' }}</p>
            </div>

            <!-- ประเภททุน -->
            <div>
                <p class="text-sm text-slate-400">ประเภททุน</p>
                <p>{{ $scholarship->type ?? '-' }}</p>
            </div>

            <!-- จำนวนเงิน -->
            <div>
                <p class="text-sm text-slate-400">จำนวนเงินต่อทุน</p>
                <p class="text-green-400 font-semibold">
                    {{ number_format($scholarship->amount, 2) }} บาท
                </p>
            </div>

            <!-- จำนวนทุน -->
            <div>
                <p class="text-sm text-slate-400">จำนวนทุน</p>
                <p>{{ $scholarship->quota ?? '-' }} ทุน</p>
            </div>

            <!-- วันที่เปิด -->
            <div>
                <p class="text-sm text-slate-400">วันที่เปิดรับ</p>
                <p>{{ $scholarship->open_date ?? '-' }}</p>
            </div>

            <!-- วันที่ปิด -->
            <div>
                <p class="text-sm text-slate-400">วันที่ปิดรับ</p>
                <p>{{ $scholarship->close_date ?? '-' }}</p>
            </div>

            <!-- รายละเอียด -->
            <div class="md:col-span-2">
                <p class="text-sm text-slate-400">รายละเอียดทุน</p>
                <p class="whitespace-pre-line">
                    {{ $scholarship->description ?? '-' }}
                </p>
            </div>

            <!-- คุณสมบัติ -->
            <div class="md:col-span-2">
                <p class="text-sm text-slate-400">คุณสมบัติผู้รับทุน</p>
                <p class="whitespace-pre-line">
                    {{ $scholarship->qualification ?? '-' }}
                </p>
            </div>

            <!-- ชั่วโมงกิจกรรม -->
            <div class="md:col-span-2">
                <p class="text-sm text-slate-400">
                    จำนวนชั่วโมงกิจกรรม (คำอธิบาย)
                </p>
                <p class="whitespace-pre-line">
                    {{ $scholarship->activity_hours_note ?? '-' }}
                </p>
            </div>

            <!-- หลักฐานกิจกรรม -->
            <div class="md:col-span-2">
                <p class="text-sm text-slate-400">
                    หลักฐานการเข้ากิจกรรม
                </p>
                <p class="whitespace-pre-line">
                    {{ $scholarship->activity_evidence_note ?? '-' }}
                </p>
            </div>

            <!-- หมายเหตุ -->
            <div class="md:col-span-2">
                <p class="text-sm text-slate-400">หมายเหตุ</p>
                <p class="whitespace-pre-line">
                    {{ $scholarship->remark ?? '-' }}
                </p>
            </div>

            <!-- ผู้บันทึก -->
            <div>
                <p class="text-sm text-slate-400">ผู้บันทึก</p>
                <p>
                    {{ $scholarship->creator->name ?? '-' }}
                </p>
            </div>

            <!-- วันที่บันทึก -->
            <div>
                <p class="text-sm text-slate-400">วันที่บันทึก</p>
                <p>
                    {{ $scholarship->created_at?->format('d/m/Y H:i') ?? '-' }}
                </p>
            </div>

        </div>

        <!-- Footer -->
        <div class="px-6 py-4 border-t border-slate-700 flex justify-end">
            <a href="{{ route('staff.scholarships.index') }}"
               class="px-4 py-2 bg-slate-600 text-white rounded-lg hover:bg-slate-700 transition">
                ← กลับหน้ารายการทุน
            </a>
        </div>

    </div>
</div>
@endsection
