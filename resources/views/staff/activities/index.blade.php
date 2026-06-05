@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto mt-10 px-4">

    @if(session('success'))
        <div class="mb-4 px-4 py-3 bg-green-800 border border-green-600 text-green-200 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <!-- Header -->
    <div class="bg-slate-800 border border-slate-700 rounded-t-xl px-6 py-4 flex items-center justify-between">
        <div>
            <h1 class="text-xl font-semibold text-white">จัดการกิจกรรม</h1>
            <p class="text-sm text-slate-400 mt-1">กิจกรรมชั่วโมงทุนการศึกษาทั้งหมด</p>
        </div>
        <a href="{{ route('staff.activities.create') }}"
           class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700">
            + เพิ่มกิจกรรม
        </a>
    </div>

    <!-- Search + Filter -->
    <form method="GET" class="bg-slate-800 border-x border-slate-700 px-5 py-3 flex gap-3 items-center flex-wrap">
        <div class="relative flex-1 min-w-[200px]">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="ค้นหาชื่อกิจกรรมหรือชื่อทุน..."
                   class="w-full pl-9 pr-4 py-2 bg-slate-700 border border-slate-600 text-white text-sm rounded-lg focus:outline-none focus:border-blue-500 placeholder-slate-500">
        </div>
        <select name="status_filter"
                class="px-3 py-2 bg-slate-700 border border-slate-600 text-white text-sm rounded-lg focus:outline-none focus:border-blue-500">
            <option value="all"    {{ request('status_filter','all') === 'all'    ? 'selected' : '' }}>สถานะทั้งหมด</option>
            <option value="open"   {{ request('status_filter') === 'open'   ? 'selected' : '' }}>ทุนเปิดรับสมัคร</option>
            <option value="closed" {{ request('status_filter') === 'closed' ? 'selected' : '' }}>ทุนปิด / หมดเขตชั่วโมง</option>
        </select>
        <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white text-sm rounded-lg transition">
            ค้นหา
        </button>
        @if(request('search') || (request('status_filter') && request('status_filter') !== 'all'))
        <a href="{{ route('staff.activities.index') }}"
           class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-slate-300 text-sm rounded-lg transition">
            ล้าง
        </a>
        @endif
    </form>

    <!-- Table -->
    <div class="bg-slate-900 border border-slate-700 rounded-b-xl overflow-hidden shadow">
        <table class="w-full text-sm text-slate-300">
            <thead class="bg-slate-800 text-slate-400 text-xs uppercase">
                <tr>
                    <th class="px-4 py-3 text-left">#</th>
                    <th class="px-4 py-3 text-left">ชื่อกิจกรรม</th>
                    <th class="px-4 py-3 text-left">ทุน</th>
                    <th class="px-4 py-3 text-left">หน่วยงาน</th>
                    <th class="px-4 py-3 text-center">ชม.ที่ต้องเข้าร่วม</th>
                    <th class="px-4 py-3 text-left">ผู้บันทึก</th>
                    <th class="px-4 py-3 text-center">จัดการ</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800">
                @forelse($activities as $activity)
                <tr class="hover:bg-slate-800/50 transition">
                    <td class="px-4 py-3 text-slate-500">{{ $loop->iteration }}</td>
                    <td class="px-4 py-3 font-medium text-white">{{ $activity->name }}</td>
                    <td class="px-4 py-3 text-slate-400">{{ $activity->scholarship->name ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $activity->organizer ?? '-' }}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="px-2 py-1 bg-blue-900 text-blue-300 rounded text-xs font-semibold">
                            {{ $activity->required_hours }} ชม.
                        </span>
                    </td>
                    <td class="px-4 py-3 text-xs whitespace-nowrap">
                        @if($activity->updater)
                            <span class="text-yellow-400">{{ $activity->updater->name }}</span>
                        @elseif($activity->creator)
                            {{ $activity->creator->name }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex justify-center gap-2">
                            <a href="{{ route('staff.activities.show', $activity->id) }}"
                               class="px-2.5 py-1 bg-sky-700 text-sky-200 rounded-md hover:bg-sky-600 text-xs font-medium">
                                รายละเอียด
                            </a>
                            <button type="button"
                                    onclick="showActivityLog(
                                        '{{ addslashes($activity->name) }}',
                                        '{{ addslashes($activity->creator->name ?? '-') }}',
                                        '{{ $activity->created_at->format('d/m/Y H:i') }}',
                                        '{{ addslashes($activity->updater->name ?? '') }}',
                                        '{{ $activity->updated_by ? $activity->updated_at->format('d/m/Y H:i') : '' }}'
                                    )"
                                    class="px-2.5 py-1 bg-indigo-700 text-indigo-200 rounded-md hover:bg-indigo-600 text-xs font-medium">
                                📋 ดู
                            </button>
                            <a href="{{ route('staff.activities.edit', $activity->id) }}"
                               class="px-2.5 py-1 bg-yellow-700 text-yellow-200 rounded-md hover:bg-yellow-600 text-xs font-medium">
                                แก้ไข
                            </a>
                            <form action="{{ route('staff.activities.destroy', $activity->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('ยืนยันลบกิจกรรมนี้?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                    class="px-2.5 py-1 bg-red-800 text-red-200 rounded-md hover:bg-red-700 text-xs font-medium">
                                    ลบ
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-slate-500">
                        ยังไม่มีกิจกรรม
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        @if($activities->hasPages())
        <div class="px-5 py-3 border-t border-slate-700 flex items-center justify-between text-xs text-slate-400">
            <span>แสดง {{ $activities->firstItem() }}–{{ $activities->lastItem() }} จาก {{ $activities->total() }} รายการ</span>
            <div class="flex gap-1">
                {{-- ก่อนหน้า --}}
                @if($activities->onFirstPage())
                    <span class="px-3 py-1.5 rounded-lg bg-slate-700/40 text-slate-600 cursor-not-allowed">‹</span>
                @else
                    <a href="{{ $activities->previousPageUrl() }}" class="px-3 py-1.5 rounded-lg bg-slate-700 hover:bg-slate-600 text-slate-300 transition">‹</a>
                @endif

                {{-- หมายเลขหน้า --}}
                @foreach($activities->getUrlRange(1, $activities->lastPage()) as $page => $url)
                    @if($page == $activities->currentPage())
                        <span class="px-3 py-1.5 rounded-lg bg-blue-600 text-white font-semibold">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="px-3 py-1.5 rounded-lg bg-slate-700 hover:bg-slate-600 text-slate-300 transition">{{ $page }}</a>
                    @endif
                @endforeach

                {{-- ถัดไป --}}
                @if($activities->hasMorePages())
                    <a href="{{ $activities->nextPageUrl() }}" class="px-3 py-1.5 rounded-lg bg-slate-700 hover:bg-slate-600 text-slate-300 transition">›</a>
                @else
                    <span class="px-3 py-1.5 rounded-lg bg-slate-700/40 text-slate-600 cursor-not-allowed">›</span>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>

