<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>テスター応募結果のお知らせ</title>
</head>
<body style="margin:0; padding:30px 15px; background:#f1f5f9; color:#1e293b; font-family:Arial,sans-serif;">

<div style="max-width:650px; margin:0 auto; padding:30px; background:#ffffff; border-radius:12px;">

    <h2 style="color:#0284c7; margin-top:0;">
        テスター応募結果のお知らせ
    </h2>

    <p>{{ $application->name }} 様</p>

    <p>
        この度は、Who is that? のテスターにご応募いただき、
        誠にありがとうございます。
    </p>

    <hr style="border:0; border-top:1px solid #e2e8f0; margin:25px 0;">

    @if ($application->status == 2)

        <h3 style="color:#16a34a;">
            テスター採用のお知らせ
        </h3>

        <p>
            選考の結果、あなたをテスターとして採用することが決定しました。
        </p>

        <p>
            ご協力いただけることを大変うれしく思います。
            今後のテストについては、別途ご案内いたします。
        </p>

    @elseif ($application->status == 3)

        <h3 style="color:#dc2626;">
            テスター選考結果のお知らせ
        </h3>

        <p>
            慎重に検討させていただいた結果、
            今回は採用を見送らせていただくこととなりました。
        </p>

        <p>
            ご応募いただきましたことに、心より感謝申し上げます。
        </p>

    @endif

    <hr style="border:0; border-top:1px solid #e2e8f0; margin:25px 0;">

    <p style="font-size:13px; color:#64748b;">
        Who is that? 開発チーム
    </p>

</div>

</body>
</html>
