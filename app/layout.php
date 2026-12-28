<?php

function page_start(string $title): void
{
    ?>
    <!doctype html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= e($title) ?> · VideoHub</title>
        <link rel="stylesheet" href="/assets/style.css">
    </head>
    <body>
        <header class="top">
            <a class="brand" href="/">▶ VideoHub</a>
            <form class="search" action="/search.php">
                <input name="q" placeholder="Search videos" value="<?= e($_GET['q'] ?? '') ?>">
                <button>Search</button>
            </form>
            <nav>
                <?php if (current_user()): ?>
                    <a href="/studio.php">Studio</a>
                    <a href="/logout.php">Sign out</a>
                <?php else: ?>
                    <a href="/login.php">Sign in</a>
                    <a class="pill" href="/register.php">Join</a>
                <?php endif; ?>
            </nav>
        </header>
        <?php if ($m = take_flash()): ?>
            <div class="notice"><?= e($m) ?></div>
        <?php endif; ?>
        <main class="wrap">
    <?php
}

function page_end(): void
{
    ?>
        </main>
        <footer>VideoHub · Share what moves you</footer>
    </body>
    </html>
    <?php
}

function video_card(array $v): void
{
    ?>
    <a class="video-card" href="/watch.php?id=<?= (int) $v['id'] ?>">
        <div class="thumb">
            <?php if (!empty($v['thumbnail_url'])): ?>
                <img src="<?= e($v['thumbnail_url']) ?>" alt="">
            <?php else: ?>
                <span>▶</span>
            <?php endif; ?>
        </div>
        <div class="vtitle"><?= e($v['title']) ?></div>
        <div class="muted">
            <?= e($v['channel_name'] ?? 'VideoHub creator') ?>
            · <?= number_format((int) ($v['views'] ?? 0)) ?> views
        </div>
    </a>
    <?php
}
