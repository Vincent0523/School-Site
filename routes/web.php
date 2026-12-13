<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Teacher\ResultController;
use App\Http\Controllers\Teacher\AttendanceController;

// Auth Routes
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'store']);
Route::get('/register', function () {
    return view('auth.register');
})->name('register');
Route::post('/register', [App\Http\Controllers\Auth\RegisteredUserController::class, 'store']);
Route::post('/logout', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'destroy'])->name('logout');

// Public Website Routes
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/admissions', [PublicController::class, 'admissions'])->name('admissions');
Route::post('/admissions', [PublicController::class, 'storeAdmission'])->name('admissions.store'); // Make sure this line exists
Route::get('/academics', [PublicController::class, 'academics'])->name('academics');
Route::get('/staff', [PublicController::class, 'staff'])->name('staff');
Route::get('/news', [PublicController::class, 'news'])->name('news');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');
Route::get('/gallery', [App\Http\Controllers\PublicController::class, 'gallery'])->name('gallery');


// Auth Redirect
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::post('/publish-results', [App\Http\Controllers\Admin\DashboardController::class, 'publishResults'])->name('publish.results');
    Route::resource('students', App\Http\Controllers\Admin\StudentController::class);
    Route::resource('classes', App\Http\Controllers\Admin\ClassController::class);
    Route::resource('teachers', App\Http\Controllers\Admin\TeacherController::class);
    Route::resource('subjects', App\Http\Controllers\Admin\SubjectController::class);
    Route::resource('announcements', App\Http\Controllers\Admin\AnnouncementController::class);
    Route::get('/settings', [App\Http\Controllers\Admin\DashboardController::class, 'settings'])->name('settings');
    Route::post('/settings/password', [App\Http\Controllers\Admin\DashboardController::class, 'updatePassword'])->name('settings.password');
    Route::resource('admissions', App\Http\Controllers\Admin\AdmissionController::class)->only(['index', 'destroy']);
    Route::resource('gallery', App\Http\Controllers\Admin\GalleryController::class)->only(['index', 'store', 'destroy']);

});
// Teacher Routes
Route::middleware(['auth', 'role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/', [ResultController::class, 'index'])->name('dashboard');
    Route::get('/results/{class}', [ResultController::class, 'entry'])->name('results.entry');
    Route::post('/results/{class}', [ResultController::class, 'store'])->name('results.save');
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::get('/attendance/{class}', [AttendanceController::class, 'mark'])->name('attendance.mark');
    Route::post('/attendance/{class}', [AttendanceController::class, 'store'])->name('attendance.save');
    Route::get('/settings', [App\Http\Controllers\Teacher\ResultController::class, 'settings'])->name('settings');
    Route::post('/settings/password', [App\Http\Controllers\Teacher\ResultController::class, 'updatePassword'])->name('settings.password');
});

// Child/Student Portal Routes
Route::middleware(['auth', 'role:parent'])->prefix('portal')->name('portal.')->group(function () {
    Route::get('/', [App\Http\Controllers\ParentPortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/results', [App\Http\Controllers\ParentPortalController::class, 'results'])->name('results');
    Route::get('/attendance', [App\Http\Controllers\ParentPortalController::class, 'attendance'])->name('attendance');
    Route::get('/announcements', [App\Http\Controllers\ParentPortalController::class, 'announcements'])->name('announcements');
    Route::get('/settings', [App\Http\Controllers\ParentPortalController::class, 'settings'])->name('settings');
    Route::post('/settings/password', [App\Http\Controllers\ParentPortalController::class, 'updatePassword'])->name('settings.password');
    Route::get('/fees', [App\Http\Controllers\ParentPortalController::class, 'fees'])->name('fees'); // Add this line
});