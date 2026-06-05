<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activity;
use App\Models\WorkHour;
use App\Models\WorkDocument;
use App\Models\Scholarship;
use Illuminate\Support\Facades\Storage;

class WorkLogController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | STUDENT: ดูประวัติของตัวเอง
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $workHours = WorkHour::with(['scholarship', 'activity', 'documents'])
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('student.work_hours.index', compact('workHours'));
    }

    /*
    |--------------------------------------------------------------------------
    | STUDENT: หน้า form บันทึกชั่วโมง
    |--------------------------------------------------------------------------
    */
    public function create(Request $request)
    {
        $approvedIds = \App\Models\ScholarshipApplication::where('user_id', auth()->id())
            ->where('status', 'approved')
            ->pluck('scholarship_id');

        $scholarships = Scholarship::with('activities')
            ->whereIn('id', $approvedIds)
            ->orderBy('name')
            ->get();

        $activitiesJson = $scholarships->mapWithKeys(fn($s) => [
            $s->id => $s->activities->map(fn($a) => [
                'id'             => $a->id,
                'name'           => $a->name,
                'required_hours' => $a->required_hours,
            ])->values(),
        ])->toJson();

        $selectedScholarshipId = $request->scholarship_id;

        return view('student.work_hours.create', compact('scholarships', 'activitiesJson', 'selectedScholarshipId'));
    }

    /*
    |--------------------------------------------------------------------------
    | STUDENT: บันทึกชั่วโมง + แนบไฟล์
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'scholarship_id' => 'required|exists:scholarships,id',
            'activity_id'    => 'nullable|exists:activities,id',
            'hours'          => 'required|integer|min:1',
            'document'       => 'required|file|mimes:jpg,jpeg,png,pdf|max:20480',
        ]);

        $hasActivities = Activity::where('scholarship_id', $request->scholarship_id)->exists();
        if ($hasActivities && !$request->activity_id) {
            return back()->withErrors(['activity_id' => 'กรุณาเลือกกิจกรรม'])->withInput();
        }

        $workHour = WorkHour::create([
            'user_id'        => auth()->id(),
            'scholarship_id' => $request->scholarship_id,
            'activity_id'    => $request->activity_id ?: null,
            'hours'          => $request->hours,
            'status'         => 'pending',
        ]);

        if ($request->hasFile('document')) {
            $file = $request->file('document');
            $path = $file->store('work_documents', 'public');

            WorkDocument::create([
                'work_hour_id'  => $workHour->id,
                'file_path'     => $path,
                'original_name' => $file->getClientOriginalName(),
            ]);
        }

        return redirect()
            ->route('student.status.detail', $workHour->scholarship_id)
            ->with('success', 'บันทึกชั่วโมงเรียบร้อย รอเจ้าหน้าที่ตรวจสอบ');
    }

    public function edit($id)
    {
        $workHour = WorkHour::with(['scholarship', 'activity', 'documents'])
            ->where('user_id', auth()->id())
            ->whereIn('status', ['pending', 'rejected'])
            ->findOrFail($id);

        return view('student.work_hours.edit', compact('workHour'));
    }

    public function update(Request $request, $id)
    {
        $workHour = WorkHour::where('user_id', auth()->id())
            ->whereIn('status', ['pending', 'rejected'])
            ->findOrFail($id);

        $request->validate([
            'hours'    => 'required|integer|min:1',
            'document' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:20480',
        ]);

        $workHour->update([
            'hours'  => $request->hours,
            'status' => 'pending',
        ]);

        if ($request->hasFile('document')) {
            $workHour->documents()->delete();
            $file = $request->file('document');
            WorkDocument::create([
                'work_hour_id'  => $workHour->id,
                'file_path'     => $file->store('work_documents', 'public'),
                'original_name' => $file->getClientOriginalName(),
            ]);
        }

        return redirect()
            ->route('student.status.detail', $workHour->scholarship_id)
            ->with('success', 'แก้ไขรายการเรียบร้อย');
    }

    public function destroy($id)
    {
        $workHour = WorkHour::where('user_id', auth()->id())->findOrFail($id);
        $scholarshipId = $workHour->scholarship_id;
        $workHour->delete();

        return redirect()
            ->route('student.status.detail', $scholarshipId)
            ->with('success', 'ลบรายการเรียบร้อย');
    }

    /*
    |--------------------------------------------------------------------------
    | STAFF: ดูรายการทั้งหมดเพื่อตรวจสอบ
    |--------------------------------------------------------------------------
    */
    public function staffIndex()
    {
        $all = WorkHour::with(['user', 'scholarship', 'activity', 'documents'])
            ->orderBy('status')
            ->orderBy('created_at', 'desc')
            ->get();

        $pendingCount   = $all->where('status', 'pending')->count();
        $approvedCount  = $all->where('status', 'approved')->count();
        $rejectedCount  = $all->where('status', 'rejected')->count();
        $totalStudents  = $all->pluck('user_id')->unique()->count();
        $totalBudget    = Scholarship::sum('amount');

        $workHours = new \Illuminate\Pagination\LengthAwarePaginator(
            $all->forPage(request('page', 1), 15),
            $all->count(),
            15,
            request('page', 1),
            ['path' => request()->url(), 'query' => request()->query()]
        );

        return view('staff.check_hours', compact(
            'workHours', 'pendingCount', 'approvedCount', 'rejectedCount',
            'totalStudents', 'totalBudget'
        ));
    }

    public function studentScholarships()
    {
        $approvedIds = \App\Models\ScholarshipApplication::where('user_id', auth()->id())
            ->where('status', 'approved')
            ->pluck('scholarship_id');

        $scholarships = Scholarship::with('activities')
            ->whereIn('id', $approvedIds)
            ->orderBy('name')
            ->get();

        $types = $scholarships->pluck('type')->filter()->unique()->values();

        return view('student.scholarships.index', compact('scholarships', 'types'));
    }

    public function studentScholarshipAnnouncements()
    {
        $approvedIds = \App\Models\ScholarshipApplication::where('user_id', auth()->id())
            ->where('status', 'approved')
            ->pluck('scholarship_id')
            ->toArray();

        $scholarships = Scholarship::with('activities')
            ->withCount(['applications as approved_count' => function ($q) {
                $q->where('status', 'approved');
            }])
            ->where('status', 'open')
            ->get()
            ->sortBy(function ($s) use ($approvedIds) {
                $isUserApproved = in_array($s->id, $approvedIds);
                $isFull         = $s->quota !== null && $s->approved_count >= $s->quota;
                $isExpired      = $s->close_date && \Carbon\Carbon::parse($s->close_date)->endOfDay()->isPast();
                if ($isExpired)      $rank = 4;
                elseif ($isFull)     $rank = 3;
                elseif ($isUserApproved) $rank = 2;
                else                 $rank = 0;
                return [$rank, $s->name];
            })
            ->values();

        $types = Scholarship::where('status', 'open')->distinct()->pluck('type')->filter();

        return view('student.scholarships.announcements', compact('scholarships', 'types', 'approvedIds'));
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN / STAFF: เปลี่ยนสถานะ
    |--------------------------------------------------------------------------
    */
    public function updateStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:pending,approved,rejected',
        'reject_reason' => 'nullable|string'
    ]);

    $workHour = WorkHour::findOrFail($id);

    if ($request->status === 'rejected') {

        $request->validate([
            'reject_reason' => 'required|string'
        ]);

        $workHour->update([
            'status' => 'rejected',
            'reject_reason' => $request->reject_reason
        ]);

    } else {

        $workHour->update([
            'status' => $request->status,
            'reject_reason' => null
        ]);
    }

    return back()->with('success', 'อัปเดตสถานะเรียบร้อย');
}

    /*
    |--------------------------------------------------------------------------
    | STUDENT DASHBOARD
    |--------------------------------------------------------------------------
    */
    public function myStatus()
    {
        // ดึงทุนที่อนุมัติแล้ว
        $approvedScholarships = \App\Models\ScholarshipApplication::with(['scholarship.activities'])
            ->where('user_id', auth()->id())
            ->where('status', 'approved')
            ->get()
            ->pluck('scholarship')
            ->filter();

        // ดึง work_hours ของนักศึกษา
        $workHours = WorkHour::with(['scholarship', 'activity'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        $workByScholarship = $workHours->groupBy('scholarship_id');

        // รวมทุนที่อนุมัติกับข้อมูลชั่วโมง
        $byScholarship = $approvedScholarships->mapWithKeys(function ($scholarship) use ($workByScholarship) {
            return [$scholarship->id => $workByScholarship->get($scholarship->id, collect())];
        });

        return view('student.status', compact('byScholarship'));
    }

    public function statusDetail($scholarshipId)
    {
        $scholarship = Scholarship::with('activities')->findOrFail($scholarshipId);

        $works = WorkHour::with(['activity', 'documents'])
            ->where('user_id', auth()->id())
            ->where('scholarship_id', $scholarshipId)
            ->latest()
            ->get();

        $approvedHours = $works->where('status', 'approved')->sum('hours');
        $totalRequired = $scholarship->required_hours ?? 0;
        $remaining     = max(0, $totalRequired - $approvedHours);

        return view('student.status_detail', compact(
            'scholarship', 'works', 'approvedHours', 'totalRequired', 'remaining'
        ));
    }

    public function studentDashboard()
    {
        $userId = auth()->id();

        // จำนวนทุนที่อนุมัติ (ใบสมัครที่ approved)
        $approvedApplications = \App\Models\ScholarshipApplication::where('user_id', $userId)
            ->where('status', 'approved')
            ->count();

        // ภาพรวมสถานะทุน — ดึงจากใบสมัครที่อนุมัติแล้ว
        $approvedScholarships = \App\Models\ScholarshipApplication::with(['scholarship.activities'])
            ->where('user_id', $userId)
            ->where('status', 'approved')
            ->get()
            ->pluck('scholarship')
            ->filter();

        $workHoursByScholarship = WorkHour::where('user_id', $userId)
            ->get()
            ->groupBy('scholarship_id');

        $allWorks = $approvedScholarships->map(function ($scholarship) use ($workHoursByScholarship) {
            $items         = $workHoursByScholarship->get($scholarship->id, collect());
            $totalRequired = $scholarship->required_hours ?? 0;
            $approvedHours = $items->where('status', 'approved')->sum('hours');
            $remaining     = max(0, $totalRequired - $approvedHours);
            $pendingCount  = $items->where('status', 'pending')->count();
            return compact('scholarship', 'totalRequired', 'approvedHours', 'remaining', 'pendingCount');
        })->values();

        // การ์ด: รวมชั่วโมงที่สะสมแล้วและที่ยังขาด
        $totalApprovedHours  = $allWorks->sum('approvedHours');
        $totalRemainingHours = $allWorks->sum('remaining');

        return view('student.dashboard', compact(
            'approvedApplications',
            'totalApprovedHours',
            'totalRemainingHours',
            'allWorks'
        ));
    }

    public function staffReport(Request $request)
{
    $scholarships = Scholarship::orderBy('name')->get();

    $scholarship   = null;
    $activities    = collect();
    $studentMatrix = collect();

    if ($request->filled('scholarship_id')) {
        $scholarship = Scholarship::with('activities')->find($request->scholarship_id);

        if ($scholarship) {
            $activities = $scholarship->activities()->orderBy('id')->get();

            $workHours = WorkHour::with(['user', 'user.student', 'activity'])
                ->where('scholarship_id', $scholarship->id)
                ->get();

            $grouped = $workHours->groupBy('user_id');

            $studentMatrix = $grouped->map(function ($userWorks) use ($activities) {
                $user       = $userWorks->first()->user;
                $totalHours = 0;
                $allMet     = true;
                $anyHours   = false;

                $activityData = $activities->map(function ($activity) use ($userWorks, &$totalHours, &$allMet, &$anyHours) {
                    $work      = $userWorks->where('activity_id', $activity->id)->first();
                    $submitted = $work ? $work->hours : 0;
                    $required  = $activity->required_hours;
                    $totalHours += $submitted;

                    if ($submitted > 0) $anyHours = true;
                    if ($submitted < $required) $allMet = false;

                    return [
                        'submitted'  => $submitted,
                        'required'   => $required,
                        'workStatus' => $work?->status,
                    ];
                });

                if (!$anyHours) {
                    $studentStatus = 'ยังไม่เริ่ม';
                } elseif ($allMet) {
                    $studentStatus = 'ผ่านเกณฑ์';
                } else {
                    $studentStatus = 'ยังไม่ครบ';
                }

                return [
                    'user'          => $user,
                    'activityData'  => $activityData,
                    'totalHours'    => $totalHours,
                    'studentStatus' => $studentStatus,
                ];
            })->values();
        }
    }

    return view('staff.report', compact(
        'scholarships', 'scholarship', 'activities', 'studentMatrix'
    ));
}

public function staffDashboard()
{
    $totalScholarships = \App\Models\Scholarship::count();
    $pendingCount      = WorkHour::where('status', 'pending')->count();
    $approvedCount     = WorkHour::where('status', 'approved')->count();

    $latestWorks = WorkHour::with(['user', 'scholarship'])
        ->latest()
        ->take(5)
        ->get();

    return view('staff.dashboard', compact(
        'totalScholarships',
        'pendingCount',
        'approvedCount',
        'latestWorks'
    ));
}

public function adminWorkHours()
{
    $workHours = WorkHour::with(['user', 'scholarship', 'activity'])
        ->latest()
        ->get();

    return view('admin.work_hours.work_hours', compact('workHours'));
}

public function adminShow($id)
{
    $workHour = WorkHour::with(['user', 'scholarship', 'activity', 'documents'])->findOrFail($id);
    return view('admin.work_hours.show', compact('workHour'));
}

public function adminDocuments(Request $request)
{
    $scholarships = Scholarship::orderBy('name')->get();
    $students = collect();
    $workHours = collect();

    $selectedScholarship = $request->scholarship_id;
    $selectedUser = $request->user_id;

    if ($selectedScholarship) {
        $students = \App\Models\User::whereHas('workHours', function ($q) use ($selectedScholarship) {
            $q->where('scholarship_id', $selectedScholarship);
        })->where('role', 'student')->orderBy('name')->get();
    }

    if ($selectedScholarship && $selectedUser) {
        $workHours = WorkHour::with(['activity', 'documents', 'scholarship'])
            ->where('scholarship_id', $selectedScholarship)
            ->where('user_id', $selectedUser)
            ->latest()
            ->get();
    }

    return view('admin.work_documents.index', compact(
        'scholarships', 'students', 'workHours', 'selectedScholarship', 'selectedUser'
    ));
}

public function adminCreate()
{
    $students = \App\Models\User::where('role', 'student')->orderBy('name')->get();
    $scholarships = Scholarship::where('status', 'open')->orderBy('name')->get();
    $activities = Activity::with('scholarship')->get()->groupBy('scholarship_id');

    return view('admin.work_hours.create', compact('students', 'scholarships', 'activities'));
}

public function adminStore(Request $request)
{
    $request->validate([
        'user_id'        => 'required|exists:users,id',
        'scholarship_id' => 'required|exists:scholarships,id',
        'activity_id'    => 'required|exists:activities,id',
        'hours'          => 'required|integer|min:1',
        'description'    => 'nullable|string',
        'document'       => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:20480',
    ]);

    $workHour = WorkHour::create([
        'user_id'        => $request->user_id,
        'scholarship_id' => $request->scholarship_id,
        'activity_id'    => $request->activity_id,
        'hours'          => $request->hours,
        'description'    => $request->description,
        'status'         => 'pending',
    ]);

    if ($request->hasFile('document')) {
        $file = $request->file('document');
        $path = $file->store('work_documents', 'public');

        WorkDocument::create([
            'work_hour_id'  => $workHour->id,
            'file_path'     => $path,
            'original_name' => $file->getClientOriginalName(),
        ]);
    }

    return redirect()
        ->route('admin.work_hours.index')
        ->with('success', 'บันทึกชั่วโมงให้นักศึกษาเรียบร้อย');
}

public function adminDashboard()
{
    $totalUsers        = \App\Models\User::count();
    $totalStudents     = \App\Models\User::where('role', 'student')->count();
    $totalStaff        = \App\Models\User::where('role', 'staff')->count();
    $totalScholarships = \App\Models\Scholarship::count();
    $pendingCount      = \App\Models\WorkHour::where('status', 'pending')->count();
    $approvedCount     = \App\Models\WorkHour::where('status', 'approved')->count();

    return view('admin.dashboard', compact(
        'totalUsers', 'totalStudents', 'totalStaff',
        'totalScholarships', 'pendingCount', 'approvedCount'
    ));
}
}