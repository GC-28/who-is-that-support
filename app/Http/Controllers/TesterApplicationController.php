<?php

namespace App\Http\Controllers;

use App\Models\TesterApplication;
use App\Mail\TesterApplicationReceived;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class TesterApplicationController extends Controller
{
    // テスター応募フォーム
    public function create()
    {
        return view('testers.create');
    }

    // テスター応募を保存してメール送信
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'player_name' => ['required', 'string', 'max:50'],
            'platform' => ['required', 'string', 'max:100'],
            'experience' => ['required', 'string', 'max:100'],
            'reason' => ['required', 'string', 'max:2000'],
            'agreement' => ['accepted'],
        ], [
            'name.required' => 'お名前を入力してください。',
            'email.required' => 'メールアドレスを入力してください。',
            'email.email' => '正しいメールアドレスを入力してください。',
            'player_name.required' => 'プレイヤー名を入力してください。',
            'platform.required' => 'プレイ環境を選択してください。',
            'experience.required' => 'ゲームのプレイ経験を選択してください。',
            'reason.required' => '応募理由を入力してください。',
            'agreement.accepted' => '応募に関する確認事項に同意してください。',
        ]);

        unset($validated['agreement']);

        // 応募情報をデータベースに保存
        $application = TesterApplication::create($validated);

        // 管理者へメール通知
        Mail::to('admin@example.com')
            ->send(new TesterApplicationReceived($application));

        // 応募完了画面へ移動
        return redirect()
            ->route('testers.complete')
            ->with('success', 'テスター応募を受け付けました。');
    }

    // 応募完了画面
    public function complete()
    {
        return view('testers.complete');
    }
}
