@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 mt-8"
     x-data="{ tab: 'pending' }">

    @if(session('success'))
        <div class="mb-4 px-4 py-3 bg-green-800 border border-green-600 text-green-200 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-white">ฝั่งเจ้าหน้าที่: ตรวจสอบและอนุมัติ</h1>
        <p class="text-slate-400 text-sm mt-1">ระบบตรวจสอบชั่วโมงและยืนยันสถานะนักศึกษาทุน</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-3 gap-4 mb-8">

        <div class="bg-slate-800 border border-slate-700 rounded-xl p-5">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-9 h-9 rounded-lg bg-blue-500/20 flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/>
                    </svg>
                </div>
                <span class="text-slate-400 text-sm">นักศึกษาทั้งหมด</span>
            </div>
            <p class="text-3xl font-bold text-white">{{ $totalStudents }}</p>
            <p class="text-slate-500 text-xs mt-1">คน</p>
        </div>

        <div class="bg-slate-800 border border-yellow-600/30 rounded-xl p-5">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-9 h-9 rounded-lg bg-yellow-500/20 flex items-center justify-center">
                    <svg class="w-5 h-5 text-yellow-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="text-slate-400 text-sm">รอตรวจสอบ</span>
            </div>
            <p class="text-3xl font-bold text-yellow-400">{{ $pendingCount }}</p>
            <p class="text-slate-500 text-xs mt-1">คน</p>
        </div>

        <div class="bg-slate-800 border border-green-600/30 rounded-xl p-5">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-9 h-9 rounded-lg bg-green-500/20 flex items-center justify-center">
                    <svg class="w-5 h-5 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="text-slate-400 text-sm">อนุมัติแล้ว</span>
            </div>
            <p class="text-3xl font-bold text-green-400">{{ $approvedCount }}</p>
            <p class="text-slate-500 text-xs mt-1">คน</p>
        </div>

    </div>

    <!-- Table Section -->
    <div class="bg-slate-800 border border-slate-700 rounded-xl overflow-hidden shadow-lg">

        <!-- Title + Filter Tabs -->
        <div class="px-6 py-4 border-b border-slate-700 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h2 class="font-semibold text-white">รายการใบสมัครรอตรวจสอบ</h2>
            <div class="flex gap-1.5">
                <button @click="tab = 'pending'"
                        :class="tab === 'pending'
                            ? 'bg-yellow-500/20 text-yellow-400 border-yellow-500/40'
                            : 'text-slate-400 border-slate-600 hover:text-white'"
                        class="px-3 py-1.5 rounded-lg border text-xs font-medium transition">
                    รอตรวจสอบ <span class="ml-1 font-bold">{{ $pendingCount }}</span>
                </button>
                <button @click="tab = 'approved'"
                        :class="tab === 'approved'
                            ? 'bg-green-500/20 text-green-400 border-green-500/40'
                            : 'text-slate-400 border-slate-600 hover:text-white'"
                        class="px-3 py-1.5 rounded-lg border text-xs font-medium transition">
                    อนุมัติแล้ว <span class="ml-1 font-bold">{{ $approvedCount }}</span>
                </button>
                <button @click="tab = 'rejected'"
                        :class="tab === 'rejected'
                            ? 'bg-red-500/20 text-red-400 border-red-500/40'
                            : 'text-slate-400 border-slate-600 hover:text-white'"
                        class="px-3 py-1.5 rounded-lg border text-xs font-medium transition">
                    ไม่ผ่าน <span class="ml-1 font-bold">{{ $rejectedCount }}</span>
                </button>
                <button @click="tab = 'all'"
                        :class="tab === 'all'
                            ? 'bg-blue-500/20 text-blue-400 border-blue-500/40'
                            : 'text-slate-400 border-slate-600 hover:text-white'"
                        class="px-3 py-1.5 rounded-lg border text-xs font-medium transition">
                    ทั้งหมด
                </button>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-700/40 text-slate-400 text-xs uppercase">
                    <tr>
                        <th class="px-5 py-3 text-left">รหัสนักศึกษา / ชื่อ-นามสกุล</th>
                        <th class="px-5 py-3 text-left">ประเภททุน</th>
                        <th class="px-5 py-3 text-center">ชม. ที่ส่ง</th>
                        <th class="px-5 py-3 text-center">ชม. ที่กำหนด</th>

                        <th class="px-5 py-3 text-left">หลักฐานแบบ</th>
                        <th class="px-5 py-3 text-center">สถานะ</th>
                        <th class="px-5 py-3 text-center">การจัดการ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50">
                    @forelse($workHours as $work)
                    @php
                        $required = $work->activity?->required_hours ?? null;
                        $meetsReq = $required !== null && $work->hours >= $required;
                        $initials = mb_substr($work->user->name ?? '?', 0, 2);
                    @endphp
                    <tr class="hover:bg-slate-700/30 transition"
                        x-show="tab === 'all' || tab === '{{ $work->status }}'">

                        <!-- นักศึกษา -->
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-xs font-bold text-white flex-shrink-0">
                                    {{ $initials }}
                                </div>
                                <div>
                                    <p class="font-medium text-white">{{ $work->user->name ?? '-' }}</p>
                                    <p class="text-xs text-slate-500">{{ $work->user->student?->student_code ?? '—' }}</p>
                                </div>
                            </div>
                        </td>

                        <!-- ทุน / กิจกรรม -->
                        <td class="px-5 py-3">
                            <p class="text-white text-sm">{{ $work->scholarship->name ?? '-' }}</p>
                            <p class="text-slate-500 text-xs mt-0.5">{{ $work->activity->name ?? '-' }}</p>
                        </td>

                        <!-- ชม. ที่ส่ง -->
                        <td class="px-5 py-3 text-center">
                            <span class="text-blue-400 font-bold text-base">{{ $work->hours }}</span>
                        </td>

                        <!-- ชม. ที่กำหนด -->
                        <td class="px-5 py-3 text-center text-slate-400">
                            {{ $required ?? '-' }}
                        </td>

                        <!-- หลักฐาน -->
                        <td class="px-5 py-3">
                            @if($work->documents->count())
                                <a href="{{ asset('storage/'.$work->documents->first()->file_path) }}"
                                   target="_blank"
                                   class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-slate-700 hover:bg-slate-600 text-blue-400 text-xs rounded-lg transition">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                                    </svg>
                                    ดูไฟล์
                                </a>
                            @else
                                <span class="text-slate-600 text-xs">ไม่มี</span>
                            @endif
                        </td>

                        <!-- สถานะ -->
                        <td class="px-5 py-3 text-center">
                            @if($work->status === 'pending')
                                <span class="px-2.5 py-1 bg-yellow-500/15 text-yellow-400 border border-yellow-500/30 rounded-full text-xs font-medium">รอตรวจสอบ</span>
                            @elseif($work->status === 'approved')
                                <span class="px-2.5 py-1 bg-green-500/15 text-green-400 border border-green-500/30 rounded-full text-xs font-medium">อนุมัติแล้ว</span>
                            @elseif($work->status === 'rejected')
                                <span class="px-2.5 py-1 bg-red-500/15 text-red-400 border border-red-500/30 rounded-full text-xs font-medium">ไม่ผ่าน</span>
                            @endif
                        </td>

                        <!-- การจัดการ -->
                        <td class="px-5 py-3 text-center">
                            @if($work->status === 'pending')
                                <div class="flex justify-center gap-1.5">
                                    <button onclick="confirmApprove({{ $work->id }})"
                                        class="px-3 py-1 bg-green-600 hover:bg-green-500 text-white rounded-lg text-xs font-medium transition">
                                        อนุมัติ
                                    </button>
                                    <button onclick="openRejectModal({{ $work->id }})"
                                        class="px-3 py-1 bg-red-700 hover:bg-red-600 text-white rounded-lg text-xs font-medium transition">
                                        ปฏิเสธ
                                    </button>
                                </div>
                            @elseif($work->status === 'approved')
                                <span class="text-green-400 text-xs">✓ เสร็จสิ้น</span>
                            @elseif($work->status === 'rejected')
                                <div>
                                    <span class="text-red-400 text-xs block">✗ ปฏิเสธแล้ว</span>
                                    @if($work->reject_reason)
                                        <p class="text-red-500 text-xs mt-0.5 max-w-[120px] truncate" title="{{ $work->reject_reason }}">{{ $work->reject_reason }}</p>
                                    @endif
                                </div>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-5 py-16 text-center text-slate-500">
                            <svg class="w-10 h-10 text-slate-600 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            ยังไม่มีรายการ
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($workHours->hasPages())
        <div class="px-5 py-3 border-t border-slate-700 flex items-center justify-between text-xs text-slate-400">
            <span>แสดง {{ $workHours->firstItem() }}–{{ $workHours->lastItem() }} จาก {{ $workHours->total() }} รายการ</span>
            <div class="flex gap-1">
                @if($workHours->onFirstPage())
                    <span class="px-3 py-1.5 rounded-lg bg-slate-700/40 text-slate-600 cursor-not-allowed">‹</span>
                @else
                    <a href="{{ $workHours->previousPageUrl() }}" class="px-3 py-1.5 rounded-lg bg-slate-700 hover:bg-slate-600 text-slate-300 transition">‹</a>
                @endif
                @foreach($workHours->getUrlRange(1, $workHours->lastPage()) as $page => $url)
                    @if($page == $workHours->currentPage())
                        <span class="px-3 py-1.5 rounded-lg bg-blue-600 text-white font-semibold">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="px-3 py-1.5 rounded-lg bg-slate-700 hover:bg-slate-600 text-slate-300 transition">{{ $page }}</a>
                    @endif
                @endforeach
                @if($workHours->hasMorePages())
                    <a href="{{ $workHours->nextPageUrl() }}" class="px-3 py-1.5 rounded-lg bg-slate-700 hover:bg-slate-600 text-slate-300 transition">›</a>
                @else
                    <span class="px-3 py-1.5 rounded-lg bg-slate-700/40 text-slate-600 cursor-not-allowed">›</span>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>

