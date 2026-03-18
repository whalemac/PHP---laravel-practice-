<?php

use App\Http\Controllers\SubmissionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect root to submissions list
Route::get('/', function () {
    return redirect()->route('submissions.index');
});

// Resource routes for submissions (index, create, store, edit, update, destroy)
Route::resource('submissions', SubmissionController::class)
    ->except(['show']);