<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>バグ報告 | Game Support</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 40px 20px;
            background: #101827;
            color: #ffffff;
            font-family: sans-serif;
        }

        .container {
            max-width: 650px;
            margin: 0 auto;
            padding: 35px;
            background: #1e293b;
            border-radius: 16px;
            border: 1px solid #334155;
        }

        h1 {
            text-align: center;
            color: #60a5fa;
            margin-bottom: 10px;
        }

        .description {
            text-align: center;
            color: #94a3b8;
            margin-bottom: 35px;
        }

        label {
            display: block;
            margin: 20px 0 8px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 13px;
            border-radius: 8px;
            border: 1px solid #475569;
            background: #0f172a;
            color: white;
            font-size: 15px;
        }

        textarea {
            min-height: 150px;
            resize: vertical;
        }

        button {
            width: 100%;
            margin-top: 30px;
            padding: 15px;
            border: none;
            border-radius: 8px;
            background: #2563eb;
            color: white;
            font-size: 17px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #3b82f6;
        }

        .error {
            color: #f87171;
            font-size: 13px;
            margin-top: 5px;
        }

        .alert {
            padding: 12px;
            background: #7f1d1d;
            border-radius: 8px;
            color: #fecaca;
        }

        .required {
            color: #f87171;
        }

        @media (max-width: 600px) {
            .container {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>GAME SUPPORT</h1>

    <p class="description">
        バグ報告・ご意見・改善要望はこちらからお送りください。
    </p>

    @if ($errors->any())
        <div class="alert">
            入力内容を確認してください。
        </div>
    @endif

    <form action="{{ route('reports.store') }}" method="POST">

        @csrf

        <label>プレイヤー名 <span class="required">*</span></label>

        <input
            type="text"
            name="player_name"
            value="{{ old('player_name') }}"
            placeholder="プレイヤー名を入力"
            required
        >

        @error('player_name')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>カテゴリー <span class="required">*</span></label>

        <select name="category_id" required>
            <option value="">カテゴリーを選択してください</option>

            @foreach ($categories as $category)
                <option
                    value="{{ $category->id }}"
                    {{ old('category_id') == $category->id ? 'selected' : '' }}
                >
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        @error('category_id')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>タイトル <span class="required">*</span></label>

        <input
            type="text"
            name="title"
            value="{{ old('title') }}"
            placeholder="例：ゲーム中に画面が止まる"
            required
        >

        @error('title')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>報告内容 <span class="required">*</span></label>

        <textarea
            name="body"
            placeholder="発生した状況や操作方法などを詳しく入力してください。"
            required
        >{{ old('body') }}</textarea>

        @error('body')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit">
            報告を送信する
        </button>

    </form>

</div>

</body>
</html>
