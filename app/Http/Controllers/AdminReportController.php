<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Report;

class AdminReportController extends Controller
{
    // バグ報告一覧
    public function index()
    {
        $reports = Report::with('category')
            ->latest()
            ->get();

        // Collectionで件数を集計
        $totalCount = $reports->count();
        $pendingCount = $reports->where('status', 0)->count();
        $completedCount = $reports->where('status', 1)->count();

        return view('admin.dashboard', compact(
            'reports',
            'totalCount',
            'pendingCount',
            'completedCount'
        ));
    }

    // 対応状況の変更
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => ['required', 'integer', 'in:0,1'],
        ]);

        $report = Report::findOrFail($id);
        $report->status = $validated['status'];
        $report->save();

        return redirect()
            ->route('admin.dashboard')
            ->with('success', '対応状況を変更しました。');
    }

    // バグ報告の削除
    public function destroy($id)
    {
        $report = Report::findOrFail($id);
        $report->delete();

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'バグ報告を削除しました。');
    }
}
