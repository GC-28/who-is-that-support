
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>新しいテスター応募</title>
</head>
<body style="margin:0; padding:30px 15px; background:#f1f5f9; color:#1e293b; font-family:Arial,sans-serif;">

<div style="max-width:650px; margin:0 auto; padding:30px; background:#ffffff; border-radius:12px;">

    <h2 style="margin-top:0; color:#0284c7;">
        新しいテスター応募が届きました
    </h2>

    <p>
        Who is that? に新しいテスター応募がありました。
    </p>

    <hr style="border:0; border-top:1px solid #e2e8f0; margin:25px 0;">

    <h3>応募者情報</h3>

    <p><strong>お名前：</strong>{{ $application->name }}</p>

    <p><strong>メールアドレス：</strong>{{ $application->email }}</p>

    <p><strong>プレイヤー名：</strong>{{ $application->player_name }}</p>

    <p><strong>プレイ環境：</strong>{{ $application->platform }}</p>

    <p><strong>ゲーム経験：</strong>{{ $application->experience }}</p>

    <h3>応募理由</h3>

    <div style="padding:18px; background:#f1f5f9; border-radius:8px; line-height:1.8; white-space:pre-wrap;">{{ $application->reason }}</div>

    <p style="margin-top:25px; color:#64748b; font-size:13px;">
        応募日時：{{ $application->created_at->format('Y年m月d日 H:i') }}
    </p>

    <hr style="border:0; border-top:1px solid #e2e8f0; margin:25px 0;">

    <p style="font-size:13px; color:#64748b;">
        Who is that? 管理者通知メール
    </p>

</div>

</body>
</html>
