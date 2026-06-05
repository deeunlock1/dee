@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto mt-12 px-4">

    @if(session('success'))
        <div class="mb-4 px-4 py-3 bg-green-800 border border-green-600 text-green-200 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <!-- Header -->
    <div class="bg-slate-800 border border-slate-700 rounded-t-xl px-6 py-4">
        <h1 class="text-xl font-semibold text-white">✏️ แก้ไขข้อมูลส่วนตัว</h1>
    </div>

    <div class="bg-slate-900 border border-slate-700 rounded-b-xl p-6 shadow">
        <form action="{{ route('profile.update') }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- ข้อมูลบัญชี -->
            <div>
                <h2 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-3">
                    ข้อมูลบัญชี
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm text-slate-300 mb-1">ชื่อ-นามสกุล <span class="text-red-400">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                            class="w-full rounded-lg bg-slate-800 border border-slate-600 text-white px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm text-slate-300 mb-1">อีเมล <span class="text-red-400">*</span></label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                            class="w-full rounded-lg bg-slate-800 border border-slate-600 text-white px-3 py-2">
                    </div>
                </div>
            </div>

            @if(auth()->user()->hasRole('student'))
            <hr class="border-slate-700">

            <!-- ข้อมูลส่วนตัว -->
            <div>
                <h2 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-3">
                    ข้อมูลส่วนตัว (กยศ.101)
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm text-slate-300 mb-1">รหัสนักศึกษา</label>
                        <input type="text" name="student_code" maxlength="13"
                            value="{{ old('student_code', $student?->student_code) }}"
                            placeholder="เช่น 6401234567"
                            class="w-full rounded-lg bg-slate-800 border border-slate-600 text-white placeholder-slate-500 px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm text-slate-300 mb-1">เลขบัตรประชาชน</label>
                        <input type="text" name="national_id" maxlength="13"
                            value="{{ old('national_id', $student?->national_id) }}"
                            placeholder="1-2345-67890-12-3"
                            class="w-full rounded-lg bg-slate-800 border border-slate-600 text-white placeholder-slate-500 px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm text-slate-300 mb-1">วันเกิด</label>
                        <input type="date" name="birth_date"
                            value="{{ old('birth_date', $student?->birth_date?->format('Y-m-d')) }}"
                            class="w-full rounded-lg bg-slate-800 border border-slate-600 text-white px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm text-slate-300 mb-1">เบอร์โทรศัพท์</label>
                        <input type="text" name="phone" maxlength="20"
                            value="{{ old('phone', $student?->phone) }}"
                            placeholder="089-123-4567"
                            class="w-full rounded-lg bg-slate-800 border border-slate-600 text-white placeholder-slate-500 px-3 py-2">
                    </div>
                    <div class="md:col-span-2 grid grid-cols-2 gap-4"
                         x-data="{
                            faculty: '{{ old('faculty', $student?->faculty) }}',
                            major:   '{{ old('major',   $student?->major) }}',
                            map: {
                                'คณะเทคโนโลยีสารสนเทศ': ['เทคโนโลยีสารสนเทศ','วิทยาการคอมพิวเตอร์','ระบบสารสนเทศทางธุรกิจ'],
                                'คณะวิศวกรรมศาสตร์และสถาปัตยกรรมศาสตร์': ['วิศวกรรมคอมพิวเตอร์','วิศวกรรมไฟฟ้า','สถาปัตยกรรมศาสตร์'],
                                'คณะบริหารธุรกิจและเทคโนโลยีสารสนเทศ': ['บริหารธุรกิจ','การจัดการ','การตลาด'],
                            },
                            get majors() { return this.map[this.faculty] ?? []; }
                         }">
                        <div>
                            <label class="block text-sm text-slate-300 mb-1">คณะ</label>
                            <select name="faculty" x-model="faculty" @change="major = ''"
                                    class="w-full rounded-lg bg-slate-800 border border-slate-600 text-white px-3 py-2">
                                <option value="">-- เลือกคณะ --</option>
                                <option value="คณะเทคโนโลยีสารสนเทศ">คณะเทคโนโลยีสารสนเทศ</option>
                                <option value="คณะวิศวกรรมศาสตร์และสถาปัตยกรรมศาสตร์">คณะวิศวกรรมศาสตร์และสถาปัตยกรรมศาสตร์</option>
                                <option value="คณะบริหารธุรกิจและเทคโนโลยีสารสนเทศ">คณะบริหารธุรกิจและเทคโนโลยีสารสนเทศ</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm text-slate-300 mb-1">สาขา</label>
                            <select name="major" x-model="major"
                                    class="w-full rounded-lg bg-slate-800 border border-slate-600 text-white px-3 py-2">
                                <option value="">-- เลือกสาขา --</option>
                                <template x-for="m in majors" :key="m">
                                    <option :value="m" :selected="m === major" x-text="m"></option>
                                </template>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm text-slate-300 mb-1">ชั้นปี</label>
                        <select name="year"
                                class="w-full rounded-lg bg-slate-800 border border-slate-600 text-white px-3 py-2">
                            <option value="">-- เลือก --</option>
                            @for($y = 1; $y <= 4; $y++)
                                <option value="{{ $y }}" {{ old('year', $student?->year) == $y ? 'selected' : '' }}>
                                    ปีที่ {{ $y }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm text-slate-300 mb-1">รายได้รวมครอบครัวต่อปี (บาท)</label>
                        <input type="number" name="family_income" min="0"
                            value="{{ old('family_income', $student?->family_income) }}"
                            placeholder="เช่น 150000"
                            class="w-full rounded-lg bg-slate-800 border border-slate-600 text-white placeholder-slate-500 px-3 py-2">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm text-slate-300 mb-1">ที่อยู่ปัจจุบัน</label>
                        <textarea name="address" rows="2"
                            placeholder="บ้านเลขที่ ถนน ตำบล อำเภอ จังหวัด รหัสไปรษณีย์"
                            class="w-full rounded-lg bg-slate-800 border border-slate-600 text-white placeholder-slate-500 px-3 py-2">{{ old('address', $student?->address) }}</textarea>
                    </div>
                </div>
            </div>

            <hr class="border-slate-700">

            <!-- ข้อมูลผู้ปกครอง -->
            <div>
                <h2 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-3">
                    ข้อมูลผู้ปกครอง
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm text-slate-300 mb-1">ชื่อ-นามสกุลผู้ปกครอง</label>
                        <input type="text" name="parent_name"
                            value="{{ old('parent_name', $student?->parent_name) }}"
                            placeholder="นายสมชาย ใจดี"
                            class="w-full rounded-lg bg-slate-800 border border-slate-600 text-white placeholder-slate-500 px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm text-slate-300 mb-1">เบอร์โทรผู้ปกครอง</label>
                        <input type="text" name="parent_phone" maxlength="20"
                            value="{{ old('parent_phone', $student?->parent_phone) }}"
                            placeholder="081-234-5678"
                            class="w-full rounded-lg bg-slate-800 border border-slate-600 text-white placeholder-slate-500 px-3 py-2">
                    </div>
                </div>
            </div>
            @endif

            <!-- Actions -->
            <div class="flex justify-between pt-4">
                <a href="{{ route('dashboard') }}" class="text-sm text-slate-300 hover:text-white">
                    ← กลับหน้าแรก
                </a>
                <button type="submit"
                    class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                    บันทึก
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
