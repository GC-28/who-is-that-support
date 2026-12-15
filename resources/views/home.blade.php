<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="その人、NPC？ それとも本物？ 約40人のNPCに紛れたプレイヤーを見破る、ブロック風3D心理戦ゲーム『Who is that?』">
    <title>Who is that? | 公式ゲームサイト</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .news-section {
            position: relative;
            overflow: hidden;
            padding: 88px 0 82px;
            color: #edf7ff;
            background:
                radial-gradient(ellipse at 92% 8%, rgba(42, 160, 220, .16), transparent 34%),
                linear-gradient(135deg, #0b1729 0%, #10243b 55%, #0b192b 100%);
            border-top: 1px solid rgba(135, 204, 242, .16);
            border-bottom: 1px solid rgba(135, 204, 242, .16);
        }

        .news-inner { max-width: 1120px; margin: 0 auto; padding-left: 24px; padding-right: 24px; }
        .news-heading { display: flex; align-items: end; justify-content: space-between; gap: 24px; margin-bottom: 34px; }
        .news-heading h2 { margin: 8px 0 10px; color: #fff; font-size: clamp(2rem, 4vw, 3rem); letter-spacing: .06em; }
        .news-lead { margin: 0; color: #b7c9d9; line-height: 1.8; }
        .news-heading-mark { color: rgba(145, 207, 239, .6); font-size: .72rem; letter-spacing: .2em; white-space: nowrap; }
        .news-list { border-top: 1px solid rgba(174, 216, 242, .24); }
        .news-item { display: grid; grid-template-columns: 170px minmax(0, 1fr); align-items: center; gap: 24px; padding: 25px 18px; border-bottom: 1px solid rgba(174, 216, 242, .18); transition: background .2s ease, padding .2s ease; }
        .news-item:hover { padding-left: 25px; background: rgba(107, 190, 235, .07); }
        .news-date { display: flex; flex-direction: column; align-items: flex-start; gap: 9px; color: #a9bdcf; font-size: .82rem; letter-spacing: .06em; }
        .news-category { display: inline-block; padding: 5px 9px; color: #a9dfff; border: 1px solid rgba(115, 194, 238, .45); font-size: .64rem; font-weight: 700; letter-spacing: .12em; }
        .news-category-update { color: #c2e7ff; border-color: rgba(130, 205, 255, .55); }
        .news-category-info { color: #b9e9dc; border-color: rgba(117, 209, 177, .45); }
        .news-details { width: 100%; }
        .news-details summary { display: flex; align-items: center; justify-content: space-between; gap: 18px; cursor: pointer; list-style: none; }
        .news-details summary::-webkit-details-marker { display: none; }
        .news-content h3 { margin: 0; color: #fff; font-size: 1.08rem; letter-spacing: .025em; line-height: 1.6; }
        .news-details summary::after { content: '↗'; flex: 0 0 auto; color: #75c9f5; font-size: 1.25rem; transition: transform .2s ease; }
        .news-details[open] summary::after { transform: rotate(45deg); }
        .news-body { margin-top: 18px; padding: 18px 20px; border-left: 2px solid rgba(117, 201, 245, .65); background: rgba(107, 190, 235, .06); }
        .news-body p { margin: 0; color: #b8c9d8; font-size: .9rem; line-height: 1.9; white-space: pre-wrap; overflow-wrap: anywhere; }
        .news-footnote { margin: 18px 0 0; color: #8299ad; font-size: .76rem; }
        .news-empty { padding: 35px 18px; color: #b8c9d8; text-align: center; border-bottom: 1px solid rgba(174, 216, 242, .18); }

        /* サポートボタン */
        .support-buttons {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 16px;
            margin-top: 30px;
        }

        .support-buttons .button {
            min-width: 230px;
            text-align: center;
        }

        .support-buttons .button-ghost {
            border: 1px solid rgba(117, 201, 245, .7);
        }

        @media (max-width: 640px) {
            .news-section { padding: 62px 0 58px; }
            .news-heading { align-items: flex-start; margin-bottom: 24px; }
            .news-heading-mark { display: none; }
            .news-item { grid-template-columns: 1fr; gap: 12px; padding: 20px 8px; }
            .news-date { flex-direction: row; align-items: center; gap: 12px; }
            .news-content h3 { font-size: .98rem; }
            .news-body { margin-top: 14px; padding: 15px; }
            .news-body p { font-size: .84rem; }

            .support-buttons {
                flex-direction: column;
                align-items: center;
            }

            .support-buttons .button {
                width: 100%;
                max-width: 320px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .news-item { transition: none; }
        }
    </style>
</head>
<body>

<header class="site-header">
    <a href="{{ url('/') }}" class="logo">
        <img src="{{ asset('assets/images/Logo.png') }}" alt="Who is that?">
    </a>

    <nav class="main-nav">
        <a href="{{ url('/') }}">HOME</a>
        <a href="#characters">CHARACTER</a>
        <a href="#how-to-play">KIBO</a>
        <a href="#about">WORLD</a>
        <a href="#news">NEWS</a>
        <a href="#faq">FAQ</a>
        <a href="#support" class="nav-contact">CONTACT</a>
    </nav>
</header>

<main>

    <!-- メインビジュアル -->
    <section class="hero">
        <div class="hero-overlay"></div>

        <div class="hero-content">
            <p class="hero-kicker">A BLOCK-STYLE 3D MIND GAME</p>
            <h1>WHO IS<br><span>THAT?</span></h1>

            <p class="hero-catch">
                その人、NPC？<br>
                それとも……本物？
            </p>

            <p class="hero-description">
                街にまぎれた“本物”を見つけ出せ。<br>
                観察力と駆け引きが勝敗を分ける心理戦。
            </p>

            <div class="hero-buttons">
                <a href="#about" class="button button-primary">ゲームを知る <span>↓</span></a>
                <a href="#movie" class="button button-ghost">プレイ映像を見る <span>▶</span></a>
            </div>
        </div>

        <div class="hero-bottom">
            <span>OBSERVE</span>
            <span>DISGUISE</span>
            <span>ATTACK</span>
        </div>
    </section>

    <!-- キャラクター -->
    <section class="section character-section" id="characters">
        <div class="section-heading">
            <p class="section-label">05 / CHARACTERS</p>
            <h2>4人のキャラクター。<br><span>それぞれ違う戦い方。</span></h2>
            <p class="section-lead">自分に合ったスキルを選んで、心理戦を有利に進めよう。</p>
        </div>

        <div class="character-grid">
            <article class="character-card">
                <div class="character-art">
                    <img src="{{ asset('assets/images/character-1.png') }}" alt="キャラクター1">
                </div>
                <div class="character-detail">
                    <span>SCOUT</span>
                    <h3>スカウト</h3>
                    <p class="skill-name">SKILL / 索敵</p>
                    <p>近くにいるプレイヤーの位置を探る。相手を見つけるための情報収集が得意。</p>
                </div>
            </article>

            <article class="character-card">
                <div class="character-art">
                    <img src="{{ asset('assets/images/character-2.png') }}" alt="キャラクター2">
                </div>
                <div class="character-detail">
                    <span>TRICKSTER</span>
                    <h3>トリックスター</h3>
                    <p class="skill-name">SKILL / ざわめき</p>
                    <p>周囲のNPCを逃げさせる。街の動きを変えて、相手を揺さぶる。</p>
                </div>
            </article>

            <article class="character-card">
                <div class="character-art">
                    <img src="{{ asset('assets/images/character-3.png') }}" alt="キャラクター3">
                </div>
                <div class="character-detail">
                    <span>CHAMELEON</span>
                    <h3>カメレオン</h3>
                    <p class="skill-name">SKILL / 変装</p>
                    <p>近くのNPCそっくりに変身。周囲に溶け込み、正体を隠す。</p>
                </div>
            </article>

            <article class="character-card character-fourth">
                <div class="character-art character-placeholder">
                    <span>RUNNER</span>
                </div>
                <div class="character-detail">
                    <span>RUNNER</span>
                    <h3>ランナー</h3>
                    <p class="skill-name">SKILL / ダッシュ</p>
                    <p>一気に踏み込むダッシュで、距離を詰める。スピードを活かした戦い方が得意。</p>
                </div>
            </article>
        </div>

        <p class="section-note">※スキルの演出は基本的に使用者本人にだけ見える設定です。</p>
    </section>

    <!-- 遊び方 -->
    <section class="section how-section" id="how-to-play">
        <div class="section-heading">
            <p class="section-label">03 / HOW TO PLAY</p>
            <h2>遊び方はシンプル。<br><span>でも、見破るのは難しい。</span></h2>
            <p class="section-lead">基本の遊び方は3ステップ。</p>
        </div>

        <div class="step-list">
            <article class="step-card">
                <div class="step-number">STEP <strong>01</strong></div>
                <div class="step-symbol">🏙️</div>
                <h3>街にまぎれる</h3>
                <p>街に降り立ち、NPCたちの中に紛れて行動します。自分の正体を悟られないようにしましょう。</p>
            </article>

            <div class="step-arrow">→</div>

            <article class="step-card">
                <div class="step-number">STEP <strong>02</strong></div>
                <div class="step-symbol">🔍</div>
                <h3>怪しい人を探す</h3>
                <p>周囲の動きや反応を観察。本物だと思う相手に近づき、クリックで攻撃します。</p>
            </article>

            <div class="step-arrow">→</div>

            <article class="step-card">
                <div class="step-number">STEP <strong>03</strong></div>
                <div class="step-symbol">🏆</div>
                <h3>勝利をつかむ</h3>
                <p>最後まで生き残る、または多くの相手を倒すなど、選んだゲームモードの勝利条件を目指します。</p>
            </article>
        </div>

        <p class="section-note">※勝利条件はゲームモードによって異なります。</p>
    </section>

    <!-- ゲーム紹介 -->
    <section class="section about-section" id="about">
        <div class="section-heading">
            <p class="section-label">01 / ABOUT THE GAME</p>
            <h2>みんなが同じ顔。<br><span>だから、怪しい。</span></h2>
            <p class="section-lead">見た目だけでは、誰が本物なのかわからない。</p>
        </div>

        <div class="about-layout">
            <div class="about-image">
                <img src="{{ asset('assets/images/main-visual.png') }}" alt="Who is that? のゲームビジュアル">
                <span class="image-caption">FIND THE REAL PLAYER</span>
            </div>

            <div class="about-copy">
                <p>『Who is that?』は、ブロックの街を舞台にした最大8人で遊べる3D心理戦ゲームです。</p>
                <p>街には約40人のNPCが歩いています。プレイヤーもNPCと同じスキン、同じ速さで行動するため、見た目だけで本物を見分けることはできません。</p>
                <p>近づいたときの反応、不自然な立ち止まり、視線の向き。小さな違和感を見つけて、相手の正体を見破りましょう。</p>

                <div class="about-stats">
                    <div><strong>40<span>人</span></strong><small>街を歩くNPC</small></div>
                    <div><strong>8<span>人</span></strong><small>最大プレイヤー数</small></div>
                    <div><strong>10<span>種類</span></strong><small>ゲームモード</small></div>
                </div>
            </div>
        </div>
    </section>

    <!-- ゲームの特徴 -->
    <section class="feature-section">
        <div class="section">
            <div class="section-heading">
                <p class="section-label">02 / GAME FEATURES</p>
                <h2>見破るか、<span>見破られるか。</span></h2>
                <p class="section-lead">何気ない行動が、勝敗を左右する。</p>
            </div>

            <div class="feature-grid">
                <article class="feature-card">
                    <span class="feature-number">01</span>
                    <div class="feature-icon">👀</div>
                    <h3>観察して見破る</h3>
                    <p>NPCとプレイヤーは同じ見た目。反応や視線、立ち止まるタイミングなど、わずかな違いを手がかりに本物を探します。</p>
                </article>

                <article class="feature-card feature-highlight">
                    <span class="feature-number">02</span>
                    <div class="feature-icon">🙇</div>
                    <h3>まさかの「ごめん！」</h3>
                    <p>NPCを攻撃してしまうと、その場で動けなくなり、頭を下げて謝ります。間違えた瞬間、本物のプレイヤーに正体が伝わってしまいます。</p>
                </article>

                <article class="feature-card">
                    <span class="feature-number">03</span>
                    <div class="feature-icon">🎭</div>
                    <h3>スキルで正体を隠す</h3>
                    <p>キャラクターごとに異なるスキルを使って、相手を探したり、NPCに紛れたり、一気に距離を詰めたりできます。</p>
                </article>

                <article class="feature-card">
                    <span class="feature-number">04</span>
                    <div class="feature-icon">🎮</div>
                    <h3>遊び方は10通り</h3>
                    <p>生き残りを競うモードから、チーム戦、ミニゲーム形式まで。気分に合わせてさまざまなルールで遊べます。</p>
                </article>
            </div>
        </div>
    </section>

    <!-- ゲームモード -->
    <section class="mode-section" id="modes">
        <div class="section">
            <div class="section-heading">
                <p class="section-label">04 / GAME MODES</p>
                <h2>気分に合わせて選べる。<br><span>全10種類のゲームモード。</span></h2>
                <p class="section-lead">同じ街でも、ルールが変われば遊び方も変わる。</p>
            </div>

            <div class="mode-grid">
                <article class="mode-card"><span>MODE 01</span><h3>ラストマンスタンディング</h3><p>最後のひとりになるまで生き残りを目指すモード。</p></article>
                <article class="mode-card"><span>MODE 02</span><h3>チームランブル</h3><p>チームに分かれて戦う対戦モード。</p></article>
                <article class="mode-card"><span>MODE 03</span><h3>バック・トゥ・ベーシック</h3><p>スキルなしで、観察力と判断力を競うモード。</p></article>
                <article class="mode-card"><span>MODE 04</span><h3>ボムズアウェイ</h3><p>爆弾を押し付け合う、緊張感のあるモード。</p></article>
                <article class="mode-card"><span>MODE 05</span><h3>クーポンフレンジー</h3><p>クーポンをテーマにしたゲームモード。</p></article>
                <article class="mode-card"><span>MODE 06</span><h3>チームクーポンフレンジー</h3><p>チームで協力するクーポンフレンジー。</p></article>
                <article class="mode-card"><span>MODE 07</span><h3>だるまさんがころんだ</h3><p>動くタイミングを見極める、定番ルールのモード。</p></article>
                <article class="mode-card"><span>MODE 08</span><h3>警察と泥棒</h3><p>警察と泥棒に分かれて遊ぶチーム形式のモード。</p></article>
                <article class="mode-card"><span>MODE 09</span><h3>ランダムデスマッチ</h3><p>ランダムな条件で対戦を楽しむモード。</p></article>
                <article class="mode-card"><span>MODE 10</span><h3>ランダム</h3><p>どのルールになるかは始まってからのお楽しみ。</p></article>
            </div>

            <div class="mode-settings">
                <div><span class="setting-label">TIME LIMIT</span><strong>1〜5分</strong><p>制限時間を選択</p></div>
                <div><span class="setting-label">ROUNDS</span><strong>1〜7回</strong><p>ラウンド数を選択</p></div>
            </div>
        </div>
    </section>

    <!-- スキンとエモート -->
    <section class="style-section">
        <div class="section">
            <div class="section-heading">
                <p class="section-label">06 / STYLE & EMOTES</p>
                <h2>自分らしい姿で、<span>街にまぎれよう。</span></h2>
                <p class="section-lead">見た目も行動も、心理戦の一部。</p>
            </div>

            <div class="style-grid">
                <div class="style-panel"><div class="style-number">14</div><h3>種類のスキン</h3><p>14種類のスキンから好きな姿を選択。自分らしい見た目でゲームに参加しよう。</p></div>
                <div class="style-panel"><div class="style-number">05</div><h3>種類のエモート</h3><p>挑発、やれやれ、手を振る、ダンス、忍者ダンス。NPCもエモートすることがあるので油断は禁物。</p></div>
            </div>
        </div>
    </section>

    <!-- ソロモード -->
    <section class="section solo-section">
        <div class="solo-content">
            <div class="solo-text">
                <p class="section-label">07 / SOLO PLAY</p>
                <h2>ひとりでも、<br><span>心理戦は始まる。</span></h2>
                <p>友だちがいなくても大丈夫。ソロモードでは、プレイヤーのふりをするAIボットを探します。</p>
                <p>ボットは近づくとあなたを狙ってきます。相手の動きを読み、正体を見破りましょう。</p>
                <div class="difficulty-list"><span>かんたん</span><span>ふつう</span><span>むずかしい</span></div>
                <p class="section-note">3段階の難易度から選べます。</p>
            </div>

            <div class="solo-visual">
                <img src="{{ asset('assets/images/main-visual.png') }}" alt="ソロモードのゲームイメージ">
            </div>
        </div>
    </section>

    <!-- マルチプレイ -->
    <section class="multiplayer-section">
        <div class="section">
            <p class="section-label">08 / MULTIPLAYER</p>
            <h2>友だちを誘って、<br><span>正体を見破り合おう。</span></h2>
            <p>ルームコードを友だちに教えるだけで合流できます。最大8人で、誰が本物なのかを探り合おう。</p>
            <div class="multiplayer-facts">
                <div><strong>1〜8</strong><span>プレイヤー人数</span></div>
                <div><strong>ROOM</strong><span>コードで合流</span></div>
                <div><strong>SHORT</strong><span>短時間ラウンド</span></div>
            </div>
        </div>
    </section>

    <!-- プレイ動画 -->
    <section class="section movie-section" id="movie">
        <div class="section-heading">
            <p class="section-label">09 / GAMEPLAY MOVIE</p>
            <h2>ゲームの様子をチェック。</h2>
            <p class="section-lead">実際のプレイ映像をご覧ください。</p>
        </div>

        <div class="video-frame">
            <video controls playsinline preload="metadata" poster="{{ asset('assets/images/main-visual.png') }}">
                <source src="{{ asset('assets/videos/gameplay.mp4') }}" type="video/mp4">
                お使いのブラウザでは動画を再生できません。
            </video>
        </div>
    </section>

    <!-- スクリーンショット -->
    <section class="screenshot-section">
        <div class="section">
            <div class="section-heading">
                <p class="section-label">10 / SCREENSHOTS</p>
                <h2>ブロックの街を見てみよう。</h2>
            </div>

            <div class="screenshot-grid">
                <figure><img src="{{ asset('assets/images/main-visual.png') }}" alt="ゲームのメインビジュアル"><figcaption>GAME WORLD</figcaption></figure>
                <figure><img src="{{ asset('assets/images/character-1.png') }}" alt="ゲームキャラクター"><figcaption>CHARACTER</figcaption></figure>
                <figure><img src="{{ asset('assets/images/character-2.png') }}" alt="ゲームキャラクター"><figcaption>CHARACTER</figcaption></figure>
            </div>
            <p class="section-note">※現在掲載している画像は既存のゲーム素材です。追加のプレイ画面は今後掲載予定です。</p>
        </div>
    </section>

    <!-- NEWS：データベース連動 -->
    <section class="news-section" id="news">
        <div class="section news-inner">
            <div class="news-heading">
                <div>
                    <p class="section-label">00 / LATEST NEWS</p>
                    <h2>最新情報</h2>
                    <p class="news-lead">『Who is that?』の開発情報やお知らせをお届けします。</p>
                </div>
                <span class="news-heading-mark">INFORMATION</span>
            </div>

            <div class="news-list">
                @forelse ($newsList as $news)
                    <article class="news-item">
                        <div class="news-date">
                            <span class="news-category">INFORMATION</span>
                            <time datetime="{{ $news->published_at?->format('Y-m-d') ?? $news->created_at->format('Y-m-d') }}">
                                {{ $news->published_at?->format('Y.m.d') ?? $news->created_at->format('Y.m.d') }}
                            </time>
                        </div>

                        <div class="news-content">
                            <details class="news-details">
                                <summary>
                                    <h3>{{ $news->title }}</h3>
                                </summary>
                                <div class="news-body">
                                    <p>{{ $news->body }}</p>
                                </div>
                            </details>
                        </div>
                    </article>
                @empty
                    <div class="news-empty">
                        現在、新しいお知らせはありません。
                    </div>
                @endforelse
            </div>

            <p class="news-footnote">※掲載内容は開発状況に応じて更新します。</p>
        </div>
    </section>

    <!-- FAQ -->
    <section class="section faq-section" id="faq">
        <div class="section-heading">
            <p class="section-label">11 / FAQ</p>
            <h2>よくある質問</h2>
        </div>

        <div class="faq-list">
            <details><summary>何人で遊べますか？</summary><p>ソロモードでは1人から遊べます。オンラインでは最大8人でのプレイに対応しています。</p></details>
            <details><summary>ひとりでも楽しめますか？</summary><p>はい。ソロモードではAIボットを相手にプレイできます。難易度は3段階から選べます。</p></details>
            <details><summary>友だちと遊ぶにはどうすればいいですか？</summary><p>ルームコードを友だちに共有することで、同じルームに合流できます。</p></details>
            <details><summary>どんなゲームモードがありますか？</summary><p>ラストマンスタンディング、チームランブル、だるまさんがころんだ、警察と泥棒など、全10種類のモードがあります。</p></details>
            <details><summary>無料で遊べますか？</summary><p>公開時の料金・配布方針については、決まり次第こちらでお知らせします。</p></details>
            <details><summary>不具合を見つけた場合は？</summary><p>サポートページからバグ報告や感想を送信できます。開発者が内容を確認し、改善に役立てます。</p></details>
        </div>
    </section>

    <!-- サポート -->
    <section class="support-section" id="support">
        <div class="support-inner">
            <p class="section-label">12 / SUPPORT & FEEDBACK</p>

            <h2>あなたの発見が、<br><span>ゲームをもっと面白くする。</span></h2>

            <p>不具合や気になった点、遊んでみた感想をぜひ聞かせてください。みなさんからの声を、今後の開発に活かしていきます。</p>

            <div class="support-buttons">
                <a href="{{ route('reports.create') }}" class="button button-primary">
                    バグ報告・感想を送る <span>→</span>
                </a>

                <a href="{{ route('testers.create') }}" class="button button-ghost">
                    テスターに応募する <span>→</span>
                </a>
            </div>

            <p class="support-small">テスターとしてゲーム開発に参加してみませんか？</p>
        </div>
    </section>

</main>

<footer class="site-footer">
    <a href="{{ url('/') }}" class="footer-logo">WHO IS THAT?</a>
    <p>その人、NPC？ それとも……本物？</p>

    <div class="footer-links">
        <a href="#about">ABOUT</a>
        <a href="#modes">GAME MODES</a>
        <a href="#characters">CHARACTERS</a>
        <a href="#faq">FAQ</a>
        <a href="#support">SUPPORT</a>
    </div>

    <div class="credits">
        <p>Developed with Unity</p>
        <p>Networking : Photon Fusion</p>
        <p>Font : Noto Sans CJK JP (SIL Open Font License 1.1)</p>
    </div>

    <small>© 2026 Who is that? All Rights Reserved.</small>
</footer>

</body>
</html>