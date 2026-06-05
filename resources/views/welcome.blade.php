<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🎓</text></svg>">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        html { scroll-behavior: smooth; }
        .hero-gradient {
            background: radial-gradient(ellipse at 60% 40%, rgba(59,130,246,0.15) 0%, transparent 60%),
                        radial-gradient(ellipse at 20% 80%, rgba(99,102,241,0.10) 0%, transparent 50%);
        }
        .card-hover {
            transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 30px rgba(59,130,246,0.15);
        }
        .section-divider {
            border-top: 1px solid rgba(51,65,85,0.5);
        }
    </style>
</head>

<body class="min-h-screen bg-slate-900 text-white flex flex-col">

    <!-- Navbar -->
    <nav class="flex justify-between items-center px-8 py-4 border-b border-slate-800/60 backdrop-blur-sm sticky top-0 z-10 bg-slate-900/80">
        <a href="#" class="flex items-center gap-2">
            <span class="text-blue-400 text-xl">🎓</span>
            <span class="font-semibold text-white tracking-wide">ระบบจัดการชั่วโมงทุน</span>
        </a>

        <div class="hidden md:flex items-center gap-6 text-sm text-slate-400">
            <a href="#about"   class="hover:text-white transition">เกี่ยวกับระบบ</a>
            <a href="#roles"   class="hover:text-white transition">บทบาท</a>
            <a href="#contact" class="hover:text-white transition">ติดต่อ</a>
        </div>

        @if (Route::has('login'))
        <div class="flex items-center gap-3">
            @auth
                @php $user = auth()->user(); @endphp
                @if($user->hasRole('administrator'))
                    <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-sm font-medium transition">เข้าสู่ระบบ</a>
                @elseif($user->hasRole('staff'))
                    <a href="{{ route('staff.dashboard') }}" class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-sm font-medium transition">เข้าสู่ระบบ</a>
                @elseif($user->hasRole('student'))
                    <a href="{{ route('student.dashboard') }}" class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-sm font-medium transition">เข้าสู่ระบบ</a>
                @endif
            @else
                <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg border border-slate-600 hover:bg-slate-800 text-sm font-medium transition">เข้าสู่ระบบ</a>
                @if (Route::has('register'))
                <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-sm font-medium transition">สมัครสมาชิก</a>
                @endif
            @endauth
        </div>
        @endif
    </nav>

    <!-- Hero -->
    <div class="hero-gradient py-24 flex flex-col items-center text-center px-6">

        <div class="inline-flex items-center gap-2 px-3 py-1 bg-blue-500/10 border border-blue-500/30 rounded-full text-blue-400 text-xs font-medium mb-6">
            <span class="w-1.5 h-1.5 bg-blue-400 rounded-full animate-pulse"></span>
            มหาวิทยาลัยเทคโนโลยีราชมงคลตะวันออก
        </div>

        <h1 class="text-4xl md:text-5xl font-bold mb-4 leading-tight">
            ระบบการจัดการ<span class="text-blue-400">ชั่วโมงทุน</span>
        </h1>
        <p class="text-slate-400 text-base md:text-lg max-w-xl mb-14 leading-relaxed">
            บริหารจัดการข้อมูลชั่วโมงทุนของนักศึกษา<br>เพื่อความถูกต้อง โปร่งใส และตรวจสอบได้
        </p>

        <!-- 3 Cards (anchor links) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 w-full max-w-4xl">

            <a href="#about" class="card-hover bg-slate-800/60 border border-slate-700/60 rounded-2xl p-6 flex flex-col text-left group">
                <div class="w-10 h-10 rounded-xl bg-blue-500/15 flex items-center justify-center text-xl mb-4">📋</div>
                <h2 class="text-base font-semibold mb-2 group-hover:text-blue-400 transition">เกี่ยวกับระบบ</h2>
                <p class="text-slate-400 text-sm leading-relaxed flex-1">
                    ระบบสำหรับจัดการข้อมูลทุน บันทึกชั่วโมงกิจกรรม ตรวจสอบ และติดตามสถานะ
                </p>
                <span class="text-blue-400 text-xs mt-4 group-hover:underline">อ่านเพิ่มเติม ↓</span>
            </a>

            <a href="#roles" class="card-hover bg-slate-800/60 border border-slate-700/60 rounded-2xl p-6 flex flex-col text-left group">
                <div class="w-10 h-10 rounded-xl bg-indigo-500/15 flex items-center justify-center text-xl mb-4">👥</div>
                <h2 class="text-base font-semibold mb-2 group-hover:text-indigo-400 transition">บทบาทผู้ใช้งาน</h2>
                <p class="text-slate-400 text-sm leading-relaxed flex-1">
                    รองรับ 3 บทบาท ได้แก่ ผู้ดูแลระบบ เจ้าหน้าที่ และนักศึกษา
                </p>
                <span class="text-indigo-400 text-xs mt-4 group-hover:underline">อ่านเพิ่มเติม ↓</span>
            </a>

            <a href="#contact" class="card-hover bg-slate-800/60 border border-slate-700/60 rounded-2xl p-6 flex flex-col text-left group">
                <div class="w-10 h-10 rounded-xl bg-emerald-500/15 flex items-center justify-center text-xl mb-4">📞</div>
                <h2 class="text-base font-semibold mb-2 group-hover:text-emerald-400 transition">ติดต่อผู้ดูแล</h2>
                <p class="text-slate-400 text-sm leading-relaxed flex-1">
                    หากพบปัญหาการใช้งาน กรุณาติดต่อผู้ดูแลระบบโดยตรง
                </p>
                <span class="text-emerald-400 text-xs mt-4 group-hover:underline">ดูข้อมูลติดต่อ ↓</span>
            </a>

        </div>
    </div>

    <!-- ================= SECTION: เกี่ยวกับระบบ ================= -->
    <section id="about" class="section-divider py-20 px-6">
        <div class="max-w-3xl mx-auto">
            <p class="text-blue-400 text-sm font-medium mb-2">เกี่ยวกับระบบ</p>
            <h2 class="text-2xl md:text-3xl font-bold mb-6">ระบบการจัดการชั่วโมงทุนคืออะไร?</h2>
            <p class="text-slate-400 leading-relaxed mb-8">
                ระบบนี้พัฒนาขึ้นเพื่อรองรับการบริหารจัดการชั่วโมงกิจกรรมของนักศึกษาที่รับทุนการศึกษา
                โดยเฉพาะทุน กยศ. (กองทุนเงินให้กู้ยืมเพื่อการศึกษา) ซึ่งกำหนดให้นักศึกษาต้องเข้าร่วมกิจกรรมจิตอาสาตามจำนวนชั่วโมงที่กำหนด
            </p>

            <div class="space-y-8">
                <div class="flex gap-5">
                    <div class="w-8 h-8 rounded-full bg-blue-500/20 flex items-center justify-center text-blue-400 font-bold text-sm shrink-0 mt-0.5">1</div>
                    <div>
                        <h3 class="font-semibold text-white mb-1">บันทึกชั่วโมงกิจกรรม</h3>
                        <p class="text-slate-400 text-sm leading-relaxed">
                            นักศึกษาเลือกทุนและกิจกรรมที่เข้าร่วม จากนั้นบันทึกจำนวนชั่วโมงพร้อมแนบหลักฐานการเข้าร่วม เช่น รูปภาพหรือเอกสาร ระบบจะแสดงจำนวนชั่วโมงที่กำหนดให้อัตโนมัติ
                        </p>
                    </div>
                </div>

                <div class="flex gap-5">
                    <div class="w-8 h-8 rounded-full bg-green-500/20 flex items-center justify-center text-green-400 font-bold text-sm shrink-0 mt-0.5">2</div>
                    <div>
                        <h3 class="font-semibold text-white mb-1">ตรวจสอบและอนุมัติ</h3>
                        <p class="text-slate-400 text-sm leading-relaxed">
                            เจ้าหน้าที่ตรวจสอบชั่วโมงที่นักศึกษาบันทึก โดยระบบจะแจ้งเตือนอัตโนมัติว่าชั่วโมงครบตามที่กำหนดหรือไม่ จากนั้นอนุมัติหรือปฏิเสธพร้อมระบุเหตุผลกรณีไม่ผ่าน
                        </p>
                    </div>
                </div>

                <div class="flex gap-5">
                    <div class="w-8 h-8 rounded-full bg-purple-500/20 flex items-center justify-center text-purple-400 font-bold text-sm shrink-0 mt-0.5">3</div>
                    <div>
                        <h3 class="font-semibold text-white mb-1">ติดตามสถานะแบบ Real-time</h3>
                        <p class="text-slate-400 text-sm leading-relaxed">
                            นักศึกษาสามารถติดตามสถานะชั่วโมงทุนได้ทุกเมื่อ แยกตามทุนและกิจกรรม พร้อมดูว่าชั่วโมงไหนผ่าน รอตรวจสอบ หรือไม่ผ่านบ้าง
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= SECTION: บทบาท ================= -->
    <section id="roles" class="section-divider py-20 px-6 bg-slate-800/30">
        <div class="max-w-3xl mx-auto">
            <p class="text-indigo-400 text-sm font-medium mb-2">บทบาทผู้ใช้งาน</p>
            <h2 class="text-2xl md:text-3xl font-bold mb-6">ใครใช้ระบบนี้ได้บ้าง?</h2>
            <p class="text-slate-400 leading-relaxed mb-10">
                ระบบรองรับผู้ใช้งาน 3 บทบาท แต่ละบทบาทมีสิทธิ์การเข้าถึงที่แตกต่างกัน
            </p>

            <div class="space-y-10">
                <div>
                    <h3 class="text-blue-400 font-semibold text-lg mb-3">ผู้ดูแลระบบ (Administrator)</h3>
                    <p class="text-slate-400 text-sm leading-relaxed mb-3">
                        ดูแลบัญชีผู้ใช้งานทั้งหมดในระบบ สามารถเพิ่มผู้ใช้ใหม่ กำหนดหรือเปลี่ยนบทบาท (นักศึกษา / เจ้าหน้าที่) รีเซ็ตรหัสผ่าน และลบผู้ใช้ออกจากระบบได้
                    </p>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-3 py-1 bg-blue-500/10 border border-blue-500/20 rounded-full text-blue-400 text-xs">จัดการผู้ใช้</span>
                        <span class="px-3 py-1 bg-blue-500/10 border border-blue-500/20 rounded-full text-blue-400 text-xs">กำหนดบทบาท</span>
                        <span class="px-3 py-1 bg-blue-500/10 border border-blue-500/20 rounded-full text-blue-400 text-xs">รีเซ็ตรหัสผ่าน</span>
                    </div>
                </div>

                <div class="section-divider pt-10">
                    <h3 class="text-green-400 font-semibold text-lg mb-3">เจ้าหน้าที่ (Staff)</h3>
                    <p class="text-slate-400 text-sm leading-relaxed mb-3">
                        จัดการข้อมูลทุนการศึกษาและกิจกรรมภายใต้แต่ละทุน ตรวจสอบใบสมัครทุนของนักศึกษา และอนุมัติหรือปฏิเสธชั่วโมงกิจกรรมที่นักศึกษาส่งมา พร้อมออกรายงานสรุปความก้าวหน้าของนักศึกษาแต่ละทุน
                    </p>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-3 py-1 bg-green-500/10 border border-green-500/20 rounded-full text-green-400 text-xs">จัดการทุน</span>
                        <span class="px-3 py-1 bg-green-500/10 border border-green-500/20 rounded-full text-green-400 text-xs">จัดการกิจกรรม</span>
                        <span class="px-3 py-1 bg-green-500/10 border border-green-500/20 rounded-full text-green-400 text-xs">ตรวจสอบใบสมัคร</span>
                        <span class="px-3 py-1 bg-green-500/10 border border-green-500/20 rounded-full text-green-400 text-xs">อนุมัติ / ปฏิเสธ</span>
                        <span class="px-3 py-1 bg-green-500/10 border border-green-500/20 rounded-full text-green-400 text-xs">รายงาน</span>
                    </div>
                </div>

                <div class="section-divider pt-10">
                    <h3 class="text-purple-400 font-semibold text-lg mb-3">นักศึกษา (Student)</h3>
                    <p class="text-slate-400 text-sm leading-relaxed mb-3">
                        สมัครรับทุนการศึกษา บันทึกชั่วโมงกิจกรรมที่เข้าร่วมพร้อมแนบหลักฐาน และติดตามสถานะการตรวจสอบแยกตามทุน
                    </p>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-3 py-1 bg-purple-500/10 border border-purple-500/20 rounded-full text-purple-400 text-xs">สมัครรับทุน</span>
                        <span class="px-3 py-1 bg-purple-500/10 border border-purple-500/20 rounded-full text-purple-400 text-xs">บันทึกชั่วโมง</span>
                        <span class="px-3 py-1 bg-purple-500/10 border border-purple-500/20 rounded-full text-purple-400 text-xs">แนบหลักฐาน</span>
                        <span class="px-3 py-1 bg-purple-500/10 border border-purple-500/20 rounded-full text-purple-400 text-xs">ดูสถานะ</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= SECTION: ติดต่อ ================= -->
    <section id="contact" class="section-divider py-20 px-6">
        <div class="max-w-3xl mx-auto">
            <p class="text-emerald-400 text-sm font-medium mb-2">ติดต่อผู้ดูแลระบบ</p>
            <h2 class="text-2xl md:text-3xl font-bold mb-6">พบปัญหาหรือต้องการความช่วยเหลือ?</h2>
            <p class="text-slate-400 leading-relaxed mb-10">
                หากพบปัญหาการใช้งาน ต้องการรีเซ็ตรหัสผ่าน หรือมีข้อสงสัยเกี่ยวกับระบบ กรุณาติดต่อผู้ดูแลระบบโดยตรง
            </p>

            <div class="space-y-5">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-xl bg-emerald-500/15 flex items-center justify-center shrink-0">✉️</div>
                    <div>
                        <p class="text-slate-500 text-xs mb-0.5">อีเมล</p>
                        <p class="text-white font-medium">panthabordee.ger@rmutto.ac.th</p>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-xl bg-emerald-500/15 flex items-center justify-center shrink-0">📱</div>
                    <div>
                        <p class="text-slate-500 text-xs mb-0.5">เบอร์โทรศัพท์</p>
                        <p class="text-white font-medium">095-441-9192</p>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-xl bg-emerald-500/15 flex items-center justify-center shrink-0">🏫</div>
                    <div>
                        <p class="text-slate-500 text-xs mb-0.5">หน่วยงาน</p>
                        <p class="text-white font-medium">มหาวิทยาลัยเทคโนโลยีราชมงคลตะวันออก</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="section-divider text-center text-slate-500 text-xs py-6">
        © {{ date('Y') }} ระบบการจัดการชั่วโมงทุน · มหาวิทยาลัยเทคโนโลยีราชมงคลตะวันออก
    </footer>

</body>
</html>
