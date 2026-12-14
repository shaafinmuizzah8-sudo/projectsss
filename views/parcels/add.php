<?php

require_once dirname(__DIR__, 2) . '/config.php';

$message = '';
$messageType = 'success';

if (isset($_GET['saved'])) {
    $message = 'Parcel saved successfully!';
}

if (isset($_POST['save_parcel'])) {

    $sql = "INSERT INTO parcels
            (from_branch, outbound_date, tracking_no, sender_name,
             amount, rider_name, status)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    try {
        $stmt = db()->prepare($sql);

        $stmt->execute([
            trim($_POST['from_branch']),
            $_POST['outbound_date'],
            trim($_POST['tracking_no']),
            trim($_POST['sender_name']),
            $_POST['amount'],
            trim($_POST['rider_name']),
            $_POST['status']
        ]);

        header('Location: /web%20dev.%20project/projectsss/app.php?page=add_parcel&saved=1');
        exit;
    } catch (PDOException $e) {
        $message = 'Could not save parcel. Check whether the tracking number already exists.';
        $messageType = 'error';
    }
}

?>

<div class="dashboard-header">
    <h2>Add New Parcel</h2>
    <p class="text-muted">Enter the parcel information below.</p>
</div>

<div class="parcel-form-card">

    <!-- FORM HEADER -->
    <div class="parcel-form-header">
        <h4>Parcel Information</h4>
        <p>Fill in all the required details to register a new parcel.</p>
    </div>

    <!-- SUCCESS / ERROR MESSAGE -->
    <?php if ($message !== ''): ?>

        <div class="parcel-alert <?= $messageType === 'success' ? 'parcel-alert-success' : 'parcel-alert-error' ?>">
            <?= htmlspecialchars($message) ?>
        </div>

    <?php endif; ?>


    <!-- PARCEL FORM -->
    <form method="POST" action="" class="parcel-form">

        <div class="row">

            <!-- FROM BRANCH -->
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">From Branch *</label>

                    <input
                        type="text"
                        name="from_branch"
                        class="form-control"
                        placeholder="Enter branch name"
                        required>
                </div>
            </div>


            <!-- OUTBOUND DATE -->
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Outbound Date *</label>

                    <input
                        type="date"
                        name="outbound_date"
                        class="form-control"
                        required>
                </div>
            </div>


            <!-- TRACKING NUMBER -->
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Tracking Number *</label>

                    <input
                        type="text"
                        name="tracking_no"
                        class="form-control"
                        placeholder="Example: IX001"
                        required>
                </div>
            </div>


            <!-- SENDER NAME -->
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Sender Name *</label>

                    <input
                        type="text"
                        name="sender_name"
                        class="form-control"
                        placeholder="Enter sender name"
                        required>
                </div>
            </div>


            <!-- AMOUNT -->
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Amount (Rs.) *</label>

                    <input
                        type="number"
                        name="amount"
                        class="form-control"
                        placeholder="0.00"
                        step="0.01"
                        min="0"
                        required>
                </div>
            </div>


            <!-- RIDER NAME -->
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Rider Name *</label>

                    <input
                        type="text"
                        name="rider_name"
                        class="form-control"
                        placeholder="Enter rider name"
                        required>
                </div>
            </div>


            <!-- STATUS -->
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Parcel Status *</label>

                    <select name="status" class="form-select" required>
                        <option value="Pending">Pending</option>
                        <option value="Delivered">Delivered</option>
                        <option value="Returned">Returned</option>
                    </select>
                </div>
            </div>

        </div>


        <!-- BUTTONS -->
        <div class="d-flex gap-3 mt-3">

            <button
                type="submit"
                name="save_parcel"
                class="btn-primary-custom">
                Save Parcel
            </button>

            <a
                href="app.php?page=parcels"
                class="btn-cancel-custom">
                Cancel
            </a>

        </div>

    </form>

</div>