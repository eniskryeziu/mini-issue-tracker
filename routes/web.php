<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\IssueController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;


Route::redirect('/', '/projects');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('projects', ProjectController::class);
    Route::post('issues/{issue}/tags/sync', [IssueController::class, 'syncTags']);
    Route::post('issues/{issue}/users/sync', [IssueController::class, 'syncUsers']);
    Route::get('issues/search', [IssueController::class, 'search']);
    Route::resource('tags', TagController::class);
    Route::resource('projects.issues', IssueController::class)->shallow();
    Route::resource('issues.comments', CommentController::class)->only(['index', 'store'])->shallow();
});


require __DIR__ . '/auth.php';
