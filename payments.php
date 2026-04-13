<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

handlePostRequest();
requireRole(pageMeta('payments')['roles']);

$members = memberOptions();
$memberships = membershipOptions();
$paymentRows = fetchAllRows(
    "SELECT p.payment_id,
            p.reference_code,
            p.invoice_number,
            p.receipt_number,
            p.amount,
            p.payment_method,
            p.payment_date,
            p.due_date,
            p.status,
            COALESCE(p.notes, '') AS notes,
            CONCAT(m.first_name, ' ', m.last_name) AS member_name
     FROM payments p
     JOIN members m ON m.member_id = p.member_id
     ORDER BY p.payment_date DESC, p.payment_id DESC"
);

$summary = [
    'completed_month' => (float) (fetchValue(
        "SELECT COALESCE(SUM(amount), 0)
         FROM payments
         WHERE status = 'Completed'
           AND DATE_FORMAT(payment_date, '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m')"
    ) ?? 0),
    'pending_total' => (float) (fetchValue(
        "SELECT COALESCE(SUM(amount), 0)
         FROM payments
         WHERE status = 'Pending'"
    ) ?? 0),
    'overdue_count' => (int) (fetchValue(
        "SELECT COUNT(*)
         FROM payments
         WHERE status = 'Pending'
           AND due_date < CURDATE()"
    ) ?? 0),
];

$overdueRows = fetchAllRows(
    "SELECT p.invoice_number,
            p.due_date,
            p.amount,
            CONCAT(m.first_name, ' ', m.last_name) AS member_name
     FROM payments p
     JOIN members m ON m.member_id = p.member_id
     WHERE p.status = 'Pending'
       AND p.due_date < CURDATE()
     ORDER BY p.due_date ASC"
);

renderHeader('payments', [
    'hero_image' => null,
    'hero_chips' => [
        'Invoices and receipts',
        'Overdue payment reminders',
        'Digital transaction records',
    ],
]);
?>

<section class="stats-grid">
    <article class="stat-card">
        <span class="stat-card__label">Completed this month</span>
        <strong><?= h(formatCurrency($summary['completed_month'])) ?></strong>
        <p>Revenue already secured from completed payments.</p>
    </article>
    <article class="stat-card">
        <span class="stat-card__label">Pending amount</span>
        <strong><?= h(formatCurrency($summary['pending_total'])) ?></strong>
        <p>Outstanding balance still waiting to be finalised.</p>
    </article>
    <article class="stat-card">
        <span class="stat-card__label">Overdue invoices</span>
        <strong><?= h((string) $summary['overdue_count']) ?></strong>
        <p>Pending invoices that require a reminder or follow-up.</p>
    </article>
</section>

<section class="page-grid page-grid--sidebar">
    <article class="panel">
        <div class="panel__header">
            <div>
                <p class="eyebrow">Transaction entry</p>
                <h3>Record payment</h3>
            </div>
        </div>

        <form method="post" class="form-grid">
            <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
            <input type="hidden" name="action" value="create_payment">
            <input type="hidden" name="redirect_to" value="<?= h(pageUrl('payments')) ?>">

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
                <span>Membership (optional)</span>
                <select name="membership_id">
                    <option value="">No linked membership</option>
                    <?php foreach ($memberships as $membership): ?>
                        <option value="<?= h((string) $membership['membership_id']) ?>"><?= h($membership['label']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="field">
                <span>Amount</span>
                <input type="number" name="amount" min="0.01" step="0.01" required>
            </label>
            <label class="field">
                <span>Method</span>
                <select name="payment_method" required>
                    <?php renderSelectOptions(paymentMethodOptions(), 'Card'); ?>
                </select>
            </label>
            <label class="field">
                <span>Payment date</span>
                <input type="date" name="payment_date" value="<?= h(today()) ?>" required>
            </label>
            <label class="field">
                <span>Due date</span>
                <input type="date" name="due_date" value="<?= h(today()) ?>" required>
            </label>
            <label class="field">
                <span>Status</span>
                <select name="status" required>
                    <?php renderSelectOptions(paymentStatusOptions(), 'Completed'); ?>
                </select>
            </label>
            <label class="field">
                <span>Reference code (optional)</span>
                <input type="text" name="reference_code" placeholder="Auto-generated if blank">
            </label>
            <label class="field">
                <span>Invoice number (optional)</span>
                <input type="text" name="invoice_number" placeholder="Auto-generated if blank">
            </label>
            <label class="field">
                <span>Receipt number (optional)</span>
                <input type="text" name="receipt_number" placeholder="Generated when status is completed">
            </label>
            <label class="field field--full">
                <span>Notes</span>
                <textarea name="notes" rows="4" placeholder="Optional invoice or payment notes"></textarea>
            </label>
            <button class="button" type="submit">Record payment</button>
        </form>
    </article>

    <article class="panel panel--wide">
        <div class="panel__header">
            <div>
                <p class="eyebrow">Reminder list</p>
                <h3>Overdue invoices</h3>
            </div>
        </div>

        <?php if ($overdueRows === []): ?>
            <?php renderEmptyState('No overdue invoices are currently waiting for follow-up.'); ?>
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

        <label class="field field--full field--search">
            <span>Instant filter</span>
            <input type="search" placeholder="Filter payments and invoices" data-filter-target="#payments-table">
        </label>

        <?php if ($paymentRows === []): ?>
            <?php renderEmptyState('No payment transactions are stored yet.'); ?>
        <?php else: ?>
            <div class="table-wrapper">
                <table id="payments-table">
                    <thead>
                        <tr>
                            <th>Reference</th>
                            <th>Member</th>
                            <th>Amount</th>
                            <th>Dates</th>
                            <th>Status</th>
                            <th>Receipt</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($paymentRows as $payment): ?>
                            <tr data-search="<?= h(strtolower(implode(' ', array_map('strval', $payment)))) ?>">
                                <td>
                                    <strong><?= h($payment['reference_code']) ?></strong>
                                    <p class="muted-text"><?= h($payment['invoice_number']) ?></p>
                                </td>
                                <td>
                                    <strong><?= h($payment['member_name']) ?></strong>
                                    <p class="muted-text"><?= h($payment['notes'] !== '' ? $payment['notes'] : 'No notes') ?></p>
                                </td>
                                <td><?= h(formatCurrency((float) $payment['amount'])) ?></td>
                                <td>
                                    <p>Paid: <?= h(formatDate($payment['payment_date'])) ?></p>
                                    <p class="muted-text">Due: <?= h(formatDate($payment['due_date'])) ?></p>
                                </td>
                                <td><?= renderStatusBadge((string) $payment['status']) ?></td>
                                <td class="table-actions">
                                    <?php if ($payment['receipt_number'] !== null && $payment['receipt_number'] !== ''): ?>
                                        <a class="button button--secondary button--small" href="<?= h(pageUrl('receipt', ['payment_id' => (string) $payment['payment_id']])) ?>">Open receipt</a>
                                    <?php else: ?>
                                        <span class="muted-text">Receipt pending</span>
                                    <?php endif; ?>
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
