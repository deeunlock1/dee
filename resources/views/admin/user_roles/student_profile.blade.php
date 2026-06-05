@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto mt-10 px-4">

    <div class="bg-slate-900 border border-slate-700 rounded-xl shadow overflow-hidden">

        <!-- Header -->
        <div class="bg-slate-800 px-6 py-4 border-b border-slate-700 flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-white">โปรไฟล์นักศึกษา</h1>
                <p class="text-sm text-slate-400 mt-1">ข้อมูลส่วนตัวตามแบบฟอร์ม กยศ.101</p>
            </div>
        </div>

        <div class="p-6 space-y-6 text-slate-200">

            <!-- ข้อมูลบัญชี -->
            <div>
                <h2 class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-3">ข้อมูลบัญชี</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-slate-400">ชื่อ-นามสกุล</p>
                        <p class="text-white font-semibold">{{ $user->name }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">อีเมล</p>
                        <p>{{ $user->email }}</p>
                    </div>
                </div>
            </div>

            @if($student)
            <hr class="border-slate-700">

            <!-- ข้อมูลการศึกษา -->
            <div>
                <h2 class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-3">ข้อมูลการศึกษา</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div>
                        <p class="text-xs text-slate-400">รหัสนักศึกษา</p>
                        <p class="font-semibold text-white">{{ $student->student_code ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">คณะ</p>
                        <p>{{ $student->faculty ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">สาขา</p>
                        <p>{{ $student->major ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">ชั้นปี</p>
                        <p>{{ $student->year ? 'ปีที่ '.$student->year : '-' }}</p>
                    </div>
                </div>
            </div>

            <hr class="border-slate-700">

            <!-- ข้อมูลส่วนตัว กยศ.101 -->
            <div>
                <h2 class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-3">ข้อมูลส่วนตัว (กยศ.101)</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-slate-400">เลขบัตรประชาชน</p>
                        <p class="font-mono">{{ $student->national_id ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">วันเกิด</p>
                        <p>{{ $student->birth_date ? $student->birth_date->format('d/m/Y') : '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">เบอร์โทรศัพท์</p>
                        <p>{{ $student->phone ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">รายได้รวมครอบครัวต่อปี</p>
                        <p>{{ $student->family_income ? number_format($student->family_income).' บาท' : '-' }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-xs text-slate-400">ที่อยู่ปัจจุบัน</p>
                        <p class="whitespace-pre-line">{{ $student->address ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <hr class="border-slate-700">

            <!-- ข้อมูลผู้ปกครอง -->
            <div>
                <h2 class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-3">ข้อมูลผู้ปกครอง</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-slate-400">ชื่อ-นามสกุลผู้ปกครอง</p>
                        <p>{{ $student->parent_name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">เบอร์โทรผู้ปกครอง</p>
                        <p>{{ $student->parent_phone ?? '-' }}</p>
                    </div>
                </div>
            </div>

            @else
            <hr class="border-slate-700">
            <div class="text-center py-6 text-slate-500">
                นักศึกษายังไม่ได้กรอกข้อมูลส่วนตัว
            </div>
            @endif

        </div>

        <!-- Footer -->
        <div class="px-6 py-4 border-t border-slate-700 flex justify-between">
            <a href="{{ route('admin.user_roles.index') }}"
               class="px-4 py-2 bg-slate-700 text-white rounded-lg hover:bg-slate-600 text-sm">
                ← กลับรายการผู้ใช้
            </a>
        </div>

    </div>
</div>
@endsection
