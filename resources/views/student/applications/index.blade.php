@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto mt-6 px-4">

    @if(session('success'))
    <div class="mb-4 px-4 py-3 bg-green-800/50 border border-green-600/50 text-green-300 rounded-lg text-sm">
        {{ session('success') }}
    </div>
    @endif

    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-white">ใบสมัครรับทุนของฉัน</h1>
        <p class="text-slate-400 text-sm mt-1">ติดตามสถานะการสมัครทุนการศึกษา</p>
    </div>

    <div class="bg-slate-800 border border-slate-700 rounded-xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-700 flex items-center gap-2">
            <div class="w-1 h-5 bg-blue-500 rounded-full"></div>
            <h2 class="font-semibold text-white text-sm">ประวัติใบสมัคร</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-700/40 text-slate-400 text-xs uppercase">
                    <tr>
                        <th class="px-5 py-3 text-left">ทุนที่สมัคร</th>
                        <th class="px-5 py-3 text-left">หมายเหตุ</th>
                        <th class="px-5 py-3 text-center">เอกสาร</th>
                        <th class="px-5 py-3 text-center">สถานะ</th>
                        <th class="px-5 py-3 text-left">วันที่ยื่น</th>
                        <th class="px-5 py-3 text-center">จัดการ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50">
                    @forelse($applications as $app)
                    <tr class="hover:bg-slate-700/30 transition">
                        <td class="px-5 py-4">
                            <p class="text-white font-medium">{{ $app->scholarship->name ?? '-' }}</p>
                            @if($app->scholarship?->amount)
                                <p class="text-slate-500 text-xs mt-0.5">{{ number_format($app->scholarship->amount) }} บาท</p>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-slate-400 text-xs max-w-[180px]">
                            {{ $app->notes ? \Str::limit($app->notes, 60) : '-' }}
                        </td>
                        <td class="px-5 py-4 text-center">
                            @if($app->document_path)
                                <a href="{{ asset('storage/'.$app->document_path) }}" target="_blank"
                                   class="inline-flex items-center gap-1 text-blue-400 hover:text-blue-300 text-xs transition">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                    </svg>
                                    {{ $app->original_name }}
                                </a>
                            @else
                                <span class="text-slate-600 text-xs">ไม่มีไฟล์</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-center">
                            @if($app->status === 'draft')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-500/15 text-slate-400 border border-slate-500/30 rounded-full text-xs font-medium">
                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                    ร่าง
                                </span>
                            @elseif($app->status === 'pending')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-yellow-500/15 text-yellow-400 border border-yellow-500/30 rounded-full text-xs font-medium">
                                    <span class="w-1.5 h-1.5 rounded-full bg-yellow-400 animate-pulse"></span>
                                    รอตรวจสอบ
                                </span>
                            @elseif($app->status === 'approved')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-green-500/15 text-green-400 border border-green-500/30 rounded-full text-xs font-medium">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-400"></span>
                                    อนุมัติแล้ว
                                </span>
                            @elseif($app->status === 'rejected')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-red-500/15 text-red-400 border border-red-500/30 rounded-full text-xs font-medium">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-400"></span>
                                    ไม่ผ่าน
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-slate-500 text-xs">
                            {{ $app->created_at->format('d/m/Y') }}
                        </td>
                        <td class="px-5 py-4 text-center">
                            <div class="flex items-center justify-center gap-1.5 whitespace-nowrap">
                                {{-- ปุ่มรายละเอียด (ทุกสถานะ) --}}
                                <button type="button"
                                        onclick="showAppDetail(
                                            '{{ addslashes($app->scholarship->name ?? '-') }}',
                                            '{{ number_format($app->scholarship->amount ?? 0) }}',
                                            '{{ $app->created_at->format('d/m/Y H:i') }}',
                                            '{{ addslashes($app->notes ?? '') }}',
                                            '{{ $app->document_path ? asset('storage/'.$app->document_path) : '' }}',
                                            '{{ addslashes($app->original_name ?? '') }}',
                                            '{{ $app->status }}',
                                            '{{ addslashes($app->reject_reason ?? '') }}'
                                        )"
                                        class="px-3 py-1.5 bg-sky-700 hover:bg-sky-600 text-white text-xs rounded-lg transition">
                                    รายละเอียด
                                </button>

                                @if($app->status === 'draft')
                                    <a href="{{ route('student.applications.edit', $app->id) }}"
                                       class="px-3 py-1.5 bg-blue-600 hover:bg-blue-500 text-white text-xs rounded-lg transition">
                                        แก้ไข
                                    </a>
                                    <form method="POST" action="{{ route('student.applications.destroy', $app->id) }}"
                                          onsubmit="return confirm('ลบร่างใบสมัครนี้?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1.5 bg-red-600 hover:bg-red-500 text-white text-xs rounded-lg transition">
                                            ลบ
                                        </button>
                                    </form>
                                @elseif($app->status === 'pending')
                                    <a href="{{ route('student.applications.edit', $app->id) }}"
                                       class="px-3 py-1.5 bg-blue-600 hover:bg-blue-500 text-white text-xs rounded-lg transition">
                                        แก้ไข
                                    </a>
                                    <form method="POST" action="{{ route('student.applications.destroy', $app->id) }}"
                                          onsubmit="return confirm('ยืนยันการลบใบสมัครนี้?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1.5 bg-red-600 hover:bg-red-500 text-white text-xs rounded-lg transition">
                                            ลบ
                                        </button>
                                    </form>
                                @elseif($app->status === 'rejected')
                                    <a href="{{ route('student.applications.edit', $app->id) }}"
                                       class="px-3 py-1.5 bg-blue-600 hover:bg-blue-500 text-white text-xs rounded-lg transition">
                                        แก้ไข
                                    </a>
                                    <form method="POST" action="{{ route('student.applications.destroy', $app->id) }}"
                                          onsubmit="return confirm('ยืนยันการลบใบสมัครนี้?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1.5 bg-red-600 hover:bg-red-500 text-white text-xs rounded-lg transition">
                                            ลบ
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-16 text-center">
                            <div class="text-slate-500">ยังไม่มีใบสมัคร</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($applications->count() > 0)
        <div class="px-5 py-3 border-t border-slate-700 text-xs text-slate-500">
            รวม {{ $applications->count() }} รายการ
        </div>
        @endif
    </div>
