@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto mt-12 px-4">

    <!-- Header -->
    <div class="bg-slate-800 border border-slate-700 rounded-t-xl px-6 py-4">
        <h1 class="text-xl font-semibold text-white flex items-center gap-2">
            ✏️ แก้ไขข้อมูลทุนการศึกษา
        </h1>
        <p class="text-sm text-slate-400 mt-1">
            แก้ไขรายละเอียดทุนให้ถูกต้องครบถ้วน
        </p>
    </div>

    <!-- Card -->
    <div class="bg-slate-900 border border-slate-700 rounded-b-xl shadow-lg p-6">

        <form action="{{ route('staff.scholarships.update', $scholarship->id) }}"
              method="POST"
              class="space-y-5">
            @csrf
            @method('PUT')

            <!-- ชื่อทุน -->
            <div>
                <label class="block text-sm text-slate-300 mb-1">ชื่อทุน <span class="text-red-400">*</span></label>
                <input type="text" name="name"
                       value="{{ old('name', $scholarship->name) }}"
                       class="w-full rounded-lg bg-slate-800 border border-slate-600
                              text-white px-3 py-2">
            </div>

            <!-- หน่วยงานผู้ให้ทุน -->
            <div>
                <label class="block text-sm text-slate-300 mb-1">หน่วยงานผู้ให้ทุน</label>
                <input type="text" name="provider_name"
                       value="{{ old('provider_name', $scholarship->provider_name) }}"
                       placeholder="เช่น กองทุนเงินให้กู้ยืมเพื่อการศึกษา"
                       class="w-full rounded-lg bg-slate-800 border border-slate-600
                              text-white placeholder-slate-500 px-3 py-2">
            </div>

            <!-- ข้อมูลติดต่อ -->
            <div>
                <label class="block text-sm text-slate-300 mb-1">ข้อมูลติดต่อ</label>
                <input type="text" name="contact_info"
                       value="{{ old('contact_info', $scholarship->contact_info) }}"
                       placeholder="เช่น โทร. 02-016-4888 หรืออีเมล"
                       class="w-full rounded-lg bg-slate-800 border border-slate-600
                              text-white placeholder-slate-500 px-3 py-2">
            </div>

            <!-- รายละเอียด -->
            <div>
                <label class="block text-sm text-slate-300 mb-1">รายละเอียดทุน</label>
                <textarea name="description" rows="3"
                    class="w-full rounded-lg bg-slate-800 border border-slate-600
                           text-white px-3 py-2">{{ old('description', $scholarship->description) }}</textarea>
            </div>

            <!-- คุณสมบัติ -->
            <div>
                <label class="block text-sm text-slate-300 mb-1">คุณสมบัติผู้รับทุน</label>
                <textarea name="qualification" rows="3"
                    class="w-full rounded-lg bg-slate-800 border border-slate-600
                           text-white px-3 py-2">{{ old('qualification', $scholarship->qualification) }}</textarea>
            </div>

            <!-- ประเภททุน -->
            <div>
                <label class="block text-sm text-slate-300 mb-1">ประเภททุน</label>
                <select name="type"
                        class="w-full rounded-lg bg-slate-800 border border-slate-600
                               text-white px-3 py-2">
                    <option value="ให้เปล่า" {{ old('type',$scholarship->type)=='ให้เปล่า'?'selected':'' }}>ให้เปล่า</option>
                    <option value="กยศ" {{ old('type',$scholarship->type)=='กยศ'?'selected':'' }}>กยศ</option>
                    <option value="อื่นๆ" {{ old('type',$scholarship->type)=='อื่นๆ'?'selected':'' }}>อื่นๆ</option>
                </select>
            </div>

            <!-- จำนวนเงิน -->
            <div>
                <label class="block text-sm text-slate-300 mb-1">จำนวนเงินต่อทุน (บาท)</label>
                <input type="number" name="amount" step="0.01"
                       value="{{ old('amount', $scholarship->amount) }}"
                       class="w-full rounded-lg bg-slate-800 border border-slate-600
                              text-white px-3 py-2">
            </div>

            <!-- จำนวนทุน + ชั่วโมงที่ต้องเก็บ -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm text-slate-300 mb-1">จำนวนทุน</label>
                    <input type="number" name="quota" value="{{ old('quota', $scholarship->quota) }}"
                           class="w-full rounded-lg bg-slate-800 border border-slate-600 text-white px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm text-slate-300 mb-1">ชั่วโมงที่ต้องเก็บ (รวม) <span class="text-slate-500 text-xs">(ชม.)</span></label>
                    <input type="number" name="required_hours" min="0"
                           value="{{ old('required_hours', $scholarship->required_hours) }}"
                           placeholder="เช่น 32"
                           class="w-full rounded-lg bg-slate-800 border border-slate-600 text-white px-3 py-2 placeholder-slate-500">
                </div>
            </div>

            <!-- วันที่ -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm text-slate-300 mb-1">วันที่เปิดรับ</label>
                    <input type="date" name="open_date"
                           value="{{ old('open_date', $scholarship->open_date) }}"
                           class="w-full rounded-lg bg-slate-800 border border-slate-600
                                  text-white px-3 py-2">
                </div>

                <div>
                    <label class="block text-sm text-slate-300 mb-1">หมดเขตสมัคร</label>
                    <input type="date" name="close_date"
                           value="{{ old('close_date', $scholarship->close_date) }}"
                           class="w-full rounded-lg bg-slate-800 border border-slate-600
                                  text-white px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm text-slate-300 mb-1">หมดเขตเก็บชั่วโมง</label>
                    <input type="date" name="hours_deadline"
                           value="{{ old('hours_deadline', $scholarship->hours_deadline) }}"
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
                    <option value="open" {{ old('status', $scholarship->status) == 'open' ? 'selected' : '' }}>เปิดรับสมัคร</option>
                    <option value="closed" {{ old('status', $scholarship->status) == 'closed' ? 'selected' : '' }}>ปิดรับสมัคร</option>
                </select>
            </div>

            <!-- จำนวนชั่วโมงกิจกรรม -->
            <div>
                <label class="block text-sm text-slate-300 mb-1">
                    จำนวนชั่วโมงกิจกรรม (คำอธิบาย)
                </label>
                <textarea name="activity_hours_note" rows="2"
                    class="w-full rounded-lg bg-slate-800 border border-slate-600
                           text-white px-3 py-2">{{ old('activity_hours_note', $scholarship->activity_hours_note) }}</textarea>
            </div>

            <!-- หลักฐานการเข้ากิจกรรม -->
            <div>
                <label class="block text-sm text-slate-300 mb-1">
                    หลักฐานการเข้ากิจกรรม
                </label>
                <textarea name="activity_evidence_note" rows="2"
                    class="w-full rounded-lg bg-slate-800 border border-slate-600
                           text-white px-3 py-2">{{ old('activity_evidence_note', $scholarship->activity_evidence_note) }}</textarea>
            </div>

            <!-- หมายเหตุ -->
            <div>
                <label class="block text-sm text-slate-300 mb-1">หมายเหตุ</label>
                <textarea name="remark" rows="2"
                    class="w-full rounded-lg bg-slate-800 border border-slate-600
                           text-white px-3 py-2">{{ old('remark', $scholarship->remark) }}</textarea>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-between pt-4">
                <a href="{{ route('staff.scholarships.index') }}"
                   class="text-sm text-slate-300 hover:text-white">
                    ← กลับหน้ารายการทุน
                </a>

                <button type="submit"
                        class="px-6 py-2 rounded-lg bg-blue-600 text-white
                               hover:bg-blue-700 font-medium shadow">
                    บันทึกการแก้ไข
                </button>
            </div>

        </form>

    </div>
</div>
@endsection
