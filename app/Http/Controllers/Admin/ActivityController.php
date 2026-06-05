<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Scholarship;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $query = Activity::with(['scholarship', 'creator', 'updater'])->latest();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhereHas('scholarship', fn($s) =>
                      $s->where('name', 'like', '%' . $request->search . '%')
                  );
            });
        }

        $statusFilter = $request->status_filter;

        $activities = $query->get()->filter(function ($a) use ($statusFilter) {
            if (!$statusFilter || $statusFilter === 'all') return true;
            $s = $a->scholarship;
            $isClosed = !$s || $s->status === 'closed' ||
                ($s->close_date && \Carbon\Carbon::parse($s->close_date)->endOfDay()->isPast());
            $hoursExpired = $s && $s->hours_deadline &&
                \Carbon\Carbon::parse($s->hours_deadline)->endOfDay()->isPast();
            if ($statusFilter === 'closed') return $isClosed || $hoursExpired;
            if ($statusFilter === 'open')   return !$isClosed && !$hoursExpired;
            return true;
        })->sortBy(function ($a) {
            $s = $a->scholarship;
            $isClosed = !$s || $s->status === 'closed' ||
                ($s->close_date && \Carbon\Carbon::parse($s->close_date)->endOfDay()->isPast());
            $hoursExpired = $s && $s->hours_deadline &&
                \Carbon\Carbon::parse($s->hours_deadline)->endOfDay()->isPast();
            $rank = ($isClosed || $hoursExpired) ? 1 : 0;
            return [$rank, $a->created_at->timestamp * -1];
        })->values();

        $activities = new \Illuminate\Pagination\LengthAwarePaginator(
            $activities->forPage(request('page', 1), 15),
            $activities->count(),
            15,
            request('page', 1),
            ['path' => request()->url(), 'query' => request()->query()]
        );

        return view('staff.activities.index', compact('activities'));
    }

    public function create()
    {
        $scholarships = Scholarship::orderBy('name')->get();
        return view('staff.activities.create', compact('scholarships'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'scholarship_id' => 'required|exists:scholarships,id',
            'name'           => 'required|string|max:255',
            'organizer'      => 'nullable|string|max:255',
            'description'    => 'nullable|string',
            'contact_info'   => 'nullable|string|max:255',
            'required_hours' => 'required|integer|min:1',
        ]);

        Activity::create([
            ...$request->only(['scholarship_id', 'name', 'organizer', 'description', 'contact_info', 'required_hours']),
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('staff.activities.index')
            ->with('success', 'เพิ่มกิจกรรมเรียบร้อยแล้ว');
    }

    public function edit($id)
    {
        $activity = Activity::findOrFail($id);
        $scholarships = Scholarship::orderBy('name')->get();
        return view('staff.activities.edit', compact('activity', 'scholarships'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'scholarship_id' => 'required|exists:scholarships,id',
            'name'           => 'required|string|max:255',
            'organizer'      => 'nullable|string|max:255',
            'description'    => 'nullable|string',
            'contact_info'   => 'nullable|string|max:255',
            'required_hours' => 'required|integer|min:1',
        ]);

        $activity = Activity::findOrFail($id);
        $activity->update([
            ...$request->only(['scholarship_id', 'name', 'organizer', 'description', 'contact_info', 'required_hours']),
            'created_by' => $activity->created_by ?? Auth::id(),
            'updated_by' => Auth::id(),
        ]);

        return redirect()->route('staff.activities.index')
            ->with('success', 'แก้ไขกิจกรรมเรียบร้อยแล้ว');
    }

    public function destroy($id)
    {
        Activity::findOrFail($id)->delete();
        return redirect()->route('staff.activities.index')
            ->with('success', 'ลบกิจกรรมเรียบร้อยแล้ว');
    }

    public function show($id)
    {
        $activity = Activity::with('scholarship')->findOrFail($id);
        return view('staff.activities.show', compact('activity'));
    }
}