</div>
{{-- App Detail Modal --}}
<div id="appDetailModal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 p-4">
    <div class="bg-slate-800 border border-slate-700 rounded-xl w-full max-w-md shadow-xl">
        <div class="px-6 py-4 border-b border-slate-700 flex items-center justify-between">
            <h3 class="font-semibold text-white text-sm">รายละเอียดใบสมัคร</h3>
            <button onclick="closeAppDetail()" class="text-slate-400 hover:text-white">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <div class="px-6 py-5 space-y-3 text-sm">
            <div class="grid grid-cols-2 gap-3">
                <div class="col-span-2">
                    <p class="text-slate-400 text-xs mb-1">ทุนที่สมัคร</p>
                    <p id="detailScholarship" class="text-white font-medium"></p>
                    <p id="detailAmount" class="text-slate-500 text-xs mt-0.5"></p>
                </div>
                <div>
                    <p class="text-slate-400 text-xs mb-1">วันที่ยื่น</p>
                    <p id="detailDate" class="text-white text-xs"></p>
                </div>
                <div>
                    <p class="text-slate-400 text-xs mb-1">สถานะ</p>
                    <p id="detailStatus"></p>
                </div>
            </div>
            <div>
                <p class="text-slate-400 text-xs mb-1">หมายเหตุ</p>
                <p id="detailNotes" class="text-white text-xs leading-relaxed"></p>
            </div>
            <div>
                <p class="text-slate-400 text-xs mb-1">เอกสารแนบ</p>
                <div id="detailDoc"></div>
            </div>
            <div id="detailRejectBlock" class="hidden">
                <p class="text-slate-400 text-xs mb-1">เหตุผลที่ไม่ผ่านเกณฑ์</p>
                <div class="bg-red-500/10 border border-red-500/20 rounded-lg px-3 py-2">
                    <p id="detailRejectReason" class="text-red-300 text-xs leading-relaxed"></p>
                </div>
            </div>
        </div>
        <div class="px-6 py-4 border-t border-slate-700 flex justify-end">
            <button onclick="closeAppDetail()"
                    class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-slate-300 rounded-lg text-sm transition">
                ปิด
            </button>
        </div>
    </div>
