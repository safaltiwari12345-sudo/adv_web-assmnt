<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

handlePostRequest();

$stats = [
    'active_members' => (int) (fetchValue("SELECT COUNT(*) FROM members WHERE status = 'Active'") ?? 0),
    'active_memberships' => (int) (fetchValue(
        "SELECT COUNT(*)
         FROM memberships
         WHERE status IN ('Active', 'Pending Renewal')
           AND date('now') BETWEEN start_date AND end_date"
    ) ?? 0),
    'upcoming_classes' => (int) (fetchValue(
        "SELECT COUNT(*)
         FROM class_sessions
         WHERE datetime(class_date || ' ' || start_time) >= datetime('now')"
    ) ?? 0),
    'monthly_income' => (float) (fetchValue(
        "SELECT COALESCE(SUM(amount), 0)
         FROM payments
         WHERE status = 'Completed'
           AND strftime('%Y-%m', payment_date) = strftime('%Y-%m', 'now')"
    ) ?? 0),
];

$featuredClasses = fetchAllRows(
    "SELECT cs.class_id,
            cs.title,
            cs.class_date,
            cs.start_time,
            cs.level,
            cs.image_url,
            cs.description,
            t.full_name AS trainer_name
     FROM class_sessions cs
     JOIN trainers t ON t.trainer_id = cs.trainer_id
     WHERE datetime(cs.class_date || ' ' || cs.start_time) >= datetime('now')
     ORDER BY cs.class_date ASC, cs.start_time ASC
     LIMIT 4"
);

$plans = membershipPlanOptions();

renderHeader('home', [
    'public' => true,
    'title' => 'Complete Gym Management Website',
    'description' => 'PulseFit demonstrates member registration, staff login, bookings, attendance, payments, receipts, settings, and reporting in one connected web application.',
    'hero_image' => 'assets/images/hero-gym.svg',
    'hero_chips' => [
        'Multi-page PHP application',
        'SQLite database with one SQL file',
        'Admin, manager, and front desk roles',
    ],
]);
?>

<section class="stats-grid">
    <article class="stat-card">
        <span class="stat-card__label">Active members</span>
        <strong><?= h((string) $stats['active_members']) ?></strong>
        <p>Current members with profiles that staff can search and update any time.</p>
    </article>
    <article class="stat-card">
        <span class="stat-card__label">Active memberships</span>
        <strong><?= h((string) $stats['active_memberships']) ?></strong>
        <p>Plans running now across starter, quarterly, premium, and annual packages.</p>
    </article>
    <article class="stat-card">
        <span class="stat-card__label">Upcoming classes</span>
        <strong><?= h((string) $stats['upcoming_classes']) ?></strong>
        <p>Scheduled classes with trainer allocation, images, capacity, and booking support.</p>
    </article>
    <article class="stat-card">
        <span class="stat-card__label">Income this month</span>
        <strong><?= h(formatCurrency($stats['monthly_income'])) ?></strong>
        <p>Completed revenue transactions captured through the payment and receipt workflow.</p>
    </article>
</section>

<section class="page-grid page-grid--dashboard">
    <article class="panel panel--wide">
        <div class="panel__header">
            <div>
                <p class="eyebrow">Core system features</p>
                <h3>Everything a gym management system should include</h3>
            </div>
        </div>
        <div class="feature-grid">
            <article class="info-card">
                <h4>Member registration & profiles</h4>
                <p class="muted-text">Add new members, upload profile image paths, update contact details, and monitor membership status.</p>
            </article>
            <article class="info-card">
                <h4>Membership plan management</h4>
                <p class="muted-text">Create multiple plan types, assign them to members, and calculate end dates automatically.</p>
            </article>
            <article class="info-card">
                <h4>Class scheduling & bookings</h4>
                <p class="muted-text">Publish classes, assign trainers, manage capacity, and reserve members into future sessions.</p>
            </article>
            <article class="info-card">
                <h4>Payment tracking & receipts</h4>
                <p class="muted-text">Store invoices, due dates, payment methods, overdue reminders, and printable receipt pages.</p>
            </article>
            <article class="info-card">
                <h4>Attendance history</h4>
                <p class="muted-text">Record gym visits and class attendance and connect class attendance back to booking status.</p>
            </article>
            <article class="info-card">
                <h4>Staff roles & settings</h4>
                <p class="muted-text">Separate admin, manager, and front desk access while keeping gym settings configurable.</p>
            </article>
        </div>
    </article>

    <article class="panel">
        <div class="panel__header">
            <div>
                <p class="eyebrow">Start using the system</p>
                <h3>Quick actions</h3>
            </div>
        </div>
        <div class="quick-links">
            <a href="<?= h(pageUrl('signup')) ?>">Create a member account</a>
            <a href="<?= h(pageUrl('login')) ?>">Staff login</a>
            <a href="<?= h(pageUrl('login')) ?>">Open the admin dashboard</a>
        </div>
        <div class="callout-card">
            <p class="eyebrow">Default staff password</p>
            <h4><?= h(DEFAULT_STAFF_PASSWORD) ?></h4>
            <p class="muted-text">Use the seeded admin, manager, or front desk email from the login page with this password.</p>
        </div>
    </article>
</section>

<section class="page-grid">
    <article class="panel panel--wide">
        <div class="panel__header">
            <div>
                <p class="eyebrow">Membership plans</p>
                <h3>Pricing packages for different member needs</h3>
            </div>
        </div>
        <div class="card-grid">
            <?php foreach ($plans as $plan): ?>
                <article class="info-card">
                    <h4><?= h($plan['plan_name']) ?></h4>
                    <p class="price-tag"><?= h(formatCurrency((float) $plan['price'])) ?></p>
                    <p><?= h((string) $plan['duration_weeks']) ?> weeks &bull; <?= h($plan['access_level']) ?></p>
                    <p class="muted-text"><strong>Perks:</strong> <?= h($plan['perks']) ?></p>
                    <p class="muted-text"><?= h($plan['description']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </article>
</section>

<section class="page-grid">
    <article class="panel panel--wide">
        <div class="panel__header">
            <div>
                <p class="eyebrow">Class showcase</p>
                <h3>Upcoming sessions with visuals</h3>
            </div>
        </div>
        <div class="showcase-grid">
            <?php foreach ($featuredClasses as $class): ?>
                <article class="showcase-card">
                    <img src="<?= h($class['image_url']) ?>" alt="<?= h($class['title']) ?>">
                    <div class="showcase-card__body">
                        <div class="showcase-card__top">
                            <h4><?= h($class['title']) ?></h4>
                            <?= renderStatusBadge((string) $class['level']) ?>
                        </div>
                        <p class="muted-text"><?= h($class['description']) ?></p>
                        <p><strong>Date:</strong> <?= h(formatDate($class['class_date'])) ?> at <?= h($class['start_time']) ?></p>
                        <p><strong>Trainer:</strong> <?= h($class['trainer_name']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </article>
</section>

<?php renderFooter(); ?>