{{-- Activity Log Modal --}}
<div id="activityLogModal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 p-4">
    <div class="bg-slate-800 border border-slate-700 rounded-xl w-full max-w-sm shadow-xl">
        <div class="px-6 py-4 border-b border-slate-700 flex items-center justify-between">
            <h3 class="font-semibold text-white text-sm">ประวัติการบันทึก</h3>
            <button onclick="closeActivityLogModal()" class="text-slate-400 hover:text-white">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <div class="px-6 py-5 space-y-3">
            <div>
                <p class="text-slate-400 text-xs mb-1">ชื่อกิจกรรม</p>
                <p id="actLogName" class="text-white text-sm font-medium"></p>
            </div>
            <div class="relative pl-5 space-y-4 mt-3">
                <div class="absolute left-1.5 top-2 bottom-2 w-px bg-slate-600"></div>
                <div class="relative flex items-start gap-3">
                    <div class="absolute -left-3.5 w-3 h-3 rounded-full bg-blue-500 border-2 border-slate-800 mt-0.5"></div>
                    <div class="bg-blue-500/10 border border-blue-500/20 rounded-lg px-4 py-2.5 flex-1">
                        <p class="text-blue-300 text-xs font-semibold">เพิ่มกิจกรรม</p>
                        <p class="text-slate-300 text-xs mt-1">โดย <span id="actLogCreator" class="font-semibold text-white"></span></p>
                        <p id="actLogCreatedAt" class="text-slate-500 text-xs mt-0.5"></p>
                    </div>
                </div>
                <div id="actLogEditBlock" class="relative flex items-start gap-3">
                    <div class="absolute -left-3.5 w-3 h-3 rounded-full bg-yellow-500 border-2 border-slate-800 mt-0.5"></div>
                    <div class="bg-yellow-500/10 border border-yellow-500/20 rounded-lg px-4 py-2.5 flex-1">
                        <p class="text-yellow-300 text-xs font-semibold">แก้ไขล่าสุด</p>
                        <p class="text-slate-300 text-xs mt-1">โดย <span id="actLogUpdater" class="font-semibold text-white"></span></p>
                        <p id="actLogUpdatedAt" class="text-slate-500 text-xs mt-0.5"></p>
                    </div>
                </div>
                <div id="actLogNoEdit" class="relative flex items-start gap-3 hidden">
                    <div class="absolute -left-3.5 w-3 h-3 rounded-full bg-slate-600 border-2 border-slate-800 mt-0.5"></div>
                    <p class="text-slate-500 text-xs pt-0.5">ยังไม่มีการแก้ไข</p>
                </div>
            </div>
        </div>
        <div class="px-6 py-4 border-t border-slate-700 flex justify-end">
            <button onclick="closeActivityLogModal()"
                    class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-slate-300 rounded-lg text-sm transition">
                ปิด
            </button>
        </div>
    </div>
</div>

<script>
function showActivityLog(name, creator, createdAt, updater, updatedAt) {
    document.getElementById('actLogName').textContent      = name;
    document.getElementById('actLogCreator').textContent   = creator;
    document.getElementById('actLogCreatedAt').textContent = createdAt;
    if (updater && updatedAt) {
        document.getElementById('actLogUpdater').textContent  = updater;
        document.getElementById('actLogUpdatedAt').textContent = updatedAt;
        document.getElementById('actLogEditBlock').classList.remove('hidden');
        document.getElementById('actLogNoEdit').classList.add('hidden');
    } else {
        document.getElementById('actLogEditBlock').classList.add('hidden');
        document.getElementById('actLogNoEdit').classList.remove('hidden');
    }
    const modal = document.getElementById('activityLogModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}
function closeActivityLogModal() {
    document.getElementById('activityLogModal').classList.replace('flex', 'hidden');
}
document.getElementById('activityLogModal').addEventListener('click', function(e) {
    if (e.target === this) closeActivityLogModal();
});
</script>
@endsection