</div>

{{-- Reject Reason Modal --}}
<div id="rejectModal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 p-4">
    <div class="bg-slate-800 border border-slate-700 rounded-xl w-full max-w-md shadow-xl">
        <div class="px-6 py-4 border-b border-slate-700 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <h3 class="font-semibold text-white text-sm">หมายเหตุจากเจ้าหน้าที่</h3>
            </div>
            <button onclick="closeRejectModal()" class="text-slate-400 hover:text-white">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <div class="px-6 py-5 space-y-3">
            <div>
                <p class="text-slate-400 text-xs mb-1">ทุนที่สมัคร</p>
                <p id="rejectScholarshipName" class="text-white text-sm font-medium"></p>
            </div>
            <div>
                <p class="text-slate-400 text-xs mb-1">เหตุผลที่ไม่ผ่านเกณฑ์</p>
                <div class="bg-red-500/10 border border-red-500/20 rounded-lg px-4 py-3">
                    <p id="rejectReason" class="text-red-300 text-sm leading-relaxed"></p>
                </div>
            </div>
        </div>
        <div class="px-6 py-4 border-t border-slate-700 flex justify-end">
            <button onclick="closeRejectModal()"
                    class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-slate-300 rounded-lg text-sm transition">
                ปิด
            </button>
        </div>
    </div>
</div>

<script>
const statusLabels = {
    draft:    '<span class="px-2 py-0.5 bg-slate-500/20 text-slate-400 rounded-full text-xs">ร่าง</span>',
    pending:  '<span class="px-2 py-0.5 bg-yellow-500/15 text-yellow-400 rounded-full text-xs">รอตรวจสอบ</span>',
    approved: '<span class="px-2 py-0.5 bg-green-500/15 text-green-400 rounded-full text-xs">อนุมัติแล้ว</span>',
    rejected: '<span class="px-2 py-0.5 bg-red-500/15 text-red-400 rounded-full text-xs">ไม่ผ่าน</span>',
};
function showAppDetail(scholarship, amount, date, notes, docUrl, docName, status, rejectReason) {
    document.getElementById('detailScholarship').textContent = scholarship;
    document.getElementById('detailAmount').textContent = amount ? '฿' + amount + ' บาท' : '';
    document.getElementById('detailDate').textContent = date;
    document.getElementById('detailNotes').textContent = notes || '-';
    document.getElementById('detailStatus').innerHTML = statusLabels[status] || status;
    document.getElementById('detailDoc').innerHTML = docUrl
        ? `<a href="${docUrl}" target="_blank" class="inline-flex items-center gap-1 text-blue-400 hover:text-blue-300 text-xs">${docName || 'ดูไฟล์'}</a>`
        : '<span class="text-slate-500 text-xs">ไม่มีเอกสาร</span>';
    const rejectBlock = document.getElementById('detailRejectBlock');
    if (status === 'rejected' && rejectReason) {
        document.getElementById('detailRejectReason').textContent = rejectReason;
        rejectBlock.classList.remove('hidden');
    } else {
        rejectBlock.classList.add('hidden');
    }
    const modal = document.getElementById('appDetailModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}
function closeAppDetail() {
    document.getElementById('appDetailModal').classList.replace('flex', 'hidden');
}
document.getElementById('appDetailModal').addEventListener('click', function(e) {
    if (e.target === this) closeAppDetail();
});

function showRejectReason(scholarship, reason) {
    document.getElementById('rejectScholarshipName').textContent = scholarship;
    document.getElementById('rejectReason').textContent = reason;
    const modal = document.getElementById('rejectModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}
function closeRejectModal() {
    document.getElementById('rejectModal').classList.replace('flex', 'hidden');
}
document.getElementById('rejectModal').addEventListener('click', function(e) {
    if (e.target === this) closeRejectModal();
});
</script>
@endsection
