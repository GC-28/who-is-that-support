<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>応募者詳細 | Who is that?</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 40px 20px;
            background: #0f172a;
            color: #e2e8f0;
            font-family: Arial, sans-serif;
        }

        .container {
            max-width: 850px;
            margin: 0 auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 30px;
        }

        h1 {
            margin: 0;
            font-size: 28px;
        }

        .back {
            color: #22d3ee;
            text-decoration: none;
        }

        .card {
            padding: 30px;
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 14px;
        }

        .item {
            padding: 18px 0;
            border-bottom: 1px solid #334155;
        }

        .item:last-child {
            border-bottom: none;
        }

        .label {
            display: block;
            margin-bottom: 9px;
            color: #94a3b8;
            font-size: 13px;
        }

        .value {
            font-size: 16px;
            line-height: 1.8;
            overflow-wrap: anywhere;
        }

        .reason {
            white-space: pre-wrap;
        }

        .status {
            display: inline-block;
            padding: 6px 13px;
            border-radius: 20px;
            background: #164e63;
            color: #a5f3fc;
            font-size: 14px;
        }

        .success {
            margin-bottom: 20px;
            padding: 14px 18px;
            border: 1px solid #0e7490;
            border-radius: 8px;
            background: #164e63;
            color: #a5f3fc;
        }

        .status-form {
            margin-top: 30px;
            padding: 24px;
            border: 1px solid #334155;
            border-radius: 12px;
            background: #0f172a;
        }

        .status-form h2 {
            margin: 0 0 18px;
            font-size: 19px;
        }

        select {
            width: 100%;
            padding: 13px;
            border: 1px solid #475569;
            border-radius: 7px;
            background: #1e293b;
            color: #e2e8f0;
            font-size: 15px;
        }

        button {
            width: 100%;
            margin-top: 15px;
            padding: 13px;
            border: none;
            border-radius: 7px;
            background: #0891b2;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #06b6d4;
        }

        .note {
            margin-top: 12px;
            color: #94a3b8;
            font-size: 12px;
            line-height: 1.7;
        }

        @media (max-width: 600px) {
            .card {
                padding: 20px;
            }

            h1 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <div class="header">
        <h1>応募者詳細</h1>

        <a href="{{ route('admin.testers.index') }}" class="back">
            ← 応募者一覧に戻る
        </a>
    </div>

    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">

        <div class="item">
            <span class="label">応募ID</span>
            <div class="value">#{{ $application->id }}</div>
        </div>

        <div class="item">
            <span class="label">お名前</span>
            <div class="value">{{ $application->name }}</div>
        </div>

        <div class="item">
            <span class="label">メールアドレス</span>
            <div class="value">{{ $application->email }}</div>
        </div>

        <div class="item">
            <span class="label">プレイヤー名</span>
            <div class="value">{{ $application->player_name }}</div>
        </div>

        <div class="item">
            <span class="label">プレイ環境</span>
            <div class="value">{{ $application->platform }}</div>
        </div>

        <div class="item">
            <span class="label">ゲーム経験</span>
            <div class="value">{{ $application->experience }}</div>
        </div>

        <div class="item">
            <span class="label">応募理由</span>
            <div class="value reason">{{ $application->reason }}</div>
        </div>

        <div class="item">
            <span class="label">応募日時</span>
            <div class="value">
                {{ $application->created_at->format('Y年m月d日 H:i') }}
            </div>
        </div>

        <div class="item">
            <span class="label">現在の応募状況</span>
            <div class="value">
                <span class="status">
                    @switch((int) $application->status)
                        @case(0)
                            未確認
                            @break
                        @case(1)
                            確認中
                            @break
                        @case(2)
                            採用
                            @break
                        @case(3)
                            不採用
                            @break
                        @default
                            不明
                    @endswitch
                </span>
            </div>
        </div>

        <div class="status-form">
            <h2>応募状況を変更する</h2>

            <form action="{{ route('admin.testers.status', $application->id) }}" method="POST">
                @csrf
                @method('PATCH')

                <label class="label" for="status">新しい応募状況</label>

                <select name="status" id="status" required>
                    <option value="0" {{ (int) $application->status === 0 ? 'selected' : '' }}>
                        未確認
                    </option>
                    <option value="1" {{ (int) $application->status === 1 ? 'selected' : '' }}>
                        確認中
                    </option>
                    <option value="2" {{ (int) $application->status === 2 ? 'selected' : '' }}>
                        採用
                    </option>
                    <option value="3" {{ (int) $application->status === 3 ? 'selected' : '' }}>
                        不採用
                    </option>
                </select>

                <button type="submit">応募状況を更新する</button>

                <p class="note">
                    ※ 採用または不採用に変更すると、応募者に結果通知メールが送信されます。
                </p>
            </form>
        </div>

    </div>

</div>
</body>
</html>