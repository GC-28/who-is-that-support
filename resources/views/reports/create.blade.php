<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お問い合わせ | Who is that?</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #0b1729;
            color: #e2edf7;
            font-family: "Noto Sans JP", "Yu Gothic", sans-serif;
        }

        .top-bar {
            height: 4px;
            background: linear-gradient(90deg, #38bdf8, #67e8f9, #38bdf8);
        }

        .header {
            background: #101f33;
            border-bottom: 1px solid rgba(135, 204, 242, .18);
        }

        .header-inner {
            max-width: 1120px;
            min-height: 76px;
            margin: auto;
            padding: 12px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: inline-flex;
            align-items: center;
            text-decoration: none;
        }

        .logo img {
            display: block;
            width: auto;
            max-width: 220px;
            height: 44px;
            object-fit: contain;
        }

        .header-label {
            color: #8ba6bd;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .main {
            max-width: 850px;
            margin: 60px auto;
            padding: 0 20px;
        }

        .page-heading {
            text-align: center;
            margin-bottom: 38px;
        }

        .en {
            color: #67c9f5;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 4px;
        }

        h1 {
            margin: 13px 0;
            color: #fff;
            font-size: 32px;
            letter-spacing: 2px;
        }

        .heading-description {
            color: #a9bdcf;
            font-size: 14px;
            line-height: 1.9;
        }

        .form-card {
            padding: 45px 55px;
            background: #12243a;
            border: 1px solid rgba(135, 204, 242, .2);
            border-radius: 14px;
            box-shadow: 0 12px 40px rgba(0, 0, 0, .2);
        }

        .notice {
            margin-bottom: 30px;
            padding: 17px 20px;
            background: rgba(56, 189, 248, .08);
            border-left: 4px solid #38bdf8;
            border-radius: 5px;
            color: #b8ccdd;
            font-size: 13px;
            line-height: 1.9;
        }

        .notice strong { color: #7dd3fc; }

        .form-group { margin-bottom: 27px; }

        label {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
            color: #d7e7f5;
            font-size: 14px;
            font-weight: 700;
        }

        .required {
            padding: 3px 7px;
            border-radius: 3px;
            background: rgba(56, 189, 248, .12);
            color: #7dd3fc;
            font-size: 10px;
        }

        input, select, textarea {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #344b63;
            border-radius: 7px;
            outline: none;
            background: #0c1b2d;
            color: #e2edf7;
            font-family: inherit;
            font-size: 14px;
            transition: .2s;
        }

        input, select { height: 50px; }

        textarea {
            min-height: 130px;
            resize: vertical;
            line-height: 1.8;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #38bdf8;
            background: #10243a;
            box-shadow: 0 0 0 3px rgba(56, 189, 248, .12);
        }

        input::placeholder, textarea::placeholder {
            color: #71869b;
        }

        select option {
            background: #12243a;
            color: #e2edf7;
        }

        input[type="datetime-local"] {
            color-scheme: dark;
        }

        .field-description {
            margin-top: 7px;
            color: #8299ad;
            font-size: 11px;
            line-height: 1.7;
        }

        .error {
            margin-top: 7px;
            color: #fca5a5;
            font-size: 12px;
        }

        .alert {
            margin-bottom: 25px;
            padding: 15px 18px;
            border: 1px solid rgba(248, 113, 113, .35);
            border-radius: 7px;
            background: rgba(127, 29, 29, .2);
            color: #fca5a5;
            font-size: 13px;
        }

        .section-title {
            margin: 38px 0 24px;
            padding-bottom: 12px;
            border-bottom: 1px solid rgba(135, 204, 242, .22);
            color: #7dd3fc;
            font-size: 17px;
            font-weight: bold;
        }

        .submit-area {
            margin-top: 38px;
            text-align: center;
        }

        .submit-button {
            width: 100%;
            max-width: 360px;
            min-height: 56px;
            border: 1px solid rgba(125, 211, 252, .35);
            border-radius: 7px;
            background: linear-gradient(100deg, #087eaa, #0891b2);
            box-shadow: 0 5px 18px rgba(8, 145, 178, .2);
            color: white;
            font-size: 15px;
            font-weight: bold;
            letter-spacing: 1px;
            cursor: pointer;
            transition: .2s;
        }

        .submit-button:hover {
            transform: translateY(-2px);
            background: linear-gradient(100deg, #0891b2, #06b6d4);
            box-shadow: 0 8px 22px rgba(8, 145, 178, .3);
        }

        .back-link {
            display: inline-block;
            margin-top: 25px;
            color: #91a9bd;
            font-size: 12px;
            text-decoration: none;
        }

        .back-link:hover {
            color: #7dd3fc;
            text-decoration: underline;
        }

        footer {
            padding: 28px 15px;
            border-top: 1px solid rgba(135, 204, 242, .13);
            color: #71869b;
            font-size: 11px;
            text-align: center;
        }

        @media (max-width: 600px) {
            .header-inner {
                min-height: 65px;
                padding: 12px 18px;
            }

            .logo img {
                max-width: 165px;
                height: 35px;
            }

            .header-label {
                font-size: 9px;
                letter-spacing: 1px;
            }

            .main {
                margin: 38px auto;
                padding: 0 14px;
            }

            h1 { font-size: 26px; }

            .form-card { padding: 28px 20px; }

            .heading-description { font-size: 12px; }
        }
    </style>
</head>

<body>

<div class="top-bar"></div>

<header class="header">
    <div class="header-inner">
        <a href="{{ route('home') }}" class="logo">
            <img
                src="{{ asset('assets/images/Logo.png') }}"
                alt="Who is that?"
            >
        </a>

        <span class="header-label">PLAYER SUPPORT</span>
    </div>
</header>

<main class="main">

    <div class="page-heading">
        <div class="en">PLAYER SUPPORT</div>
        <h1>お問い合わせ</h1>
        <p class="heading-description">
            ゲームに関する不具合やご意見・ご要望を受け付けています。<br>
            以下のフォームに必要事項を入力して送信してください。
        </p>
    </div>

    <section class="form-card">

        <div class="notice">
            <strong>お問い合わせの前に</strong><br>
            内容をできるだけ詳しく記入していただくと、確認がスムーズになります。<br>
            <span class="required">必須</span> の項目は必ず入力してください。
        </div>

        @if ($errors->any())
            <div class="alert">
                入力内容に誤りがあります。各項目をご確認ください。
            </div>
        @endif

        <form action="{{ route('reports.store') }}" method="POST">
            @csrf

            <div class="section-title">基本情報</div>

            <div class="form-group">
                <label>プレイヤー名 <span class="required">必須</span></label>
                <input
                    type="text"
                    name="player_name"
                    value="{{ old('player_name') }}"
                    placeholder="プレイヤー名を入力してください"
                    required
                >
                @error('player_name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>お問い合わせの種類 <span class="required">必須</span></label>
                <select name="category_id" required>
                    <option value="">お問い合わせの種類を選択してください</option>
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
            </div>

            <div class="form-group">
                <label>件名 <span class="required">必須</span></label>
                <input
                    type="text"
                    name="title"
                    value="{{ old('title') }}"
                    placeholder="お問い合わせの内容を簡潔に入力してください"
                    required
                >
                @error('title')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="section-title">プレイ環境・発生状況</div>

            <div class="form-group">
                <label>プレイ環境 <span class="required">必須</span></label>
                <select name="extra_platform" required>
                    <option value="">プレイ環境を選択してください</option>
                    @foreach (['Windows PC', 'Mac', 'その他'] as $platform)
                        <option value="{{ $platform }}" {{ old('extra_platform') == $platform ? 'selected' : '' }}>
                            {{ $platform }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>発生したゲームモード</label>
                <select name="extra_mode">
                    <option value="">選択してください</option>
                    @foreach ([
                        'Last Man Standing',
                        'Team Rumble',
                        'Back to Basic',
                        'Bombs Away',
                        'Coupon Frenzy',
                        'Team Coupon Frenzy',
                        'Daruma-san ga koronda',
                        'Police and Thief',
                        'Random Deathmatch',
                        'Random',
                        'わからない'
                    ] as $mode)
                        <option value="{{ $mode }}" {{ old('extra_mode') == $mode ? 'selected' : '' }}>
                            {{ $mode }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>不具合が発生した日時</label>
                <input
                    type="datetime-local"
                    name="extra_datetime"
                    value="{{ old('extra_datetime') }}"
                >
            </div>

            <div class="form-group">
                <label>不具合の発生頻度</label>
                <select name="extra_frequency">
                    <option value="">選択してください</option>
                    @foreach ([
                        '毎回発生する',
                        '何度かに1回発生する',
                        '一度だけ発生した',
                        '不定期に発生する'
                    ] as $frequency)
                        <option value="{{ $frequency }}" {{ old('extra_frequency') == $frequency ? 'selected' : '' }}>
                            {{ $frequency }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="section-title">お問い合わせ内容</div>

            <div class="form-group">
                <label>発生するまでの操作手順</label>
                <textarea
                    name="extra_steps"
                    placeholder="例：ゲームを開始して、キャラクターを移動させたときに発生しました。"
                >{{ old('extra_steps') }}</textarea>
            </div>

            <div class="form-group">
                <label>本来どのような動作になると思いましたか？</label>
                <textarea
                    name="extra_expected"
                    placeholder="例：キャラクターが正常に移動すると思いました。"
                >{{ old('extra_expected') }}</textarea>
            </div>

            <div class="form-group">
                <label>実際にはどのような動作になりましたか？</label>
                <textarea
                    name="extra_actual"
                    placeholder="例：キャラクターが動かなくなりました。"
                >{{ old('extra_actual') }}</textarea>
            </div>

            <div class="form-group">
                <label>その他・補足情報</label>
                <textarea
                    name="extra_other"
                    placeholder="その他、開発者に伝えたいことがあれば入力してください。"
                >{{ old('extra_other') }}</textarea>
            </div>

            <div class="form-group">
                <label>お問い合わせの詳細 <span class="required">必須</span></label>
                <textarea
                    name="body"
                    placeholder="お問い合わせ内容を詳しく入力してください。"
                    required
                >{{ old('body') }}</textarea>
                <p class="field-description">
                    ※不具合の場合は、発生した状況や操作手順なども記入してください。
                </p>
                @error('body')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="submit-area">
                <button type="submit" class="submit-button">
                    お問い合わせを送信する
                </button>
                <br>
                <a href="{{ route('home') }}" class="back-link">
                    ← トップページに戻る
                </a>
            </div>

        </form>
    </section>
</main>

<footer>
    © 2026 Who is that? All Rights Reserved.
</footer>

</body>
</html>
