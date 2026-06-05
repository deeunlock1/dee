@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-500/10 border border-green-500/30 rounded-xl text-green-400 text-sm">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-4 p-4 bg-red-500/10 border border-red-500/30 rounded-xl text-red-400 text-sm">
            {{ session('error') }}
        </div>
    @endif

    <!-- Header -->
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">จัดการผู้ใช้</h1>
            <p class="text-slate-400 text-sm mt-1">จัดการสิทธิ์และข้อมูลผู้ใช้ทั้งหมดในระบบ</p>
        </div>
    </div>

    <!-- Filter -->
    <form method="GET" class="bg-slate-800 border border-slate-700 rounded-xl px-5 py-4 mb-5 flex flex-col sm:flex-row gap-3 items-end">
        <div class="flex-1">
            <label class="block text-xs text-slate-400 mb-1.5">ค้นหา</label>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="ชื่อหรืออีเมล..."
                   class="w-full bg-slate-900 border border-slate-600 text-white rounded-xl px-4 py-2.5 text-sm
                          focus:outline-none focus:ring-2 focus:ring-blue-500 placeholder-slate-500" />
        </div>
        <div class="w-full sm:w-44">
            <label class="block text-xs text-slate-400 mb-1.5">บทบาท</label>
            <select name="role"
                    class="w-full bg-slate-900 border border-slate-600 text-white rounded-xl px-4 py-2.5 text-sm
                           focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="all">ทั้งหมด</option>
                <option value="administrator" {{ request('role')=='administrator' ? 'selected' : '' }}>Administrator</option>
                <option value="staff"         {{ request('role')=='staff'         ? 'selected' : '' }}>Staff</option>
                <option value="student"       {{ request('role')=='student'       ? 'selected' : '' }}>Student</option>
            </select>
        </div>
        <button type="submit"
                class="px-5 py-2.5 bg-blue-600 hover:bg-blue-500 text-white text-sm font-medium rounded-xl transition">
            ค้นหา
        </button>
        @if(request()->hasAny(['search','role']) && request('role') !== 'all')
        <a href="{{ route('admin.user_roles.index') }}"
           class="px-5 py-2.5 bg-slate-700 hover:bg-slate-600 text-slate-300 text-sm rounded-xl transition">
            ล้าง
        </a>
        @endif
    </form>

    <!-- Table -->
    <div class="bg-slate-800 border border-slate-700 rounded-xl overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-700/50 text-slate-400 text-xs uppercase">
                <tr>
                    @if($filterRole === 'student')
                    <th class="px-5 py-3 text-left">รหัสนักศึกษา</th>
                    @endif
                    <th class="px-5 py-3 text-left">ชื่อ</th>
                    <th class="px-5 py-3 text-left">อีเมล</th>
                    @if($filterRole !== 'student')
                    <th class="px-5 py-3 text-left">บทบาท</th>
                    @endif
                    <th class="px-5 py-3 text-center">จัดการ</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-700/60">
                @forelse($users as $user)
                <tr class="hover:bg-slate-700/30 transition">
                    @if($filterRole === 'student')
                    <td class="px-5 py-3 text-slate-300 font-mono text-xs">
                        {{ $user->student?->student_code ?? '-' }}
                    </td>
                    @endif
                    <td class="px-5 py-3 text-white font-medium">{{ $user->name }}</td>
                    <td class="px-5 py-3 text-slate-400">{{ $user->email }}</td>
                    @if($filterRole !== 'student')
                    <td class="px-5 py-3">
                        @if($user->role === 'administrator')
                            <span class="px-2.5 py-1 bg-purple-500/15 text-purple-400 rounded-full text-xs font-medium">Administrator</span>
                        @elseif($user->role === 'staff')
                            <span class="px-2.5 py-1 bg-green-500/15 text-green-400 rounded-full text-xs font-medium">Staff</span>
                        @else
                            <span class="px-2.5 py-1 bg-blue-500/15 text-blue-400 rounded-full text-xs font-medium">Student</span>
                        @endif
                    </td>
                    @endif
                    <td class="px-5 py-3">
                        <div class="flex items-center justify-center gap-2 flex-wrap">
                            @if($user->role === 'student')
                            <a href="{{ route('admin.user_roles.student_profile', $user->id) }}"
                               class="px-3 py-1.5 text-xs bg-slate-600 hover:bg-slate-500 text-white rounded-lg transition">
                                ดูโปรไฟล์
                            </a>
                            @endif
                            <a href="{{ route('admin.user_roles.edit', $user->id) }}"
                               class="px-3 py-1.5 text-xs bg-yellow-600/80 hover:bg-yellow-500 text-white rounded-lg transition">
                                ✏️ แก้ไข
                            </a>
                            <a href="{{ route('admin.user_roles.change_password', $user->id) }}"
                               class="px-3 py-1.5 text-xs bg-blue-600 hover:bg-blue-500 text-white rounded-lg transition">
                                🔒 รหัสผ่าน
                            </a>
                            <button type="button"
                                    onclick="confirmDelete('{{ route('admin.user_roles.destroy', $user->id) }}', '{{ addslashes($user->name) }}')"
                                    class="px-3 py-1.5 text-xs bg-red-700/80 hover:bg-red-600 text-white rounded-lg transition">
                                🗑️ ลบ
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="{{ $filterRole === 'student' ? 4 : 4 }}" class="px-5 py-10 text-center text-slate-500">ไม่พบข้อมูลผู้ใช้</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        @if($users->hasPages())
        <div class="px-5 py-3 border-t border-slate-700 flex items-center justify-between text-xs text-slate-400">
            <span>แสดง {{ $users->firstItem() }}–{{ $users->lastItem() }} จาก {{ $users->total() }} รายการ</span>
            <div class="flex gap-1">
                @if($users->onFirstPage())
                    <span class="px-3 py-1.5 rounded-lg bg-slate-700/40 text-slate-600 cursor-not-allowed">‹</span>
                @else
                    <a href="{{ $users->previousPageUrl() }}" class="px-3 py-1.5 rounded-lg bg-slate-700 hover:bg-slate-600 text-slate-300 transition">‹</a>
                @endif
                @foreach($users->getUrlRange(1, $users->lastPage()) as $page => $url)
                    @if($page == $users->currentPage())
                        <span class="px-3 py-1.5 rounded-lg bg-blue-600 text-white font-semibold">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="px-3 py-1.5 rounded-lg bg-slate-700 hover:bg-slate-600 text-slate-300 transition">{{ $page }}</a>
                    @endif
                @endforeach
                @if($users->hasMorePages())
                    <a href="{{ $users->nextPageUrl() }}" class="px-3 py-1.5 rounded-lg bg-slate-700 hover:bg-slate-600 text-slate-300 transition">›</a>
                @else
                    <span class="px-3 py-1.5 rounded-lg bg-slate-700/40 text-slate-600 cursor-not-allowed">›</span>
                @endif
            </div>
        </div>
        @endif
    </div>

