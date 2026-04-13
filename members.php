<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

handlePostRequest();
requireRole(pageMeta('members')['roles']);

$search = requestString('search', $_GET) ?? '';
$editId = requestInt('edit', $_GET);
$editMember = $editId === null
    ? null
    : fetchRow('SELECT * FROM members WHERE member_id = :member_id', ['member_id' => $editId]);

$members = fetchAllRows(
    "SELECT m.member_id,
            m.first_name,
            m.last_name,
            m.email,
            m.phone,
            m.gender,
            m.date_of_birth,
            m.emergency_contact,
            m.profile_image,
            m.join_date,
            m.status,
            m.notes,
            COALESCE(
                (
                    SELECT mp.plan_name
                    FROM memberships ms
                    JOIN membership_plans mp ON mp.plan_id = ms.plan_id
                    WHERE ms.member_id = m.member_id
                    ORDER BY ms.end_date DESC
                    LIMIT 1
                ),
                'No membership'
            ) AS current_plan
     FROM members m
     WHERE :search = ''
        OR m.first_name LIKE :term
        OR m.last_name LIKE :term
        OR m.email LIKE :term
        OR m.phone LIKE :term
         ORDER BY m.join_date DESC, m.last_name ASC",
    [
        'search' => $search,
        'term' => '%' . $search . '%',
    ]
);

$memberCounts = fetchAllRows(
    'SELECT status, COUNT(*) AS total
     FROM members
     GROUP BY status
     ORDER BY total DESC'
);

renderHeader('members', [
    'hero_image' => null,
    'hero_chips' => [
        'Member search and editing',
        'Profile image support',
        'Connected membership status',
    ],
]);
?>

<section class="page-grid page-grid--sidebar">
    <article class="panel">
        <div class="panel__header">
            <div>
                <p class="eyebrow"><?= $editMember === null ? 'Create record' : 'Update record' ?></p>
                <h3><?= $editMember === null ? 'Add new member' : 'Edit member details' ?></h3>
            </div>
        </div>

        <form method="post" class="form-grid">
            <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
            <input type="hidden" name="action" value="<?= h($editMember === null ? 'create_member' : 'update_member') ?>">
            <input type="hidden" name="redirect_to" value="<?= h($editMember === null ? pageUrl('members') : pageUrl('members', ['edit' => (string) $editMember['member_id']])) ?>">
            <?php if ($editMember !== null): ?>
                <input type="hidden" name="member_id" value="<?= h((string) $editMember['member_id']) ?>">
            <?php endif; ?>

            <label class="field">
                <span>First name</span>
                <input type="text" name="first_name" value="<?= h($editMember['first_name'] ?? '') ?>" required>
            </label>
            <label class="field">
                <span>Last name</span>
                <input type="text" name="last_name" value="<?= h($editMember['last_name'] ?? '') ?>" required>
            </label>
            <label class="field">
                <span>Email</span>
                <input type="email" name="email" value="<?= h($editMember['email'] ?? '') ?>" required>
            </label>
            <label class="field">
                <span>Phone</span>
                <input type="text" name="phone" value="<?= h($editMember['phone'] ?? '') ?>" required>
            </label>
            <label class="field">
                <span>Gender</span>
                <select name="gender" required>
                    <option value="">Select gender</option>
                    <?php renderSelectOptions(genderOptions(), $editMember['gender'] ?? null); ?>
                </select>
            </label>
            <label class="field">
                <span>Date of birth</span>
                <input type="date" name="date_of_birth" value="<?= h($editMember['date_of_birth'] ?? '') ?>">
            </label>
            <label class="field field--full">
                <span>Emergency contact</span>
                <input type="text" name="emergency_contact" value="<?= h($editMember['emergency_contact'] ?? '') ?>">
            </label>
            <label class="field field--full">
                <span>Profile image path</span>
                <input type="text" name="profile_image" value="<?= h($editMember['profile_image'] ?? '') ?>" placeholder="Example: assets/images/member-female-1.svg">
            </label>
            <label class="field">
                <span>Join date</span>
                <input type="date" name="join_date" value="<?= h($editMember['join_date'] ?? today()) ?>" required>
            </label>
            <label class="field">
                <span>Status</span>
                <select name="status" required>
                    <?php renderSelectOptions(memberStatusOptions(), $editMember['status'] ?? 'Active'); ?>
                </select>
            </label>
            <label class="field field--full">
                <span>Notes</span>
                <textarea name="notes" rows="4"><?= h($editMember['notes'] ?? '') ?></textarea>
            </label>
            <button class="button" type="submit"><?= $editMember === null ? 'Add member' : 'Save changes' ?></button>
            <?php if ($editMember !== null): ?>
                <a class="button button--secondary" href="<?= h(pageUrl('members')) ?>">Cancel edit</a>
            <?php endif; ?>
        </form>
    </article>

    <article class="panel panel--wide">
        <div class="panel__header">
            <div>
                <p class="eyebrow">Member register</p>
                <h3>Search and manage members</h3>
            </div>
            <div class="summary-pills">
                <?php foreach ($memberCounts as $count): ?>
                    <span><?= h($count['status']) ?>: <?= h((string) $count['total']) ?></span>
                <?php endforeach; ?>
            </div>
        </div>

        <form method="get" class="inline-search">
            <input type="search" name="search" value="<?= h($search) ?>" placeholder="Search by member name, phone, or email">
            <button class="button button--secondary" type="submit">Search</button>
        </form>

        <label class="field field--full field--search">
            <span>Instant browser filter</span>
            <input type="search" placeholder="Filter members in the table" data-filter-target="#members-table">
        </label>

        <?php if ($members === []): ?>
            <?php renderEmptyState('No members matched the current search criteria.'); ?>
        <?php else: ?>
            <div class="table-wrapper">
                <table id="members-table">
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Contact</th>
                            <th>Joined</th>
                            <th>Current plan</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($members as $member): ?>
                            <tr data-search="<?= h(strtolower(implode(' ', array_map('strval', $member)))) ?>">
                                <td>
                                    <div class="table-media">
                                        <?php renderImageThumb($member['profile_image'], $member['first_name'] . ' ' . $member['last_name']); ?>
                                        <div>
                                            <strong><?= h($member['first_name'] . ' ' . $member['last_name']) ?></strong>
                                            <p class="muted-text"><?= h($member['gender']) ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <p><?= h($member['email']) ?></p>
                                    <p class="muted-text"><?= h($member['phone']) ?></p>
                                </td>
                                <td><?= h(formatDate($member['join_date'])) ?></td>
                                <td><?= h($member['current_plan']) ?></td>
                                <td><?= renderStatusBadge((string) $member['status']) ?></td>
                                <td class="table-actions">
                                    <a class="button button--secondary button--small" href="<?= h(pageUrl('members', ['edit' => (string) $member['member_id']])) ?>">Edit</a>
                                    <a class="button button--ghost button--small" href="<?= h(pageUrl('bookings')) ?>">Book</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </article>
</section>

<?php renderFooter(); ?>
