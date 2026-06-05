@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto mt-10 px-4">

    @if($errors->any())
        <div class="mb-4 px-4 py-3 bg-red-900/40 border border-red-600/50 text-red-300 rounded-lg text-sm">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
    @endif

    <div class="bg-slate-800 border border-slate-700 rounded-t-xl px-6 py-4">
        <button onclick="history.back()" class="text-sm text-slate-400 hover:text-white mb-2 block">← กลับ</button>
        <h1 class="text-xl font-semibold text-white">แก้ไขบันทึกชั่วโมง</h1>
    </div>

    <div class="bg-slate-900 border border-slate-700 rounded-b-xl p-6 shadow space-y-5">

        {{-- ข้อมูลที่แก้ไขไม่ได้ (read-only) --}}
        <div class="bg-slate-800/60 rounded-lg px-4 py-3 space-y-2">
            <div class="flex items-center justify-between text-sm">
                <span class="text-slate-400">ทุนการศึกษา</span>
                <span class="text-white font-medium">{{ $workHour->scholarship->name ?? '-' }}</span>
            </div>
            <div class="flex items-center justify-between text-sm">
                <span class="text-slate-400">กิจกรรม</span>
                <span class="text-white">{{ $workHour->activity->name ?? '-' }}</span>
            </div>
        </div>

        <form action="{{ route('student.work_hours.update', $workHour->id) }}" method="POST"
              enctype="multipart/form-data" class="space-y-5">
            @csrf @method('PUT')

            {{-- จำนวนชั่วโมง --}}
            <div>
                <label class="block text-sm text-slate-300 mb-1.5 font-medium">
                    จำนวนชั่วโมง <span class="text-red-400">*</span>
                </label>
                <input type="number" name="hours" min="1" value="{{ old('hours', $workHour->hours) }}" required
                       class="w-full rounded-lg bg-slate-800 border border-slate-600 text-white px-3 py-2.5 text-sm focus:outline-none focus:border-blue-500">
                @error('hours')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- เอกสารแนบ --}}
            <div x-data="fileUpload()">
                <label class="block text-sm text-slate-300 mb-1.5 font-medium">
                    เปลี่ยนหลักฐาน
                    <span class="text-slate-500 font-normal">(ถ้าไม่เปลี่ยนไม่ต้องอัปโหลด)</span>
                </label>

                @php $doc = $workHour->documents->first(); @endphp
                @if($doc)
                <div class="mb-2 flex items-center gap-2 text-xs text-slate-400">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    ไฟล์เดิม:
                    <a href="{{ asset('storage/'.$doc->file_path) }}" target="_blank"
                       class="text-blue-400 hover:text-blue-300 transition">{{ $doc->original_name }}</a>
                </div>
                @endif

                <div class="relative"
                     @dragover.prevent="dragging = true"
                     @dragleave.prevent="dragging = false"
                     @drop.prevent="handleDrop($event)">
                    <label for="document"
                           :class="dragging ? 'border-blue-400 bg-blue-500/10' : 'border-slate-600 hover:border-blue-500/60 hover:bg-blue-500/5'"
                           class="flex flex-col items-center justify-center w-full h-28 border-2 border-dashed rounded-xl cursor-pointer transition">
                        <template x-if="!fileName">
                            <div class="text-center pointer-events-none">
                                <svg class="w-7 h-7 text-slate-500 mx-auto mb-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                </svg>
                                <p class="text-slate-400 text-sm">คลิกหรือลากไฟล์มาวางที่นี่</p>
                                <p class="text-slate-600 text-xs">JPG, PNG, PDF</p>
                            </div>
                        </template>
                        <template x-if="fileName">
                            <div class="text-center pointer-events-none">
                                <p class="text-blue-400 text-sm font-medium" x-text="fileName"></p>
                                <p class="text-slate-500 text-xs mt-1">คลิกเพื่อเปลี่ยนไฟล์</p>
                            </div>
                        </template>
                    </label>
                    <button type="button" x-show="fileName" @click.stop="clearFile()"
                            class="absolute top-2 right-2 w-6 h-6 bg-slate-600 hover:bg-red-600 text-white rounded-full text-xs flex items-center justify-center transition">
                        ✕
                    </button>
                    <input id="document" name="document" type="file"
                           accept=".jpg,.jpeg,.png,.pdf" class="hidden"
                           @change="handleChange($event)">
                </div>
                @error('document')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-between pt-2">
                <button type="button" onclick="history.back()" class="text-sm text-slate-300 hover:text-white">← กลับ</button>
                <button type="submit"
                        class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium text-sm">
                    บันทึก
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
            document.getElementById('document').value = '';
            this.fileName = '';
        }
    }
}
</script>
@endsection
