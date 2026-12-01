
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminReportController;

// ホームページ
Route::view('/', 'home')->name('home');

// バグ報告フォーム
Route::get('/reports/create', [ReportController::class, 'create'])
    ->name('reports.create');

// バグ報告送信
Route::post('/reports', [ReportController::class, 'store'])
    ->name('reports.store');

// 送信完了
Route::get('/reports/complete', [ReportController::class, 'complete'])
    ->name('reports.complete');

// 管理者ログイン
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login.submit');

// ログアウト
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('admin.logout');

// 管理者専用ページ
Route::middleware('auth')->group(function () {

    // バグ報告一覧
    Route::get('/admin', [AdminReportController::class, 'index'])
        ->name('admin.dashboard');

    // 対応状況変更
    Route::patch('/admin/reports/{id}/status', [AdminReportController::class, 'updateStatus'])
        ->name('admin.reports.status');

    // バグ報告削除
    Route::delete('/admin/reports/{id}', [AdminReportController::class, 'destroy'])
        ->name('admin.reports.destroy');
});
