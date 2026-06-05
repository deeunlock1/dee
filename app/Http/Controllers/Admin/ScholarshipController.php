<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Scholarship;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class ScholarshipController extends Controller
{
    public function index(Request $request)
    {
        $query = Scholarship::with(['creator', 'updater'])
            ->withCount(['applications as approved_count' => fn($q) => $q->where('status', 'approved')]);

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }
        $statusFilter = $request->status_filter;

        $all = $query->get()->filter(function ($s) use ($statusFilter) {
            $isExpired = $s->status === 'closed' ||
                ($s->close_date && \Carbon\Carbon::parse($s->close_date)->endOfDay()->isPast());
            $isFull = !$isExpired && $s->quota !== null && $s->approved_count >= $s->quota;

            if ($statusFilter === 'closed')  return $isExpired;
            if ($statusFilter === 'full')    return $isFull;
            if ($statusFilter === 'open')    return !$isExpired && !$isFull;
            return true;
        })->sortBy(function ($s) {
            $isExpired = $s->status === 'closed' ||
                ($s->close_date && \Carbon\Carbon::parse($s->close_date)->endOfDay()->isPast());
            $isFull    = !$isExpired && $s->quota !== null && $s->approved_count >= $s->quota;
            if ($isExpired) return [2, $s->name];
            if ($isFull)    return [1, $s->name];
            return [0, $s->name];
        })->values();

        $scholarships = new \Illuminate\Pagination\LengthAwarePaginator(
            $all->forPage(request('page', 1), 15),
            $all->count(),
            15,
            request('page', 1),
            ['path' => request()->url(), 'query' => request()->query()]
        );

        $types = Scholarship::distinct()->pluck('type')->filter();

        return view('staff.scholarships.index', compact('scholarships', 'types'));
    }

    public function create()
    {
        return view('staff.scholarships.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'                   => 'required|string|max:255',
            'provider_name'          => 'nullable|string|max:255',
            'contact_info'           => 'nullable|string|max:255',
            'description'            => 'nullable|string',
            'qualification'          => 'nullable|string',
            'type'                   => 'required|in:ให้เปล่า,กยศ,อื่นๆ',
            'amount'                 => 'required|numeric|min:0',
            'quota'                  => 'nullable|integer',
            'remark'                 => 'nullable|string',
            'open_date'              => 'nullable|date',
            'close_date'             => 'nullable|date|after_or_equal:open_date',
            'hours_deadline'         => 'nullable|date',
            'status'                 => 'required|in:open,closed',
            'activity_hours_note'    => 'nullable|string',
            'activity_evidence_note' => 'nullable|string',
        ]);

        Scholarship::create([
            ...$request->only([
                'name', 'provider_name', 'contact_info',
                'description', 'qualification', 'type',
                'amount', 'quota', 'required_hours', 'remark',
                'open_date', 'close_date', 'hours_deadline', 'status',
                'activity_hours_note', 'activity_evidence_note',
            ]),
            'created_by' => Auth::id(),
        ]);


        return redirect()
            ->route('staff.scholarships.index')
            ->with('success', 'เพิ่มข้อมูลทุนเรียบร้อยแล้ว');
    }

    public function edit($id)
    {
        $scholarship = Scholarship::findOrFail($id);
        return view('staff.scholarships.edit', compact('scholarship'));
    }

    public function update(Request $request, $id)
{
    $request->validate([
        'name'                   => 'required|string|max:255',
        'provider_name'          => 'nullable|string|max:255',
        'contact_info'           => 'nullable|string|max:255',
        'description'            => 'nullable|string',
        'qualification'          => 'nullable|string',
        'type'                   => 'required|string',
        'amount'                 => 'required|numeric',
        'quota'                  => 'nullable|integer',
        'remark'                 => 'nullable|string',
        'open_date'              => 'nullable|date',
        'close_date'             => 'nullable|date|after_or_equal:open_date',
        'status'                 => 'required|in:open,closed',
        'activity_hours_note'    => 'nullable|string',
        'activity_evidence_note' => 'nullable|string',
    ]);

    $scholarship = Scholarship::findOrFail($id);

    $scholarship->update([
        ...$request->only([
            'name', 'provider_name', 'contact_info',
            'description', 'qualification', 'type',
            'amount', 'quota', 'remark',
            'open_date', 'close_date', 'status',
            'activity_hours_note', 'activity_evidence_note',
        ]),
        'created_by' => $scholarship->created_by ?? Auth::id(),
        'updated_by' => Auth::id(),
    ]);

    return redirect()
        ->route('staff.scholarships.index')
        ->with('success', 'แก้ไขข้อมูลทุนเรียบร้อยแล้ว');
}


    public function destroy($id)
    {
        Scholarship::findOrFail($id)->delete();

        return redirect()
            ->route('staff.scholarships.index')
            ->with('success', 'ลบข้อมูลทุนเรียบร้อยแล้ว');
    }
    public function show($id)
{
    $scholarship = Scholarship::findOrFail($id);

    return view('staff.scholarships.show', compact('scholarship'));
}
}
