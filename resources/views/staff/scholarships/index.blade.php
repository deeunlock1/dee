@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto mt-10 px-4">

    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-white flex items-center gap-2">
                🎓 จัดการข้อมูลทุน
            </h1>
            <p class="text-sm text-slate-400 mt-1">
                เพิ่ม / แก้ไข / ลบ / ดูรายละเอียดข้อมูลทุนการศึกษา
            </p>
        </div>

        <a href="{{ route('staff.scholarships.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2
                  bg-blue-600 text-white rounded-lg
                  hover:bg-blue-700 transition shadow">
            ➕ เพิ่มทุน
        </a>
    </div>

    <!-- Search + Filter -->
    <form method="GET" class="bg-slate-900 border border-slate-700 rounded-xl px-5 py-4 mb-5 flex flex-col sm:flex-row gap-3 items-end">
        <div class="flex-1">
            <label class="block text-xs text-slate-400 mb-1.5">ค้นหา</label>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="ชื่อทุนการศึกษา..."
                   class="w-full bg-slate-800 border border-slate-600 text-white rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:border-blue-500 placeholder-slate-500">
        </div>
        <div class="w-full sm:w-36">
            <label class="block text-xs text-slate-400 mb-1.5">ประเภท</label>
            <select name="type" class="w-full bg-slate-800 border border-slate-600 text-white rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:border-blue-500">
                <option value="all">ทั้งหมด</option>
                @foreach($types as $type)
                    <option value="{{ $type }}" {{ request('type') === $type ? 'selected' : '' }}>{{ $type }}</option>
                @endforeach
            </select>
        </div>
        <div class="w-full sm:w-40">
            <label class="block text-xs text-slate-400 mb-1.5">สถานะ</label>
            <select name="status_filter" class="w-full bg-slate-800 border border-slate-600 text-white rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:border-blue-500">
                <option value="all">ทั้งหมด</option>
                <option value="open"   {{ request('status_filter') === 'open'   ? 'selected' : '' }}>สมัครทุนได้</option>
                <option value="full"   {{ request('status_filter') === 'full'   ? 'selected' : '' }}>โควต้าเต็ม</option>
                <option value="closed" {{ request('status_filter') === 'closed' ? 'selected' : '' }}>ปิดสมัคร</option>
            </select>
        </div>
        <button type="submit" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-500 text-white text-sm font-medium rounded-lg transition">
            ค้นหา
        </button>
        @if(request()->hasAny(['search','type','status_filter']))
        <a href="{{ route('staff.scholarships.index') }}"
           class="px-4 py-2.5 bg-slate-700 hover:bg-slate-600 text-slate-300 text-sm rounded-lg transition">
            ล้าง
        </a>
        @endif
    </form>

    <!-- Card -->
    <div class="bg-slate-900 border border-slate-700 rounded-xl shadow overflow-x-auto">

        <table class="min-w-full text-sm text-slate-200 table-fixed">
            <thead class="bg-slate-800 text-slate-300">
                <tr>
                    <th class="px-4 py-3 text-left w-52">ชื่อทุน</th>
                    <th class="px-4 py-3 text-left w-20">ประเภท</th>
                    <th class="px-4 py-3 text-left w-32">จำนวนเงิน/ทุน</th>
                    <th class="px-4 py-3 text-left w-24">จำนวนทุน</th>
                    <th class="px-4 py-3 text-left w-24">วันที่เปิด</th>
                    <th class="px-4 py-3 text-left w-24">วันที่ปิด</th>
                    <th class="px-4 py-3 text-left w-28">สถานะ</th>
                    <th class="px-4 py-3 text-left w-24">ผู้บันทึก</th>
                    <th class="px-4 py-3 text-center w-44">จัดการ</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-700">
            @forelse($scholarships as $scholarship)
                <tr class="hover:bg-slate-800 transition">

                    <td class="px-4 py-3 font-medium text-white">
                        <div class="truncate max-w-[200px]" title="{{ $scholarship->name }}">
                            {{ $scholarship->name }}
                        </div>
                    </td>

                    <td class="px-4 py-3 whitespace-nowrap">
                        {{ $scholarship->type ?? '-' }}
                    </td>

                    <td class="px-4 py-3 text-green-400 font-semibold whitespace-nowrap">
                        {{ number_format($scholarship->amount, 0) }} บาท
                    </td>

                    <td class="px-4 py-3 whitespace-nowrap">
                        {{ $scholarship->quota ?? '-' }} ทุน
                    </td>

                    <td class="px-4 py-3 whitespace-nowrap text-xs">
                        {{ $scholarship->open_date ?? '-' }}
                    </td>

                    <td class="px-4 py-3 whitespace-nowrap text-xs">
                        {{ $scholarship->close_date ?? '-' }}
                    </td>

                    @php
                        $isExpired = $scholarship->status === 'closed' ||
                            ($scholarship->close_date && \Carbon\Carbon::parse($scholarship->close_date)->endOfDay()->isPast());
                        $isFull = !$isExpired && $scholarship->quota !== null && $scholarship->approved_count >= $scholarship->quota;
                    @endphp
                    <td class="px-4 py-3 whitespace-nowrap">
                        @if($isExpired)
                            <span class="px-2.5 py-1 bg-slate-500/20 text-slate-400 border border-slate-500/30 rounded-full text-xs font-medium whitespace-nowrap">ปิดสมัคร</span>
                        @elseif($isFull)
                            <span class="px-2.5 py-1 bg-red-500/15 text-red-400 border border-red-500/30 rounded-full text-xs font-medium whitespace-nowrap">โควต้าเต็ม</span>
                        @else
                            <span class="px-2.5 py-1 bg-green-500/15 text-green-400 border border-green-500/30 rounded-full text-xs font-medium whitespace-nowrap">สมัครทุนได้</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap text-xs">
                        @if($scholarship->updater)
                            <span class="text-yellow-400">{{ $scholarship->updater->name }}</span>
                        @elseif($scholarship->creator)
                            {{ $scholarship->creator->name }}
                        @else
                            -
                        @endif
                    </td>

                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="flex justify-center gap-1.5">

                            <button type="button"
                                    onclick="showLog(
                                        '{{ addslashes($scholarship->name) }}',
                                        '{{ addslashes($scholarship->creator->name ?? '-') }}',
                                        '{{ $scholarship->created_at->format('d/m/Y H:i') }}',
                                        '{{ addslashes($scholarship->updater->name ?? '') }}',
                                        '{{ $scholarship->updated_by ? $scholarship->updated_at->format('d/m/Y H:i') : '' }}'
                                    )"
                                    class="px-3 py-1 text-xs bg-indigo-600 text-white rounded hover:bg-indigo-700">
                                📋 ดู
                            </button>

                            <a href="{{ route('staff.scholarships.show', $scholarship->id) }}"
                               class="px-3 py-1 text-xs bg-sky-600 text-white rounded hover:bg-sky-700">
                                🔍 รายละเอียด
                            </a>

                            <a href="{{ route('staff.scholarships.edit', $scholarship->id) }}"
                               class="px-3 py-1 text-xs bg-yellow-500 text-black rounded hover:bg-yellow-400">
                                ✏️ แก้ไข
                            </a>

                            <form action="{{ route('staff.scholarships.destroy', $scholarship->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('ยืนยันการลบข้อมูลทุนนี้ ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-3 py-1 text-xs bg-red-600 text-white rounded hover:bg-red-700">
                                    🗑 ลบ
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="px-6 py-8 text-center text-slate-400">
                        ไม่มีข้อมูลทุน
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>

        @if($scholarships->hasPages())
        <div class="px-5 py-3 border-t border-slate-700 flex items-center justify-between text-xs text-slate-400">
            <span>แสดง {{ $scholarships->firstItem() }}–{{ $scholarships->lastItem() }} จาก {{ $scholarships->total() }} รายการ</span>
            <div class="flex gap-1">
                @if($scholarships->onFirstPage())
                    <span class="px-3 py-1.5 rounded-lg bg-slate-700/40 text-slate-600 cursor-not-allowed">‹</span>
                @else
                    <a href="{{ $scholarships->previousPageUrl() }}" class="px-3 py-1.5 rounded-lg bg-slate-700 hover:bg-slate-600 text-slate-300 transition">‹</a>
                @endif
                @foreach($scholarships->getUrlRange(1, $scholarships->lastPage()) as $page => $url)
                    @if($page == $scholarships->currentPage())
                        <span class="px-3 py-1.5 rounded-lg bg-blue-600 text-white font-semibold">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="px-3 py-1.5 rounded-lg bg-slate-700 hover:bg-slate-600 text-slate-300 transition">{{ $page }}</a>
                    @endif
                @endforeach
                @if($scholarships->hasMorePages())
                    <a href="{{ $scholarships->nextPageUrl() }}" class="px-3 py-1.5 rounded-lg bg-slate-700 hover:bg-slate-600 text-slate-300 transition">›</a>
                @else
                    <span class="px-3 py-1.5 rounded-lg bg-slate-700/40 text-slate-600 cursor-not-allowed">›</span>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>

