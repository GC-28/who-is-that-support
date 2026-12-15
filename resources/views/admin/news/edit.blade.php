<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEWS編集 | Who is that?</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 40px 20px;
            background: #101827;
            color: #f4f7fb;
            font-family: Arial, sans-serif;
        }
        .container { max-width: 760px; margin: auto; }
        h1 { margin-bottom: 30px; }
        .form-box {
            padding: 30px;
            background: #1b293c;
            border: 1px solid #344256;
            border-radius: 12px;
        }
        label {
            display: block;
            margin: 20px 0 8px;
            font-weight: bold;
        }
        input, textarea, select {
            width: 100%;
            padding: 13px;
            border: 1px solid #45566c;
            border-radius: 6px;
            background: #101827;
            color: white;
            font-size: 15px;
        }
        textarea { min-height: 180px; resize: vertical; }
        .error { color: #ff8793; margin-top: 6px; }
        .buttons { display: flex; gap: 12px; margin-top: 25px; }
        .btn {
            display: inline-block;
            padding: 12px 20px;
            border: 0;
            border-radius: 6px;
            background: #16c5d8;
            color: #07131e;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
        }
        .back { background: #344256; color: white; }
    </style>
</head>
<body>
<div class="container">
    <h1>NEWS 編集</h1>

    <div class="form-box">
        <form action="{{ route('admin.news.update', $news->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label for="title">タイトル</label>
            <input type="text" id="title" name="title"
                   value="{{ old('title', $news->title) }}" required>
            @error('title') <div class="error">{{ $message }}</div> @enderror

            <label for="body">本文</label>
            <textarea id="body" name="body" required>{{ old('body', $news->body) }}</textarea>
            @error('body') <div class="error">{{ $message }}</div> @enderror

            <label for="published_at">公開日</label>
            <input type="date" id="published_at" name="published_at"
                   value="{{ old('published_at', $news->published_at?->format('Y-m-d')) }}">
            @error('published_at') <div class="error">{{ $message }}</div> @enderror

            <label for="is_published">公開設定</label>
            <select id="is_published" name="is_published" required>
                <option value="1" {{ old('is_published', $news->is_published ? '1' : '0') == '1' ? 'selected' : '' }}>公開する</option>
                <option value="0" {{ old('is_published', $news->is_published ? '1' : '0') == '0' ? 'selected' : '' }}>非公開にする</option>
            </select>

            <div class="buttons">
                <button type="submit" class="btn">変更を保存</button>
                <a href="{{ route('admin.news.index') }}" class="btn back">戻る</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>