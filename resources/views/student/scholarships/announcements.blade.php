@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 mt-8">

    @if(session('success'))
        <div class="mb-4 px-4 py-3 bg-green-800 border border-green-600 text-green-200 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-white">ประกาศรับสมัครทุน</h1>
        <p class="text-slate-400 text-sm mt-1">รายการทุนการศึกษาที่เปิดรับสมัคร</p>
    </div>

    <!-- Search + Filter -->
    <div class="bg-slate-800 border border-slate-700 rounded-xl px-5 py-4 mb-6"
         x-data="{ search: '', filterType: '', filterStatus: 'all' }">
        <div class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text"
                       x-model="search"
                       placeholder="ค้นหาชื่อทุนการศึกษา..."
                       class="w-full pl-9 pr-4 py-2 bg-slate-700 border border-slate-600 rounded-lg text-white placeholder-slate-500 text-sm focus:outline-none focus:border-blue-500">
            </div>
            <select x-model="filterType"
                    class="px-4 py-2 bg-slate-700 border border-slate-600 rounded-lg text-white text-sm focus:outline-none focus:border-blue-500">
                <option value="">ประเภททุน (ทั้งหมด)</option>
                @foreach($types as $type)
                    <option value="{{ $type }}">{{ $type }}</option>
                @endforeach
            </select>
        </div>

        <!-- Status filter tabs -->
        <div class="flex gap-2 mt-3 flex-wrap">
            <button @click="filterStatus = 'all'"
                    :class="filterStatus === 'all'
                        ? 'bg-blue-600 text-white border-blue-500'
                        : 'bg-slate-700/50 text-slate-400 border-slate-600 hover:text-white hover:bg-slate-700'"
                    class="px-4 py-1.5 rounded-full text-xs font-medium border transition">
                ทุนทั้งหมด
            </button>
            <button @click="filterStatus = 'available'"
                    :class="filterStatus === 'available'
                        ? 'bg-green-600 text-white border-green-500'
                        : 'bg-slate-700/50 text-slate-400 border-slate-600 hover:text-white hover:bg-slate-700'"
                    class="px-4 py-1.5 rounded-full text-xs font-medium border transition">
                สมัครได้
            </button>
            <button @click="filterStatus = 'full'"
                    :class="filterStatus === 'full'
                        ? 'bg-red-700 text-white border-red-600'
                        : 'bg-slate-700/50 text-slate-400 border-slate-600 hover:text-white hover:bg-slate-700'"
                    class="px-4 py-1.5 rounded-full text-xs font-medium border transition">
                โควต้าเต็ม
            </button>
            <button @click="filterStatus = 'expired'"
                    :class="filterStatus === 'expired'
                        ? 'bg-slate-600 text-white border-slate-500'
                        : 'bg-slate-700/50 text-slate-400 border-slate-600 hover:text-white hover:bg-slate-700'"
                    class="px-4 py-1.5 rounded-full text-xs font-medium border transition">
                หมดเขตสมัคร
            </button>
        </div>

        <!-- Card Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 mt-6 items-stretch">
            @forelse($scholarships as $scholarship)
            @php
                $isApproved = in_array($scholarship->id, $approvedIds);
                $remaining  = $scholarship->quota !== null ? max(0, $scholarship->quota - $scholarship->approved_count) : null;
                $quotaFull  = $scholarship->quota !== null && $remaining <= 0;
                $isExpired  = $scholarship->close_date && \Carbon\Carbon::parse($scholarship->close_date)->endOfDay()->isPast();
                $canApply   = !$isApproved && !$quotaFull && !$isExpired;
                $jsCanApply = $canApply   ? 'true' : 'false';
                $jsFull     = $quotaFull  ? 'true' : 'false';
                $jsExpired  = $isExpired  ? 'true' : 'false';
            @endphp
            <div
                x-show="
                    (search === '' || '{{ addslashes($scholarship->name) }}'.toLowerCase().includes(search.toLowerCase())) &&
                    (filterType === '' || filterType === '{{ addslashes($scholarship->type ?? '') }}') &&
                    (filterStatus === 'all' ||
                     (filterStatus === 'available' && {{ $jsCanApply }}) ||
                     (filterStatus === 'full'      && {{ $jsFull }}) ||
                     (filterStatus === 'expired'   && {{ $jsExpired }})
                    )
                "
                class="bg-slate-900 border {{ $isApproved ? 'border-green-700/50' : 'border-slate-700 hover:border-blue-500/50' }} rounded-xl p-5 flex flex-col gap-3 transition group h-full">

                <!-- Icon + ชื่อทุน -->
                <div class="flex items-start gap-3">
                    <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-blue-600 to-indigo-700 flex items-center justify-center flex-shrink-0 text-lg font-bold text-white shadow">
                        {{ mb_substr($scholarship->name, 0, 1) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-white text-sm leading-tight line-clamp-2 group-hover:text-blue-300 transition">
                            {{ $scholarship->name }}
                        </p>
                        @if($scholarship->type)
                            <span class="inline-block mt-1 px-2 py-0.5 bg-blue-900/60 text-blue-300 rounded text-xs">
                                {{ $scholarship->type }}
                            </span>
                        @endif
                    </div>
                </div>

                <!-- รายละเอียด -->
                <div class="space-y-1.5 text-xs text-slate-400">
                    <div class="flex items-center gap-2">
                        <svg class="w-3.5 h-3.5 text-amber-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>มูลค่าทุน:
                            <span class="text-amber-400 font-semibold">฿{{ number_format($scholarship->amount, 0) }}</span>
                            / ปี
                        </span>
                    </div>

                    @php $totalHours = $scholarship->required_hours; @endphp
                    @if($totalHours)
                    <div class="flex items-center gap-2">
                        <svg class="w-3.5 h-3.5 text-purple-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>ชั่วโมงที่ต้องเก็บ: <span class="text-purple-300 font-semibold">{{ $totalHours }} ชม.</span></span>
                    </div>
                    @endif

                    @if($scholarship->close_date)
                    <div class="flex items-center gap-2">
                        <svg class="w-3.5 h-3.5 text-red-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span>หมดเขตสมัคร: <span class="text-red-300">{{ \Carbon\Carbon::parse($scholarship->close_date)->format('d M Y') }}</span></span>
                    </div>
                    @endif

                    @if($scholarship->hours_deadline)
                    <div class="flex items-center gap-2">
                        <svg class="w-3.5 h-3.5 text-orange-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>หมดเขตเก็บชั่วโมง: <span class="text-orange-300">{{ \Carbon\Carbon::parse($scholarship->hours_deadline)->format('d M Y') }}</span></span>
                    </div>
                    @endif

                    @if($scholarship->quota)
                    <div class="flex items-center gap-2">
                        <svg class="w-3.5 h-3.5 {{ $remaining > 0 ? 'text-green-400' : 'text-red-400' }} flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/>
                        </svg>
                        <span>ทุนคงเหลือ:
                            <span class="{{ $remaining > 0 ? 'text-green-300' : 'text-red-400' }} font-semibold">{{ $remaining }}</span>
                            <span class="text-slate-500">/ {{ $scholarship->quota }} ทุน</span>
                        </span>
                    </div>
                    @endif

                    @if($isApproved)
                    <div class="flex items-center gap-2">
                        <svg class="w-3.5 h-3.5 text-green-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="text-green-400 font-medium">คุณได้รับทุนนี้แล้ว</span>
                    </div>
                    @endif
                </div>

                <!-- Divider -->
                <div class="border-t border-slate-700 mt-auto"></div>

                <!-- Actions -->
                <div class="flex gap-2">
                    @if($isApproved)
                        <span class="flex-1 text-center px-3 py-2 bg-green-900/40 text-green-400 border border-green-700/50 text-xs font-semibold rounded-lg cursor-not-allowed">
                            ได้รับทุนแล้ว
                        </span>
                    @elseif($isExpired)
                        <span class="flex-1 text-center px-3 py-2 bg-slate-700/60 text-slate-500 border border-slate-600/50 text-xs font-semibold rounded-lg cursor-not-allowed">
                            หมดเขตสมัคร
                        </span>
                    @elseif($quotaFull)
                        <span class="flex-1 text-center px-3 py-2 bg-red-900/30 text-red-400 border border-red-700/40 text-xs font-semibold rounded-lg cursor-not-allowed">
                            ทุนเต็มแล้ว
                        </span>
                    @else
                        <a href="{{ route('student.applications.create', ['scholarship_id' => $scholarship->id]) }}"
                           class="flex-1 text-center px-3 py-2 bg-green-600 hover:bg-green-500 text-white text-xs font-semibold rounded-lg transition">
                            สมัครทุน
                        </a>
                    @endif
                    @if($scholarship->description)
                    <button onclick="showDetail({{ $scholarship->id }})"
                            class="px-3 py-2 bg-slate-700 hover:bg-slate-600 text-slate-300 text-xs rounded-lg transition">
                        ดูรายละเอียด
                    </button>
                    @endif
                </div>

            </div>
            @empty
            <div class="col-span-full py-16 text-center text-slate-500">
                <svg class="w-12 h-12 text-slate-600 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
                <p>ยังไม่มีทุนการศึกษาที่เปิดรับสมัคร</p>
            </div>
            @endforelse
        </div>

        <!-- No match message -->
        <div x-show="search !== '' && document.querySelectorAll('[x-show]').length === 0"
             class="mt-6 py-10 text-center text-slate-500 text-sm">
            ไม่พบทุนที่ตรงกับการค้นหา
        </div>
    </div>

    <!-- Pagination hint -->
    <div class="mt-4 text-center text-slate-600 text-xs">
        แสดง {{ $scholarships->count() }} ทุน
    </div>

</div>

{{-- Detail Modal --}}
@foreach($scholarships as $scholarship)
@php
    $isApproved = in_array($scholarship->id, $approvedIds);
    $remaining  = $scholarship->quota !== null ? max(0, $scholarship->quota - $scholarship->approved_count) : null;
    $quotaFull  = $scholarship->quota !== null && $remaining <= 0;
    $isExpired  = $scholarship->close_date && \Carbon\Carbon::parse($scholarship->close_date)->endOfDay()->isPast();
@endphp
<div id="detail-{{ $scholarship->id }}" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 p-4">
    <div class="bg-slate-800 border border-slate-700 rounded-xl w-full max-w-lg shadow-xl">
        <div class="px-6 py-4 border-b border-slate-700 flex items-center justify-between">
            <h3 class="font-bold text-white">{{ $scholarship->name }}</h3>
            <button onclick="closeDetail({{ $scholarship->id }})" class="text-slate-400 hover:text-white">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <div class="px-6 py-5 space-y-3 text-sm text-slate-300 max-h-[70vh] overflow-y-auto">
            @if($scholarship->description)
                <p>{{ $scholarship->description }}</p>
            @endif
            @if($scholarship->quota !== null)
                <div class="flex items-center gap-2 py-2 px-3 rounded-lg {{ $remaining > 0 ? 'bg-green-900/20 border border-green-700/30' : 'bg-red-900/20 border border-red-700/30' }}">
                    <svg class="w-4 h-4 {{ $remaining > 0 ? 'text-green-400' : 'text-red-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/>
                    </svg>
                    <span class="text-xs">ทุนคงเหลือ:
                        <span class="{{ $remaining > 0 ? 'text-green-300' : 'text-red-400' }} font-bold">{{ $remaining }}</span>
                        <span class="text-slate-400">/ {{ $scholarship->quota }} ทุน</span>
                    </span>
                </div>
            @endif
            @if($scholarship->qualification)
                <div>
                    <p class="text-slate-400 text-xs uppercase mb-1">คุณสมบัติ</p>
                    <p>{{ $scholarship->qualification }}</p>
                </div>
            @endif
            @if($scholarship->provider_name)
                <div>
                    <p class="text-slate-400 text-xs uppercase mb-1">หน่วยงานผู้ให้ทุน</p>
                    <p>{{ $scholarship->provider_name }}</p>
                </div>
            @endif
            @if($scholarship->contact_info)
                <div>
                    <p class="text-slate-400 text-xs uppercase mb-1">ข้อมูลติดต่อ</p>
                    <p>{{ $scholarship->contact_info }}</p>
                </div>
            @endif
        </div>
        <div class="px-6 py-4 border-t border-slate-700 flex justify-end gap-3">
            <button onclick="closeDetail({{ $scholarship->id }})"
                    class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-slate-300 rounded-lg text-sm transition">ปิด</button>
            @if($isApproved)
                <span class="px-4 py-2 bg-green-900/40 text-green-400 border border-green-700/50 rounded-lg text-sm cursor-not-allowed">
                    ได้รับทุนแล้ว
                </span>
            @elseif($isExpired)
                <span class="px-4 py-2 bg-slate-700/60 text-slate-500 border border-slate-600/50 rounded-lg text-sm cursor-not-allowed">
                    หมดเขตสมัคร
                </span>
            @elseif($quotaFull)
                <span class="px-4 py-2 bg-red-900/30 text-red-400 border border-red-700/40 rounded-lg text-sm cursor-not-allowed">
                    ทุนเต็มแล้ว
                </span>
            @else
                <a href="{{ route('student.applications.create', ['scholarship_id' => $scholarship->id]) }}"
                   class="px-4 py-2 bg-green-600 hover:bg-green-500 text-white rounded-lg text-sm font-medium transition">
                    สมัครทุน
                </a>
            @endif
        </div>
    </div>
</div>
@endforeach

<script>
function showDetail(id) {
    const modal = document.getElementById('detail-' + id);
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}
function closeDetail(id) {
    document.getElementById('detail-' + id).classList.replace('flex', 'hidden');
}
</script>
@endsection
