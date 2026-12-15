<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>バグ報告管理 | Who is that?</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #0b1020;
            color: #fff;
            font-family: sans-serif;
        }

        header {
            background: #151d35;
            padding: 22px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        main {
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
        }

        h1 {
            color: #7dd3fc;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin: 30px 0;
        }

        .card, .report {
            background: #151d35;
            padding: 24px;
            border-radius: 14px;
        }

        .card h2 {
            font-size: 15px;
            color: #aab8d0;
        }

        .number {
            font-size: 36px;
            font-weight: bold;
        }

        .report {
            margin-bottom: 20px;
        }

        .report h3 {
            color: #7dd3fc;
        }

        .meta {
            color: #aab8d0;
            font-size: 13px;
        }

        .body {
            white-space: pre-wrap;
            overflow-wrap: anywhere;
            line-height: 1.8;
        }

        button, select {
            padding: 10px 15px;
            border: 0;
            border-radius: 7px;
            cursor: pointer;
        }

        select {
            background: #263452;
            color: white;
        }

        .update {
            background: #0284c7;
            color: white;
        }

        .delete, .logout {
            background: #dc2626;
            color: white;
        }

        .success {
            background: #14532d;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        .news-link,
        .tester-link {
            display: inline-block;
            padding: 12px 22px;
            margin: 15px 8px 10px 0;
            background: #16c5d8;
            color: #07131e;
            text-decoration: none;
            border-radius: 7px;
            font-weight: bold;
            transition: background 0.2s;
        }

        .news-link:hover,
        .tester-link:hover {
            background: #67e8f9;
        }

        .tester-link {
            background: #a78bfa;
        }

        .tester-link:hover {
            background: #c4b5fd;
        }

        @media (max-width: 700px) {
            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<header>
    <strong>WHO IS THAT? 管理者ページ</strong>

    <form action="{{ route('admin.logout') }}" method="POST">
        @csrf
        <button class="logout" type="submit">ログアウト</button>
    </form>
</header>

<main>

    <h1>バグ報告管理</h1>
    <p>プレイヤーから届いた報告を確認・管理できます。</p>

    <a href="{{ route('admin.news.index') }}" class="news-link">
        NEWS管理 →
    </a>

    <a href="{{ route('admin.testers.index') }}" class="tester-link">
        テスター応募管理 →
    </a>

    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="success">
            入力内容を確認してください。
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="cards">

        <div class="card">
            <h2>総報告数</h2>
            <div class="number">{{ $totalCount }}</div>
        </div>

        <div class="card">
            <h2>未対応</h2>
            <div class="number">{{ $pendingCount }}</div>
        </div>

        <div class="card">
            <h2>対応済み</h2>
            <div class="number">{{ $completedCount }}</div>
        </div>

    </div>

    <h2>報告一覧</h2>

    @forelse ($reports as $report)

        <div class="report">

            <h3>{{ $report->title }}</h3>

            <p class="meta">
                報告者：{{ $report->player_name }}
                ／ カテゴリー：{{ $report->category->name ?? '未分類' }}
            </p>

            <p class="body">{{ $report->body }}</p>

            <p>
                現在の状況：
                @if ($report->status == 0)
                    <strong style="color:#fbbf24;">未対応</strong>
                @else
                    <strong style="color:#4ade80;">対応済み</strong>
                @endif
            </p>

            <div class="actions">

                <form action="{{ route('admin.reports.status', $report->id) }}"
                      method="POST">
                    @csrf
                    @method('PATCH')

                    <select name="status">
                        <option value="0" @selected($report->status == 0)>
                            未対応
                        </option>

                        <option value="1" @selected($report->status == 1)>
                            対応済み
                        </option>
                    </select>

                    <button class="update" type="submit">
                        状況を更新
                    </button>
                </form>

                <form action="{{ route('admin.reports.destroy', $report->id) }}"
                      method="POST"
                      onsubmit="return confirm('この報告を削除しますか？');">
                    @csrf
                    @method('DELETE')

                    <button class="delete" type="submit">
                        削除
                    </button>
                </form>

            </div>

        </div>

    @empty

        <div class="report">
            <p>まだバグ報告はありません。</p>
        </div>

    @endforelse

</main>

</body>
</html>