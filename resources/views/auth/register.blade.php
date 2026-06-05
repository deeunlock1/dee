<x-guest-layout>

    <!-- Back button -->
    <button onclick="history.back()"
            class="flex items-center gap-1.5 text-sm text-slate-400 hover:text-white transition mb-6">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
        </svg>
        ย้อนกลับ
    </button>

    <!-- Header -->
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-white">สมัครสมาชิก</h2>
        <p class="text-slate-400 text-sm mt-1">สร้างบัญชีเพื่อเข้าใช้งานระบบ</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-sm font-medium text-slate-300 mb-1.5">
                ชื่อ-นามสกุล
            </label>
            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name') }}"
                required
                autofocus
                autocomplete="name"
                placeholder="กรอกชื่อ-นามสกุล"
                class="w-full bg-slate-800 border border-slate-600 text-white rounded-xl px-4 py-3
                       focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                       placeholder-slate-500 transition"
            />
            <x-input-error :messages="$errors->get('name')" class="mt-1.5 text-sm text-red-400" />
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-medium text-slate-300 mb-1.5">
                อีเมล
            </label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autocomplete="username"
                placeholder="กรอกอีเมลของคุณ"
                class="w-full bg-slate-800 border border-slate-600 text-white rounded-xl px-4 py-3
                       focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                       placeholder-slate-500 transition"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-sm text-red-400" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-medium text-slate-300 mb-1.5">
                รหัสผ่าน
            </label>
            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="new-password"
                placeholder="อย่างน้อย 8 ตัวอักษร"
                class="w-full bg-slate-800 border border-slate-600 text-white rounded-xl px-4 py-3
                       focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                       placeholder-slate-500 transition"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-sm text-red-400" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-slate-300 mb-1.5">
                ยืนยันรหัสผ่าน
            </label>
            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                placeholder="กรอกรหัสผ่านอีกครั้ง"
                class="w-full bg-slate-800 border border-slate-600 text-white rounded-xl px-4 py-3
                       focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                       placeholder-slate-500 transition"
            />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5 text-sm text-red-400" />
        </div>

        <!-- Submit -->
        <button type="submit"
                class="w-full py-3 bg-blue-600 hover:bg-blue-500 active:bg-blue-700
                       text-white font-semibold rounded-xl transition duration-150
                       focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:ring-offset-slate-900">
            สมัครสมาชิก
        </button>

        <!-- Login link -->
        <p class="text-center text-sm text-slate-500">
            มีบัญชีอยู่แล้ว?
            <a href="{{ route('login') }}" class="text-blue-400 hover:text-blue-300 font-medium transition">
                เข้าสู่ระบบ
            </a>
        </p>

    </form>

</x-guest-layout>
