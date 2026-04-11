<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

function renderHeader(string $slug, array $options = []): void
{
    $meta = pageMeta($slug);
    $settings = appSettings();
    $flashes = getFlashes();
    $publicMode = $options['public'] ?? (($meta['public'] ?? false) === true);
    $pageTitle = $options['title'] ?? $meta['title'];
    $pageDescription = $options['description'] ?? $meta['description'];
    $heroImage = $options['hero_image'] ?? ($publicMode ? 'assets/images/hero-gym.svg' : null);
    $heroChips = $options['hero_chips'] ?? [];
    $showHero = $options['show_hero'] ?? true;
    $user = currentUser();
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($pageTitle) ?> | <?= h((string) $settings['gym_name']) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="<?= h($publicMode ? 'is-public' : 'is-private') ?>">
    <header class="site-header">
        <div class="brand-lockup">
            <div class="brand-mark">PF</div>
            <div>
                <p class="eyebrow">ICT313 Project Solution</p>
                <h1><?= h((string) $settings['gym_name']) ?></h1>
            </div>
        </div>

        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav">
            Menu
        </button>

        <nav id="primary-nav" class="primary-nav">
            <?php if ($publicMode): ?>
                <a href="<?= h(pageUrl('home')) ?>" class="<?= $slug === 'home' ? 'is-active' : '' ?>">Home</a>
                <a href="<?= h(pageUrl('signup')) ?>" class="<?= $slug === 'signup' ? 'is-active' : '' ?>">Create Account</a>
                <a href="<?= h(pageUrl('login')) ?>" class="<?= $slug === 'login' ? 'is-active' : '' ?>">Staff Login</a>
            <?php else: ?>
                <?php foreach (navigationPages() as $pageSlug => $page): ?>
                    <a href="<?= h(pageUrl($pageSlug)) ?>" class="<?= $pageSlug === $slug ? 'is-active' : '' ?>">
                        <?= h($page['title']) ?>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </nav>

        <div class="header-utilities">
            <?php if ($user !== null): ?>
                <div class="user-chip">
                    <strong><?= h($user['full_name']) ?></strong>
                    <span><?= h($user['role']) ?></span>
                </div>
                <a class="button button--secondary button--small" href="<?= h(pageUrl('dashboard')) ?>">Dashboard</a>
                <a class="button button--ghost button--small" href="logout.php">Logout</a>
            <?php else: ?>
                <a class="button button--secondary button--small" href="<?= h(pageUrl('signup')) ?>">Join Now</a>
                <a class="button button--ghost button--small" href="<?= h(pageUrl('login')) ?>">Staff Login</a>
            <?php endif; ?>
        </div>
    </header>

    <?php if ((string) $settings['announcement'] !== ''): ?>
        <div class="announcement-bar">
            <p><?= h((string) $settings['announcement']) ?></p>
        </div>
    <?php endif; ?>

    <main class="page-shell">
        <?php if ($showHero): ?>
            <section class="hero-card hero-card--<?= h($publicMode ? 'public' : 'app') ?>">
                <div class="hero-layout">
                    <div>
                        <p class="eyebrow"><?= h($publicMode ? 'Integrated gym management platform' : 'Operational workspace') ?></p>
                        <h2><?= h($pageTitle) ?></h2>
                        <p><?= h($pageDescription) ?></p>
                        <div class="hero-card__meta">
                            <?php
                            $chips = $heroChips !== []
                                ? $heroChips
                                : [
                                    'PHP + SQLite',
                                    'HTML5 / CSS3 / JavaScript',
                                    'Normalised database design',
                                ];
                            ?>
                            <?php foreach ($chips as $chip): ?>
                                <span class="hero-chip"><?= h($chip) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <?php if ($heroImage !== null): ?>
                        <div class="hero-visual">
                            <img src="<?= h($heroImage) ?>" alt="Gym system illustration">
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        <?php endif; ?>

        <?php foreach ($flashes as $flash): ?>
            <div class="flash flash--<?= h($flash['type']) ?>">
                <?= h($flash['message']) ?>
            </div>
        <?php endforeach; ?>
<?php
}

function renderFooter(): void
{
    $settings = appSettings();
    ?>
    </main>

    <footer class="site-footer">
        <p>&copy; <?= h((string) date('Y')) ?> <?= h((string) $settings['gym_name']) ?>.</p>
        <p><?= h((string) $settings['address']) ?> &bull; <?= h((string) $settings['support_phone']) ?> &bull; <?= h((string) $settings['support_email']) ?></p>
    </footer>

    <script src="assets/js/app.js"></script>
</body>
</html>
<?php
}

function renderStatusBadge(string $status): string
{
    $suffix = strtolower(str_replace([' ', '/'], ['-', '-'], $status));

    return '<span class="badge badge--' . h($suffix) . '">' . h($status) . '</span>';
}

function renderEmptyState(string $message): void
{
    ?>
    <div class="empty-state">
        <p><?= h($message) ?></p>
    </div>
<?php
}

function renderSelectOptions(array $options, mixed $selected = null): void
{
    foreach ($options as $value => $label) {
        $optionValue = is_int($value) ? $label : $value;
        ?>
        <option value="<?= h((string) $optionValue) ?>" <?= (string) $selected === (string) $optionValue ? 'selected' : '' ?>>
            <?= h((string) $label) ?>
        </option>
        <?php
    }
}

function renderImageThumb(?string $path, string $alt): void
{
    $image = $path !== null && $path !== '' ? $path : 'assets/images/hero-gym.svg';
    ?>
    <img class="thumb-image" src="<?= h($image) ?>" alt="<?= h($alt) ?>">
<?php
}
