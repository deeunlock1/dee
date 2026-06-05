@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto mt-10 px-4">

    <!-- Header -->
    <div class="bg-slate-800 border border-slate-700 rounded-t-xl px-6 py-4">
        <h1 class="text-xl font-semibold text-white">+ เพิ่มกิจกรรม</h1>
        <p class="text-sm text-slate-400 mt-1">กรอกข้อมูลกิจกรรมชั่วโมงทุนให้ครบถ้วน</p>
    </div>

    <div class="bg-slate-900 border border-slate-700 rounded-b-xl p-6 shadow">
        <form action="{{ route('staff.activities.store') }}" method="POST" class="space-y-5">
            @csrf

            <!-- ทุนที่เกี่ยวข้อง -->
            <div>
                <label class="block text-sm text-slate-300 mb-1">ทุนการศึกษา <span class="text-red-400">*</span></label>
                <select name="scholarship_id" required
                        class="w-full rounded-lg bg-slate-800 border border-slate-600 text-white px-3 py-2">
                    <option value="">-- เลือกทุน --</option>
                    @foreach($scholarships as $scholarship)
                        <option value="{{ $scholarship->id }}"
                            {{ old('scholarship_id') == $scholarship->id ? 'selected' : '' }}>
                            {{ $scholarship->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- ชื่อกิจกรรม -->
            <div>
                <label class="block text-sm text-slate-300 mb-1">ชื่อกิจกรรม/โครงการ <span class="text-red-400">*</span></label>
                <input type="text" name="name" required
                       value="{{ old('name') }}"
                       placeholder="เช่น โครงการจิตอาสาพัฒนาชุมชน"
                       class="w-full rounded-lg bg-slate-800 border border-slate-600 text-white placeholder-slate-500 px-3 py-2">
            </div>

            <!-- หน่วยงาน -->
            <div>
                <label class="block text-sm text-slate-300 mb-1">หน่วยงาน/ผู้จัดกิจกรรม</label>
                <input type="text" name="organizer"
                       value="{{ old('organizer') }}"
                       placeholder="เช่น สำนักงานเขตพื้นที่การศึกษา"
                       class="w-full rounded-lg bg-slate-800 border border-slate-600 text-white placeholder-slate-500 px-3 py-2">
            </div>

            <!-- วัตถุประสงค์/รายละเอียด -->
            <div>
                <label class="block text-sm text-slate-300 mb-1">วัตถุประสงค์/รายละเอียด</label>
                <textarea name="description" rows="3"
                    placeholder="อธิบายวัตถุประสงค์และรายละเอียดกิจกรรม"
                    class="w-full rounded-lg bg-slate-800 border border-slate-600 text-white placeholder-slate-500 px-3 py-2">{{ old('description') }}</textarea>
            </div>

            <!-- ข้อมูลติดต่อ -->
            <div>
                <label class="block text-sm text-slate-300 mb-1">ข้อมูลติดต่อ</label>
                <input type="text" name="contact_info"
                       value="{{ old('contact_info') }}"
                       placeholder="เช่น โทร. 089-123-4567 หรืออีเมล"
                       class="w-full rounded-lg bg-slate-800 border border-slate-600 text-white placeholder-slate-500 px-3 py-2">
            </div>

            <!-- จำนวนชั่วโมง -->
            <div>
                <label class="block text-sm text-slate-300 mb-1">จำนวนชั่วโมงที่ต้องเข้าร่วม <span class="text-red-400">*</span></label>
                <input type="number" name="required_hours" required min="1"
                       value="{{ old('required_hours') }}"
                       placeholder="เช่น 36"
                       class="w-full rounded-lg bg-slate-800 border border-slate-600 text-white placeholder-slate-500 px-3 py-2">
            </div>

            <!-- Actions -->
            <div class="flex justify-between pt-4">
                <a href="{{ route('staff.activities.index') }}"
                   class="text-sm text-slate-300 hover:text-white">← กลับ</a>
                <button type="submit"
                        class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    บันทึก
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
