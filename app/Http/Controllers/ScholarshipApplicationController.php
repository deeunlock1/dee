<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Scholarship;
use App\Models\ScholarshipApplication;

class ScholarshipApplicationController extends Controller
{
    // STUDENT: แบบฟอร์มสมัครทุน
    public function create(Request $request)
    {
        $scholarships = Scholarship::where('status', 'open')->orderBy('name')->get();
        $selected = $request->scholarship_id
            ? Scholarship::find($request->scholarship_id)
            : null;

        $student    = auth()->user()->student;
        $incomplete = !$student || !$student->student_code || !$student->faculty || !$student->major;

        return view('student.applications.create', compact('scholarships', 'selected', 'incomplete'));
    }

    // STUDENT: บันทึกใบสมัคร
    public function store(Request $request)
    {
        $student = auth()->user()->student;
        if (!$student || !$student->student_code || !$student->faculty || !$student->major) {
            return back()->withErrors(['profile' => 'กรุณากรอกรหัสนักศึกษา คณะ และสาขาในโปรไฟล์ก่อนสมัครทุน']);
        }

        $isDraft = $request->input('action') === 'draft';

        $request->validate([
            'scholarship_id' => 'required|exists:scholarships,id',
            'notes'          => 'nullable|string|max:500',
            'document'       => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:20480',
        ]);

        // ถ้าไม่ใช่ร่าง ตรวจซ้ำและตรวจโควต้า
        if (!$isDraft) {
            $existing = ScholarshipApplication::where('user_id', auth()->id())
                ->where('scholarship_id', $request->scholarship_id)
                ->whereNotIn('status', ['draft'])
                ->first();

            if ($existing) {
                return back()->withErrors(['scholarship_id' => 'คุณยื่นสมัครทุนนี้ไปแล้ว']);
            }

            $scholarship = Scholarship::findOrFail($request->scholarship_id);

            if ($scholarship->close_date && \Carbon\Carbon::parse($scholarship->close_date)->endOfDay()->isPast()) {
                return back()->withErrors(['scholarship_id' => 'หมดเขตรับสมัครทุนนี้แล้ว']);
            }

            if ($scholarship->quota !== null) {
                $approvedCount = ScholarshipApplication::where('scholarship_id', $scholarship->id)
                    ->where('status', 'approved')
                    ->count();
                if ($approvedCount >= $scholarship->quota) {
                    return back()->withErrors(['scholarship_id' => 'ทุนนี้ถูกจัดสรรครบแล้ว ไม่สามารถสมัครได้']);
                }
            }
        }

        $data = [
            'user_id'        => auth()->id(),
            'scholarship_id' => $request->scholarship_id,
            'notes'          => $request->notes,
            'status'         => $isDraft ? 'draft' : 'pending',
        ];

        if ($request->hasFile('document')) {
            $file = $request->file('document');
            $data['document_path'] = $file->store('application_docs', 'public');
            $data['original_name'] = $file->getClientOriginalName();
        }

        ScholarshipApplication::create($data);

        return redirect()->route('student.applications.index')
            ->with('success', $isDraft ? 'บันทึกร่างเรียบร้อย' : 'ยื่นใบสมัครเรียบร้อยแล้ว รอเจ้าหน้าที่ตรวจสอบ');
    }

    // STUDENT: แก้ไขร่างใบสมัคร / รอตรวจสอบ / ไม่ผ่าน
    public function edit($id)
    {
        $application = ScholarshipApplication::where('user_id', auth()->id())
            ->whereIn('status', ['draft', 'pending', 'rejected'])
            ->findOrFail($id);

        $scholarships = Scholarship::where('status', 'open')->orderBy('name')->get();
        $selected = $application->scholarship;

        return view('student.applications.edit', compact('application', 'scholarships', 'selected'));
    }

