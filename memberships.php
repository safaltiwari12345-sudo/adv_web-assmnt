<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

handlePostRequest();
requireRole(pageMeta('memberships')['roles']);

$plans = membershipPlanOptions();
$members = memberOptions();
$membershipRows = fetchAllRows(
    "SELECT ms.membership_id,
            CONCAT(m.first_name, ' ', m.last_name) AS member_name,
            mp.plan_name,
            mp.price,
            ms.start_date,
            ms.end_date,
            ms.status
     FROM memberships ms
     JOIN members m ON m.member_id = ms.member_id
     JOIN membership_plans mp ON mp.plan_id = ms.plan_id
     ORDER BY ms.end_date DESC"
);

renderHeader('memberships', [
    'hero_image' => null,
    'hero_chips' => [
        'Plan management',
        'Automated end-date calculations',
        'Normalised membership data',
    ],
]);
?>

<section class="page-grid">
    <article class="panel">
        <div class="panel__header">
            <div>
                <p class="eyebrow">Plan catalogue</p>
                <h3>Create membership plan</h3>
            </div>
        </div>

        <?php if (hasRole(['Admin', 'Manager'])): ?>
            <form method="post" class="form-grid">
                <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
                <input type="hidden" name="action" value="create_plan">
                <input type="hidden" name="redirect_to" value="<?= h(pageUrl('memberships')) ?>">

                <label class="field field--full">
                    <span>Plan name</span>
                    <input type="text" name="plan_name" required>
                </label>
                <label class="field">
                    <span>Duration (weeks)</span>
                    <input type="number" name="duration_weeks" min="1" step="1" required>
                </label>
                <label class="field">
                    <span>Price</span>
                    <input type="number" name="price" min="0" step="0.01" required>
                </label>
                <label class="field field--full">
                    <span>Access level</span>
                    <input type="text" name="access_level" required>
                </label>
                <label class="field field--full">
                    <span>Perks</span>
                    <input type="text" name="perks" required>
                </label>
                <label class="field field--full">
                    <span>Description</span>
                    <textarea name="description" rows="4" required></textarea>
                </label>
                <button class="button" type="submit">Create plan</button>
            </form>
        <?php else: ?>
            <?php renderEmptyState('Only manager and admin accounts can create new membership plans.'); ?>
        <?php endif; ?>
    </article>

    <article class="panel">
        <div class="panel__header">
            <div>
                <p class="eyebrow">Assignment workflow</p>
                <h3>Assign membership to member</h3>
            </div>
        </div>

        <form method="post" class="form-grid">
            <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
            <input type="hidden" name="action" value="create_membership">
            <input type="hidden" name="redirect_to" value="<?= h(pageUrl('memberships')) ?>">

            <label class="field field--full">
                <span>Member</span>
                <select name="member_id" required>
                    <option value="">Select member</option>
                    <?php foreach ($members as $member): ?>
                        <option value="<?= h((string) $member['member_id']) ?>"><?= h($member['label']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="field field--full">
                <span>Plan</span>
                <select name="plan_id" required>
                    <option value="">Select plan</option>
                    <?php foreach ($plans as $plan): ?>
                        <option value="<?= h((string) $plan['plan_id']) ?>">
                            <?= h($plan['plan_name']) ?> - <?= h(formatCurrency((float) $plan['price'])) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="field">
                <span>Start date</span>
                <input type="date" name="start_date" value="<?= h(today()) ?>" required>
            </label>
            <label class="field">
                <span>Status</span>
                <select name="status" required>
                    <?php renderSelectOptions(membershipStatusOptions(), 'Active'); ?>
                </select>
            </label>
            <p class="helper-text">The end date is calculated automatically from the selected plan duration.</p>
            <button class="button" type="submit">Assign membership</button>
        </form>
    </article>
</section>

<section class="page-grid">
    <article class="panel">
        <div class="panel__header">
            <div>
                <p class="eyebrow">Plan pricing</p>
                <h3>Available packages</h3>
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

    <article class="panel panel--wide">
        <div class="panel__header">
            <div>
                <p class="eyebrow">Membership history</p>
                <h3>Assigned memberships</h3>
            </div>
        </div>

        <label class="field field--full field--search">
            <span>Instant filter</span>
            <input type="search" placeholder="Filter memberships by member or plan" data-filter-target="#memberships-table">
        </label>

        <?php if ($membershipRows === []): ?>
            <?php renderEmptyState('No memberships have been assigned yet.'); ?>
        <?php else: ?>
            <div class="table-wrapper">
                <table id="memberships-table">
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Plan</th>
                            <th>Price</th>
                            <th>Start</th>
                            <th>End</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($membershipRows as $membership): ?>
                            <tr data-search="<?= h(strtolower(implode(' ', array_map('strval', $membership)))) ?>">
                                <td><?= h($membership['member_name']) ?></td>
                                <td><?= h($membership['plan_name']) ?></td>
                                <td><?= h(formatCurrency((float) $membership['price'])) ?></td>
                                <td><?= h(formatDate($membership['start_date'])) ?></td>
                                <td><?= h(formatDate($membership['end_date'])) ?></td>
                                <td><?= renderStatusBadge((string) $membership['status']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </article>
</section>

<?php renderFooter(); ?>
