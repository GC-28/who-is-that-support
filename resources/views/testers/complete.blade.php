<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>応募完了 | Who is that?</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            background: #0b1020;
            color: white;
            font-family: sans-serif;
        }

        .complete-card {
            width: 100%;
            max-width: 600px;
            padding: 55px 30px;
            text-align: center;
            background: #151d35;
            border: 1px solid #293957;
            border-radius: 16px;
        }

        .icon {
            font-size: 55px;
            color: #67e8f9;
        }

        h1 {
            color: #7dd3fc;
            font-size: 28px;
        }

        p {
            color: #cbd5e1;
            line-height: 2;
        }

        a {
            display: inline-block;
            margin-top: 25px;
            padding: 14px 28px;
            border-radius: 8px;
            background: #16c5d8;
            color: #07131e;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover { background: #67e8f9; }
    </style>
</head>
<body>

<div class="complete-card">
    <div class="icon">✓</div>

    <h1>APPLICATION COMPLETE</h1>

    <p>
        テスターへのご応募ありがとうございます。<br>
        応募内容を正常に受け付けました。<br>
        内容を確認後、必要に応じてご連絡いたします。
    </p>

    <a href="{{ url('/') }}">トップページへ戻る</a>
</div>

</body>
</html>