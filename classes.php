<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

handlePostRequest();
requireRole(pageMeta('classes')['roles']);

$trainers = trainerOptions();
$classes = fetchAllRows(
    "SELECT cs.class_id,
            cs.title,
            cs.class_date,
            cs.start_time,
            cs.duration_minutes,
            cs.room_name,
            cs.capacity,
            cs.level,
            cs.image_url,
            cs.description,
            t.full_name AS trainer_name,
            COUNT(b.booking_id) AS booked_places
     FROM class_sessions cs
     JOIN trainers t ON t.trainer_id = cs.trainer_id
     LEFT JOIN bookings b ON b.class_id = cs.class_id
     GROUP BY cs.class_id,
              cs.title,
              cs.class_date,
              cs.start_time,
              cs.duration_minutes,
              cs.room_name,
              cs.capacity,
              cs.level,
              cs.image_url,
              cs.description,
              t.full_name
     ORDER BY cs.class_date ASC, cs.start_time ASC"
);

renderHeader('classes', [
    'hero_image' => null,
    'hero_chips' => [
        'Weekly timetable management',
        'Trainer-linked classes',
        'Capacity and occupancy tracking',
    ],
]);
?>

<section class="page-grid page-grid--sidebar">
    <article class="panel">
        <div class="panel__header">
            <div>
                <p class="eyebrow">Timetable management</p>
                <h3>Schedule a class</h3>
            </div>
        </div>

        <?php if (hasRole(['Admin', 'Manager'])): ?>
            <form method="post" class="form-grid">
                <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
                <input type="hidden" name="action" value="create_class">
                <input type="hidden" name="redirect_to" value="<?= h(pageUrl('classes')) ?>">

                <label class="field field--full">
                    <span>Class title</span>
                    <input type="text" name="title" required>
                </label>
                <label class="field">
                    <span>Date</span>
                    <input type="date" name="class_date" value="<?= h(today()) ?>" required>
                </label>
                <label class="field">
                    <span>Start time</span>
                    <input type="time" name="start_time" required>
                </label>
                <label class="field">
                    <span>Duration (minutes)</span>
                    <input type="number" name="duration_minutes" min="15" max="240" step="5" required>
                </label>
                <label class="field">
                    <span>Capacity</span>
                    <input type="number" name="capacity" min="1" max="80" step="1" required>
                </label>
                <label class="field field--full">
                    <span>Room</span>
                    <input type="text" name="room_name" required>
                </label>
                <label class="field">
                    <span>Level</span>
                    <select name="level" required>
                        <?php renderSelectOptions(classLevelOptions(), 'Beginner'); ?>
                    </select>
                </label>
                <label class="field">
                    <span>Trainer</span>
                    <select name="trainer_id" required>
                        <option value="">Select trainer</option>
                        <?php foreach ($trainers as $trainer): ?>
                            <option value="<?= h((string) $trainer['trainer_id']) ?>"><?= h($trainer['label']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label class="field field--full">
                    <span>Image path (optional)</span>
                    <input type="text" name="image_url" placeholder="Example: assets/images/class-strength.svg">
                </label>
                <label class="field field--full">
                    <span>Description</span>
                    <textarea name="description" rows="4" required></textarea>
                </label>
                <button class="button" type="submit">Schedule class</button>
            </form>
        <?php else: ?>
            <?php renderEmptyState('Front desk users can view the timetable, but only managers and admins can schedule new classes.'); ?>
        <?php endif; ?>
    </article>

    <article class="panel panel--wide">
        <div class="panel__header">
            <div>
                <p class="eyebrow">Visual timetable</p>
                <h3>Published classes</h3>
            </div>
        </div>

        <div class="showcase-grid">
            <?php foreach (array_slice($classes, 0, 4) as $class): ?>
                <article class="showcase-card">
                    <img src="<?= h($class['image_url']) ?>" alt="<?= h($class['title']) ?>">
                    <div class="showcase-card__body">
                        <div class="showcase-card__top">
                            <h4><?= h($class['title']) ?></h4>
                            <?= renderStatusBadge((string) $class['level']) ?>
                        </div>
                        <p class="muted-text"><?= h($class['description']) ?></p>
                        <p><strong>Trainer:</strong> <?= h($class['trainer_name']) ?></p>
                        <p><strong>Room:</strong> <?= h($class['room_name']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <label class="field field--full field--search">
            <span>Instant filter</span>
            <input type="search" placeholder="Filter class schedule" data-filter-target="#classes-table">
        </label>

        <?php if ($classes === []): ?>
            <?php renderEmptyState('No classes have been scheduled yet.'); ?>
        <?php else: ?>
            <div class="table-wrapper">
                <table id="classes-table">
                    <thead>
                        <tr>
                            <th>Class</th>
                            <th>Date &amp; time</th>
                            <th>Trainer</th>
                            <th>Room</th>
                            <th>Occupancy</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($classes as $class): ?>
                            <?php $occupancy = (int) round(((int) $class['booked_places'] / (int) $class['capacity']) * 100); ?>
                            <tr data-search="<?= h(strtolower(implode(' ', array_map('strval', $class)))) ?>">
                                <td>
                                    <strong><?= h($class['title']) ?></strong>
                                    <p class="muted-text"><?= h($class['duration_minutes']) ?> minutes &bull; <?= h($class['level']) ?></p>
                                </td>
                                <td><?= h(formatDate($class['class_date'])) ?> at <?= h($class['start_time']) ?></td>
                                <td><?= h($class['trainer_name']) ?></td>
                                <td><?= h($class['room_name']) ?></td>
                                <td>
                                    <div class="occupancy">
                                        <div class="occupancy__bar">
                                            <span style="width: <?= h((string) $occupancy) ?>%"></span>
                                        </div>
                                        <small><?= h((string) $class['booked_places']) ?>/<?= h((string) $class['capacity']) ?></small>
                                    </div>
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
