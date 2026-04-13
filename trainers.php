<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

handlePostRequest();
requireRole(pageMeta('trainers')['roles']);

$trainers = fetchAllRows(
    "SELECT t.trainer_id,
            t.full_name,
            t.specialty,
            t.email,
            t.phone,
            t.profile_image,
            t.status,
            COUNT(cs.class_id) AS total_classes
     FROM trainers t
     LEFT JOIN class_sessions cs ON cs.trainer_id = t.trainer_id
     GROUP BY t.trainer_id, t.full_name, t.specialty, t.email, t.phone, t.profile_image, t.status
     ORDER BY t.full_name ASC"
);

renderHeader('trainers', [
    'hero_image' => null,
    'hero_chips' => [
        'Trainer directory',
        'Class staffing support',
        'Profile image display',
    ],
]);
?>

<section class="page-grid page-grid--sidebar">
    <article class="panel">
        <div class="panel__header">
            <div>
                <p class="eyebrow">Create trainer</p>
                <h3>Add coaching staff</h3>
            </div>
        </div>

        <form method="post" class="form-grid">
            <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
            <input type="hidden" name="action" value="create_trainer">
            <input type="hidden" name="redirect_to" value="<?= h(pageUrl('trainers')) ?>">

            <label class="field field--full">
                <span>Full name</span>
                <input type="text" name="full_name" required>
            </label>
            <label class="field field--full">
                <span>Specialty</span>
                <input type="text" name="specialty" required>
            </label>
            <label class="field">
                <span>Email</span>
                <input type="email" name="email" required>
            </label>
            <label class="field">
                <span>Phone</span>
                <input type="text" name="phone" required>
            </label>
            <label class="field field--full">
                <span>Profile image path</span>
                <input type="text" name="profile_image" placeholder="Example: assets/images/trainer-generic.svg">
            </label>
            <label class="field field--full">
                <span>Status</span>
                <select name="status" required>
                    <?php renderSelectOptions(trainerStatusOptions(), 'Active'); ?>
                </select>
            </label>
            <button class="button" type="submit">Add trainer</button>
        </form>
    </article>

    <article class="panel panel--wide">
        <div class="panel__header">
            <div>
                <p class="eyebrow">Coaching team</p>
                <h3>Trainer directory</h3>
            </div>
        </div>

        <label class="field field--full field--search">
            <span>Instant filter</span>
            <input type="search" placeholder="Filter trainers by name or specialty" data-filter-target="#trainers-table">
        </label>

        <?php if ($trainers === []): ?>
            <?php renderEmptyState('No trainers are currently stored in the system.'); ?>
        <?php else: ?>
            <div class="table-wrapper">
                <table id="trainers-table">
                    <thead>
                        <tr>
                            <th>Trainer</th>
                            <th>Specialty</th>
                            <th>Contact</th>
                            <th>Classes</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($trainers as $trainer): ?>
                            <tr data-search="<?= h(strtolower(implode(' ', array_map('strval', $trainer)))) ?>">
                                <td>
                                    <div class="table-media">
                                        <?php renderImageThumb($trainer['profile_image'], $trainer['full_name']); ?>
                                        <div>
                                            <strong><?= h($trainer['full_name']) ?></strong>
                                            <p class="muted-text">Trainer ID <?= h((string) $trainer['trainer_id']) ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td><?= h($trainer['specialty']) ?></td>
                                <td>
                                    <p><?= h($trainer['email']) ?></p>
                                    <p class="muted-text"><?= h($trainer['phone']) ?></p>
                                </td>
                                <td><?= h((string) $trainer['total_classes']) ?></td>
                                <td><?= renderStatusBadge((string) $trainer['status']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </article>
</section>

<?php renderFooter(); ?>
