<?php
use App\Http\Controllers\StaffController;
use App\Http\Controllers\SupportTicketController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\TicketCategoryController;
use App\Http\Controllers\ParentController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', function () {
    return redirect('/departments');
});


// =====================
// Department Routes
// =====================

Route::get('/departments', [DepartmentController::class, 'index'])
    ->name('departments.index');

Route::get('/departments/create', [DepartmentController::class, 'create'])
    ->name('departments.create');

Route::post('/departments', [DepartmentController::class, 'store'])
    ->name('departments.store');

Route::get('/departments/{id}/edit', [DepartmentController::class, 'edit'])
    ->name('departments.edit');

Route::put('/departments/{id}', [DepartmentController::class, 'update'])
    ->name('departments.update');

Route::delete('/departments/{id}', [DepartmentController::class, 'destroy'])
    ->name('departments.destroy');


// =====================
// Ticket Category Routes
// =====================

Route::get('/categories', [TicketCategoryController::class, 'index'])
    ->name('categories.index');

Route::get('/categories/create', [TicketCategoryController::class, 'create'])
    ->name('categories.create');

Route::post('/categories', [TicketCategoryController::class, 'store'])
    ->name('categories.store');

Route::get('/categories/{id}/edit', [TicketCategoryController::class, 'edit'])
    ->name('categories.edit');

Route::put('/categories/{id}', [TicketCategoryController::class, 'update'])
    ->name('categories.update');

Route::delete('/categories/{id}', [TicketCategoryController::class, 'destroy'])
    ->name('categories.destroy');

    // =====================
// Student Routes
// =====================

Route::get('/students', [StudentController::class,'index'])
    ->name('students.index');

Route::get('/students/create', [StudentController::class,'create'])
    ->name('students.create');

Route::post('/students', [StudentController::class,'store'])
    ->name('students.store');

Route::get('/students/{id}/edit', [StudentController::class,'edit'])
    ->name('students.edit');

Route::put('/students/{id}', [StudentController::class,'update'])
    ->name('students.update');

Route::delete('/students/{id}', [StudentController::class,'destroy'])
    ->name('students.destroy');

    // ===============================
// Support Ticket Routes
// ===============================

Route::get('/tickets', [SupportTicketController::class, 'index'])
    ->name('tickets.index');

Route::get('/tickets/create', [SupportTicketController::class, 'create'])
    ->name('tickets.create');

Route::post('/tickets', [SupportTicketController::class, 'store'])
    ->name('tickets.store');

Route::get('/tickets/{id}/edit', [SupportTicketController::class, 'edit'])
    ->name('tickets.edit');

Route::put('/tickets/{id}', [SupportTicketController::class, 'update'])
    ->name('tickets.update');

Route::delete('/tickets/{id}', [SupportTicketController::class, 'destroy'])
    ->name('tickets.destroy');

Route::put('/tickets/{id}/status',
 [SupportTicketController::class, 'updateStatus'])
    ->name('tickets.status');

// =====================
// Parent Routes
// =====================

Route::get('/parents', [ParentController::class, 'index'])
    ->name('parents.index');

Route::get('/parents/create', [ParentController::class, 'create'])
    ->name('parents.create');

Route::post('/parents', [ParentController::class, 'store'])
    ->name('parents.store');

Route::get('/parents/{id}/edit', [ParentController::class, 'edit'])
    ->name('parents.edit');

Route::put('/parents/{id}', [ParentController::class, 'update'])
    ->name('parents.update');

Route::delete('/parents/{id}', [ParentController::class, 'destroy'])
    ->name('parents.destroy');

    // =====================
// Staff Routes
// =====================

Route::get('/staff', [StaffController::class, 'index'])
    ->name('staff.index');

Route::get('/staff/create', [StaffController::class, 'create'])
    ->name('staff.create');

Route::post('/staff', [StaffController::class, 'store'])
    ->name('staff.store');

Route::get('/staff/{id}/edit', [StaffController::class, 'edit'])
    ->name('staff.edit');

Route::put('/staff/{id}', [StaffController::class, 'update'])
    ->name('staff.update');

Route::delete('/staff/{id}', [StaffController::class, 'destroy'])
    ->name('staff.destroy');