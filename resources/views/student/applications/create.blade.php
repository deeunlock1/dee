@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto mt-6 px-4">

    <!-- Header -->
    <div class="mb-6">
        <button onclick="history.back()"
                class="inline-flex items-center gap-1.5 text-sm text-slate-400 hover:text-white mb-3 transition">
            ← กลับ
        </button>
        <h1 class="text-2xl font-bold text-white">ยื่นใบสมัครรับทุน</h1>
        <p class="text-slate-400 text-sm mt-1">กรอกข้อมูลและแนบหลักฐานเพื่อยื่นสมัครทุนการศึกษา</p>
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

    @if($incomplete)
    <div class="mb-5 flex items-start gap-3 px-4 py-4 bg-amber-500/10 border border-amber-500/30 rounded-xl">
        <svg class="w-5 h-5 text-amber-400 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
        </svg>
        <div>
            <p class="text-amber-300 font-medium text-sm">ข้อมูลโปรไฟล์ไม่ครบถ้วน</p>
            <p class="text-amber-400/80 text-xs mt-0.5">กรุณากรอก <span class="font-semibold">รหัสนักศึกษา, คณะ และสาขา</span> ในโปรไฟล์ก่อนจึงจะสามารถยื่นสมัครทุนได้</p>
            <a href="{{ route('profile.edit') }}"
               class="inline-block mt-2 px-3 py-1.5 bg-amber-500 hover:bg-amber-400 text-slate-900 text-xs font-semibold rounded-lg transition">
                ไปกรอกโปรไฟล์
            </a>
        </div>
    </div>
    @endif

    <div class="bg-slate-800 border border-slate-700 rounded-xl overflow-hidden {{ $incomplete ? 'opacity-50 pointer-events-none select-none' : '' }}">

        <!-- Step indicator -->
        <div class="px-6 py-4 border-b border-slate-700 bg-slate-700/30">
            <div class="flex items-center gap-2 text-sm">
                <span class="w-6 h-6 rounded-full bg-blue-600 text-white flex items-center justify-center text-xs font-bold flex-shrink-0">1</span>
                <span class="text-blue-400 font-medium">กรอกข้อมูล</span>
                <span class="text-slate-600 mx-2">—</span>
                <span class="w-6 h-6 rounded-full bg-slate-600 text-slate-400 flex items-center justify-center text-xs font-bold flex-shrink-0">2</span>
                <span class="text-slate-500">ตรวจสอบ</span>
                <span class="text-slate-600 mx-2">—</span>
                <span class="w-6 h-6 rounded-full bg-slate-600 text-slate-400 flex items-center justify-center text-xs font-bold flex-shrink-0">3</span>
                <span class="text-slate-500">ส่งใบสมัคร</span>
            </div>
        </div>

        <form method="POST" action="{{ route('student.applications.store') }}" enctype="multipart/form-data" class="p-6 space-y-5">
            @csrf

            <!-- เลือกทุน -->
            <div>
                <label class="block text-sm text-slate-300 mb-1.5 font-medium">
                    เลือกกลุ่มทุนการศึกษา <span class="text-red-400">*</span>
                </label>
                <select name="scholarship_id" required
                        class="w-full rounded-lg bg-slate-700 border border-slate-600 text-white px-3 py-2.5 text-sm focus:outline-none focus:border-blue-500">
                    <option value="">-- เลือกทุน --</option>
                    @foreach($scholarships as $s)
                        <option value="{{ $s->id }}"
                            {{ (old('scholarship_id', $selected?->id) == $s->id) ? 'selected' : '' }}>
                            {{ $s->name }}
                            @if($s->amount) ({{ number_format($s->amount) }} บาท) @endif
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- ข้อมูลนักศึกษา (auto-filled) -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm text-slate-300 mb-1.5 font-medium">รหัสนักศึกษา</label>
                    <input type="text"
                           value="{{ auth()->user()->student->student_code ?? '-' }}"
                           disabled
                           class="w-full rounded-lg bg-slate-700/50 border border-slate-600/50 text-slate-400 px-3 py-2.5 text-sm cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-sm text-slate-300 mb-1.5 font-medium">ชื่อ-นามสกุล</label>
                    <input type="text"
                           value="{{ auth()->user()->name }}"
                           disabled
                           class="w-full rounded-lg bg-slate-700/50 border border-slate-600/50 text-slate-400 px-3 py-2.5 text-sm cursor-not-allowed">
                </div>
            </div>

            <div>
                <label class="block text-sm text-slate-300 mb-1.5 font-medium">คณะ / สาขา</label>
                <input type="text"
                       value="{{ auth()->user()->student?->faculty ?? '-' }}{{ auth()->user()->student?->major ? ' / '.auth()->user()->student->major : '' }}"
                       disabled
                       class="w-full rounded-lg bg-slate-700/50 border border-slate-600/50 text-slate-400 px-3 py-2.5 text-sm cursor-not-allowed">
            </div>

            <!-- หมายเหตุ -->
            <div>
                <label class="block text-sm text-slate-300 mb-1.5 font-medium">หมายเหตุเพิ่มเติม</label>
                <textarea name="notes" rows="3" placeholder="ระบุเหตุผลหรือข้อมูลเพิ่มเติม (ถ้ามี)"
                          class="w-full rounded-lg bg-slate-700 border border-slate-600 text-white placeholder-slate-500 px-3 py-2.5 text-sm focus:outline-none focus:border-blue-500 resize-none">{{ old('notes') }}</textarea>
            </div>

            <!-- อัปโหลดเอกสาร -->
            <div x-data="fileUpload()">
                <label class="block text-sm text-slate-300 mb-1.5 font-medium">
                    อัปโหลดเอกสารหลักฐาน
                    <span class="text-slate-500 font-normal">(JPG, PNG, PDF ไม่เกิน 20MB)</span>
                </label>
                <div class="relative"
                     @dragover.prevent="dragging = true"
                     @dragleave.prevent="dragging = false"
                     @drop.prevent="handleDrop($event)">
                    <label for="document"
                           :class="dragging ? 'border-blue-400 bg-blue-500/10' : 'border-slate-600 hover:border-blue-500/60 hover:bg-blue-500/5'"
                           class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed rounded-xl cursor-pointer transition">
                        <template x-if="!fileName">
                            <div class="text-center pointer-events-none">
                                <svg class="w-8 h-8 text-slate-500 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                </svg>
                                <p class="text-slate-400 text-sm">คลิกหรือลากไฟล์มาวางที่นี่</p>
                                <p class="text-slate-600 text-xs mt-0.5">JPG, PNG, PDF</p>
                            </div>
                        </template>
                        <template x-if="fileName">
                            <div class="text-center pointer-events-none">
                                <p class="text-blue-400 text-sm font-medium" x-text="fileName"></p>
                                <p class="text-slate-500 text-xs mt-1">คลิกเพื่อเปลี่ยนไฟล์</p>
                            </div>
                        </template>
                    </label>
                    <button type="button" x-show="fileName"
                            @click.stop="clearFile()"
                            class="absolute top-2 right-2 w-6 h-6 bg-slate-600 hover:bg-red-600 text-white rounded-full text-xs flex items-center justify-center transition">
                        ✕
                    </button>
                    <input id="document" name="document" type="file"
                           accept=".jpg,.jpeg,.png,.pdf" class="hidden"
                           @change="handleChange($event)">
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
<script>
function fileUpload() {
    return {
        dragging: false,
        fileName: '',
        handleChange(e) {
            const file = e.target.files[0];
            this.fileName = file ? file.name : '';
        },
        handleDrop(e) {
            this.dragging = false;
            const file = e.dataTransfer.files[0];
            if (!file) return;
            const input = document.getElementById('document');
            const dt = new DataTransfer();
            dt.items.add(file);
            input.files = dt.files;
            this.fileName = file.name;
        },
        clearFile() {
            const input = document.getElementById('document');
            input.value = '';
            this.fileName = '';
        }
    }
}
</script>
@endsection
