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
        <h1 class="text-2xl font-bold text-white">ตรวจสอบใบสมัครรับทุน</h1>
        <p class="text-slate-400 text-sm mt-1">อนุมัติหรือปฏิเสธใบสมัครทุนการศึกษาของนักศึกษา</p>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-3 gap-4 mb-6">
        <div class="bg-slate-800 border border-slate-700 rounded-xl p-4">
            <div class="text-slate-400 text-xs mb-1">รอตรวจสอบ</div>
            <div class="text-2xl font-bold text-yellow-400">{{ $pendingCount }}</div>
        </div>
        <div class="bg-slate-800 border border-slate-700 rounded-xl p-4">
            <div class="text-slate-400 text-xs mb-1">อนุมัติแล้ว</div>
            <div class="text-2xl font-bold text-green-400">{{ $approvedCount }}</div>
        </div>
        <div class="bg-slate-800 border border-slate-700 rounded-xl p-4">
            <div class="text-slate-400 text-xs mb-1">ไม่ผ่าน</div>
            <div class="text-2xl font-bold text-red-400">{{ $rejectedCount }}</div>
        </div>
    </div>

    <!-- Filters -->
    <form method="GET" action="{{ route('staff.applications.index') }}" class="mb-4 flex gap-3">
        <select name="scholarship_id" onchange="this.form.submit()"
                class="rounded-lg bg-slate-800 border border-slate-600 text-white px-3 py-2 text-sm focus:outline-none focus:border-blue-500">
            <option value="">-- ทุนทั้งหมด --</option>
            @foreach($scholarships as $s)
                <option value="{{ $s->id }}" {{ request('scholarship_id') == $s->id ? 'selected' : '' }}>
                    {{ $s->name }}
                </option>
            @endforeach
        </select>
        <select name="status" onchange="this.form.submit()"
                class="rounded-lg bg-slate-800 border border-slate-600 text-white px-3 py-2 text-sm focus:outline-none focus:border-blue-500">
            <option value="">-- สถานะทั้งหมด --</option>
            <option value="pending"  {{ request('status') === 'pending'  ? 'selected' : '' }}>รอตรวจสอบ</option>
            <option value="approved"  {{ request('status') === 'approved'  ? 'selected' : '' }}>อนุมัติแล้ว</option>

            <option value="rejected"  {{ request('status') === 'rejected'  ? 'selected' : '' }}>ไม่ผ่าน</option>
        </select>
        @if(request('scholarship_id') || request('status'))
            <a href="{{ route('staff.applications.index') }}"
               class="px-3 py-2 bg-slate-700 text-slate-300 text-sm rounded-lg hover:bg-slate-600 transition">
                ล้างตัวกรอง
            </a>
        @endif
    </form>

    <!-- Table -->
    <div class="bg-slate-800 border border-slate-700 rounded-xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-700 flex items-center gap-2">
            <div class="w-1 h-5 bg-blue-500 rounded-full"></div>
            <h2 class="font-semibold text-white text-sm">รายการใบสมัคร ({{ $applications->count() }} รายการ)</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-700/40 text-slate-400 text-xs uppercase">
                    <tr>
                        <th class="px-5 py-3 text-left">นักศึกษา</th>
                        <th class="px-5 py-3 text-left">ทุนที่สมัคร</th>
                        <th class="px-5 py-3 text-center">สถานะ</th>
                        <th class="px-5 py-3 text-left">วันที่ยื่น</th>
                        <th class="px-5 py-3 text-center">ดำเนินการ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50">
                    @forelse($applications as $app)
                    <tr class="hover:bg-slate-700/30 transition">
                        <td class="px-5 py-4">
                            <p class="text-white font-medium">{{ $app->user->name ?? '-' }}</p>
                            <p class="text-slate-500 text-xs mt-0.5">{{ $app->user->student->student_code ?? '-' }}</p>
                        </td>
                        <td class="px-5 py-4">
                            <p class="text-white">{{ $app->scholarship->name ?? '-' }}</p>
                            @if($app->scholarship?->amount)
                                <p class="text-slate-500 text-xs mt-0.5">{{ number_format($app->scholarship->amount) }} บาท</p>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-center">
                            @if($app->status === 'pending')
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
                        <td class="px-5 py-4 text-center" x-data="{ rejectOpen: false, detailOpen: false }">
                            <div class="flex items-center justify-center gap-2 flex-wrap">
                                <!-- ดูรายละเอียด -->
                                <button @click="detailOpen = true"
                                        class="px-3 py-1.5 bg-slate-600 hover:bg-slate-500 text-white text-xs rounded-lg transition">
                                    รายละเอียด
                                </button>
                                <!-- อนุมัติ -->
                                <form method="POST" action="{{ route('staff.applications.updateStatus', $app->id) }}">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="status" value="approved">
                                    <button type="submit"
                                            class="px-3 py-1.5 bg-green-600 hover:bg-green-500 text-white text-xs rounded-lg transition">
                                        อนุมัติ
                                    </button>
                                </form>
                                <!-- ปฏิเสธ -->
                                <button @click="rejectOpen = true"
                                        class="px-3 py-1.5 bg-red-600 hover:bg-red-500 text-white text-xs rounded-lg transition">
                                    ปฏิเสธ
                                </button>
                            </div>

                            <!-- Detail Modal -->
                            <div x-show="detailOpen"
                                 class="fixed inset-0 z-50 flex items-center justify-center bg-black/60"
                                 x-transition.opacity style="display:none;">
                                <div class="bg-slate-800 border border-slate-600 rounded-xl w-full max-w-lg mx-4 text-left overflow-hidden"
                                     @click.stop>
                                    <div class="px-6 py-4 border-b border-slate-700 flex items-center justify-between">
                                        <h3 class="text-white font-semibold">รายละเอียดใบสมัคร</h3>
                                        <button @click="detailOpen = false" class="text-slate-400 hover:text-white">✕</button>
                                    </div>
                                    <div class="px-6 py-5 space-y-4 text-sm">
                                        <div class="grid grid-cols-2 gap-4">
                                            <div>
                                                <p class="text-slate-500 text-xs mb-1">ชื่อ-นามสกุล</p>
                                                <p class="text-white">{{ $app->user->name ?? '-' }}</p>
                                            </div>
                                            <div>
                                                <p class="text-slate-500 text-xs mb-1">รหัสนักศึกษา</p>
                                                <p class="text-white">{{ $app->user->student->student_code ?? '-' }}</p>
                                            </div>
                                            <div>
                                                <p class="text-slate-500 text-xs mb-1">คณะ</p>
                                                <p class="text-white">{{ $app->user->student->faculty ?? '-' }}</p>
                                            </div>
                                            <div>
                                                <p class="text-slate-500 text-xs mb-1">สาขา</p>
                                                <p class="text-white">{{ $app->user->student->major ?? '-' }}</p>
                                            </div>
                                        </div>
                                        <div class="border-t border-slate-700 pt-4 grid grid-cols-2 gap-4">
                                            <div>
                                                <p class="text-slate-500 text-xs mb-1">ทุนที่สมัคร</p>
                                                <p class="text-white">{{ $app->scholarship->name ?? '-' }}</p>
                                            </div>
                                            <div>
                                                <p class="text-slate-500 text-xs mb-1">วันที่ยื่น</p>
                                                <p class="text-white">{{ $app->created_at->format('d/m/Y H:i') }}</p>
                                            </div>
                                        </div>
                                        <div class="border-t border-slate-700 pt-4 space-y-3">
                                            <div>
                                                <p class="text-slate-500 text-xs mb-1">หมายเหตุ</p>
                                                <p class="text-white text-sm">{{ $app->notes ?: '-' }}</p>
                                            </div>
                                            <div>
                                                <p class="text-slate-500 text-xs mb-1">เอกสารแนบ</p>
                                                @if($app->document_path)
                                                    <a href="{{ asset('storage/'.$app->document_path) }}" target="_blank"
                                                       class="inline-flex items-center gap-1.5 text-blue-400 hover:text-blue-300 transition text-sm">
                                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                                        </svg>
                                                        {{ $app->original_name ?? 'ดูไฟล์' }}
                                                    </a>
                                                @else
                                                    <p class="text-slate-500 text-sm">ไม่มีเอกสาร</p>
                                                @endif
                                            </div>
                                        </div>
                                        @if($app->reject_reason)
                                        <div class="bg-red-500/10 border border-red-500/30 rounded-lg px-4 py-3">
                                            <p class="text-red-400 text-xs mb-1">เหตุผลที่ปฏิเสธ</p>
                                            <p class="text-red-300">{{ $app->reject_reason }}</p>
                                        </div>
                                        @endif
                                    </div>
                                    <div class="px-6 py-4 border-t border-slate-700 flex justify-end">
                                        <button @click="detailOpen = false"
                                                class="px-4 py-2 bg-slate-700 text-slate-300 rounded-lg hover:bg-slate-600 text-sm transition">
                                            ปิด
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Reject Modal -->
                            <div x-show="rejectOpen"
                                 class="fixed inset-0 z-50 flex items-center justify-center bg-black/60"
                                 x-transition.opacity style="display:none;">
                                <div class="bg-slate-800 border border-slate-600 rounded-xl p-6 w-full max-w-md mx-4 text-left"
                                     @click.stop>
                                    <h3 class="text-white font-semibold mb-1">ปฏิเสธใบสมัคร</h3>
                                    <p class="text-slate-400 text-xs mb-4">{{ $app->user->name }} — {{ $app->scholarship->name ?? '' }}</p>
                                    <form method="POST" action="{{ route('staff.applications.updateStatus', $app->id) }}">
                                        @csrf @method('PUT')
                                        <input type="hidden" name="status" value="rejected">
                                        <div class="mb-4">
                                            <label class="block text-sm text-slate-300 mb-1.5">เหตุผลที่ปฏิเสธ <span class="text-red-400">*</span></label>
                                            <textarea name="reject_reason" rows="3" required
                                                      placeholder="ระบุเหตุผล..."
                                                      class="w-full rounded-lg bg-slate-700 border border-slate-600 text-white placeholder-slate-500 px-3 py-2 text-sm focus:outline-none focus:border-red-500 resize-none"></textarea>
                                        </div>
                                        <div class="flex gap-3">
                                            <button type="button" @click="rejectOpen = false"
                                                    class="flex-1 px-4 py-2 bg-slate-700 text-slate-300 rounded-lg hover:bg-slate-600 text-sm transition">
                                                ยกเลิก
                                            </button>
                                            <button type="submit"
                                                    class="flex-1 px-4 py-2 bg-red-600 hover:bg-red-500 text-white rounded-lg text-sm transition">
                                                ยืนยัน
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="5" class="px-5 py-16 text-center text-slate-500">
                            ไม่มีใบสมัครที่ตรงกับเงื่อนไข
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($applications->hasPages())
        <div class="px-5 py-3 border-t border-slate-700 flex items-center justify-between text-xs text-slate-400">
            <span>แสดง {{ $applications->firstItem() }}–{{ $applications->lastItem() }} จาก {{ $applications->total() }} รายการ</span>
            <div class="flex gap-1">
                @if($applications->onFirstPage())
                    <span class="px-3 py-1.5 rounded-lg bg-slate-700/40 text-slate-600 cursor-not-allowed">‹</span>
                @else
                    <a href="{{ $applications->previousPageUrl() }}" class="px-3 py-1.5 rounded-lg bg-slate-700 hover:bg-slate-600 text-slate-300 transition">‹</a>
                @endif
                @foreach($applications->getUrlRange(1, $applications->lastPage()) as $page => $url)
                    @if($page == $applications->currentPage())
                        <span class="px-3 py-1.5 rounded-lg bg-blue-600 text-white font-semibold">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="px-3 py-1.5 rounded-lg bg-slate-700 hover:bg-slate-600 text-slate-300 transition">{{ $page }}</a>
                    @endif
                @endforeach
                @if($applications->hasMorePages())
                    <a href="{{ $applications->nextPageUrl() }}" class="px-3 py-1.5 rounded-lg bg-slate-700 hover:bg-slate-600 text-slate-300 transition">›</a>
                @else
                    <span class="px-3 py-1.5 rounded-lg bg-slate-700/40 text-slate-600 cursor-not-allowed">›</span>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
