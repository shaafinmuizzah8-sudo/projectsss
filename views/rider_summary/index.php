<?php

require_once dirname(__DIR__, 2) . '/config.php';

/* GET RIDER SUMMARIES */

$stmt = db()->query("
    SELECT
        rider_name,
        COUNT(*) AS total_parcels,
        SUM(CASE WHEN status = 'Delivered' THEN 1 ELSE 0 END) AS delivered,
        SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) AS pending,
        SUM(CASE WHEN status = 'Returned' THEN 1 ELSE 0 END) AS returned,
        COALESCE(
            SUM(CASE WHEN status = 'Delivered' THEN amount ELSE 0 END),
            0
        ) AS delivered_amount
    FROM parcels
    GROUP BY rider_name
    ORDER BY rider_name ASC
");

$riders = $stmt->fetchAll();

/* GET ALL PARCELS */

$stmt = db()->query("
    SELECT
        tracking_no,
        outbound_date,
        sender_name,
        amount,
        rider_name,
        status
    FROM parcels
    ORDER BY rider_name ASC, outbound_date DESC, id DESC
");

$parcels = $stmt->fetchAll();

?>

<div class="dashboard-header">
    <h2>Rider Summary</h2>
    <p>Delivery performance and parcel summary for all riders.</p>
</div>


<!-- RIDER SUMMARY CARDS -->

<div class="dashboard-cards">

    <?php if (empty($riders)): ?>

        <div class="summary-card">
            <h6>No Riders Found</h6>
            <p>Add parcels with rider names to see summaries.</p>
        </div>

    <?php else: ?>

        <?php foreach ($riders as $rider): ?>

            <div class="summary-card">

                <h4>
                    <?= htmlspecialchars($rider['rider_name']) ?>
                </h4>

                <hr>

                <p>
                    Total Parcels:
                    <strong><?= (int)$rider['total_parcels'] ?></strong>
                </p>

                <p>
                    Delivered:
                    <strong><?= (int)$rider['delivered'] ?></strong>
                </p>

                <p>
                    Pending:
                    <strong><?= (int)$rider['pending'] ?></strong>
                </p>

                <p>
                    Returned:
                    <strong><?= (int)$rider['returned'] ?></strong>
                </p>

                <hr>

                <h5>
                    Rs. <?= number_format(
                            (float)$rider['delivered_amount'],
                            2
                        ) ?>
                </h5>

                <small>Delivered Parcel Amount</small>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</div>


<!-- ALL RIDER PARCEL DETAILS -->

<div class="recent-parcels">

    <h4>All Rider Parcel Details</h4>

    <div class="table-responsive">

        <table class="table table-bordered table-striped">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Rider Name</th>
                    <th>Outbound Date</th>
                    <th>Tracking No.</th>
                    <th>Sender Name</th>
                    <th>Amount (Rs.)</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                <?php if (empty($parcels)): ?>

                    <tr>
                        <td colspan="7" class="text-center">
                            No parcel records found.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($parcels as $index => $parcel): ?>

                        <tr>

                            <td><?= $index + 1 ?></td>

                            <td>
                                <?= htmlspecialchars($parcel['rider_name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($parcel['outbound_date']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($parcel['tracking_no']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($parcel['sender_name']) ?>
                            </td>

                            <td>
                                <?= number_format((float)$parcel['amount'], 2) ?>
                            </td>

                            <td>
                                <span class="badge
                                    <?php
                                    if ($parcel['status'] === 'Delivered') {
                                        echo 'bg-success';
                                    } elseif ($parcel['status'] === 'Returned') {
                                        echo 'bg-danger';
                                    } else {
                                        echo 'bg-warning text-dark';
                                    }
                                    ?>">
                                    <?= htmlspecialchars($parcel['status']) ?>
                                </span>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>