<?php

declare(strict_types=1);

$siteName = 'Sample App';
$catchcopy = 'シンプルでわかりやすいホームページのサンプルです。';
$lead = 'GitHub Actions と PHP による配信確認用のトップページです。画面レイアウトの見た目を確認するための静的構成になっています。';

$features = [
    [
        'title' => 'シンプルな構成',
        'body' => '余計な装飾やスクリプトを省き、1ファイルで完結する見やすいレイアウトにしています。',
    ],
    [
        'title' => 'レスポンシブ対応',
        'body' => 'PC でもスマホでも崩れにくいグリッド配置で、画面幅に合わせて自然に収まります。',
    ],
    [
        'title' => '確認しやすい表示',
        'body' => 'ローカルの Docker 環境やデプロイ後の疎通確認にそのまま使える見た目です。',
    ],
];
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8') ?></title>
  <style>
    :root {
      --bg: #f6f8fb;
      --surface: #ffffff;
      --text: #1f2937;
      --muted: #6b7280;
      --primary: #2563eb;
      --primary-dark: #1d4ed8;
      --border: #e5e7eb;
    }

    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: -apple-system, BlinkMacSystemFont, "Hiragino Kaku Gothic ProN", "Yu Gothic", sans-serif;
      color: var(--text);
      background: var(--bg);
      line-height: 1.7;
    }

    a {
      color: inherit;
      text-decoration: none;
    }

    .container {
      max-width: 980px;
      margin: 0 auto;
      padding: 0 20px;
    }

    header {
      background: var(--surface);
      border-bottom: 1px solid var(--border);
      position: sticky;
      top: 0;
    }

    .nav-inner {
      display: flex;
      align-items: center;
      justify-content: space-between;
      height: 64px;
    }

    .brand {
      font-weight: 700;
      font-size: 1.1rem;
      letter-spacing: 0.02em;
    }

    nav {
      display: flex;
      gap: 20px;
      font-size: 0.95rem;
      color: var(--muted);
    }

    nav a:hover {
      color: var(--text);
    }

    .hero {
      background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 60%, #3b82f6 100%);
      color: #fff;
      padding: 76px 0;
    }

    .hero h1 {
      margin: 0 0 14px;
      font-size: clamp(1.9rem, 4vw, 2.8rem);
      line-height: 1.25;
    }

    .hero p {
      margin: 0 0 28px;
      max-width: 620px;
      color: rgba(255, 255, 255, 0.92);
    }

    .btn {
      display: inline-block;
      background: #fff;
      color: var(--primary-dark);
      font-weight: 700;
      padding: 12px 22px;
      border-radius: 8px;
    }

    .btn:hover {
      background: #eff6ff;
    }

    section {
      padding: 56px 0;
    }

    .section-title {
      margin: 0 0 24px;
      font-size: 1.4rem;
    }

    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 20px;
    }

    .card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 12px;
      padding: 24px;
    }

    .card h3 {
      margin: 0 0 10px;
      font-size: 1.05rem;
    }

    .card p {
      margin: 0;
      color: var(--muted);
      font-size: 0.95rem;
    }

    .about-box {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 12px;
      padding: 28px;
    }

    footer {
      border-top: 1px solid var(--border);
      background: var(--surface);
      color: var(--muted);
      font-size: 0.875rem;
      padding: 24px 0;
      text-align: center;
    }
  </style>
</head>
<body>
  <header>
    <div class="container nav-inner">
      <a class="brand" href="#top"><?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8') ?></a>
      <nav>
        <a href="#features">特徴</a>
        <a href="#about">概要</a>
      </nav>
    </div>
  </header>

  <main id="top">
    <div class="hero">
      <div class="container">
        <h1><?= htmlspecialchars($catchcopy, ENT_QUOTES, 'UTF-8') ?></h1>
        <p><?= htmlspecialchars($lead, ENT_QUOTES, 'UTF-8') ?></p>
        <a class="btn" href="#features">詳しく見る</a>
      </div>
    </div>

    <section id="features">
      <div class="container">
        <h2 class="section-title">特徴</h2>
        <div class="grid">
          <?php foreach ($features as $feature): ?>
            <article class="card">
              <h3><?= htmlspecialchars($feature['title'], ENT_QUOTES, 'UTF-8') ?></h3>
              <p><?= htmlspecialchars($feature['body'], ENT_QUOTES, 'UTF-8') ?></p>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section id="about">
      <div class="container">
        <div class="about-box">
          <h2 class="section-title">このページについて</h2>
          <p>この画面は PHP-CS-Fixer の動作確認やブラウザ表示チェック用に用意したダミーのホームページです。必要に応じて文言や色を書き換えて使えます。</p>
        </div>
      </div>
    </section>
  </main>

  <footer>
    <div class="container">
      &copy; <?= date('Y') ?> <?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8') ?>
    </div>
  </footer>
</body>
</html>