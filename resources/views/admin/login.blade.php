
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>管理者ログイン | Who is that?</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #101629;
            color: white;
            font-family: Arial, sans-serif;
        }

        .login-box {
            width: 90%;
            max-width: 430px;
            padding: 45px 35px;
            background: #1b2947;
            border-radius: 16px;
            border: 1px solid #354766;
        }

        h1 {
            text-align: center;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #9eabc4;
            margin-bottom: 35px;
        }

        label {
            display: block;
            margin: 20px 0 8px;
        }

        input {
            width: 100%;
            padding: 14px;
            border-radius: 7px;
            border: 1px solid #52627e;
            background: #101629;
            color: white;
        }

        button {
            width: 100%;
            padding: 15px;
            margin-top: 30px;
            border: none;
            border-radius: 7px;
            background: #28d4ee;
            color: #071625;
            font-weight: bold;
            font-size: 16px;
            cursor: pointer;
        }

        .error {
            color: #ff8585;
            margin-top: 15px;
            font-size: 14px;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #54e7ff;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="login-box">

    <h1>Who is that?</h1>

    <p class="subtitle">DEVELOPER ADMIN LOGIN</p>

    <form method="POST" action="{{ route('admin.login') }}">
        @csrf

        <label for="email">メールアドレス</label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email') }}"
            required
        >

        <label for="password">パスワード</label>
        <input
            type="password"
            id="password"
            name="password"
            required
        >

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <button type="submit">ログイン</button>
    </form>

    <a href="/" class="back">トップページへ戻る</a>

</div>

</body>
</html>
