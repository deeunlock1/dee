<aside class="w-64 bg-slate-800 text-white min-h-screen p-4 flex flex-col">

    <div class="mb-8 flex flex-col items-center gap-2">
        <div class="w-12 h-12 bg-blue-600 rounded-2xl flex items-center justify-center text-2xl">🎓</div>
        <span class="font-semibold text-white text-sm text-center leading-snug">ระบบจัดการ<br>ชั่วโมงทุน</span>
    </div>

    <nav class="space-y-1 flex-1">

        {{-- Dashboard --}}
        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm hover:bg-slate-700 transition
                  {{ request()->routeIs('dashboard') ? 'bg-slate-700 text-white' : 'text-slate-300' }}">
            Dashboard
        </a>

        {{-- ==================== ADMIN ==================== --}}
        @if(auth()->user()->hasRole('administrator'))

        <div class="pt-4 pb-1 px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">
            จัดการระบบ
        </div>

        <a href="{{ route('admin.user_roles.index') }}"
           class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm hover:bg-slate-700 transition
                  {{ request()->routeIs('admin.user_roles.*') ? 'bg-slate-700 text-white' : 'text-slate-300' }}">
            จัดการผู้ใช้
        </a>

        @endif

        {{-- ==================== STAFF ==================== --}}
        @if(auth()->user()->hasRole('staff'))

        <div class="pt-4 pb-1 px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">
            ทุน & กิจกรรม
        </div>

        <a href="{{ route('staff.scholarships.index') }}"
           class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm hover:bg-slate-700 transition
                  {{ request()->routeIs('staff.scholarships.*') ? 'bg-slate-700 text-white' : 'text-slate-300' }}">
            จัดการทุนการศึกษา
        </a>

        <a href="{{ route('staff.activities.index') }}"
           class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm hover:bg-slate-700 transition
                  {{ request()->routeIs('staff.activities.*') ? 'bg-slate-700 text-white' : 'text-slate-300' }}">
            จัดการกิจกรรม
        </a>

        <div class="pt-4 pb-1 px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">
            ชั่วโมงทุน
        </div>

        <a href="{{ route('staff.check_hours') }}"
           class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm hover:bg-slate-700 transition
                  {{ request()->routeIs('staff.check_hours') ? 'bg-slate-700 text-white' : 'text-slate-300' }}">
            ตรวจสอบชั่วโมง
        </a>

        <a href="{{ route('staff.applications.index') }}"
           class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm hover:bg-slate-700 transition
                  {{ request()->routeIs('staff.applications.*') ? 'bg-slate-700 text-white' : 'text-slate-300' }}">
            ตรวจสอบใบสมัคร
        </a>

        <a href="{{ route('staff.report') }}"
           class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm hover:bg-slate-700 transition
                  {{ request()->routeIs('staff.report') ? 'bg-slate-700 text-white' : 'text-slate-300' }}">
            รายงานชั่วโมง
        </a>

        @endif

        {{-- ==================== STUDENT ==================== --}}
        @if(auth()->user()->hasRole('student'))

        <div class="pt-4 pb-1 px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">
            นักศึกษา
        </div>

        <a href="{{ route('student.work_hours.create') }}"
           class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm hover:bg-slate-700 transition
                  {{ request()->routeIs('student.work_hours.create') ? 'bg-slate-700 text-white' : 'text-slate-300' }}">
            บันทึกชั่วโมงกิจกรรม
        </a>

        <a href="{{ route('student.work_hours.index') }}"
           class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm hover:bg-slate-700 transition
                  {{ request()->routeIs('student.work_hours.index') ? 'bg-slate-700 text-white' : 'text-slate-300' }}">
            ประวัติชั่วโมง
        </a>

        <a href="{{ route('student.status') }}"
           class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm hover:bg-slate-700 transition
                  {{ request()->routeIs('student.status') ? 'bg-slate-700 text-white' : 'text-slate-300' }}">
            สถานะชั่วโมงทุน
        </a>

        <a href="{{ route('student.announcements.index') }}"
           class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm hover:bg-slate-700 transition
                  {{ request()->routeIs('student.announcements.*') ? 'bg-slate-700 text-white' : 'text-slate-300' }}">
            ประกาศรับสมัครทุน
        </a>

        <a href="{{ route('student.applications.index') }}"
           class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm hover:bg-slate-700 transition
                  {{ request()->routeIs('student.applications.*') ? 'bg-slate-700 text-white' : 'text-slate-300' }}">
            ใบสมัครของฉัน
        </a>

        @endif

    </nav>

    {{-- Bottom: Profile + Logout --}}
    <div class="border-t border-slate-700 pt-4 mt-4 space-y-1">
        <a href="{{ route('profile.edit') }}"
           class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm text-slate-300 hover:bg-slate-700 transition">
            แก้ไขโปรไฟล์
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="w-full text-left flex items-center gap-2 px-3 py-2 rounded-lg text-sm text-slate-400 hover:bg-red-900/50 hover:text-red-300 transition">
                ออกจากระบบ
            </button>
        </form>
    </div>

</aside>
