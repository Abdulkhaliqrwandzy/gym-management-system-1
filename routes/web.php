<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\MembershipController;
use App\Http\Controllers\Admin\SubscriptionPlanController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\AttendanceController as AdminAttendanceController;
use App\Http\Controllers\Admin\MembershipRequestController as AdminMembershipRequestController;
use App\Http\Controllers\Member\MemberDashboardController;
use App\Http\Controllers\Member\MembershipRequestController;
use App\Http\Controllers\Trainer\TrainerDashboardController;
use App\Http\Controllers\LanguageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public routes - redirect to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Language Switcher
Route::get('/language/{locale}', [LanguageController::class, 'switch'])->name('language.switch');

// Dashboard (role-based)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// Admin Routes
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Users/Members Management
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/export/members', [UserController::class, 'exportMembers'])->name('users.export.members');
    Route::get('/users/export/trainers', [UserController::class, 'exportTrainers'])->name('users.export.trainers');
    Route::get('/users/export/admins', [UserController::class, 'exportAdmins'])->name('users.export.admins');
    Route::post('/users/import/members', [UserController::class, 'importMembers'])->name('users.import.members');
    Route::post('/users/import/trainers', [UserController::class, 'importTrainers'])->name('users.import.trainers');
    Route::post('/users/import/admins', [UserController::class, 'importAdmins'])->name('users.import.admins');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    // Courses Management
    Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/export', [CourseController::class, 'export'])->name('courses.export');
    Route::post('/courses/import', [CourseController::class, 'import'])->name('courses.import');
    Route::get('/courses/create', [CourseController::class, 'create'])->name('courses.create');
    Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');
    Route::get('/courses/{course}/edit', [CourseController::class, 'edit'])->name('courses.edit');
    Route::put('/courses/{course}', [CourseController::class, 'update'])->name('courses.update');
    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');

    // Memberships Management
    Route::get('/memberships', [MembershipController::class, 'index'])->name('memberships.index');
    Route::get('/memberships/create', [MembershipController::class, 'create'])->name('memberships.create');
    Route::post('/memberships', [MembershipController::class, 'store'])->name('memberships.store');
    Route::get('/memberships/{membership}/edit', [MembershipController::class, 'edit'])->name('memberships.edit');
    Route::get('/memberships/{membership}/invoice', [MembershipController::class, 'invoice'])->name('memberships.invoice');
    Route::put('/memberships/{membership}', [MembershipController::class, 'update'])->name('memberships.update');
    Route::delete('/memberships/{membership}', [MembershipController::class, 'destroy'])->name('memberships.destroy');

    // Subscription Plans Management
    Route::get('/plans', [SubscriptionPlanController::class, 'index'])->name('plans.index');
    Route::get('/plans/create', [SubscriptionPlanController::class, 'create'])->name('plans.create');
    Route::post('/plans', [SubscriptionPlanController::class, 'store'])->name('plans.store');
    Route::get('/plans/{plan}/edit', [SubscriptionPlanController::class, 'edit'])->name('plans.edit');
    Route::put('/plans/{plan}', [SubscriptionPlanController::class, 'update'])->name('plans.update');
    Route::delete('/plans/{plan}', [SubscriptionPlanController::class, 'destroy'])->name('plans.destroy');

    // Payments Management
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/{payment}', [PaymentController::class, 'show'])->name('payments.show');
    Route::get('/payments/{payment}/edit', [PaymentController::class, 'edit'])->name('payments.edit');
    Route::put('/payments/{payment}', [PaymentController::class, 'update'])->name('payments.update');
    Route::delete('/payments/{payment}', [PaymentController::class, 'destroy'])->name('payments.destroy');

    // Attendance Management
    Route::get('/attendance', [AdminAttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/attendance/checkin', [AdminAttendanceController::class, 'checkin'])->name('attendance.checkin');
    Route::post('/attendance/{attendance}/checkout', [AdminAttendanceController::class, 'checkout'])->name('attendance.checkout');

    // Membership Requests Management
    Route::get('/membership-requests', [AdminMembershipRequestController::class, 'index'])->name('membership-requests.index');
    Route::post('/membership-requests/{membershipRequest}/approve', [AdminMembershipRequestController::class, 'approve'])->name('membership-requests.approve');
    Route::post('/membership-requests/{membershipRequest}/reject', [AdminMembershipRequestController::class, 'reject'])->name('membership-requests.reject');
});

// Trainer Routes
Route::middleware(['auth'])->prefix('trainer')->name('trainer.')->group(function () {
    Route::get('/dashboard', [TrainerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/courses', [TrainerDashboardController::class, 'courses'])->name('courses');
    Route::get('/students', [TrainerDashboardController::class, 'students'])->name('students');
    Route::get('/schedule', [TrainerDashboardController::class, 'schedule'])->name('schedule');
    Route::get('/attendance', [TrainerDashboardController::class, 'attendance'])->name('attendance');
    Route::post('/attendance/mark', [TrainerDashboardController::class, 'markAttendance'])->name('attendance.mark');
});

// Member Routes
Route::middleware(['auth'])->prefix('member')->name('member.')->group(function () {
    Route::get('/courses', [MemberDashboardController::class, 'courses'])->name('courses');
    Route::post('/courses/{course}/enroll', [MemberDashboardController::class, 'enroll'])->name('courses.enroll');
    Route::post('/courses/{course}/unenroll', [MemberDashboardController::class, 'unenroll'])->name('courses.unenroll');
    Route::get('/membership', [MemberDashboardController::class, 'membership'])->name('membership');
    Route::get('/attendance', [MemberDashboardController::class, 'attendance'])->name('attendance');

    // Membership Request (Subscribe to Plans)
    Route::get('/plans', [MembershipRequestController::class, 'plans'])->name('plans');
    Route::post('/plans/{plan}/request', [MembershipRequestController::class, 'request'])->name('plans.request');
    Route::get('/my-requests', [MembershipRequestController::class, 'myRequests'])->name('my-requests');
});

require __DIR__.'/auth.php';