</div>

{{-- Delete Confirm Modal --}}
<div id="deleteModal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 p-4">
    <div class="bg-slate-800 border border-slate-700 rounded-xl w-full max-w-sm shadow-xl">
        <div class="px-6 py-5">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 rounded-full bg-red-500/15 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-white text-sm">ยืนยันการลบผู้ใช้</h3>
                    <p class="text-slate-400 text-xs mt-0.5">การดำเนินการนี้ไม่สามารถย้อนกลับได้</p>
                </div>
            </div>
            <p class="text-slate-300 text-sm">คุณต้องการลบผู้ใช้ <span id="deleteUserName" class="font-semibold text-white"></span> ใช่หรือไม่?</p>
        </div>
        <div class="px-6 py-4 border-t border-slate-700 flex justify-end gap-2">
            <button onclick="closeDeleteModal()"
                    class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-slate-300 rounded-lg text-sm transition">
                ยกเลิก
            </button>
            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="px-4 py-2 bg-red-600 hover:bg-red-500 text-white rounded-lg text-sm font-medium transition">
                    ยืนยันลบ
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function confirmDelete(action, name) {
    document.getElementById('deleteForm').action = action;
    document.getElementById('deleteUserName').textContent = name;
    const modal = document.getElementById('deleteModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}
function closeDeleteModal() {
    const modal = document.getElementById('deleteModal');
    modal.classList.replace('flex', 'hidden');
}
document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) closeDeleteModal();
});
</script>
@endsection
