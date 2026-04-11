<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

handlePostRequest();

if (isLoggedIn()) {
    redirect(pageUrl('dashboard'));
}

$demoAccounts = fetchAllRows(
    'SELECT full_name, email, role
     FROM staff_accounts
     WHERE is_active = 1
     ORDER BY staff_id ASC'
);

renderHeader('login', [
    'public' => true,
    'title' => 'Staff Login',
    'description' => 'Use the seeded staff accounts to access the gym dashboard with admin, manager, or front desk permissions.',
    'hero_image' => 'assets/images/hero-gym.svg',
]);
?>

<section class="page-grid page-grid--sidebar">
    <article class="panel">
        <div class="panel__header">
            <div>
                <p class="eyebrow">Secure access</p>
                <h3>Staff sign in</h3>
            </div>
        </div>

        <form method="post" class="form-grid">
            <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
            <input type="hidden" name="action" value="login_staff">
            <input type="hidden" name="redirect_to" value="<?= h(pageUrl('dashboard')) ?>">

            <label class="field field--full">
                <span>Email</span>
                <input type="email" name="email" required>
            </label>
            <label class="field field--full">
                <span>Password</span>
                <input type="password" name="password" required>
            </label>
            <button class="button" type="submit">Sign in</button>
        </form>
    </article>

    <article class="panel panel--wide">
        <div class="panel__header">
            <div>
                <p class="eyebrow">Demo credentials</p>
                <h3>Seeded staff accounts</h3>
            </div>
        </div>

        <div class="callout-card">
            <p class="eyebrow">Default password for every seeded account</p>
            <h4><?= h(DEFAULT_STAFF_PASSWORD) ?></h4>
            <p class="muted-text">This makes the project easy to demonstrate quickly in class or during assessment.</p>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($demoAccounts as $account): ?>
                        <tr>
                            <td><?= h($account['full_name']) ?></td>
                            <td><?= h($account['email']) ?></td>
                            <td><?= renderStatusBadge((string) $account['role']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <ul class="stacked-list">
            <li>
                <div>
                    <strong>Admin</strong>
                    <p>Full access to staff management, settings, and all reports.</p>
                </div>
                <?= renderStatusBadge('Admin') ?>
            </li>
            <li>
                <div>
                    <strong>Manager</strong>
                    <p>Operational access to reports, classes, trainers, memberships, and payments.</p>
                </div>
                <?= renderStatusBadge('Manager') ?>
            </li>
            <li>
                <div>
                    <strong>Front Desk</strong>
                    <p>Day-to-day access for members, bookings, attendance, and payments.</p>
                </div>
                <?= renderStatusBadge('Front Desk') ?>
            </li>
        </ul>
    </article>
</section>

<?php renderFooter(); ?>
