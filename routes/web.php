<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\WorkLogController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserRoleController;
use App\Http\Controllers\Admin\ScholarshipController;
use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\ScholarshipApplicationController;

/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Authenticated
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    /*
    |--------------------------------------------------------------------------
    | Profile (ทุก role ใช้ได้)
    |--------------------------------------------------------------------------
    */
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/password/edit', [ProfileController::class, 'editPassword'])->name('password.edit');
    Route::put('/password/update', [ProfileController::class, 'updatePassword'])->name('password.update');

    /*
    |--------------------------------------------------------------------------
    | Dashboard redirect ตาม role
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', function () {
        $user = auth()->user();

        if ($user->hasRole('administrator')) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->hasRole('staff')) {
            return redirect()->route('staff.dashboard');
        }

        if ($user->hasRole('student')) {
            return redirect()->route('student.dashboard');
        }

        abort(403);
    })->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Administrator
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:administrator')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            Route::get('/dashboard',
            [WorkLogController::class, 'adminDashboard'])
            ->name('dashboard');

            Route::get('/user-roles', [UserRoleController::class, 'index'])->name('user_roles.index');
            Route::get('/user-roles/{id}/edit', [UserRoleController::class, 'edit'])->name('user_roles.edit');
            Route::put('/user-roles/{id}', [UserRoleController::class, 'update'])->name('user_roles.update');

            Route::get('/user-roles/{id}/profile',
                [UserRoleController::class, 'studentProfile']
            )->name('user_roles.student_profile');

            Route::get('/user-roles/{id}/change-password',
                [UserRoleController::class, 'changePasswordForm']
            )->name('user_roles.change_password');

            Route::post('/user-roles/{id}/change-password',
                [UserRoleController::class, 'changePassword']
            )->name('user_roles.update_password');

            Route::delete('/user-roles/{id}', [UserRoleController::class, 'destroy'])
                ->name('user_roles.destroy');

        });

    /*
    |--------------------------------------------------------------------------
    | Staff
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:staff')
    ->prefix('staff')
    ->name('staff.')
    ->group(function () {

        Route::get('/dashboard',
            [WorkLogController::class, 'staffDashboard'])
            ->name('dashboard');

        Route::get('/check-hours',
            [WorkLogController::class, 'staffIndex'])
            ->name('check_hours');

        Route::get('/report',
            [WorkLogController::class, 'staffReport'])
            ->name('report');

        Route::put('/work-hours/{id}/status',
            [WorkLogController::class, 'updateStatus'])
            ->name('work_hours.updateStatus');

        Route::resource('scholarships', ScholarshipController::class);
        Route::resource('activities', ActivityController::class);

        Route::get('/applications', [ScholarshipApplicationController::class, 'staffIndex'])->name('applications.index');
        Route::put('/applications/{id}/status', [ScholarshipApplicationController::class, 'updateStatus'])->name('applications.updateStatus');
});

    /*
    |--------------------------------------------------------------------------
    | Student
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:student')
        ->prefix('student')
        ->name('student.')
        ->group(function () {

            Route::get('/dashboard', [WorkLogController::class, 'studentDashboard'])
            ->name('dashboard');

            Route::get('/status', [WorkLogController::class, 'myStatus'])->name('status');
            Route::get('/status/{scholarshipId}', [WorkLogController::class, 'statusDetail'])->name('status.detail');

            Route::get('/scholarships', [WorkLogController::class, 'studentScholarships'])->name('scholarships.index');
            Route::get('/announcements', [WorkLogController::class, 'studentScholarshipAnnouncements'])->name('announcements.index');

             Route::get('/work-hours', [WorkLogController::class, 'index'])
            ->name('work_hours.index');

            Route::get('/work-hours/create', [WorkLogController::class, 'create'])
            ->name('work_hours.create');

            Route::post('/work-hours', [WorkLogController::class, 'store'])
            ->name('work_hours.store');

            Route::get('/work-hours/{id}/edit', [WorkLogController::class, 'edit'])->name('work_hours.edit');
            Route::put('/work-hours/{id}', [WorkLogController::class, 'update'])->name('work_hours.update');
            Route::delete('/work-hours/{id}', [WorkLogController::class, 'destroy'])->name('work_hours.destroy');

            Route::get('/applications', [ScholarshipApplicationController::class, 'index'])->name('applications.index');
            Route::get('/applications/create', [ScholarshipApplicationController::class, 'create'])->name('applications.create');
            Route::post('/applications', [ScholarshipApplicationController::class, 'store'])->name('applications.store');
            Route::get('/applications/{id}/edit', [ScholarshipApplicationController::class, 'edit'])->name('applications.edit');
            Route::put('/applications/{id}', [ScholarshipApplicationController::class, 'update'])->name('applications.update');
            Route::delete('/applications/{id}', [ScholarshipApplicationController::class, 'destroy'])->name('applications.destroy');
        });
});

/*
|--------------------------------------------------------------------------
| Test
|--------------------------------------------------------------------------
*/
Route::get('/test', function () {
    return 'Laravel OK';
});

require __DIR__ . '/auth.php';
