<?php
require_once dirname(__DIR__, 2) . '/config.php';

// Get only returned parcels
$stmt = db()->prepare("
    SELECT *
    FROM parcels
    WHERE status = 'Returned'
    ORDER BY outbound_date DESC, id DESC
");

$stmt->execute();
$returns = $stmt->fetchAll();
?>

<div class="dashboard-header">
    <h2>Returns</h2>
    <p class="text-muted">
        View and manage all returned parcels.
    </p>
</div>

<div class="parcel-table-card">

    <div class="section-header d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Returned Parcels</h4>
            <p class="text-muted mb-0">
                Total returns: <?= count($returns) ?>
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

                <?php if (empty($returns)): ?>

                    <tr>
                        <td colspan="7" class="text-center py-4">
                            No returned parcels found.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($returns as $index => $parcel): ?>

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
                                <span class="status-badge status-returned">
                                    Returned
                                </span>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>