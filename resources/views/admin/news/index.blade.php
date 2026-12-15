<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEWS管理 | Who is that?</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 40px 20px;
            background: #101827;
            color: #f4f7fb;
            font-family: sans-serif;
        }
        .container { max-width: 1000px; margin: auto; }
        h1 { margin-bottom: 8px; }
        .sub { color: #9ba9bc; margin-bottom: 30px; }
        a { color: #55d6e8; text-decoration: none; }
        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }
        .button {
            display: inline-block;
            padding: 11px 18px;
            border-radius: 7px;
            background: #18b8cb;
            color: #07151d;
            font-weight: bold;
        }
        .news {
            background: #1b293c;
            border: 1px solid #314157;
            border-radius: 10px;
            padding: 22px;
            margin-bottom: 15px;
        }
        .news h2 { margin: 0 0 12px; font-size: 20px; }
        .meta { color: #9ba9bc; font-size: 13px; }
        .body {
            white-space: pre-wrap;
            line-height: 1.7;
            margin: 15px 0;
        }
        .actions { display: flex; gap: 15px; align-items: center; }
        button {
            border: 0;
            background: none;
            color: #ff8585;
            cursor: pointer;
            font-size: 14px;
        }
        .success {
            padding: 13px;
            margin-bottom: 20px;
            background: #164b43;
            border-radius: 7px;
        }
        .empty { color: #9ba9bc; padding: 30px 0; }
    </style>
</head>
<body>
<div class="container">
    <div class="top">
        <div>
            <h1>NEWS管理</h1>
            <p class="sub">お知らせの投稿・編集・公開設定</p>
        </div>
        <a class="button" href="{{ route('admin.news.create') }}">＋ NEWSを新規投稿</a>
    </div>

    <p><a href="{{ route('admin.dashboard') }}">← バグ報告管理へ戻る</a></p>

    @if (session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @forelse ($newsList as $news)
        <div class="news">
            <h2>{{ $news->title }}</h2>

            <div class="meta">
                投稿日：
                {{ $news->published_at ? $news->published_at->format('Y年m月d日') : '未設定' }}
                ／
                {{ $news->is_published ? '公開中' : '非公開' }}
            </div>

            <div class="body">{{ $news->body }}</div>

            <div class="actions">
                <a href="{{ route('admin.news.edit', $news->id) }}">編集する</a>

                <form method="POST"
                      action="{{ route('admin.news.destroy', $news->id) }}"
                      onsubmit="return confirm('このNEWSを削除しますか？');">
                    @csrf
                    @method('DELETE')
                    <button type="submit">削除する</button>
                </form>
            </div>
        </div>
    @empty
        <p class="empty">まだNEWSは登録されていません。</p>
    @endforelse
</div>
</body>
</html>