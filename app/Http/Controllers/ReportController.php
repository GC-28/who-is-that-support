<?php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Report;
use App\Mail\ReportAdminMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ReportController extends Controller
{
    // バグ報告フォーム
    public function create()
    {
        $categories = Category::all();

        return view('reports.create', compact('categories'));
    }

    // バグ報告を保存してメール送信
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'player_name' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'body' => 'required|string|max:5000',
        ]);

        // データベースに保存
        $report = Report::create($validated);

        // 管理者へメール送信
        Mail::to('admin@example.com')
            ->send(new ReportAdminMail($report));

        // 完了画面へ移動
        return redirect()
            ->route('reports.complete')
            ->with('success', 'バグ報告を送信しました！');
    }

    // 投稿完了画面
    public function complete()
    {
        return view('reports.complete');
    }
}
