<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

handlePostRequest();
requireRole(pageMeta('receipt')['roles']);

$paymentId = requestInt('payment_id', $_GET);

if ($paymentId === null) {
    setFlash('error', 'A payment record must be selected before a receipt can be displayed.');
    redirect(pageUrl('payments'));
}

$payment = fetchRow(
    "SELECT p.payment_id,
            p.amount,
            p.payment_method,
            p.payment_date,
            p.due_date,
            p.reference_code,
            p.status,
            p.receipt_number,
            p.invoice_number,
            COALESCE(p.notes, '') AS notes,
            CONCAT(m.first_name, ' ', m.last_name) AS member_name,
            m.email AS member_email,
            m.phone AS member_phone,
            COALESCE(mp.plan_name, 'General payment') AS plan_name
     FROM payments p
     JOIN members m ON m.member_id = p.member_id
     LEFT JOIN memberships ms ON ms.membership_id = p.membership_id
     LEFT JOIN membership_plans mp ON mp.plan_id = ms.plan_id
     WHERE p.payment_id = :payment_id",
    ['payment_id' => $paymentId]
);

if ($payment === null) {
    setFlash('error', 'The requested payment record could not be found.');
    redirect(pageUrl('payments'));
}

$settings = appSettings();

renderHeader('receipt', [
    'title' => 'Printable Receipt',
    'description' => 'Review and print the invoice or receipt generated for this payment.',
    'hero_image' => null,
    'hero_chips' => [
        'Printable document',
        'Receipt and invoice details',
        'Member payment summary',
    ],
]);
?>

<section class="page-grid">
    <article class="panel panel--wide receipt-card">
        <div class="panel__header">
            <div>
                <p class="eyebrow">Payment document</p>
                <h3><?= h($payment['receipt_number'] !== null ? 'Receipt ' . $payment['receipt_number'] : 'Invoice ' . $payment['invoice_number']) ?></h3>
            </div>
            <div class="receipt-actions print-hidden">
                <button class="button" type="button" onclick="window.print()">Print receipt</button>
                <a class="button button--secondary" href="<?= h(pageUrl('payments')) ?>">Back to payments</a>
            </div>
        </div>

        <div class="receipt-grid">
            <section>
                <h4><?= h((string) $settings['gym_name']) ?></h4>
                <p><?= h((string) $settings['address']) ?></p>
                <p><?= h((string) $settings['support_phone']) ?></p>
                <p><?= h((string) $settings['support_email']) ?></p>
            </section>

            <section>
                <h4>Bill to</h4>
                <p><?= h($payment['member_name']) ?></p>
                <p><?= h($payment['member_email']) ?></p>
                <p><?= h($payment['member_phone']) ?></p>
            </section>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Reference</th>
                        <th>Payment date</th>
                        <th>Due date</th>
                        <th>Method</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?= h($payment['invoice_number']) ?></td>
                        <td><?= h($payment['reference_code']) ?></td>
                        <td><?= h(formatDate($payment['payment_date'])) ?></td>
                        <td><?= h(formatDate($payment['due_date'])) ?></td>
                        <td><?= h($payment['payment_method']) ?></td>
                        <td><?= renderStatusBadge((string) $payment['status']) ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="receipt-summary">
            <div class="receipt-summary__line">
                <span>Item</span>
                <strong><?= h($payment['plan_name']) ?></strong>
            </div>
            <div class="receipt-summary__line">
                <span>Amount</span>
                <strong><?= h(formatCurrency((float) $payment['amount'])) ?></strong>
            </div>
            <div class="receipt-summary__line">
                <span>Receipt number</span>
                <strong><?= h($payment['receipt_number'] ?? 'Generated after completed payment only') ?></strong>
            </div>
            <div class="receipt-summary__line">
                <span>Notes</span>
                <strong><?= h($payment['notes'] !== '' ? $payment['notes'] : 'No additional notes') ?></strong>
            </div>
        </div>
    </article>
</section>

<?php renderFooter(); ?>
