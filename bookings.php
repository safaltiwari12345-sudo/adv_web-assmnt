<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

handlePostRequest();
requireRole(pageMeta('bookings')['roles']);

$members = fetchAllRows(
    "SELECT DISTINCT m.member_id,
            CONCAT(m.first_name, ' ', m.last_name, ' - active membership') AS label
     FROM members m
     JOIN memberships ms ON ms.member_id = m.member_id
     WHERE ms.status IN ('Active', 'Pending Renewal')
       AND CURDATE() BETWEEN ms.start_date AND ms.end_date
     ORDER BY m.first_name ASC, m.last_name ASC"
);

$classes = fetchAllRows(
    "SELECT cs.class_id,
            cs.title,
            cs.class_date,
            cs.start_time,
            cs.capacity,
            COUNT(b.booking_id) AS booked_places
     FROM class_sessions cs
     LEFT JOIN bookings b ON b.class_id = cs.class_id
     WHERE TIMESTAMP(cs.class_date, cs.start_time) >= NOW()
     GROUP BY cs.class_id, cs.title, cs.class_date, cs.start_time, cs.capacity
     ORDER BY cs.class_date ASC, cs.start_time ASC"
);

$bookingRows = fetchAllRows(
    "SELECT b.booking_id,
            CONCAT(m.first_name, ' ', m.last_name) AS member_name,
            cs.title,
            cs.class_date,
            cs.start_time,
            b.booking_date,
            b.attendance_status,
            COALESCE(b.notes, '') AS notes
     FROM bookings b
     JOIN members m ON m.member_id = b.member_id
     JOIN class_sessions cs ON cs.class_id = b.class_id
     ORDER BY cs.class_date ASC, cs.start_time ASC"
);

renderHeader('bookings', [
    'hero_image' => null,
    'hero_chips' => [
        'Future class reservations',
        'Capacity validation',
        'Membership eligibility checks',
    ],
]);
?>

<section class="page-grid page-grid--sidebar">
    <article class="panel">
        <div class="panel__header">
            <div>
                <p class="eyebrow">Reserve a place</p>
                <h3>Create booking</h3>
            </div>
        </div>

        <form method="post" class="form-grid">
            <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
            <input type="hidden" name="action" value="create_booking">
            <input type="hidden" name="redirect_to" value="<?= h(pageUrl('bookings')) ?>">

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
                <span>Class</span>
                <select name="class_id" required>
                    <option value="">Select class</option>
                    <?php foreach ($classes as $class): ?>
                        <option value="<?= h((string) $class['class_id']) ?>">
                            <?= h($class['title']) ?> - <?= h($class['class_date']) ?> <?= h($class['start_time']) ?> (<?= h((string) ((int) $class['capacity'] - (int) $class['booked_places'])) ?> seats left)
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="field field--full">
                <span>Notes</span>
                <textarea name="notes" rows="4" placeholder="Optional coaching or booking notes"></textarea>
            </label>
            <p class="helper-text">The system prevents duplicate bookings, past bookings, full classes, and members without active memberships.</p>
            <button class="button" type="submit">Create booking</button>
        </form>
    </article>

    <article class="panel panel--wide">
        <div class="panel__header">
            <div>
                <p class="eyebrow">Booking register</p>
                <h3>Current class reservations</h3>
            </div>
        </div>

        <label class="field field--full field--search">
            <span>Instant filter</span>
            <input type="search" placeholder="Filter bookings" data-filter-target="#bookings-table">
        </label>

        <?php if ($bookingRows === []): ?>
            <?php renderEmptyState('No bookings have been created yet.'); ?>
        <?php else: ?>
            <div class="table-wrapper">
                <table id="bookings-table">
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Class</th>
                            <th>Schedule</th>
                            <th>Booked on</th>
                            <th>Status</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookingRows as $booking): ?>
                            <tr data-search="<?= h(strtolower(implode(' ', array_map('strval', $booking)))) ?>">
                                <td><?= h($booking['member_name']) ?></td>
                                <td><?= h($booking['title']) ?></td>
                                <td><?= h(formatDate($booking['class_date'])) ?> at <?= h($booking['start_time']) ?></td>
                                <td><?= h(formatDate($booking['booking_date'])) ?></td>
                                <td><?= renderStatusBadge((string) $booking['attendance_status']) ?></td>
                                <td><?= h($booking['notes'] !== '' ? $booking['notes'] : 'No notes') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </article>
</section>

<?php renderFooter(); ?>
