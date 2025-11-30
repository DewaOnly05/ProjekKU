<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\ParentController;
use App\Http\Controllers\ParentAuthController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

// Dashboard dengan redirect berdasarkan role
Route::get('/home', function () {
    /** @var \App\Models\User $user */
    $user = auth()->user();
    
    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    } elseif ($user->isTeacher()) {
        return redirect()->route('teacher.dashboard');
    } elseif ($user->isParent()) {
        return redirect()->route('parent.dashboard');
    }
    
    return view('home');
})->middleware(['auth'])->name('home');

Route::get('/dashboard', function () {
    return redirect()->route('home');
})->middleware(['auth'])->name('dashboard');

// Profile & General Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/change-password', [ProfileController::class, 'changepassword'])->name('profile.change-password');
    Route::put('/profile/password', [ProfileController::class, 'password'])->name('profile.password');
    Route::get('/blank-page', [App\Http\Controllers\HomeController::class, 'blank'])->name('blank');

    // Hak Akses Management (SuperAdmin)
    Route::middleware('superadmin')->group(function () {
        Route::get('/hakakses', [App\Http\Controllers\HakaksesController::class, 'index'])->name('hakakses.index');
        Route::get('/hakakses/edit/{id}', [App\Http\Controllers\HakaksesController::class, 'edit'])->name('hakakses.edit');
        Route::put('/hakakses/update/{id}', [App\Http\Controllers\HakaksesController::class, 'update'])->name('hakakses.update');
        Route::delete('/hakakses/delete/{id}', [App\Http\Controllers\HakaksesController::class, 'destroy'])->name('hakakses.delete');
    });

    // Example Routes (Optional - bisa dihapus jika tidak diperlukan)
    Route::get('/table-example', [App\Http\Controllers\ExampleController::class, 'table'])->name('table.example');
    Route::get('/clock-example', [App\Http\Controllers\ExampleController::class, 'clock'])->name('clock.example');
    Route::get('/chart-example', [App\Http\Controllers\ExampleController::class, 'chart'])->name('chart.example');
    Route::get('/form-example', [App\Http\Controllers\ExampleController::class, 'form'])->name('form.example');
    Route::get('/map-example', [App\Http\Controllers\ExampleController::class, 'map'])->name('map.example');
    Route::get('/calendar-example', [App\Http\Controllers\ExampleController::class, 'calendar'])->name('calendar.example');
    Route::get('/gallery-example', [App\Http\Controllers\ExampleController::class, 'gallery'])->name('gallery.example');
    Route::get('/todo-example', [App\Http\Controllers\ExampleController::class, 'todo'])->name('todo.example');
    Route::get('/contact-example', [App\Http\Controllers\ExampleController::class, 'contact'])->name('contact.example');
    Route::get('/faq-example', [App\Http\Controllers\ExampleController::class, 'faq'])->name('faq.example');
    Route::get('/news-example', [App\Http\Controllers\ExampleController::class, 'news'])->name('news.example');
    Route::get('/about-example', [App\Http\Controllers\ExampleController::class, 'about'])->name('about.example');
});

// ==================== ADMIN ROUTES ====================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Users Management
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/users/create', [AdminController::class, 'createUser'])->name('users.create');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{id}/edit', [AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{id}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('users.delete');
    
    // Students Management
    Route::get('/students', [AdminController::class, 'students'])->name('students');
    Route::get('/students/create', [AdminController::class, 'createStudent'])->name('students.create');
    Route::post('/students', [AdminController::class, 'storeStudent'])->name('students.store');
    Route::get('/students/{id}/edit', [AdminController::class, 'editStudent'])->name('students.edit');
    Route::put('/students/{id}', [AdminController::class, 'updateStudent'])->name('students.update');
    Route::delete('/students/{id}', [AdminController::class, 'deleteStudent'])->name('students.delete');
    
    // Subjects Management
    Route::get('/subjects', [AdminController::class, 'subjects'])->name('subjects');
    Route::get('/subjects/create', [AdminController::class, 'createSubject'])->name('subjects.create');
    Route::post('/subjects', [AdminController::class, 'storeSubject'])->name('subjects.store');
    Route::get('/subjects/{id}/edit', [AdminController::class, 'editSubject'])->name('subjects.edit');
    Route::put('/subjects/{id}', [AdminController::class, 'updateSubject'])->name('subjects.update');
    Route::delete('/subjects/{id}', [AdminController::class, 'deleteSubject'])->name('subjects.delete');
    
    // Academic Years Management
    Route::get('/academic-years', [AdminController::class, 'academicYears'])->name('academic-years');
    Route::post('/academic-years/{id}/activate', [AdminController::class, 'activateAcademicYear'])->name('academic-years.activate');
});

