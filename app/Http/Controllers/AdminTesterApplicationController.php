<?php

namespace App\Http\Controllers;

use App\Models\TesterApplication;
use App\Mail\TesterApplicationStatusUpdated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AdminTesterApplicationController extends Controller
{
    public function index(Request $request)
    {
        $query = TesterApplication::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('player_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && in_array($request->status, ['0', '1', '2', '3'], true)) {
            $query->where('status', $request->status);
        }

        $applications = $query->latest()
            ->paginate(15)
            ->withQueryString();

        $totalCount = TesterApplication::count();
        $pendingCount = TesterApplication::where('status', 0)->count();
        $reviewingCount = TesterApplication::where('status', 1)->count();
        $acceptedCount = TesterApplication::where('status', 2)->count();

        return view('admin.testers.index', compact(
            'applications',
            'totalCount',
            'pendingCount',
            'reviewingCount',
            'acceptedCount'
        ));
    }

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => ['required', 'integer', 'in:0,1,2,3'],
        ]);

        $application = TesterApplication::findOrFail($id);
        $oldStatus = (int) $application->status;

        $application->update($validated);

        if (
            $oldStatus !== (int) $application->status &&
            in_array((int) $application->status, [2, 3], true)
        ) {
            Mail::to($application->email)
                ->send(new TesterApplicationStatusUpdated($application));
        }

        return redirect()
            ->route('admin.testers.show', $application->id)
            ->with('success', '応募状況を更新しました。');
    }

    public function export()
    {
        $applications = TesterApplication::latest()->get();

        $statusLabels = [
            0 => '未確認',
            1 => '確認中',
            2 => '採用',
            3 => '不採用',
        ];

        return response()->streamDownload(function () use ($applications, $statusLabels) {
            $output = fopen('php://output', 'w');

            // Excelで日本語が文字化けしにくいようにBOMを付ける
            fwrite($output, "\xEF\xBB\xBF");

            fputcsv($output, [
                '応募ID',
                'お名前',
                'メールアドレス',
                'プレイヤー名',
                'プレイ環境',
                'ゲーム経験',
                '応募理由',
                '応募状況',
                '応募日時',
            ]);

            foreach ($applications as $application) {
                fputcsv($output, [
                    $application->id,
                    $application->name,
                    $application->email,
                    $application->player_name,
                    $application->platform,
                    $application->experience,
                    $application->reason,
                    $statusLabels[(int) $application->status] ?? '不明',
                    $application->created_at?->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($output);
        }, 'tester-applications-' . date('Ymd-His') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function destroy($id)
    {
        $application = TesterApplication::findOrFail($id);
        $application->delete();

        return redirect()
            ->route('admin.testers.index')
            ->with('success', '応募情報を削除しました。');
    }
}