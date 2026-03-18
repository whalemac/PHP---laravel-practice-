<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubmissionController;

Route::get('/', function () {
    return redirect()->route('submissions.index');
});

Route::resource('submissions', SubmissionController::class);