    // STUDENT: อัปเดตร่างใบสมัคร / รอตรวจสอบ / ไม่ผ่าน
    public function update(Request $request, $id)
    {
        $application = ScholarshipApplication::where('user_id', auth()->id())
            ->whereIn('status', ['draft', 'pending', 'rejected'])
            ->findOrFail($id);

        $isDraft = $request->input('action') === 'draft';

        $request->validate([
            'notes'    => 'nullable|string|max:500',
            'document' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:20480',
        ]);

        $application->notes  = $request->notes;
        $application->status = $isDraft ? 'draft' : 'pending';

        if ($request->hasFile('document')) {
            $file = $request->file('document');
            $application->document_path = $file->store('application_docs', 'public');
            $application->original_name = $file->getClientOriginalName();
        }

        $application->save();

        return redirect()->route('student.applications.index')
            ->with('success', $isDraft ? 'บันทึกร่างเรียบร้อย' : 'ยื่นใบสมัครเรียบร้อยแล้ว รอเจ้าหน้าที่ตรวจสอบ');
    }

    // STUDENT: ประวัติใบสมัคร
    public function index()
    {
        $applications = ScholarshipApplication::with('scholarship')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('student.applications.index', compact('applications'));
    }

    // STUDENT: ลบใบสมัคร (draft / rejected)
    public function destroy($id)
    {
        ScholarshipApplication::where('user_id', auth()->id())
            ->whereIn('status', ['draft', 'pending', 'rejected'])
            ->findOrFail($id)
            ->delete();

        return redirect()->route('student.applications.index')
            ->with('success', 'ลบใบสมัครเรียบร้อย');
    }

    // STAFF/ADMIN: รายการใบสมัครทั้งหมด
    public function staffIndex(Request $request)
    {
        $query = ScholarshipApplication::with(['user', 'scholarship'])
            ->orderBy('status')
            ->latest();

        if ($request->filled('scholarship_id')) {
            $query->where('scholarship_id', $request->scholarship_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $all           = $query->get();
        $scholarships  = Scholarship::orderBy('name')->get();
        $pendingCount  = $all->where('status', 'pending')->count();
        $approvedCount = $all->where('status', 'approved')->count();
        $rejectedCount = $all->where('status', 'rejected')->count();

        $applications = new \Illuminate\Pagination\LengthAwarePaginator(
            $all->forPage(request('page', 1), 15),
            $all->count(),
            15,
            request('page', 1),
            ['path' => request()->url(), 'query' => request()->query()]
        );

        return view('staff.applications', compact(
            'applications', 'scholarships', 'pendingCount', 'approvedCount', 'rejectedCount'
        ));
    }

    // STAFF/ADMIN: อัปเดตสถานะใบสมัคร
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status'        => 'required|in:approved,rejected',
            'reject_reason' => 'nullable|string',
        ]);

        if ($request->status === 'rejected') {
            $request->validate(['reject_reason' => 'required|string']);
        }

        $application = ScholarshipApplication::findOrFail($id);
        $application->update([
            'status'        => $request->status,
            'reject_reason' => $request->status === 'rejected' ? $request->reject_reason : null,
        ]);

        return back()->with('success', 'อัปเดตสถานะเรียบร้อย');
    }

    // ADMIN: รายการใบสมัครทั้งหมด (ใช้ view เดียวกับ staff)
    public function adminIndex(Request $request)
    {
        $query = ScholarshipApplication::with(['user', 'scholarship'])
            ->orderBy('status')
            ->latest();

        if ($request->filled('scholarship_id')) {
            $query->where('scholarship_id', $request->scholarship_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $applications  = $query->get();
        $scholarships  = Scholarship::orderBy('name')->get();
        $pendingCount  = $applications->where('status', 'pending')->count();
        $approvedCount = $applications->where('status', 'approved')->count();
        $rejectedCount = $applications->where('status', 'rejected')->count();

        return view('admin.applications.index', compact(
            'applications', 'scholarships', 'pendingCount', 'approvedCount', 'rejectedCount'
        ));
    }
}
