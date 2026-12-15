<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>テスター応募管理 | Who is that?</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 35px 20px;
            background: #0f172a;
            color: #e2e8f0;
            font-family: Arial, sans-serif;
        }

        .container {
            max-width: 1250px;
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

        h1 { margin: 0; font-size: 28px; }

        .back-link {
            color: #22d3ee;
            text-decoration: none;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }

        .stat-card {
            padding: 22px;
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 12px;
        }

        .stat-card p {
            margin: 0 0 10px;
            color: #94a3b8;
            font-size: 14px;
        }

        .stat-card strong { font-size: 30px; }

        .search-form {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin: 25px 0;
        }

        input, select, textarea { font: inherit; }

        .search-input, .search-select {
            padding: 12px;
            border: 1px solid #334155;
            border-radius: 8px;
            background: #1e293b;
            color: white;
        }

        .search-input {
            flex: 1;
            min-width: 220px;
        }

        .search-button, .reset-button, .export-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 22px;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
        }

        .search-button {
            background: #06b6d4;
            color: #0f172a;
        }

        .reset-button {
            background: #334155;
            color: white;
        }

        .export-area {
            display: flex;
            justify-content: flex-end;
            margin: 20px 0;
        }

        .export-button {
            background: #047857;
            color: white;
            gap: 8px;
        }

        .export-button:hover {
            background: #059669;
        }

        .message {
            padding: 14px;
            margin-bottom: 20px;
            border-radius: 8px;
            background: #164e63;
            color: #a5f3fc;
        }

        .table-wrap {
            overflow-x: auto;
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 12px;
        }

        table {
            width: 100%;
            min-width: 1150px;
            border-collapse: collapse;
        }

        th, td {
            padding: 16px;
            border-bottom: 1px solid #334155;
            text-align: left;
            vertical-align: middle;
            font-size: 14px;
        }

        th {
            background: #172033;
            color: #94a3b8;
            white-space: nowrap;
        }

        td { line-height: 1.6; }

        .status-select {
            padding: 9px;
            border: 1px solid #475569;
            border-radius: 6px;
            background: #0f172a;
            color: white;
        }

        .update-button {
            margin-top: 8px;
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            background: #0891b2;
            color: white;
            cursor: pointer;
        }

        .detail-button {
            display: inline-block;
            margin-bottom: 8px;
            padding: 8px 13px;
            border-radius: 6px;
            background: #0e7490;
            color: white;
            text-decoration: none;
            white-space: nowrap;
        }

        .delete-button {
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            background: #991b1b;
            color: white;
            cursor: pointer;
        }

        .empty {
            padding: 45px;
            text-align: center;
            color: #94a3b8;
        }

        .pagination { margin-top: 25px; }

        .pagination nav {
            display: flex;
            justify-content: center;
        }

        .pagination nav div {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .pagination a, .pagination span {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 6px;
            background: #1e293b;
            color: #22d3ee;
            text-decoration: none;
        }

        @media (max-width: 750px) {
            .stats { grid-template-columns: repeat(2, 1fr); }
            h1 { font-size: 23px; }

            .export-area {
                justify-content: stretch;
            }

            .export-button {
                width: 100%;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <div class="header">
        <h1>テスター応募管理</h1>
        <a href="{{ route('admin.dashboard') }}" class="back-link">
            ← 管理画面に戻る
        </a>
    </div>

    @if (session('success'))
        <div class="message">{{ session('success') }}</div>
    @endif

    <div class="stats">
        <div class="stat-card">
            <p>総応募数</p>
            <strong>{{ $totalCount }}</strong>
        </div>

        <div class="stat-card">
            <p>未確認</p>
            <strong>{{ $pendingCount }}</strong>
        </div>

        <div class="stat-card">
            <p>確認中</p>
            <strong>{{ $reviewingCount }}</strong>
        </div>

        <div class="stat-card">
            <p>採用済み</p>
            <strong>{{ $acceptedCount }}</strong>
        </div>
    </div>

    <form method="GET"
          action="{{ route('admin.testers.index') }}"
          class="search-form">

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="名前・メール・プレイヤー名で検索"
            class="search-input"
        >

        <select name="status" class="search-select">
            <option value="">すべての応募状況</option>
            <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>未確認</option>
            <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>確認中</option>
            <option value="2" {{ request('status') === '2' ? 'selected' : '' }}>採用</option>
            <option value="3" {{ request('status') === '3' ? 'selected' : '' }}>不採用</option>
        </select>

        <button type="submit" class="search-button">検索</button>

        <a href="{{ route('admin.testers.index') }}" class="reset-button">
            リセット
        </a>
    </form>

    <!-- CSVダウンロード -->
    <div class="export-area">
        <a href="{{ route('admin.testers.export') }}" class="export-button">
            ↓ CSVダウンロード
        </a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>応募者名</th>
                    <th>メールアドレス</th>
                    <th>プレイヤー名</th>
                    <th>プレイ環境</th>
                    <th>経験</th>
                    <th>応募日時</th>
                    <th>応募状況</th>
                    <th>操作</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($applications as $application)
                    <tr>
                        <td>{{ $application->id }}</td>
                        <td>{{ $application->name }}</td>
                        <td>{{ $application->email }}</td>
                        <td>{{ $application->player_name }}</td>
                        <td>{{ $application->platform }}</td>
                        <td>{{ $application->experience }}</td>
                        <td>{{ $application->created_at->format('Y/m/d H:i') }}</td>

                        <td>
                            <form method="POST"
                                  action="{{ route('admin.testers.status', $application->id) }}">
                                @csrf
                                @method('PATCH')

                                <select name="status" class="status-select">
                                    <option value="0" {{ $application->status == 0 ? 'selected' : '' }}>未確認</option>
                                    <option value="1" {{ $application->status == 1 ? 'selected' : '' }}>確認中</option>
                                    <option value="2" {{ $application->status == 2 ? 'selected' : '' }}>採用</option>
                                    <option value="3" {{ $application->status == 3 ? 'selected' : '' }}>不採用</option>
                                </select>

                                <button type="submit" class="update-button">
                                    更新
                                </button>
                            </form>
                        </td>

                        <td>
                            <a href="{{ route('admin.testers.show', $application->id) }}"
                               class="detail-button">
                                詳細を見る
                            </a>

                            <form method="POST"
                                  action="{{ route('admin.testers.destroy', $application->id) }}"
                                  onsubmit="return confirm('この応募情報を削除しますか？');">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="delete-button">
                                    削除
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="empty">
                            該当する応募者はいません。
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $applications->links() }}
    </div>

</div>
</body>
</html>
