<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

handlePostRequest();
requireRole(pageMeta('dashboard')['roles']);

$stats = [
    'active_members' => (int) (fetchValue("SELECT COUNT(*) FROM members WHERE status = 'Active'") ?? 0),
    'active_memberships' => (int) (fetchValue(
        "SELECT COUNT(*)
         FROM memberships
         WHERE status IN ('Active', 'Pending Renewal')
           AND CURDATE() BETWEEN start_date AND end_date"
    ) ?? 0),
    'upcoming_classes' => (int) (fetchValue(
        "SELECT COUNT(*)
         FROM class_sessions
         WHERE TIMESTAMP(class_date, start_time) >= NOW()"
    ) ?? 0),
    'overdue_payments' => (int) (fetchValue(
        "SELECT COUNT(*)
         FROM payments
         WHERE status = 'Pending'
           AND due_date < CURDATE()"
    ) ?? 0),
    'monthly_income' => (float) (fetchValue(
        "SELECT COALESCE(SUM(amount), 0)
         FROM payments
         WHERE status = 'Completed'
           AND DATE_FORMAT(payment_date, '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m')"
    ) ?? 0),
];

$revenueTrendRows = fetchAllRows(
    "SELECT month_key, month_label, total
     FROM (
         SELECT DATE_FORMAT(payment_date, '%Y-%m') AS month_key,
                DATE_FORMAT(payment_date, '%m/%Y') AS month_label,
                ROUND(SUM(amount), 2) AS total
         FROM payments
         WHERE status = 'Completed'
         GROUP BY DATE_FORMAT(payment_date, '%Y-%m'), DATE_FORMAT(payment_date, '%m/%Y')
         ORDER BY month_key DESC
         LIMIT 6
     ) monthly_revenue
     ORDER BY month_key ASC"
);
$revenueTrend = array_map(
    static fn (array $row): array => [
        'label' => $row['month_label'],
        'value' => (float) $row['total'],
    ],
    $revenueTrendRows
);

$occupancyRows = fetchAllRows(
    "SELECT cs.title AS label,
            ROUND(COUNT(b.booking_id) * 100.0 / cs.capacity, 1) AS total
     FROM class_sessions cs
     LEFT JOIN bookings b ON b.class_id = cs.class_id
     GROUP BY cs.class_id, cs.title, cs.capacity, cs.class_date
     ORDER BY total DESC, cs.class_date ASC
     LIMIT 5"
);
$occupancyTrend = array_map(
    static fn (array $row): array => [
        'label' => $row['label'],
        'value' => (float) $row['total'],
    ],
    $occupancyRows
);

$upcomingClasses = fetchAllRows(
    "SELECT cs.title,
            cs.class_date,
            cs.start_time,
            cs.capacity,
            t.full_name AS trainer_name,
            COUNT(b.booking_id) AS booked_places
     FROM class_sessions cs
     JOIN trainers t ON t.trainer_id = cs.trainer_id
     LEFT JOIN bookings b ON b.class_id = cs.class_id
     WHERE TIMESTAMP(cs.class_date, cs.start_time) >= NOW()
     GROUP BY cs.class_id, cs.title, cs.class_date, cs.start_time, cs.capacity, t.full_name
     ORDER BY cs.class_date ASC, cs.start_time ASC
     LIMIT 5"
);

$overdueRows = fetchAllRows(
    "SELECT p.payment_id,
            p.invoice_number,
            p.due_date,
            p.amount,
            CONCAT(m.first_name, ' ', m.last_name) AS member_name
     FROM payments p
     JOIN members m ON m.member_id = p.member_id
     WHERE p.status = 'Pending'
       AND p.due_date < CURDATE()
     ORDER BY p.due_date ASC"
);

$recentAttendance = fetchAllRows(
    "SELECT a.attendance_date,
            a.attendance_type,
            a.status,
            CONCAT(m.first_name, ' ', m.last_name) AS member_name,
            COALESCE(cs.title, 'Gym Floor Visit') AS session_name
     FROM attendance_records a
     JOIN members m ON m.member_id = a.member_id
     LEFT JOIN class_sessions cs ON cs.class_id = a.class_id
     ORDER BY a.attendance_date DESC, a.attendance_id DESC
     LIMIT 6"
);

renderHeader('dashboard', [
    'hero_image' => null,
    'hero_chips' => [
        'Live operational metrics',
        'Revenue and attendance insights',
        'Role-based management',
    ],
]);
?>

