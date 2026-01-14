<?php

use App\Http\Controllers\Api\LoanRequestController;
use App\Http\Controllers\Api\LookupController;
use App\Http\Controllers\Api\ToolController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('/areas', [LookupController::class, 'areas']);
    Route::get('/roles', [LookupController::class, 'roles']);
    Route::get('/tool-types', [LookupController::class, 'toolTypes']);
    Route::get('/servers', [LookupController::class, 'servers']);

    Route::get('/tools', [ToolController::class, 'index']);

    Route::get('/loan-requests', [LoanRequestController::class, 'index']);
    Route::get('/loan-requests/{id}', [LoanRequestController::class, 'show']);
    Route::post('/loan-requests', [LoanRequestController::class, 'store']);
    Route::post('/loan-requests/{id}/submit', [LoanRequestController::class, 'submit']);
    Route::post('/loan-requests/{id}/approve', [LoanRequestController::class, 'approve']);
    Route::post('/loan-requests/{id}/reject', [LoanRequestController::class, 'reject']);
    Route::post('/loan-requests/{id}/availability', [LoanRequestController::class, 'availability']);
    Route::post('/loan-requests/{id}/mark-available', [LoanRequestController::class, 'markAvailable']);
    Route::post('/loan-requests/{id}/mark-unavailable', [LoanRequestController::class, 'markUnavailable']);
    Route::post('/loan-requests/{id}/prepare', [LoanRequestController::class, 'prepare']);
    Route::post('/loan-requests/{id}/mobilize', [LoanRequestController::class, 'mobilize']);
    Route::post('/loan-requests/{id}/return', [LoanRequestController::class, 'returnTool']);
});
