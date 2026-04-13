<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

handlePostRequest();
requireRole(pageMeta('attendance')['roles']);

$members = memberOptions();
$classes = classOptions();
$attendanceRows = fetchAllRows(
    "SELECT a.attendance_id,
            a.attendance_date,
            a.attendance_type,
            a.status,
            COALESCE(a.notes, '') AS notes,
            CONCAT(m.first_name, ' ', m.last_name) AS member_name,
            COALESCE(cs.title, 'Gym Floor Visit') AS class_name,
            COALESCE(s.full_name, 'System') AS staff_name
     FROM attendance_records a
     JOIN members m ON m.member_id = a.member_id
     LEFT JOIN class_sessions cs ON cs.class_id = a.class_id
     LEFT JOIN staff_accounts s ON s.staff_id = a.recorded_by
     ORDER BY a.attendance_date DESC, a.attendance_id DESC"
);

$attendanceSummary = fetchAllRows(
    'SELECT attendance_type AS label, COUNT(*) AS total
     FROM attendance_records
     GROUP BY attendance_type
     ORDER BY total DESC'
);
$attendanceChart = array_map(
    static fn (array $row): array => ['label' => $row['label'], 'value' => (int) $row['total']],
    $attendanceSummary
);

renderHeader('attendance', [
    'hero_image' => null,
    'hero_chips' => [
        'Gym visit records',
        'Class attendance tracking',
        'Member history support',
    ],
]);
?>

<section class="page-grid">
    <article class="panel">
        <div class="panel__header">
            <div>
                <p class="eyebrow">Daily operations</p>
                <h3>Record attendance</h3>
            </div>
        </div>

        <form method="post" class="form-grid">
            <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
            <input type="hidden" name="action" value="create_attendance">
            <input type="hidden" name="redirect_to" value="<?= h(pageUrl('attendance')) ?>">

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
                <span>Class (optional)</span>
                <select name="class_id">
                    <option value="">No linked class</option>
                    <?php foreach ($classes as $class): ?>
                        <option value="<?= h((string) $class['class_id']) ?>"><?= h($class['label']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="field">
                <span>Attendance date</span>
                <input type="date" name="attendance_date" value="<?= h(today()) ?>" required>
            </label>
            <label class="field">
                <span>Type</span>
                <select name="attendance_type" required>
                    <?php renderSelectOptions(attendanceTypeOptions(), 'Gym Check-in'); ?>
                </select>
            </label>
            <label class="field field--full">
                <span>Status</span>
                <select name="status" required>
                    <?php renderSelectOptions(attendanceStatusOptions(), 'Present'); ?>
                </select>
            </label>
            <label class="field field--full">
                <span>Notes</span>
                <textarea name="notes" rows="4" placeholder="Optional attendance notes"></textarea>
            </label>
            <button class="button" type="submit">Record attendance</button>
        </form>
    </article>

    <article class="panel">
        <div class="panel__header">
            <div>
                <p class="eyebrow">Attendance mix</p>
                <h3>Attendance by type</h3>
            </div>
        </div>
        <div
            class="chart-card"
            data-bar-chart="<?= h((string) json_encode($attendanceChart)) ?>"
            data-chart-prefix=""
            data-chart-decimals="0"
        ></div>
    </article>
</section>

<section class="page-grid">
    <article class="panel panel--wide">
        <div class="panel__header">
            <div>
                <p class="eyebrow">Attendance history</p>
                <h3>Recorded check-ins and class participation</h3>
            </div>
        </div>

        <label class="field field--full field--search">
            <span>Instant filter</span>
            <input type="search" placeholder="Filter attendance history" data-filter-target="#attendance-table">
        </label>

        <?php if ($attendanceRows === []): ?>
            <?php renderEmptyState('No attendance records have been added yet.'); ?>
        <?php else: ?>
            <div class="table-wrapper">
                <table id="attendance-table">
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Session</th>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Recorded by</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($attendanceRows as $attendance): ?>
                            <tr data-search="<?= h(strtolower(implode(' ', array_map('strval', $attendance)))) ?>">
                                <td><?= h($attendance['member_name']) ?></td>
                                <td>
                                    <strong><?= h($attendance['class_name']) ?></strong>
                                    <p class="muted-text"><?= h($attendance['notes'] !== '' ? $attendance['notes'] : 'No notes') ?></p>
                                </td>
                                <td><?= h(formatDate($attendance['attendance_date'])) ?></td>
                                <td><?= h($attendance['attendance_type']) ?></td>
                                <td><?= renderStatusBadge((string) $attendance['status']) ?></td>
                                <td><?= h($attendance['staff_name']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </article>
</section>

<?php renderFooter(); ?>
