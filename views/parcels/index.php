<?php
require_once dirname(__DIR__, 2) . '/config.php';

$stmt = db()->query("
    SELECT * FROM parcels
    ORDER BY id DESC
");

$parcels = $stmt->fetchAll();
?>

<h2>Parcel Management</h2>

<a href="app.php?page=add_parcel" class="btn btn-primary mb-3">
    + Add New Parcel
</a>

<div class="table-responsive">
    <table class="table table-bordered table-hover">

        <thead>
            <tr>
                <th>No</th>
                <th>From Branch</th>
                <th>Outbound Date</th>
                <th>Tracking No</th>
                <th>Sender Name</th>
                <th>Amount (Rs.)</th>
                <th>Rider Name</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($parcels as $parcel): ?>

                <tr>
                    <td><?= htmlspecialchars($parcel['id']) ?></td>
                    <td><?= htmlspecialchars($parcel['from_branch']) ?></td>
                    <td><?= htmlspecialchars($parcel['outbound_date']) ?></td>
                    <td><?= htmlspecialchars($parcel['tracking_no']) ?></td>
                    <td><?= htmlspecialchars($parcel['sender_name']) ?></td>
                    <td><?= number_format((float)$parcel['amount'], 2) ?></td>
                    <td><?= htmlspecialchars($parcel['rider_name']) ?></td>
                    <td><?= htmlspecialchars($parcel['status']) ?></td>
                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>
</div>