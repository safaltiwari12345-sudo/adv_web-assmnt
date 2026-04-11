<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

handlePostRequest();
requireRole(pageMeta('staff')['roles']);

$staffAccounts = fetchAllRows(
    'SELECT staff_id, full_name, email, phone, role, is_active, created_at, last_login_at
     FROM staff_accounts
     ORDER BY staff_id ASC'
);

renderHeader('staff', [
    'hero_image' => null,
    'hero_chips' => [
        'Role-based access control',
        'Admin-only staff creation',
        'Operational accountability',
    ],
]);
?>

<section class="page-grid page-grid--sidebar">
    <article class="panel">
        <div class="panel__header">
            <div>
                <p class="eyebrow">Access management</p>
                <h3>Create staff account</h3>
            </div>
        </div>

        <form method="post" class="form-grid">
            <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
            <input type="hidden" name="action" value="create_staff">
            <input type="hidden" name="redirect_to" value="<?= h(pageUrl('staff')) ?>">

            <label class="field field--full">
                <span>Full name</span>
                <input type="text" name="full_name" required>
            </label>
            <label class="field field--full">
                <span>Email</span>
                <input type="email" name="email" required>
            </label>
            <label class="field field--full">
                <span>Phone</span>
                <input type="text" name="phone" required>
            </label>
            <label class="field field--full">
                <span>Role</span>
                <select name="role" required>
                    <?php renderSelectOptions(staffRoleOptions(), 'Front Desk'); ?>
                </select>
            </label>
            <label class="field field--full">
                <span>Password</span>
                <input type="text" name="password" placeholder="Leave blank to use default password <?= h(DEFAULT_STAFF_PASSWORD) ?>">
            </label>
            <label class="field field--full">
                <span>Account status</span>
                <select name="is_active" required>
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </label>
            <button class="button" type="submit">Create staff account</button>
        </form>
    </article>

    <article class="panel panel--wide">
        <div class="panel__header">
            <div>
                <p class="eyebrow">Current staff</p>
                <h3>Role directory</h3>
            </div>
        </div>

        <div class="callout-card">
            <p class="eyebrow">Default seeded password</p>
            <h4><?= h(DEFAULT_STAFF_PASSWORD) ?></h4>
            <p class="muted-text">The seeded accounts use the same password to simplify assessment demonstrations.</p>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Role</th>
                        <th>Contact</th>
                        <th>Created</th>
                        <th>Last login</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($staffAccounts as $staff): ?>
                        <tr>
                            <td>
                                <strong><?= h($staff['full_name']) ?></strong>
                                <p class="muted-text"><?= h($staff['email']) ?></p>
                            </td>
                            <td>
                                <?= renderStatusBadge((string) $staff['role']) ?>
                                <p class="muted-text"><?= (int) $staff['is_active'] === 1 ? 'Active account' : 'Inactive account' ?></p>
                            </td>
                            <td><?= h($staff['phone']) ?></td>
                            <td><?= h(formatDateTime($staff['created_at'])) ?></td>
                            <td><?= h(formatDateTime($staff['last_login_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </article>
</section>

<?php renderFooter(); ?>
