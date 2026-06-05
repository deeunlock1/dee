<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Scholarship;
use App\Models\WorkHour;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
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
                            'submitted' => $submitted,
                            'required'  => $required,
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

        return view('admin.reports.index', compact(
            'scholarships', 'scholarship', 'activities', 'studentMatrix'
        ));
    }
}
