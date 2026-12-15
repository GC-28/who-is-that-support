<?php

use Illuminate\Support\Facades\Route;
use App\Models\News;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\AdminNewsController;
use App\Http\Controllers\TesterApplicationController;
use App\Http\Controllers\AdminTesterApplicationController;
use App\Http\Controllers\AdminTesterApplicationDetailController;

// ホームページ
Route::get('/', function () {
    $newsList = News::where('is_published', true)
        ->where(function ($query) {
            $query->whereNull('published_at')
                ->orWhereDate('published_at', '<=', today());
        })
        ->orderByDesc('published_at')
        ->orderByDesc('created_at')
        ->take(5)
        ->get();

    return view('home', compact('newsList'));
})->name('home');

// バグ報告フォーム
Route::get('/reports/create', [ReportController::class, 'create'])
    ->name('reports.create');

// バグ報告送信
Route::post('/reports', [ReportController::class, 'store'])
    ->name('reports.store');

// バグ報告完了
Route::get('/reports/complete', [ReportController::class, 'complete'])
    ->name('reports.complete');

// テスター応募フォーム
Route::get('/testers/apply', [TesterApplicationController::class, 'create'])
    ->name('testers.create');

// テスター応募送信
Route::post('/testers/apply', [TesterApplicationController::class, 'store'])
    ->name('testers.store');

// テスター応募完了
Route::get('/testers/complete', [TesterApplicationController::class, 'complete'])
    ->name('testers.complete');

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

    // バグ報告の対応状況変更
    Route::patch('/admin/reports/{id}/status', [AdminReportController::class, 'updateStatus'])
        ->name('admin.reports.status');

    // バグ報告削除
    Route::delete('/admin/reports/{id}', [AdminReportController::class, 'destroy'])
        ->name('admin.reports.destroy');

    // NEWS一覧
    Route::get('/admin/news', [AdminNewsController::class, 'index'])
        ->name('admin.news.index');

    // NEWS新規投稿画面
    Route::get('/admin/news/create', [AdminNewsController::class, 'create'])
        ->name('admin.news.create');

    // NEWS投稿
    Route::post('/admin/news', [AdminNewsController::class, 'store'])
        ->name('admin.news.store');

    // NEWS編集画面
    Route::get('/admin/news/{id}/edit', [AdminNewsController::class, 'edit'])
        ->name('admin.news.edit');

    // NEWS更新
    Route::put('/admin/news/{id}', [AdminNewsController::class, 'update'])
        ->name('admin.news.update');

    // NEWS削除
    Route::delete('/admin/news/{id}', [AdminNewsController::class, 'destroy'])
        ->name('admin.news.destroy');

    // テスター応募一覧
    Route::get('/admin/testers', [AdminTesterApplicationController::class, 'index'])
        ->name('admin.testers.index');

    // CSVダウンロード
    Route::get('/admin/testers/export', [AdminTesterApplicationController::class, 'export'])
        ->name('admin.testers.export');

    // テスター応募詳細
    Route::get('/admin/testers/{id}', [AdminTesterApplicationDetailController::class, 'show'])
        ->name('admin.testers.show');

    // テスター応募状況変更
    Route::patch('/admin/testers/{id}/status', [AdminTesterApplicationController::class, 'updateStatus'])
        ->name('admin.testers.status');

    // テスター応募削除
    Route::delete('/admin/testers/{id}', [AdminTesterApplicationController::class, 'destroy'])
        ->name('admin.testers.destroy');
});
