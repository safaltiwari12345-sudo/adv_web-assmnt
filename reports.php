<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

handlePostRequest();
requireRole(pageMeta('reports')['roles']);

$topSpenders = fetchAllRows(
    "SELECT *
     FROM (
         SELECT m.member_id,
                CONCAT(m.first_name, ' ', m.last_name) AS member_name,
                (
                    SELECT COALESCE(SUM(p.amount), 0)
                    FROM payments p
                    WHERE p.member_id = m.member_id
                      AND p.status = 'Completed'
                ) AS total_spent
         FROM members m
     ) ranked_members
     ORDER BY total_spent DESC, member_name ASC
     LIMIT 5"
);

$membersWithoutBookings = fetchAllRows(
    "SELECT m.member_id,
            CONCAT(m.first_name, ' ', m.last_name) AS member_name,
            m.status
     FROM members m
     WHERE NOT EXISTS (
         SELECT 1
         FROM bookings b
         WHERE b.member_id = m.member_id
     )
     ORDER BY member_name ASC"
);

$popularClasses = fetchAllRows(
    "WITH class_utilisation AS (
         SELECT cs.class_id,
                cs.title,
                cs.class_date,
                cs.capacity,
                t.full_name AS trainer_name,
                COUNT(b.booking_id) AS booked_places,
                ROUND(COUNT(b.booking_id) * 100.0 / cs.capacity, 1) AS occupancy_rate
         FROM class_sessions cs
         JOIN trainers t ON t.trainer_id = cs.trainer_id
         LEFT JOIN bookings b ON b.class_id = cs.class_id
         GROUP BY cs.class_id, cs.title, cs.class_date, cs.capacity, t.full_name
     )
     SELECT *
     FROM class_utilisation
     WHERE occupancy_rate > (
         SELECT AVG(occupancy_rate)
         FROM class_utilisation
     )
     ORDER BY occupancy_rate DESC, class_date ASC"
);

$renewalsDue = fetchAllRows(
    "SELECT CONCAT(m.first_name, ' ', m.last_name) AS member_name,
            mp.plan_name,
            ms.end_date
     FROM memberships ms
     JOIN members m ON m.member_id = ms.member_id
     JOIN membership_plans mp ON mp.plan_id = ms.plan_id
     WHERE ms.status IN ('Active', 'Pending Renewal')
       AND ms.end_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 21 DAY)
     ORDER BY ms.end_date ASC"
);

$planMixRows = fetchAllRows(
    "SELECT mp.plan_name AS label,
            COUNT(ms.membership_id) AS total
     FROM membership_plans mp
     LEFT JOIN memberships ms ON ms.plan_id = mp.plan_id
     GROUP BY mp.plan_id, mp.plan_name
     ORDER BY total DESC, mp.plan_name ASC"
);
$planMix = array_map(
    static fn (array $row): array => ['label' => $row['label'], 'value' => (int) $row['total']],
    $planMixRows
);

renderHeader('reports', [
    'hero_image' => null,
    'hero_chips' => [
        'Nested subqueries',
        'NOT EXISTS and CTE examples',
        'Assessment-ready SQL reporting',
    ],
]);
?>

<section class="page-grid">
    <article class="panel panel--wide">
        <div class="panel__header">
            <div>
                <p class="eyebrow">Advanced SQL example</p>
                <h3>Top spending members</h3>
            </div>
            <p class="muted-text">Uses a nested subquery to calculate each member’s completed spending before ranking the result.</p>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Member</th>
                        <th>Total spent</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($topSpenders as $spender): ?>
                        <tr>
                            <td><?= h($spender['member_name']) ?></td>
                            <td><?= h(formatCurrency((float) $spender['total_spent'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </article>

    <article class="panel">
        <div class="panel__header">
            <div>
                <p class="eyebrow">Plan mix</p>
                <h3>Membership distribution</h3>
            </div>
        </div>
        <div
            class="chart-card"
            data-bar-chart="<?= h((string) json_encode($planMix)) ?>"
            data-chart-prefix=""
            data-chart-decimals="0"
        ></div>
    </article>
</section>

<section class="page-grid">
    <article class="panel">
        <div class="panel__header">
            <div>
                <p class="eyebrow">Anti-join example</p>
                <h3>Members without bookings</h3>
            </div>
            <p class="muted-text">Uses NOT EXISTS to identify members who have never booked a class.</p>
        </div>
        <?php if ($membersWithoutBookings === []): ?>
            <?php renderEmptyState('Every member has booked at least one class.'); ?>
        <?php else: ?>
            <ul class="stacked-list">
                <?php foreach ($membersWithoutBookings as $member): ?>
                    <li>
                        <div>
                            <strong><?= h($member['member_name']) ?></strong>
                            <p>Member ID <?= h((string) $member['member_id']) ?></p>
                        </div>
                        <?= renderStatusBadge((string) $member['status']) ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </article>

    <article class="panel panel--wide">
        <div class="panel__header">
            <div>
                <p class="eyebrow">CTE example</p>
                <h3>Above-average class utilisation</h3>
            </div>
            <p class="muted-text">Uses a common table expression to calculate occupancy and compare classes against the average.</p>
        </div>
        <?php if ($popularClasses === []): ?>
            <?php renderEmptyState('No classes are above the current average occupancy.'); ?>
        <?php else: ?>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Class</th>
                            <th>Date</th>
                            <th>Trainer</th>
                            <th>Bookings</th>
                            <th>Occupancy</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($popularClasses as $class): ?>
                            <tr>
                                <td><?= h($class['title']) ?></td>
                                <td><?= h(formatDate($class['class_date'])) ?></td>
                                <td><?= h($class['trainer_name']) ?></td>
                                <td><?= h((string) $class['booked_places']) ?>/<?= h((string) $class['capacity']) ?></td>
                                <td><?= h((string) $class['occupancy_rate']) ?>%</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </article>
</section>

<section class="page-grid">
    <article class="panel panel--wide">
        <div class="panel__header">
            <div>
                <p class="eyebrow">Renewal intelligence</p>
                <h3>Memberships ending soon</h3>
            </div>
        </div>
        <?php if ($renewalsDue === []): ?>
            <?php renderEmptyState('No memberships are due for renewal in the next 21 days.'); ?>
        <?php else: ?>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Plan</th>
                            <th>End date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($renewalsDue as $renewal): ?>
                            <tr>
                                <td><?= h($renewal['member_name']) ?></td>
                                <td><?= h($renewal['plan_name']) ?></td>
                                <td><?= h(formatDate($renewal['end_date'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </article>
</section>

<?php renderFooter(); ?>
