<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🎓</text></svg>">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .brand-gradient {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0f172a 100%);
        }
        .glow {
            box-shadow: 0 0 60px rgba(59,130,246,0.2);
        }
        input:-webkit-autofill {
            -webkit-box-shadow: 0 0 0 1000px #1e293b inset !important;
            -webkit-text-fill-color: #fff !important;
        }
    </style>
</head>
<body class="font-sans antialiased bg-slate-950 text-white min-h-screen">

<div class="min-h-screen flex">

    <!-- ===== LEFT: Branding ===== -->
    <div class="hidden lg:flex lg:w-1/2 brand-gradient flex-col justify-between px-14 py-12 relative overflow-hidden">

        <!-- Background decoration -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-32 -left-32 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 right-0 w-80 h-80 bg-indigo-500/10 rounded-full blur-3xl"></div>
        </div>

        <!-- Logo -->
        <div class="relative">
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-xl">🎓</div>
                <span class="font-semibold text-white text-lg">ระบบจัดการชั่วโมงทุน</span>
            </a>
        </div>

        <!-- Center content -->
        <div class="relative">
            <div class="inline-flex items-center gap-2 px-3 py-1 bg-blue-500/15 border border-blue-500/30 rounded-full text-blue-400 text-xs font-medium mb-6">
                <span class="w-1.5 h-1.5 bg-blue-400 rounded-full"></span>
                มหาวิทยาลัยเทคโนโลยีราชมงคลตะวันออก
            </div>

            <h1 class="text-3xl font-bold leading-snug mb-4">
                บริหารชั่วโมงทุน<br>
                <span class="text-blue-400">โปร่งใส ถูกต้อง</span><br>
                ตรวจสอบได้
            </h1>
            <p class="text-slate-400 text-sm leading-relaxed mb-8">
                ระบบสำหรับนักศึกษา เจ้าหน้าที่ และผู้ดูแล<br>
                ในการจัดการชั่วโมงกิจกรรมทุนการศึกษา
            </p>

            <div class="space-y-3">
                <div class="flex items-center gap-3 text-sm text-slate-300">
                    <div class="w-6 h-6 rounded-full bg-blue-500/20 flex items-center justify-center text-blue-400 text-xs">✓</div>
                    สมัครรับทุนและบันทึกชั่วโมงกิจกรรม
                </div>
                <div class="flex items-center gap-3 text-sm text-slate-300">
                    <div class="w-6 h-6 rounded-full bg-blue-500/20 flex items-center justify-center text-blue-400 text-xs">✓</div>
                    ตรวจสอบใบสมัครและอนุมัติชั่วโมงโดยเจ้าหน้าที่
                </div>
                <div class="flex items-center gap-3 text-sm text-slate-300">
                    <div class="w-6 h-6 rounded-full bg-blue-500/20 flex items-center justify-center text-blue-400 text-xs">✓</div>
                    ติดตามสถานะชั่วโมงทุนแบบ Real-time
                </div>
                <div class="flex items-center gap-3 text-sm text-slate-300">
                    <div class="w-6 h-6 rounded-full bg-blue-500/20 flex items-center justify-center text-blue-400 text-xs">✓</div>
                    รองรับทุน กยศ. ทุนให้เปล่า และอื่นๆ
                </div>
            </div>
        </div>

        <!-- Footer left -->
        <div class="relative text-xs text-slate-600">
            © {{ date('Y') }} ระบบจัดการชั่วโมงทุน
        </div>
    </div>

    <!-- ===== RIGHT: Form ===== -->
    <div class="w-full lg:w-1/2 flex flex-col justify-center items-center px-6 py-12 bg-slate-900">

        <!-- Mobile logo -->
        <div class="lg:hidden mb-8 text-center">
            <div class="w-12 h-12 bg-blue-600 rounded-xl flex items-center justify-center text-2xl mx-auto mb-3">🎓</div>
            <h1 class="text-xl font-bold">ระบบจัดการชั่วโมงทุน</h1>
            <p class="text-slate-400 text-xs mt-1">มหาวิทยาลัยเทคโนโลยีราชมงคลตะวันออก</p>
        </div>

        <!-- Form card -->
        <div class="w-full max-w-sm">
            {{ $slot }}
        </div>

        <!-- Back to home -->
        <div class="mt-8 text-center">
            <a href="{{ url('/') }}" class="text-xs text-slate-600 hover:text-slate-400 transition">
                ← กลับหน้าหลัก
            </a>
        </div>
    </div>

</div>

</body>
</html>
