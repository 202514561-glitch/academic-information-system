<?php
require __DIR__ . '/_portal_styles.php';

$payments = $payments ?? [];

function studentPaymentEscape($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>

<div class="sp">

    <h2>My Payments</h2>
    <p class="sp-lead">View your payment history, receipt numbers, and payment details.</p>

    <?php if (empty($payments)): ?>

        <div class="sp-empty">
            <h3>No payment records</h3>
            <p>Your payment records will appear here once a payment has been recorded.</p>
        </div>

    <?php else: ?>

        <?php
        $totalPayments = array_sum(
            array_map(
                fn($payment) => (float) $payment['amount_paid'],
                $payments
            )
        );
        ?>

        <div class="sp-card">
            <div class="sp-scroll">
                <table class="sp-table">

                    <thead>
                        <tr>
                            <th>Receipt number</th>
                            <th>School year</th>
                            <th>Semester</th>
                            <th>Payment date</th>
                            <th>Payment method</th>
                            <th>Reference</th>
                            <th class="sp-num">Amount paid</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($payments as $payment): ?>
                            <tr>
                                <td class="sp-nowrap"><?= studentPaymentEscape($payment['receipt_number']) ?></td>
                                <td class="sp-nowrap"><?= studentPaymentEscape($payment['school_year']) ?></td>
                                <td class="sp-nowrap"><?= studentPaymentEscape($payment['semester_name']) ?></td>
                                <td class="sp-nowrap"><?= studentPaymentEscape($payment['payment_date']) ?></td>
                                <td><?= studentPaymentEscape($payment['payment_method']) ?></td>
                                <td><?= studentPaymentEscape($payment['payment_reference']) ?></td>
                                <td class="sp-num">₱<?= number_format((float) $payment['amount_paid'], 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>

                </table>
            </div>
        </div>

        <div class="sp-card">
            <div class="sp-card__head">
                <h3 class="sp-card__title">Payment summary</h3>
            </div>
            <div class="sp-card__body">
                <table class="sp-summary">
                    <tr>
                        <td>Number of transactions</td>
                        <td><?= count($payments) ?></td>
                    </tr>
                    <tr class="sp-total">
                        <td>Total recorded payments</td>
                        <td>₱<?= number_format($totalPayments, 2) ?></td>
                    </tr>
                </table>
            </div>
        </div>

    <?php endif; ?>

</div>
