@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto mt-6 px-4">

    <div class="mb-6">
        <button onclick="history.back()" class="text-sm text-slate-400 hover:text-white">← กลับ</button>
        <h1 class="text-2xl font-bold text-white mt-2">แก้ไขใบสมัครรับทุน</h1>
        <p class="text-slate-400 text-sm mt-1">แก้ไขข้อมูลร่างใบสมัครก่อนยื่น</p>
    </div>

    @if($errors->any())
    <div class="mb-4 px-4 py-3 bg-red-900/40 border border-red-600/50 text-red-300 rounded-lg text-sm">
        <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="bg-slate-800 border border-slate-700 rounded-xl overflow-hidden">
        <form method="POST" action="{{ route('student.applications.update', $application->id) }}" enctype="multipart/form-data" class="p-6 space-y-5">
            @csrf @method('PUT')

            <!-- ทุน (แก้ไม่ได้) -->
            <div>
                <label class="block text-sm text-slate-300 mb-1.5 font-medium">ทุนการศึกษา</label>
                <div class="w-full rounded-lg bg-slate-700/50 border border-slate-600/50 text-slate-300 px-3 py-2.5 text-sm cursor-not-allowed">
                    {{ $application->scholarship->name ?? '-' }}
                    @if($application->scholarship?->amount)
                        ({{ number_format($application->scholarship->amount) }} บาท)
                    @endif
                </div>
            </div>

            <!-- ข้อมูลนักศึกษา -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm text-slate-300 mb-1.5 font-medium">รหัสนักศึกษา</label>
                    <input type="text" value="{{ auth()->user()->student->student_code ?? '-' }}" disabled
                           class="w-full rounded-lg bg-slate-700/50 border border-slate-600/50 text-slate-400 px-3 py-2.5 text-sm cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-sm text-slate-300 mb-1.5 font-medium">ชื่อ-นามสกุล</label>
                    <input type="text" value="{{ auth()->user()->name }}" disabled
                           class="w-full rounded-lg bg-slate-700/50 border border-slate-600/50 text-slate-400 px-3 py-2.5 text-sm cursor-not-allowed">
                </div>
            </div>

            <!-- หมายเหตุ -->
            <div>
                <label class="block text-sm text-slate-300 mb-1.5 font-medium">หมายเหตุเพิ่มเติม</label>
                <textarea name="notes" rows="3" placeholder="ระบุเหตุผลหรือข้อมูลเพิ่มเติม (ถ้ามี)"
                          class="w-full rounded-lg bg-slate-700 border border-slate-600 text-white placeholder-slate-500 px-3 py-2.5 text-sm focus:outline-none focus:border-blue-500 resize-none">{{ old('notes', $application->notes) }}</textarea>
            </div>

            <!-- เอกสาร -->
            <div>
                <label class="block text-sm text-slate-300 mb-1.5 font-medium">
                    อัปโหลดเอกสารหลักฐาน
                    <span class="text-slate-500 font-normal">(JPG, PNG, PDF ไม่เกิน 20MB)</span>
                </label>
                @if($application->document_path)
                <div class="mb-2 flex items-center gap-2 text-xs text-slate-400">
                    <span>ไฟล์ปัจจุบัน:</span>
                    <a href="{{ asset('storage/'.$application->document_path) }}" target="_blank"
                       class="text-blue-400 hover:text-blue-300">{{ $application->original_name }}</a>
                </div>
                @endif
                <div class="relative">
                    <label for="document"
                           class="flex flex-col items-center justify-center w-full h-28 border-2 border-dashed border-slate-600 rounded-xl cursor-pointer hover:border-blue-500/60 hover:bg-blue-500/5 transition group">
                        <div class="text-center" id="upload-placeholder">
                            <p class="text-slate-400 text-sm">คลิกเพื่อเลือกไฟล์ใหม่</p>
                            <p class="text-slate-600 text-xs mt-0.5">ปล่อยว่างถ้าไม่ต้องการเปลี่ยน</p>
                        </div>
                        <p class="text-blue-400 text-sm font-medium hidden" id="upload-filename"></p>
                    </label>
                    <input id="document" name="document" type="file"
                           accept=".jpg,.jpeg,.png,.pdf" class="hidden"
                           onchange="document.getElementById('upload-filename').textContent = this.files[0]?.name ?? '';
                                     document.getElementById('upload-filename').classList.toggle('hidden', !this.files[0]);
                                     document.getElementById('upload-placeholder').classList.toggle('hidden', !!this.files[0]);">
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex gap-3 pt-2">
                <button type="submit" name="action" value="draft"
                        class="flex-1 px-4 py-2.5 bg-slate-700 text-slate-300 rounded-lg hover:bg-slate-600 text-sm font-medium transition">
                    บันทึกร่าง
                </button>
                <button type="submit" name="action" value="submit"
                        class="flex-1 px-4 py-2.5 bg-blue-600 hover:bg-blue-500 text-white rounded-lg text-sm font-medium transition">
                    ยื่นใบสมัคร
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
