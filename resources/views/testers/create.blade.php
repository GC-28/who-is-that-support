<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>テスター応募 | Who is that?</title>
    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 45px 20px;
            background: #0b1020;
            color: #fff;
            font-family: sans-serif;
        }

        .container {
            max-width: 720px;
            margin: auto;
        }

        .back {
            color: #7dd3fc;
            text-decoration: none;
        }

        h1 {
            margin-top: 30px;
            color: #7dd3fc;
            font-size: 32px;
        }

        .lead {
            color: #b7c7dc;
            line-height: 1.9;
            margin-bottom: 30px;
        }

        .form-card {
            padding: 32px;
            background: #151d35;
            border: 1px solid #293957;
            border-radius: 14px;
        }

        label {
            display: block;
            margin: 22px 0 9px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 13px;
            background: #0b1428;
            color: white;
            border: 1px solid #40516e;
            border-radius: 7px;
            font-size: 15px;
        }

        textarea {
            min-height: 150px;
            resize: vertical;
        }

        .error {
            color: #fca5a5;
            font-size: 13px;
            margin-top: 6px;
        }

        .agreement {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            color: #cbd5e1;
            font-size: 14px;
            line-height: 1.7;
        }

        .agreement input {
            width: auto;
            margin-top: 5px;
        }

        button {
            width: 100%;
            margin-top: 28px;
            padding: 16px;
            border: 0;
            border-radius: 8px;
            background: #16c5d8;
            color: #07131e;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover { background: #67e8f9; }

        @media (max-width: 600px) {
            .form-card { padding: 22px 17px; }
        }
    </style>
</head>
<body>

<div class="container">

    <a href="{{ url('/') }}" class="back">← トップページへ戻る</a>

    <h1>TESTER APPLICATION</h1>

    <p class="lead">
        『Who is that?』のテストプレイに参加してみませんか？<br>
        ゲームの感想や不具合の報告を通じて、一緒にゲームを改善してくれる方を募集しています。
    </p>

    <div class="form-card">

        <form action="{{ route('testers.store') }}" method="POST">
            @csrf

            <label for="name">お名前 *</label>
            <input id="name" name="name" value="{{ old('name') }}" required>
            @error('name') <p class="error">{{ $message }}</p> @enderror

            <label for="email">メールアドレス *</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required>
            @error('email') <p class="error">{{ $message }}</p> @enderror

            <label for="player_name">プレイヤー名 *</label>
            <input id="player_name" name="player_name" value="{{ old('player_name') }}" required>
            @error('player_name') <p class="error">{{ $message }}</p> @enderror

            <label for="platform">プレイ環境 *</label>
            <select id="platform" name="platform" required>
                <option value="">選択してください</option>
                <option value="Windows PC" @selected(old('platform') == 'Windows PC')>Windows PC</option>
                <option value="Mac" @selected(old('platform') == 'Mac')>Mac</option>
                <option value="その他" @selected(old('platform') == 'その他')>その他</option>
            </select>
            @error('platform') <p class="error">{{ $message }}</p> @enderror

            <label for="experience">ゲームのプレイ経験 *</label>
            <select id="experience" name="experience" required>
                <option value="">選択してください</option>
                <option value="よく遊ぶ" @selected(old('experience') == 'よく遊ぶ')>よく遊ぶ</option>
                <option value="たまに遊ぶ" @selected(old('experience') == 'たまに遊ぶ')>たまに遊ぶ</option>
                <option value="あまり遊ばない" @selected(old('experience') == 'あまり遊ばない')>あまり遊ばない</option>
            </select>
            @error('experience') <p class="error">{{ $message }}</p> @enderror

            <label for="reason">応募理由・意気込み *</label>
            <textarea id="reason" name="reason" maxlength="2000" required>{{ old('reason') }}</textarea>
            @error('reason') <p class="error">{{ $message }}</p> @enderror

            <label class="agreement">
                <input type="checkbox" name="agreement" value="1" required @checked(old('agreement'))>
                <span>応募に必要な連絡のため、入力した情報が開発者に送信されることに同意します。</span>
            </label>
            @error('agreement') <p class="error">{{ $message }}</p> @enderror

            <button type="submit">テスターに応募する →</button>

        </form>

    </div>
</div>

</body>
</html>