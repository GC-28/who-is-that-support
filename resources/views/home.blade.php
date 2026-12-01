<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Who is that? | Official Website</title>
    <meta name="description" content="NPCに紛れた本物を探せ！Who is that? 公式サイト">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: "Arial", "Noto Sans JP", sans-serif;
            background: #101629;
            color: #fff;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        header {
            height: 80px;
            padding: 0 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(12, 19, 38, 0.96);
            border-bottom: 1px solid rgba(255,255,255,.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo img {
            width: 190px;
            max-height: 65px;
            object-fit: contain;
        }

        nav {
            display: flex;
            gap: 30px;
            align-items: center;
            font-size: 14px;
        }

        nav a {
            color: #d4d9e8;
            transition: .2s;
        }

        nav a:hover {
            color: #55e6ff;
        }

        .nav-contact {
            padding: 12px 22px;
            border-radius: 30px;
            background: #18bfe0;
            color: #071625;
            font-weight: bold;
        }

        .hero {
            min-height: 680px;
            display: flex;
            align-items: center;
            padding: 80px 8%;
            background:
                linear-gradient(90deg, rgba(9,15,32,.95), rgba(9,15,32,.45)),
                url("/assets/images/main-visual.png") center/cover no-repeat;
        }

        .hero-content {
            max-width: 650px;
        }

        .eyebrow {
            color: #54e7ff;
            letter-spacing: 5px;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .hero h1 {
            font-size: clamp(48px, 7vw, 88px);
            line-height: 1.05;
            margin-bottom: 25px;
            font-weight: 900;
            text-shadow: 0 5px 25px rgba(0,0,0,.5);
        }

        .hero h1 span {
            color: #54e7ff;
        }

        .hero p {
            font-size: 20px;
            line-height: 1.9;
            color: #dce5f5;
            margin-bottom: 35px;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .button {
            display: inline-block;
            padding: 17px 32px;
            border-radius: 8px;
            font-weight: bold;
            transition: .25s;
        }

        .button:hover {
            transform: translateY(-4px);
        }

        .button-primary {
            background: #28d4ee;
            color: #071625;
            box-shadow: 0 8px 25px rgba(40,212,238,.25);
        }

        .button-secondary {
            border: 1px solid rgba(255,255,255,.6);
            background: rgba(255,255,255,.08);
        }

        section {
            padding: 100px 8%;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 55px;
        }

        .section-heading small {
            color: #42d9f3;
            letter-spacing: 4px;
            font-weight: bold;
        }

        .section-heading h2 {
            font-size: 38px;
            margin-top: 12px;
        }

        .section-heading p {
            color: #aeb9d0;
            margin-top: 15px;
        }

        .about {
            background: #151f38;
        }

        .about-content {
            max-width: 850px;
            margin: auto;
            text-align: center;
            font-size: 17px;
            line-height: 2.2;
            color: #d6deee;
        }

        .features {
            background: #101629;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            max-width: 1100px;
            margin: auto;
        }

        .feature-card {
            background: #1b2947;
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 15px;
            padding: 35px 25px;
            text-align: center;
            transition: .25s;
        }

        .feature-card:hover {
            transform: translateY(-7px);
            border-color: #36d9f1;
        }

        .feature-icon {
            font-size: 42px;
            margin-bottom: 20px;
        }

        .feature-card h3 {
            font-size: 21px;
            margin-bottom: 15px;
        }

        .feature-card p {
            color: #b6c1d6;
            line-height: 1.8;
            font-size: 14px;
        }

        .support {
            background: linear-gradient(135deg, #172849, #101629);
            text-align: center;
        }

        .support-box {
            max-width: 850px;
            margin: auto;
            padding: 55px 30px;
            border-radius: 18px;
            background: rgba(255,255,255,.06);
            border: 1px solid rgba(255,255,255,.1);
        }

        .support-box h2 {
            font-size: 34px;
            margin-bottom: 20px;
        }

        .support-box p {
            color: #c4cee0;
            line-height: 2;
            margin-bottom: 30px;
        }

        footer {
            padding: 35px 7%;
            text-align: center;
            background: #090f20;
            color: #8591aa;
            font-size: 13px;
        }

        footer p {
            margin-top: 10px;
        }

/* ゲームプレイ動画 */
.movie {
    background: #151f38;
}

.movie-container {
    max-width: 1000px;
    margin: auto;
    overflow: hidden;
    border-radius: 16px;
    border: 1px solid rgba(255,255,255,.15);
    box-shadow: 0 15px 40px rgba(0,0,0,.35);
    background: #000;
}

.movie-container video {
    width: 100%;
    display: block;
}

/* キャラクター紹介 */
.characters {
    background: #101629;
}

.character-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
    max-width: 1000px;
    margin: auto;
}

.character-card {
    background: #1b2947;
    border-radius: 15px;
    overflow: hidden;
    text-align: center;
    border: 1px solid rgba(255,255,255,.1);
    transition: .25s;
}

.character-card:hover {
    transform: translateY(-8px);
    border-color: #42d9f3;
}

.character-card img {
    width: 100%;
    height: 320px;
    object-fit: contain;
    padding: 15px;
    background: #202f50;
}

.character-card h3 {
    font-size: 20px;
    padding: 18px 10px 8px;
}

.character-card p {
    color: #b6c1d6;
    font-size: 14px;
    padding: 0 15px 22px;
    line-height: 1.8;
}

@media (max-width: 750px) {
    .character-grid {
        grid-template-columns: 1fr;
        max-width: 400px;
    }

    .character-card img {
        height: 280px;
    }
}

        @media (max-width: 750px) {
            header {
                height: auto;
                padding: 15px 5%;
                flex-direction: column;
                gap: 15px;
            }

            nav {
                gap: 15px;
                flex-wrap: wrap;
                justify-content: center;
                font-size: 12px;
            }

            .hero {
                min-height: 560px;
                padding: 70px 7%;
                background-position: center;
            }

            .hero p {
                font-size: 16px;
            }

            section {
                padding: 75px 6%;
            }

            .feature-grid {
                grid-template-columns: 1fr;
            }

            .section-heading h2 {
                font-size: 30px;
            }
        }
    </style>
</head>

<body>

<header>
    <a href="/" class="logo">
        <img src="{{ asset('assets/images/logo.png') }}" alt="Who is that?">
    </a>

    <nav>
        <a href="/">HOME</a>
        <a href="#about">ABOUT</a>
        <a href="#movie">MOVIE</a>
        <a href="#characters">CHARACTER</a>
        <a href="#features">CONTENTS</a>
     <a href="#support">SUPPORT</a>
        <a href="{{ route('reports.create') }}" class="nav-contact">お問い合わせ</a>
    </nav>
</header>

<main>

    <section class="hero">
        <div class="hero-content">
            <div class="eyebrow">OFFICIAL GAME WEBSITE</div>

            <h1>
                Who is<br>
                <span>that?</span>
            </h1>

            <p>
                NPCに紛れた本物を探せ！<br>
                あなたは街の中から本物を見つけ出せるか？
            </p>

            <div class="hero-buttons">
                <a href="#about" class="button button-primary">
                    ゲーム紹介を見る
                </a>

                <a href="#support" class="button button-secondary">
                    サポート情報
                </a>
            </div>
        </div>
    </section>

    <section class="about" id="about">
        <div class="section-heading">
            <small>ABOUT THE GAME</small>
            <h2>ゲーム紹介</h2>
            <p>Who is that? とは</p>
        </div>

        <div class="about-content">
            <p>
                「Who is that?」は、NPCに紛れた本物を探し出すゲームです。
                にぎやかな街並みの中で、あなたの観察力が試されます。
                周囲をよく見て、隠された違いを見つけ出しましょう。
            </p>
        </div>
    </section>

    <section class="features" id="features">
        <div class="section-heading">
            <small>GAME CONTENTS</small>
            <h2>ゲームコンテンツ</h2>
            <p>ゲーム内で楽しめるコンテンツ</p>
        </div>

        <div class="feature-grid">

            <div class="feature-card">
                <div class="feature-icon">🔍</div>
                <h3>本物を探せ！</h3>
                <p>
                    NPCたちに紛れた本物を探そう。
                    街の中をよく観察して見つけ出そう！
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">👤</div>
                <h3>キャラクター</h3>
                <p>
                    ゲームに登場するキャラクターたち。
                    お気に入りのキャラクターを見つけよう。
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🛒</div>
                <h3>ショップ</h3>
                <p>
                    ゲーム内ショップでアイテムをチェック。
                    自分だけの楽しみ方を見つけよう。
                </p>
            </div>

        </div>
    </section>

<!-- ゲームプレイ動画 -->
<section class="movie" id="movie">
    <div class="section-heading">
        <small>GAMEPLAY MOVIE</small>
        <h2>ゲームプレイ動画</h2>
        <p>Who is that? のゲーム画面をチェック！</p>
    </div>

    <div class="movie-container">
        <video controls playsinline preload="metadata" poster="{{ asset('assets/images/main-visual.png') }}">
            <source src="{{ asset('assets/videos/gameplay.mp4') }}" type="video/mp4">
            お使いのブラウザは動画に対応していません。
        </video>
    </div>
</section>

<!-- キャラクター紹介 -->
<section class="characters" id="characters">
    <div class="section-heading">
        <small>CHARACTER</small>
        <h2>キャラクター紹介</h2>
        <p>ゲームに登場するキャラクターたち</p>
    </div>

    <div class="character-grid">

        <div class="character-card">
            <img src="{{ asset('assets/images/character-1.png') }}" alt="キャラクター1">
            <h3>CHARACTER 01</h3>
            <p>ゲームに登場するキャラクター</p>
        </div>

        <div class="character-card">
            <img src="{{ asset('assets/images/character-2.png') }}" alt="キャラクター2">
            <h3>CHARACTER 02</h3>
            <p>ゲームに登場するキャラクター</p>
        </div>

        <div class="character-card">
            <img src="{{ asset('assets/images/character-3.png') }}" alt="キャラクター3">
            <h3>CHARACTER 03</h3>
            <p>ゲームに登場するキャラクター</p>
        </div>

    </div>
</section>

    <section class="support" id="support">
        <div class="support-box">
            <div class="section-heading">
                <small>SUPPORT CENTER</small>
                <h2>サポート・お問い合わせ</h2>
            </div>

            <p>
                ゲームに関するお問い合わせや不具合の報告はこちらから。<br>
                いただいた報告は、今後の改善に役立てます。
            </p>

            <a href="{{ route('reports.create') }}" class="button button-primary">
                お問い合わせ・バグ報告
            </a>
        </div>
    </section>

</main>

<footer>
    <strong>Who is that?</strong>
    <p>© 2026 Who is that? All Rights Reserved.</p>
</footer>

</body>
</html>
