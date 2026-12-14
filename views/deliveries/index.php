<?php
require_once dirname(__DIR__, 2) . '/config.php';

// Get only delivered parcels
$stmt = db()->prepare("
    SELECT *
    FROM parcels
    WHERE status = 'Delivered'
    ORDER BY outbound_date DESC, id DESC
");

$stmt->execute();
$deliveries = $stmt->fetchAll();
?>

<div class="dashboard-header">
    <h2>Deliveries</h2>
    <p class="text-muted">
        View all successfully delivered parcels.
    </p>
</div>

<div class="parcel-table-card">

    <div class="section-header d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Delivered Parcels</h4>
            <p class="text-muted mb-0">
                Total deliveries: <?= count($deliveries) ?>
            </p>
        </div>
    </div>

    <div class="table-responsive">

        <table class="table parcel-table">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Outbound Date</th>
                    <th>Tracking No.</th>
                    <th>Sender Name</th>
                    <th>Amount (Rs.)</th>
                    <th>Rider Name</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                <?php if (empty($deliveries)): ?>

                    <tr>
                        <td colspan="7" class="text-center py-4">
                            No delivered parcels found.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($deliveries as $index => $parcel): ?>

                        <tr>
                            <td><?= $index + 1 ?></td>

                            <td>
                                <?= htmlspecialchars($parcel['outbound_date']) ?>
                            </td>

                            <td>
                                <strong>
                                    <?= htmlspecialchars($parcel['tracking_no']) ?>
                                </strong>
                            </td>

                            <td>
                                <?= htmlspecialchars($parcel['sender_name']) ?>
                            </td>

                            <td>
                                Rs. <?= number_format((float)$parcel['amount'], 2) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($parcel['rider_name']) ?>
                            </td>

                            <td>
                                <span class="status-badge status-delivered">
                                    Delivered
                                </span>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>