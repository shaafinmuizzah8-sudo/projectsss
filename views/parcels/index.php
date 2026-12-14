<?php

require_once dirname(__DIR__, 2) . '/config.php';

// Fetch all parcels
$stmt = db()->query("
    SELECT * FROM parcels
    ORDER BY id ASC
");

$parcels = $stmt->fetchAll();

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

?>

<!-- PAGE HEADER -->

<div class="dashboard-header">

    <h2>Parcel Management</h2>

    <p class="text-muted">
        Manage, view and update all Island Xpress parcels.
    </p>

</div>


<!-- PARCEL TABLE CARD -->

<div class="parcel-table-card">

    <!-- TABLE HEADER -->

    <div class="section-header">

        <div>
            <h4>All Parcels</h4>

            <p class="text-muted mb-0">
                Total registered parcels:
                <strong><?= count($parcels) ?></strong>
            </p>
        </div>

        <a href="app.php?page=add_parcel"
            class="btn-primary-custom text-decoration-none">

            + Add New Parcel

        </a>

    </div>


    <!-- TABLE -->

    <div class="table-responsive">

        <table class="table parcel-table align-middle">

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
                    <th>Actions</th>
                </tr>

            </thead>


            <tbody>

                <?php if (empty($parcels)): ?>

                    <tr>
                        <td colspan="9" class="text-center py-5">

                            <h5>No Parcels Found</h5>

                            <p class="text-muted">
                                Start by adding your first parcel.
                            </p>

                            <a href="app.php?page=add_parcel"
                                class="btn-primary-custom text-decoration-none">

                                Add First Parcel

                            </a>

                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($parcels as $index => $parcel): ?>

                        <tr>

                            <!-- NUMBER -->

                            <td>
                                <?= $index + 1 ?>
                            </td>


                            <!-- BRANCH -->

                            <td>
                                <?= htmlspecialchars($parcel['from_branch']) ?>
                            </td>


                            <!-- DATE -->

                            <td>
                                <?= htmlspecialchars($parcel['outbound_date']) ?>
                            </td>


                            <!-- TRACKING NUMBER -->

                            <td>
                                <strong>
                                    <?= htmlspecialchars($parcel['tracking_no']) ?>
                                </strong>
                            </td>


                            <!-- SENDER -->

                            <td>
                                <?= htmlspecialchars($parcel['sender_name']) ?>
                            </td>


                            <!-- AMOUNT -->

                            <td>
                                Rs. <?= number_format((float)$parcel['amount'], 2) ?>
                            </td>


                            <!-- RIDER -->

                            <td>
                                <?= htmlspecialchars($parcel['rider_name']) ?>
                            </td>


                            <!-- STATUS -->

                            <td>

                                <?php if ($parcel['status'] === 'Delivered'): ?>

                                    <span class="status-badge status-delivered">
                                        Delivered
                                    </span>

                                <?php elseif ($parcel['status'] === 'Returned'): ?>

                                    <span class="status-badge status-returned">
                                        Returned
                                    </span>

                                <?php else: ?>

                                    <span class="status-badge status-pending">
                                        Pending
                                    </span>

                                <?php endif; ?>

                            </td>


                            <!-- ACTIONS -->

                            <td>

                                <div class="d-flex gap-2">

                                    <a href="/web%20dev.%20project/projectsss/app.php?page=edit_parcel&amp;id=<?= (int)$parcel['id'] ?>"
                                        class="btn btn-sm btn-primary">

                                        Edit

                                    </a>


                                    <form method="POST"
                                        action="app.php?page=delete_parcel"
                                        onsubmit="return confirm('Are you sure you want to delete this parcel?')">

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= (int)$parcel['id'] ?>">

                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                                        <button
                                            type="submit"
                                            class="btn btn-sm btn-outline-danger">

                                            Delete

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>