{{-- Log Modal --}}
<div id="logModal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 p-4">
    <div class="bg-slate-800 border border-slate-700 rounded-xl w-full max-w-sm shadow-xl">
        <div class="px-6 py-4 border-b border-slate-700 flex items-center justify-between">
            <h3 class="font-semibold text-white text-sm">ประวัติการบันทึก</h3>
            <button onclick="closeLogModal()" class="text-slate-400 hover:text-white">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <div class="px-6 py-5 space-y-3">
            <div>
                <p class="text-slate-400 text-xs mb-1">ชื่อทุน</p>
                <p id="logName" class="text-white text-sm font-medium"></p>
            </div>

            {{-- Timeline --}}
            <div class="relative pl-5 space-y-4 mt-3">
                {{-- เส้นแนวตั้ง --}}
                <div class="absolute left-1.5 top-2 bottom-2 w-px bg-slate-600"></div>

                {{-- เพิ่มทุน --}}
                <div class="relative flex items-start gap-3">
                    <div class="absolute -left-3.5 w-3 h-3 rounded-full bg-blue-500 border-2 border-slate-800 mt-0.5"></div>
                    <div class="bg-blue-500/10 border border-blue-500/20 rounded-lg px-4 py-2.5 flex-1">
                        <p class="text-blue-300 text-xs font-semibold">เพิ่มทุน</p>
                        <p class="text-slate-300 text-xs mt-1">โดย <span id="logCreator" class="font-semibold text-white"></span></p>
                        <p id="logCreatedAt" class="text-slate-500 text-xs mt-0.5"></p>
                    </div>
                </div>

                {{-- แก้ไข (แสดงเฉพาะถ้ามี) --}}
                <div id="logEditBlock" class="relative flex items-start gap-3">
                    <div class="absolute -left-3.5 w-3 h-3 rounded-full bg-yellow-500 border-2 border-slate-800 mt-0.5"></div>
                    <div class="bg-yellow-500/10 border border-yellow-500/20 rounded-lg px-4 py-2.5 flex-1">
                        <p class="text-yellow-300 text-xs font-semibold">แก้ไขล่าสุด</p>
                        <p class="text-slate-300 text-xs mt-1">โดย <span id="logUpdater" class="font-semibold text-white"></span></p>
                        <p id="logUpdatedAt" class="text-slate-500 text-xs mt-0.5"></p>
                    </div>
                </div>

                <div id="logNoEdit" class="relative flex items-start gap-3 hidden">
                    <div class="absolute -left-3.5 w-3 h-3 rounded-full bg-slate-600 border-2 border-slate-800 mt-0.5"></div>
                    <p class="text-slate-500 text-xs pt-0.5">ยังไม่มีการแก้ไข</p>
                </div>
            </div>
        </div>
        <div class="px-6 py-4 border-t border-slate-700 flex justify-end">
            <button onclick="closeLogModal()"
                    class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-slate-300 rounded-lg text-sm transition">
                ปิด
            </button>
        </div>
    </div>
</div>

<script>
function showLog(name, creator, createdAt, updater, updatedAt) {
    document.getElementById('logName').textContent      = name;
    document.getElementById('logCreator').textContent   = creator;
    document.getElementById('logCreatedAt').textContent = createdAt;

    if (updater && updatedAt) {
        document.getElementById('logUpdater').textContent  = updater;
        document.getElementById('logUpdatedAt').textContent = updatedAt;
        document.getElementById('logEditBlock').classList.remove('hidden');
        document.getElementById('logNoEdit').classList.add('hidden');
    } else {
        document.getElementById('logEditBlock').classList.add('hidden');
        document.getElementById('logNoEdit').classList.remove('hidden');
    }

    const modal = document.getElementById('logModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}
function closeLogModal() {
    document.getElementById('logModal').classList.replace('flex', 'hidden');
}
document.getElementById('logModal').addEventListener('click', function(e) {
    if (e.target === this) closeLogModal();
});
</script>
@endsection
