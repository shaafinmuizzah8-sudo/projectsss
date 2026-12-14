<?php
require_once dirname(__DIR__, 2) . '/config.php';

/* GET DELIVERED PARCELS */
$stmt = db()->query("
    SELECT id, outbound_date, tracking_no, amount
    FROM parcels
    WHERE status = 'Delivered'
    ORDER BY outbound_date DESC, id ASC
");

$parcels = $stmt->fetchAll();

/* GROUP PARCELS BY DELIVERY DATE */
$groupedParcels = [];
$grandTotal = 0;

foreach ($parcels as $parcel) {
    $date = $parcel['outbound_date'];

    $groupedParcels[$date][] = $parcel;
    $grandTotal += (float)$parcel['amount'];
}
?>

<div class="main-content">

    <div class="dashboard-header">
        <h2>Accounts</h2>
        <p>Delivery accounts and parcel payment details.</p>
    </div>

    <!-- DELIVERY ACCOUNTS -->

    <h3>Delivery Accounts</h3>

    <?php if (empty($groupedParcels)): ?>

        <div class="parcel-table-card">
            <p>No delivered parcels available yet.</p>
        </div>

    <?php else: ?>

        <?php foreach ($groupedParcels as $date => $dateParcels): ?>

            <?php $dailyTotal = 0; ?>

            <div class="parcel-table-card">

                <h3>
                    Delivery Date:
                    <?= htmlspecialchars(date('d/m/Y', strtotime($date))) ?>
                </h3>

                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Tracking Number</th>
                            <th>Amount (Rs.)</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($dateParcels as $parcel): ?>

                            <?php
                            $amount = (float)$parcel['amount'];
                            $dailyTotal += $amount;
                            ?>

                            <tr>
                                <td>
                                    <?= htmlspecialchars(date('d/m/Y', strtotime($date))) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($parcel['tracking_no']) ?>
                                </td>

                                <td>
                                    <?= number_format($amount, 2) ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                    <tfoot>
                        <tr>
                            <th colspan="2">Daily Total</th>
                            <th><?= number_format($dailyTotal, 2) ?></th>
                        </tr>
                    </tfoot>

                </table>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

    <!-- ACCOUNT SUMMARY -->

    <div class="parcel-table-card">

        <h3>Account Summary</h3>

        <h2>
            Grand Total:
            Rs. <?= number_format($grandTotal, 2) ?>
        </h2>

    </div>

</div>