<section class="stats-grid">
    <article class="stat-card">
        <span class="stat-card__label">Active members</span>
        <strong><?= h((string) $stats['active_members']) ?></strong>
        <p>Members currently available for bookings and ongoing engagement.</p>
    </article>
    <article class="stat-card">
        <span class="stat-card__label">Active memberships</span>
        <strong><?= h((string) $stats['active_memberships']) ?></strong>
        <p>Plans still valid based on current dates and membership status.</p>
    </article>
    <article class="stat-card">
        <span class="stat-card__label">Upcoming classes</span>
        <strong><?= h((string) $stats['upcoming_classes']) ?></strong>
        <p>Future sessions already published in the timetable.</p>
    </article>
    <article class="stat-card">
        <span class="stat-card__label">Monthly income</span>
        <strong><?= h(formatCurrency($stats['monthly_income'])) ?></strong>
        <p>Completed digital payments captured during the current month.</p>
    </article>
    <article class="stat-card">
        <span class="stat-card__label">Overdue invoices</span>
        <strong><?= h((string) $stats['overdue_payments']) ?></strong>
        <p>Pending payments with due dates earlier than today.</p>
    </article>
</section>

<section class="page-grid page-grid--dashboard">
    <article class="panel panel--wide">
        <div class="panel__header">
            <div>
                <p class="eyebrow">Financial analytics</p>
                <h3>Revenue trend</h3>
            </div>
            <p class="muted-text">Monthly completed income displayed using JavaScript-based bar charts.</p>
        </div>
        <div
            class="chart-card"
            data-bar-chart="<?= h((string) json_encode($revenueTrend)) ?>"
            data-chart-prefix="<?= h(currencySymbol()) ?>"
            data-chart-decimals="2"
        ></div>
    </article>

    <article class="panel">
        <div class="panel__header">
            <div>
                <p class="eyebrow">Capacity analysis</p>
                <h3>Class occupancy</h3>
            </div>
        </div>
        <div
            class="chart-card"
            data-bar-chart="<?= h((string) json_encode($occupancyTrend)) ?>"
            data-chart-prefix=""
            data-chart-decimals="1"
        ></div>
    </article>
</section>

<section class="page-grid page-grid--dashboard">
    <article class="panel panel--wide">
        <div class="panel__header">
            <div>
                <p class="eyebrow">Upcoming schedule</p>
                <h3>Next classes</h3>
            </div>
        </div>
        <?php if ($upcomingClasses === []): ?>
            <?php renderEmptyState('No upcoming classes are currently scheduled.'); ?>
        <?php else: ?>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Class</th>
                            <th>Date</th>
                            <th>Trainer</th>
                            <th>Occupancy</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($upcomingClasses as $class): ?>
                            <?php $occupancy = (int) round(((int) $class['booked_places'] / (int) $class['capacity']) * 100); ?>
                            <tr>
                                <td><?= h($class['title']) ?></td>
                                <td><?= h(formatDate($class['class_date'])) ?> at <?= h($class['start_time']) ?></td>
                                <td><?= h($class['trainer_name']) ?></td>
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

    <article class="panel">
        <div class="panel__header">
            <div>
                <p class="eyebrow">Payment reminders</p>
                <h3>Overdue invoices</h3>
            </div>
        </div>
        <?php if ($overdueRows === []): ?>
            <?php renderEmptyState('No overdue invoices are waiting for follow-up.'); ?>
        <?php else: ?>
            <ul class="stacked-list">
                <?php foreach ($overdueRows as $invoice): ?>
                    <li>
                        <div>
                            <strong><?= h($invoice['member_name']) ?></strong>
                            <p><?= h($invoice['invoice_number']) ?> &bull; <?= h(formatCurrency((float) $invoice['amount'])) ?></p>
                        </div>
                        <span><?= h(formatDate($invoice['due_date'])) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </article>
</section>

<section class="page-grid">
    <article class="panel panel--wide">
        <div class="panel__header">
            <div>
                <p class="eyebrow">Attendance summary</p>
                <h3>Recent attendance records</h3>
            </div>
        </div>
        <?php if ($recentAttendance === []): ?>
            <?php renderEmptyState('No attendance records have been entered yet.'); ?>
        <?php else: ?>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Session</th>
                            <th>Type</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentAttendance as $attendance): ?>
                            <tr>
                                <td><?= h($attendance['member_name']) ?></td>
                                <td><?= h($attendance['session_name']) ?></td>
                                <td><?= h($attendance['attendance_type']) ?></td>
                                <td><?= h(formatDate($attendance['attendance_date'])) ?></td>
                                <td><?= renderStatusBadge((string) $attendance['status']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </article>
</section>

<?php renderFooter(); ?>
