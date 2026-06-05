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
        <h2 class="text-2xl font-bold text-white">เข้าสู่ระบบ</h2>
        <p class="text-slate-400 text-sm mt-1">กรอกข้อมูลเพื่อเข้าใช้งานระบบ</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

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
                autofocus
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
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-sm font-medium text-slate-300">
                    รหัสผ่าน
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                       class="text-xs text-blue-400 hover:text-blue-300 transition">
                        ลืมรหัสผ่าน?
                    </a>
                @endif
            </div>
            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="กรอกรหัสผ่านของคุณ"
                class="w-full bg-slate-800 border border-slate-600 text-white rounded-xl px-4 py-3
                       focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                       placeholder-slate-500 transition"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-sm text-red-400" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center gap-2">
            <input
                id="remember_me"
                type="checkbox"
                name="remember"
                class="w-4 h-4 rounded bg-slate-800 border-slate-600 text-blue-500 focus:ring-blue-500"
            />
            <label for="remember_me" class="text-sm text-slate-400 cursor-pointer select-none">
                จดจำฉันในอุปกรณ์นี้
            </label>
        </div>

        <!-- Submit -->
        <button type="submit"
                class="w-full py-3 bg-blue-600 hover:bg-blue-500 active:bg-blue-700
                       text-white font-semibold rounded-xl transition duration-150
                       focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:ring-offset-slate-900">
            เข้าสู่ระบบ
        </button>

        <!-- Register link -->
        @if (Route::has('register'))
            <p class="text-center text-sm text-slate-500">
                ยังไม่มีบัญชี?
                <a href="{{ route('register') }}" class="text-blue-400 hover:text-blue-300 font-medium transition">
                    สมัครสมาชิก
                </a>
            </p>
        @endif

    </form>

</x-guest-layout>
