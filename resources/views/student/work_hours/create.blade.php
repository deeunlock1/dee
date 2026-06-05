@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto mt-10 px-4">

    @if($errors->any())
        <div class="mb-4 px-4 py-3 bg-red-900/40 border border-red-600/50 text-red-300 rounded-lg text-sm">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
    @endif

    <div class="bg-slate-800 border border-slate-700 rounded-t-xl px-6 py-4">
        <h1 class="text-xl font-semibold text-white">บันทึกชั่วโมงทุน</h1>
        <p class="text-slate-400 text-sm mt-0.5">กรอกข้อมูลชั่วโมงกิจกรรมที่เข้าร่วม</p>
    </div>

    @if($scholarships->isEmpty())
        {{-- ยังไม่มีทุนที่ได้รับอนุมัติ --}}
        <div class="bg-slate-900 border border-slate-700 rounded-b-xl p-10 text-center">
            <svg class="w-12 h-12 text-slate-600 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414A1 1 0 0119 9.414V19a2 2 0 01-2 2z"/>
            </svg>
            <p class="text-slate-400 font-medium">ยังไม่ได้รับทุนอนุมัติ</p>
            <p class="text-slate-600 text-xs mt-1">คุณต้องได้รับการอนุมัติทุนก่อนจึงจะบันทึกชั่วโมงได้</p>
            <a href="{{ route('student.announcements.index') }}"
               class="inline-block mt-4 px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white text-sm rounded-lg transition">
                ดูประกาศรับสมัครทุน
            </a>
        </div>
    @else
        <div class="bg-slate-900 border border-slate-700 rounded-b-xl p-6 shadow"
             x-data="workHourForm({{ $activitiesJson }}, {{ $selectedScholarshipId ?? 'null' }})">

            <form action="{{ route('student.work_hours.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <!-- เลือกทุน -->
                <div>
                    <label class="block text-sm text-slate-300 mb-1.5 font-medium">
                        ทุนการศึกษา <span class="text-red-400">*</span>
                    </label>
                    <select name="scholarship_id" required
                            x-model="selectedScholarship"
                            @change="onScholarshipChange()"
                            class="w-full rounded-lg bg-slate-800 border border-slate-600 text-white px-3 py-2.5 text-sm focus:outline-none focus:border-blue-500">
                        <option value="">— เลือกทุนการศึกษา —</option>
                        @foreach($scholarships as $scholarship)
                            <option value="{{ $scholarship->id }}">{{ $scholarship->name }}</option>
                        @endforeach
                    </select>
                    @error('scholarship_id')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- เลือกกิจกรรม -->
                <div x-show="scholarshipSelected && activities.length > 0" x-cloak>
                    <label class="block text-sm text-slate-300 mb-1.5 font-medium">
                        กิจกรรม <span class="text-red-400">*</span>
                    </label>
                    <select name="activity_id"
                            :required="activities.length > 0"
                            class="w-full rounded-lg bg-slate-800 border border-slate-600 text-white px-3 py-2.5 text-sm focus:outline-none focus:border-blue-500">
                        <option value="">— เลือกกิจกรรม —</option>
                        <template x-for="act in activities" :key="act.id">
                            <option :value="act.id"
                                    x-text="act.required_hours ? act.name + ' (' + act.required_hours + ' ชม.)' : act.name">
                            </option>
                        </template>
                    </select>
                    @error('activity_id')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- จำนวนชั่วโมง -->
                <div x-show="scholarshipSelected" x-cloak>
                    <label class="block text-sm text-slate-300 mb-1.5 font-medium">
                        จำนวนชั่วโมง <span class="text-red-400">*</span>
                    </label>
                    <input type="number" name="hours" min="1" value="{{ old('hours') }}" required
                           placeholder="กรอกจำนวนชั่วโมง"
                           class="w-full rounded-lg bg-slate-800 border border-slate-600 text-white px-3 py-2.5 text-sm focus:outline-none focus:border-blue-500 placeholder-slate-500">
                    @error('hours')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- แนบหลักฐาน -->
                <div x-show="scholarshipSelected" x-cloak x-data="fileUpload()">
                    <label class="block text-sm text-slate-300 mb-1.5 font-medium">
                        แนบหลักฐาน <span class="text-red-400">*</span>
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
                               accept=".jpg,.jpeg,.png,.pdf" class="hidden" required
                               @change="handleChange($event)">
                    </div>
                    @error('document')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Actions -->
                <div x-show="scholarshipSelected" x-cloak class="flex justify-between pt-2">
                    <button type="button" onclick="history.back()" class="text-sm text-slate-300 hover:text-white">← กลับ</button>
                    <button type="submit"
                            class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium text-sm">
                        ส่งหลักฐาน
                    </button>
                </div>
            </form>
        </div>
    @endif

</div>

<script>
function workHourForm(allActivities, preselected) {
    return {
        selectedScholarship: preselected ? String(preselected) : '',
        scholarshipSelected: !!preselected,
        activities: [],
        init() {
            if (this.selectedScholarship) {
                this.activities = allActivities[this.selectedScholarship] || [];
            }
        },
        onScholarshipChange() {
            this.activities = allActivities[this.selectedScholarship] || [];
            this.scholarshipSelected = !!this.selectedScholarship;
        }
    }
}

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