// ==================== TEACHER ROUTES ====================
Route::middleware(['auth', 'role:guru'])->prefix('teacher')->name('teacher.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [TeacherController::class, 'dashboard'])->name('dashboard');
    
    // Subjects
    Route::get('/subjects', [TeacherController::class, 'subjects'])->name('subjects');
    
    // Input Nilai
    Route::get('/input-nilai', [TeacherController::class, 'inputNilai'])->name('input-nilai');
    Route::post('/input-nilai/siswa', [TeacherController::class, 'inputNilaiSiswa'])->name('input-nilai.siswa');
    Route::post('/nilai/store', [TeacherController::class, 'storeNilai'])->name('nilai.store');
    
    // Rekap Nilai
    Route::get('/rekap-nilai', [TeacherController::class, 'rekapNilai'])->name('rekap-nilai');
    Route::post('/rekap-nilai/detail', [TeacherController::class, 'rekapNilaiDetail'])->name('rekap-nilai.detail');
});

// ==================== PARENT ROUTES ====================
// Parent Login (Tanpa Auth)
Route::get('/parent/login', [ParentAuthController::class, 'showLoginForm'])->name('parent.login');
Route::post('/parent/login', [ParentAuthController::class, 'login'])->name('parent.login.submit');
Route::post('/parent/logout', [ParentAuthController::class, 'logout'])->name('parent.logout');

// Parent Dashboard & Features (Dengan Auth)
Route::middleware(['auth', 'role:orangtua'])->prefix('parent')->name('parent.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [ParentController::class, 'dashboard'])->name('dashboard');
    
    // View Grades
    Route::get('/grades', [ParentController::class, 'viewGrades'])->name('grades');
    Route::get('/grades/{subjectId}', [ParentController::class, 'viewGradeDetail'])->name('grades.detail');
    
    // Academic Progress
    Route::get('/progress', [ParentController::class, 'academicProgress'])->name('progress');
});

// ==================== ADMIN ROUTES ====================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Users Management
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/users/create', [AdminController::class, 'createUser'])->name('users.create');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{id}/edit', [AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{id}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('users.delete');
    
    // Students Management
    Route::get('/students', [AdminController::class, 'students'])->name('students');
    Route::get('/students/create', [AdminController::class, 'createStudent'])->name('students.create');
    Route::post('/students', [AdminController::class, 'storeStudent'])->name('students.store');
    Route::get('/students/{id}/edit', [AdminController::class, 'editStudent'])->name('students.edit');
    Route::put('/students/{id}', [AdminController::class, 'updateStudent'])->name('students.update');
    Route::delete('/students/{id}', [AdminController::class, 'deleteStudent'])->name('students.delete');
    
    // Subjects Management
    Route::get('/subjects', [AdminController::class, 'subjects'])->name('subjects');
    Route::get('/subjects/create', [AdminController::class, 'createSubject'])->name('subjects.create');
    Route::post('/subjects', [AdminController::class, 'storeSubject'])->name('subjects.store');
    Route::get('/subjects/{id}/edit', [AdminController::class, 'editSubject'])->name('subjects.edit');
    Route::put('/subjects/{id}', [AdminController::class, 'updateSubject'])->name('subjects.update');
    Route::delete('/subjects/{id}', [AdminController::class, 'deleteSubject'])->name('subjects.delete');
    
    // Academic Years Management
    Route::get('/academic-years', [AdminController::class, 'academicYears'])->name('academic-years');
    Route::post('/academic-years/{id}/activate', [AdminController::class, 'activateAcademicYear'])->name('academic-years.activate');
});

// ==================== TEACHER ROUTES ====================
Route::middleware(['auth', 'role:guru'])->prefix('teacher')->name('teacher.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [TeacherController::class, 'dashboard'])->name('dashboard');
    
    // Subjects
    Route::get('/subjects', [TeacherController::class, 'subjects'])->name('subjects');
    
    // Input Nilai
    Route::get('/input-nilai', [TeacherController::class, 'inputNilai'])->name('input-nilai');
    Route::post('/input-nilai/siswa', [TeacherController::class, 'inputNilaiSiswa'])->name('input-nilai.siswa');
    Route::post('/nilai/store', [TeacherController::class, 'storeNilai'])->name('nilai.store');
    
    // Rekap Nilai
    Route::get('/rekap-nilai', [TeacherController::class, 'rekapNilai'])->name('rekap-nilai');
    Route::post('/rekap-nilai/detail', [TeacherController::class, 'rekapNilaiDetail'])->name('rekap-nilai.detail');
});

// ==================== PARENT ROUTES ====================
// Parent Login (Tanpa Auth)
Route::get('/parent/login', [ParentAuthController::class, 'showLoginForm'])->name('parent.login');
Route::post('/parent/login', [ParentAuthController::class, 'login'])->name('parent.login.submit');
Route::post('/parent/logout', [ParentAuthController::class, 'logout'])->name('parent.logout');

// Parent Dashboard & Features (Dengan Auth)
Route::middleware(['auth', 'role:orangtua'])->prefix('parent')->name('parent.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [ParentController::class, 'dashboard'])->name('dashboard');
    
    // View Grades
    Route::get('/grades', [ParentController::class, 'viewGrades'])->name('grades');
    Route::get('/grades/{subjectId}', [ParentController::class, 'viewGradeDetail'])->name('grades.detail');
    
    // Academic Progress
    Route::get('/progress', [ParentController::class, 'academicProgress'])->name('progress');
});