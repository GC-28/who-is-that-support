<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>送信完了 | Game Support</title>

    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #101827;
            color: white;
            font-family: sans-serif;
        }

        .container {
            width: 90%;
            max-width: 500px;
            padding: 45px 25px;
            background: #1e293b;
            border-radius: 16px;
            text-align: center;
        }

        .icon {
            font-size: 65px;
            color: #4ade80;
        }

        h1 {
            color: #60a5fa;
        }

        p {
            color: #cbd5e1;
            line-height: 1.8;
        }

        a {
            display: inline-block;
            margin-top: 25px;
            padding: 13px 30px;
            border-radius: 8px;
            background: #2563eb;
            color: white;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="icon">✓</div>

    <h1>送信完了！</h1>

    <p>
        バグ報告を受け付けました。<br>
        ご協力ありがとうございます！
    </p>

    <a href="{{ route('reports.create') }}">
        フォームに戻る
    </a>

</div>

</body>
</html>
