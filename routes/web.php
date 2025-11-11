<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\SchoolTimetableController;

// Route::get('/', function () {
//     return view('welcome');
// });

// use App\Http\Controllers\SchoolTimetable;




// use App\Http\Controllers\SchoolTimetableController;

// Route::get('/', [SchoolTimetable::class, 'index'])->name('timetables.index');
// Route::post('/timetables/save', [SchoolTimetable::class, 'store'])->name('timetables.store');
// Route::get('/timetables/get/{id}', [SchoolTimetable::class, 'get'])->name('timetables.get');
// Route::delete('/timetables/delete/{id}', [SchoolTimetable::class, 'delete'])->name('timetables.delete');







// Show timetable list
Route::get('/', [SchoolTimetableController::class, 'index'])->name('timetables.index');

// Create or update timetable
Route::post('/timetables/save', [SchoolTimetableController::class, 'save'])->name('timetables.save');

// Get timetable by ID (for modal edit)
Route::get('/timetables/get/{id}', [SchoolTimetableController::class, 'get'])->name('timetables.get');

// Delete timetable
Route::delete('/timetables/delete/{id}', [SchoolTimetableController::class, 'delete'])->name('timetables.delete');




