<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🎓</text></svg>">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/@alpinejs/persist@3.x.x/dist/cdn.min.js"></script>
    <script defer src="//unpkg.com/alpinejs"></script>
    <style>
        .sidebar { transition: width 0.3s ease; overflow: visible; }
        .sidebar-inner { transition: width 0.3s ease; overflow: hidden; }
        .main-content { transition: margin-left 0.3s ease; }
        .nav-label { transition: opacity 0.2s ease; white-space: nowrap; overflow: hidden; }
        .sidebar-link { position: relative; }
        .sidebar-tip {
            position: absolute;
            left: calc(100% + 8px);
            top: 50%;
            transform: translateY(-50%);
            background: #1e293b;
            border: 1px solid #334155;
            color: #e2e8f0;
            font-size: 0.75rem;
            padding: 4px 10px;
            border-radius: 6px;
            white-space: nowrap;
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.15s;
            z-index: 9999;
        }
        .sidebar-link:hover .sidebar-tip { opacity: 1; }
    </style>
</head>

<body class="bg-slate-900 text-white font-sans overflow-x-hidden">

<div x-data="{ open: localStorage.getItem('sidebarOpen') !== 'false' }"
     x-init="$watch('open', v => localStorage.setItem('sidebarOpen', v))"
     class="min-h-screen flex">

    <!-- ================= SIDEBAR ================= -->
    <aside
        class="sidebar fixed top-0 left-0 h-screen bg-slate-800 shadow-lg z-40 flex flex-col"
        :style="open ? 'width:16rem' : 'width:4rem'"
    >
        <!-- Inner wrapper clips text but not tooltips -->
        <div class="flex flex-col h-full" :style="open ? 'width:16rem' : 'width:4rem'">

            <!-- Brand -->
            <div class="flex items-center gap-3 px-3 py-4 border-b border-slate-700 overflow-hidden" style="min-height:3.5rem">
                <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center text-base flex-shrink-0">🎓</div>
                <span class="nav-label font-semibold text-sm text-white"
                      :style="open ? 'opacity:1; max-width:200px' : 'opacity:0; max-width:0px'">
                    ระบบจัดการชั่วโมงทุน
                </span>
            </div>

            <!-- Nav -->
            <nav class="flex-1 py-3 space-y-0.5 px-2 overflow-y-auto overflow-x-visible">

                <!-- Dashboard -->
                @if(auth()->user()->hasRole('administrator'))
                    <a href="{{ url('/admin/dashboard') }}"
                       class="sidebar-link flex items-center gap-3 px-2 py-2.5 rounded-lg hover:bg-slate-700 transition
                              {{ request()->is('admin/dashboard') ? 'bg-slate-700' : '' }}">
                        <span class="text-lg flex-shrink-0">🏠</span>
                        <span class="nav-label text-sm" :style="open ? 'opacity:1; max-width:200px' : 'opacity:0; max-width:0px'">Dashboard</span>
                        <span class="sidebar-tip" x-show="!open">Dashboard</span>
                    </a>
                @elseif(auth()->user()->hasRole('staff'))
                    <a href="{{ url('/staff/dashboard') }}"
                       class="sidebar-link flex items-center gap-3 px-2 py-2.5 rounded-lg hover:bg-slate-700 transition
                              {{ request()->is('staff/dashboard') ? 'bg-slate-700' : '' }}">
                        <span class="text-lg flex-shrink-0">🏠</span>
                        <span class="nav-label text-sm" :style="open ? 'opacity:1; max-width:200px' : 'opacity:0; max-width:0px'">Dashboard</span>
                        <span class="sidebar-tip" x-show="!open">Dashboard</span>
                    </a>
                @else
                    <a href="{{ url('/student/dashboard') }}"
                       class="sidebar-link flex items-center gap-3 px-2 py-2.5 rounded-lg hover:bg-slate-700 transition
                              {{ request()->is('student/dashboard') ? 'bg-slate-700' : '' }}">
                        <span class="text-lg flex-shrink-0">🏠</span>
                        <span class="nav-label text-sm" :style="open ? 'opacity:1; max-width:200px' : 'opacity:0; max-width:0px'">Dashboard</span>
                        <span class="sidebar-tip" x-show="!open">Dashboard</span>
                    </a>
                @endif

                <!-- ===== ADMIN ===== -->
                @if(auth()->user()->hasRole('administrator'))
                    <div class="overflow-hidden" style="height:1.75rem; margin-top:0.75rem; margin-bottom:0.25rem">
                        <p class="nav-label text-xs uppercase text-slate-500 font-semibold tracking-wider px-2"
                           :style="open ? 'opacity:1' : 'opacity:0'">Administrator</p>
                        <div :style="open ? 'opacity:0; height:0' : 'opacity:1; height:1px; background:#334155; margin:0.5rem 0.5rem'"></div>
                    </div>

                    <a href="{{ route('admin.user_roles.index') }}"
                       class="sidebar-link flex items-center gap-3 px-2 py-2.5 rounded-lg hover:bg-blue-900/60 transition
                              {{ request()->is('admin/user-roles*') ? 'bg-blue-900/60' : '' }}">
                        <span class="text-lg flex-shrink-0">👤</span>
                        <span class="nav-label text-sm" :style="open ? 'opacity:1; max-width:200px' : 'opacity:0; max-width:0px'">จัดการผู้ใช้</span>
                        <span class="sidebar-tip" x-show="!open">จัดการผู้ใช้</span>
                    </a>
                @endif

                <!-- ===== STAFF ===== -->
                @if(auth()->user()->hasRole('staff'))
                    <div style="height:1.75rem; margin-top:0.75rem; margin-bottom:0.25rem">
                        <p class="nav-label text-xs uppercase text-slate-500 font-semibold tracking-wider px-2"
                           :style="open ? 'opacity:1' : 'opacity:0'">Staff</p>
                    </div>

                    <a href="{{ route('staff.scholarships.index') }}"
                       class="sidebar-link flex items-center gap-3 px-2 py-2.5 rounded-lg hover:bg-green-900/60 transition
                              {{ request()->is('staff/scholarships*') ? 'bg-green-900/60' : '' }}">
                        <span class="text-lg flex-shrink-0">🎓</span>
                        <span class="nav-label text-sm" :style="open ? 'opacity:1; max-width:200px' : 'opacity:0; max-width:0px'">จัดการข้อมูลทุน</span>
                        <span class="sidebar-tip" x-show="!open">จัดการข้อมูลทุน</span>
                    </a>

                    <a href="{{ route('staff.activities.index') }}"
                       class="sidebar-link flex items-center gap-3 px-2 py-2.5 rounded-lg hover:bg-green-900/60 transition
                              {{ request()->is('staff/activities*') ? 'bg-green-900/60' : '' }}">
                        <span class="text-lg flex-shrink-0">📋</span>
                        <span class="nav-label text-sm" :style="open ? 'opacity:1; max-width:200px' : 'opacity:0; max-width:0px'">จัดการกิจกรรม</span>
                        <span class="sidebar-tip" x-show="!open">จัดการกิจกรรม</span>
                    </a>

                    <a href="{{ route('staff.check_hours') }}"
                       class="sidebar-link flex items-center gap-3 px-2 py-2.5 rounded-lg hover:bg-green-900/60 transition
                              {{ request()->is('staff/check-hours*') ? 'bg-green-900/60' : '' }}">
                        <span class="text-lg flex-shrink-0">🔍</span>
                        <span class="nav-label text-sm" :style="open ? 'opacity:1; max-width:200px' : 'opacity:0; max-width:0px'">ตรวจสอบชั่วโมงทุน</span>
                        <span class="sidebar-tip" x-show="!open">ตรวจสอบชั่วโมงทุน</span>
                    </a>

                    <a href="{{ route('staff.report') }}"
                       class="sidebar-link flex items-center gap-3 px-2 py-2.5 rounded-lg hover:bg-green-900/60 transition
                              {{ request()->is('staff/report*') ? 'bg-green-900/60' : '' }}">
                        <span class="text-lg flex-shrink-0">📊</span>
                        <span class="nav-label text-sm" :style="open ? 'opacity:1; max-width:200px' : 'opacity:0; max-width:0px'">รายงานชั่วโมง</span>
                        <span class="sidebar-tip" x-show="!open">รายงานชั่วโมง</span>
                    </a>

                    <a href="{{ route('staff.applications.index') }}"
                       class="sidebar-link flex items-center gap-3 px-2 py-2.5 rounded-lg hover:bg-green-900/60 transition
                              {{ request()->is('staff/applications*') ? 'bg-green-900/60' : '' }}">
                        <span class="text-lg flex-shrink-0">📋</span>
                        <span class="nav-label text-sm" :style="open ? 'opacity:1; max-width:200px' : 'opacity:0; max-width:0px'">ตรวจสอบใบสมัคร</span>
                        <span class="sidebar-tip" x-show="!open">ตรวจสอบใบสมัคร</span>
                    </a>
                @endif

                <!-- ===== STUDENT ===== -->
                @if(auth()->user()->hasRole('student'))
                    <div style="height:1.75rem; margin-top:0.75rem; margin-bottom:0.25rem">
                        <p class="nav-label text-xs uppercase text-slate-500 font-semibold tracking-wider px-2"
                           :style="open ? 'opacity:1' : 'opacity:0'">Student</p>
                    </div>

                    <a href="{{ route('student.announcements.index') }}"
                       class="sidebar-link flex items-center gap-3 px-2 py-2.5 rounded-lg hover:bg-indigo-900/60 transition
                              {{ request()->is('student/announcements*') || (request()->is('student/applications/create*') && request()->filled('scholarship_id')) ? 'bg-indigo-900/60' : '' }}">
                        <span class="text-lg flex-shrink-0">📢</span>
                        <span class="nav-label text-sm" :style="open ? 'opacity:1; max-width:200px' : 'opacity:0; max-width:0px'">ประกาศรับสมัครทุน</span>
                        <span class="sidebar-tip" x-show="!open">ประกาศรับสมัครทุน</span>
                    </a>

                    <a href="{{ route('student.scholarships.index') }}"
                       class="sidebar-link flex items-center gap-3 px-2 py-2.5 rounded-lg hover:bg-indigo-900/60 transition
                              {{ request()->is('student/scholarships*') || request()->is('student/work-hours/create*') ? 'bg-indigo-900/60' : '' }}">
                        <span class="text-lg flex-shrink-0">✏️</span>
                        <span class="nav-label text-sm" :style="open ? 'opacity:1; max-width:200px' : 'opacity:0; max-width:0px'">บันทึกชั่วโมงทุน</span>
                        <span class="sidebar-tip" x-show="!open">บันทึกชั่วโมงทุน</span>
                    </a>

                    <a href="{{ route('student.work_hours.index') }}"
                       class="sidebar-link flex items-center gap-3 px-2 py-2.5 rounded-lg hover:bg-indigo-900/60 transition
                              {{ request()->is('student/work-hours') ? 'bg-indigo-900/60' : '' }}">
                        <span class="text-lg flex-shrink-0">🕒</span>
                        <span class="nav-label text-sm" :style="open ? 'opacity:1; max-width:200px' : 'opacity:0; max-width:0px'">ประวัติชั่วโมง</span>
                        <span class="sidebar-tip" x-show="!open">ประวัติชั่วโมง</span>
                    </a>

                    <a href="{{ route('student.status') }}"
                       class="sidebar-link flex items-center gap-3 px-2 py-2.5 rounded-lg hover:bg-indigo-900/60 transition
                              {{ request()->is('student/status*') ? 'bg-indigo-900/60' : '' }}">
                        <span class="text-lg flex-shrink-0">📊</span>
                        <span class="nav-label text-sm" :style="open ? 'opacity:1; max-width:200px' : 'opacity:0; max-width:0px'">สถานะชั่วโมงทุน</span>
                        <span class="sidebar-tip" x-show="!open">สถานะชั่วโมงทุน</span>
                    </a>

                    <a href="{{ route('student.applications.index') }}"
                       class="sidebar-link flex items-center gap-3 px-2 py-2.5 rounded-lg hover:bg-indigo-900/60 transition
                              {{ request()->is('student/applications*') && !(request()->is('student/applications/create*') && request()->filled('scholarship_id')) ? 'bg-indigo-900/60' : '' }}">
                        <span class="text-lg flex-shrink-0">📝</span>
                        <span class="nav-label text-sm" :style="open ? 'opacity:1; max-width:200px' : 'opacity:0; max-width:0px'">ใบสมัครรับทุนของฉัน</span>
                        <span class="sidebar-tip" x-show="!open">ใบสมัครรับทุนของฉัน</span>
                    </a>
                @endif

            </nav>
        </div>
    </aside>

    <!-- ================= MAIN ================= -->
    <div class="main-content flex-1 flex flex-col min-w-0"
         :style="open ? 'margin-left:16rem' : 'margin-left:4rem'">

        <!-- TOPBAR -->
        <header class="h-14 bg-slate-900 border-b border-slate-800 flex items-center justify-between px-4 shadow z-30 sticky top-0">
            <div class="flex items-center gap-3">
                <button @click="open = !open"
                        class="p-2 rounded-lg bg-slate-800 hover:bg-slate-700 transition text-slate-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <span class="font-semibold text-sm text-slate-200">ระบบจัดการชั่วโมงทุน</span>
            </div>

            @auth
            <div class="flex items-center gap-3">
                <div x-data="{ userOpen: false }" class="relative">
                    <button @click="userOpen = !userOpen"
                            class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg hover:bg-slate-800 transition">
                        <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-sm font-bold flex-shrink-0">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div class="text-left hidden sm:block">
                            <div class="text-sm font-medium leading-tight">{{ auth()->user()->name }}</div>
                            <div class="text-xs text-slate-400 leading-tight capitalize">{{ auth()->user()->role }}</div>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div x-show="userOpen" @click.outside="userOpen=false" x-transition
                         class="absolute right-0 mt-2 w-52 bg-slate-800 border border-slate-700 rounded-xl shadow-xl py-1 z-50">
                        <a href="{{ route('profile.edit') }}"
                           class="flex items-center gap-2 px-4 py-2.5 text-sm hover:bg-slate-700 transition">
                            ✏️ <span>แก้ไขโปรไฟล์</span>
                        </a>
                        <a href="{{ route('password.edit') }}"
                           class="flex items-center gap-2 px-4 py-2.5 text-sm hover:bg-slate-700 transition">
                            🔒 <span>เปลี่ยนรหัสผ่าน</span>
                        </a>
                        <div class="border-t border-slate-700 my-1"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="flex items-center gap-2 px-4 py-2.5 text-sm text-red-400 hover:bg-slate-700 w-full transition">
                                🚪 <span>ออกจากระบบ</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endauth
        </header>

        <!-- CONTENT -->
        <main class="flex-1 bg-slate-900 p-6 overflow-auto">
            @yield('content')
        </main>

    </div>
</div>

</body>
</html>
