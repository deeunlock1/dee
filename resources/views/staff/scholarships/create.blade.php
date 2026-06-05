@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto mt-10 px-4">

    <!-- Header -->
    <div class="bg-slate-800 border border-slate-700 rounded-t-xl px-6 py-4">
        <h1 class="text-xl font-semibold text-white flex items-center gap-2">
            ➕ เพิ่มข้อมูลทุนการศึกษา
        </h1>
        <p class="text-sm text-slate-400 mt-1">
            กรอกข้อมูลทุนให้ครบถ้วน
        </p>
    </div>

    <!-- Form -->
    <div class="bg-slate-900 border border-slate-700 rounded-b-xl p-6 shadow">

        <form action="{{ route('staff.scholarships.store') }}"
              method="POST"
              class="space-y-5">
            @csrf

            <!-- ชื่อทุน -->
            <div>
                <label class="block text-sm text-slate-300 mb-1">ชื่อทุน <span class="text-red-400">*</span></label>
                <input type="text" name="name" required
                       value="{{ old('name') }}"
                       class="w-full rounded-lg bg-slate-800 border border-slate-600
                              text-white px-3 py-2">
            </div>

            <!-- หน่วยงานผู้ให้ทุน -->
            <div>
                <label class="block text-sm text-slate-300 mb-1">หน่วยงานผู้ให้ทุน</label>
                <input type="text" name="provider_name"
                       value="{{ old('provider_name') }}"
                       placeholder="เช่น กองทุนเงินให้กู้ยืมเพื่อการศึกษา"
                       class="w-full rounded-lg bg-slate-800 border border-slate-600
                              text-white placeholder-slate-500 px-3 py-2">
            </div>

            <!-- ข้อมูลติดต่อ -->
            <div>
                <label class="block text-sm text-slate-300 mb-1">ข้อมูลติดต่อ</label>
                <input type="text" name="contact_info"
                       value="{{ old('contact_info') }}"
                       placeholder="เช่น โทร. 02-016-4888 หรืออีเมล"
                       class="w-full rounded-lg bg-slate-800 border border-slate-600
                              text-white placeholder-slate-500 px-3 py-2">
            </div>

            <!-- รายละเอียด -->
            <div>
                <label class="block text-sm text-slate-300 mb-1">รายละเอียดทุน</label>
                <textarea name="description" rows="3"
                    class="w-full rounded-lg bg-slate-800 border border-slate-600
                           text-white px-3 py-2">{{ old('description') }}</textarea>
            </div>

            <!-- คุณสมบัติ -->
            <div>
                <label class="block text-sm text-slate-300 mb-1">คุณสมบัติผู้รับทุน</label>
                <textarea name="qualification" rows="3"
                    class="w-full rounded-lg bg-slate-800 border border-slate-600
                           text-white px-3 py-2">{{ old('qualification') }}</textarea>
            </div>

            <!-- ประเภททุน -->
            <div>
                <label class="block text-sm text-slate-300 mb-1">ประเภททุน <span class="text-red-400">*</span></label>
                <select name="type" required
                        class="w-full rounded-lg bg-slate-800 border border-slate-600
                               text-white px-3 py-2">
                    <option value="">-- เลือกประเภท --</option>
                    <option value="ให้เปล่า" {{ old('type') == 'ให้เปล่า' ? 'selected' : '' }}>ให้เปล่า</option>
                    <option value="กยศ" {{ old('type') == 'กยศ' ? 'selected' : '' }}>กยศ</option>
                    <option value="อื่นๆ" {{ old('type') == 'อื่นๆ' ? 'selected' : '' }}>อื่นๆ</option>
                </select>
            </div>

            <!-- จำนวนเงิน -->
            <div>
                <label class="block text-sm text-slate-300 mb-1">จำนวนเงินต่อทุน (บาท) <span class="text-red-400">*</span></label>
                <input type="number" step="0.01" name="amount" required
                       value="{{ old('amount') }}"
                       class="w-full rounded-lg bg-slate-800 border border-slate-600
                              text-white px-3 py-2">
            </div>

            <!-- จำนวนทุน + ชั่วโมงที่ต้องเก็บ -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm text-slate-300 mb-1">จำนวนทุน</label>
                    <input type="number" name="quota" value="{{ old('quota') }}"
                           class="w-full rounded-lg bg-slate-800 border border-slate-600 text-white px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm text-slate-300 mb-1">ชั่วโมงที่ต้องเก็บ (รวม) <span class="text-slate-500 text-xs">(ชม.)</span></label>
                    <input type="number" name="required_hours" min="0" value="{{ old('required_hours') }}"
                           placeholder="เช่น 32"
                           class="w-full rounded-lg bg-slate-800 border border-slate-600 text-white px-3 py-2 placeholder-slate-500">
                </div>
            </div>

            <!-- วันที่ -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm text-slate-300 mb-1">วันที่เปิดรับ</label>
                    <input type="date" name="open_date"
                           value="{{ old('open_date') }}"
                           class="w-full rounded-lg bg-slate-800 border border-slate-600
                                  text-white px-3 py-2">
                </div>

                <div>
                    <label class="block text-sm text-slate-300 mb-1">หมดเขตสมัคร</label>
                    <input type="date" name="close_date"
                           value="{{ old('close_date') }}"
                           class="w-full rounded-lg bg-slate-800 border border-slate-600
                                  text-white px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm text-slate-300 mb-1">หมดเขตเก็บชั่วโมง</label>
                    <input type="date" name="hours_deadline"
                           value="{{ old('hours_deadline') }}"
                           class="w-full rounded-lg bg-slate-800 border border-slate-600
                                  text-white px-3 py-2">
                </div>
            </div>

            <!-- สถานะการเปิดรับสมัคร -->
            <div>
                <label class="block text-sm text-slate-300 mb-1">สถานะการเปิดรับสมัคร</label>
                <select name="status"
                        class="w-full rounded-lg bg-slate-800 border border-slate-600
                               text-white px-3 py-2">
                    <option value="open" {{ old('status') == 'open' ? 'selected' : '' }}>เปิดรับสมัคร</option>
                    <option value="closed" {{ old('status', 'closed') == 'closed' ? 'selected' : '' }}>ปิดรับสมัคร</option>
                </select>
            </div>

            <!-- จำนวนชั่วโมงกิจกรรม (ข้อความ) -->
            <div>
                <label class="block text-sm text-slate-300 mb-1">
                    จำนวนชั่วโมงกิจกรรม (คำอธิบาย)
                </label>
                <textarea name="activity_hours_note" rows="2"
                    class="w-full rounded-lg bg-slate-800 border border-slate-600
                           text-white px-3 py-2">{{ old('activity_hours_note') }}</textarea>
            </div>

            <!-- หลักฐานการเข้ากิจกรรม -->
            <div>
                <label class="block text-sm text-slate-300 mb-1">
                    หลักฐานการเข้ากิจกรรม
                </label>
                <textarea name="activity_evidence_note" rows="2"
                    class="w-full rounded-lg bg-slate-800 border border-slate-600
                           text-white px-3 py-2">{{ old('activity_evidence_note') }}</textarea>
            </div>

            <!-- หมายเหตุ -->
            <div>
                <label class="block text-sm text-slate-300 mb-1">หมายเหตุ</label>
                <textarea name="remark" rows="2"
                    class="w-full rounded-lg bg-slate-800 border border-slate-600
                           text-white px-3 py-2">{{ old('remark') }}</textarea>
            </div>

            <!-- Actions -->
            <div class="flex justify-between pt-4">
                <a href="{{ route('staff.scholarships.index') }}"
                   class="text-sm text-slate-300 hover:text-white">
                    ← กลับ
                </a>

                <button type="submit"
                        class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    บันทึก
                </button>
            </div>

        </form>

    </div>
</div>
@endsection