{{-- Approve Modal --}}
<div id="approveModal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50">
    <div class="bg-slate-800 border border-slate-700 p-6 rounded-xl w-80 text-center shadow-xl">
        <div class="w-14 h-14 rounded-full bg-green-500/20 flex items-center justify-center mx-auto mb-4">
            <svg class="w-7 h-7 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <p class="text-lg font-bold text-white mb-1">ยืนยันการอนุมัติ?</p>
        <p class="text-slate-400 text-sm mb-5">กดยืนยันเพื่ออนุมัติชั่วโมงทุนนี้</p>
        <form id="approveForm" method="POST">
            @csrf @method('PUT')
            <input type="hidden" name="status" value="approved">
            <div class="flex justify-center gap-3">
                <button type="button" onclick="closeApproveModal()"
                        class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-slate-300 rounded-lg text-sm transition">ยกเลิก</button>
                <button type="submit"
                        class="px-4 py-2 bg-green-600 hover:bg-green-500 text-white rounded-lg text-sm font-medium transition">ยืนยันอนุมัติ</button>
            </div>
        </form>
    </div>
</div>

{{-- Reject Modal --}}
<div id="rejectModal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50">
    <div class="bg-slate-800 border border-slate-700 p-6 rounded-xl w-96 shadow-xl">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-full bg-red-500/20 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </div>
            <p class="text-lg font-bold text-white">ระบุเหตุผลที่ไม่ผ่าน</p>
        </div>
        <form id="rejectForm" method="POST">
            @csrf @method('PUT')
            <input type="hidden" name="status" value="rejected">
            <textarea name="reject_reason" required rows="3"
                      placeholder="เช่น ชั่วโมงไม่ครบ หรือหลักฐานไม่ชัดเจน"
                      class="w-full bg-slate-700 border border-slate-600 text-white rounded-lg px-3 py-2 mb-4 placeholder-slate-500 text-sm resize-none focus:outline-none focus:border-slate-500"></textarea>
            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeRejectModal()"
                        class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-slate-300 rounded-lg text-sm transition">ยกเลิก</button>
                <button type="submit"
                        class="px-4 py-2 bg-red-700 hover:bg-red-600 text-white rounded-lg text-sm font-medium transition">บันทึก</button>
            </div>
        </form>
    </div>
</div>

<script>
function confirmApprove(id) {
    const modal = document.getElementById('approveModal');
    document.getElementById('approveForm').action = `/staff/work-hours/${id}/status`;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}
function closeApproveModal() {
    document.getElementById('approveModal').classList.replace('flex', 'hidden');
}
function openRejectModal(id) {
    const modal = document.getElementById('rejectModal');
    document.getElementById('rejectForm').action = `/staff/work-hours/${id}/status`;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}
function closeRejectModal() {
    document.getElementById('rejectModal').classList.replace('flex', 'hidden');
}
</script>
@endsection
