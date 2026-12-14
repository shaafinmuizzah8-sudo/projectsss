<?php

require_once dirname(__DIR__, 2) . '/config.php';

$id = $_GET['id'] ?? null;

if (!$id || !ctype_digit((string)$id) || (int)$id < 1) {
    die('Invalid parcel ID.');
}

$stmt = db()->prepare("SELECT * FROM parcels WHERE id = ?");
$stmt->execute([(int)$id]);

$parcel = $stmt->fetch();

if (!$parcel) {
    die('Parcel not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $status = $_POST['status'] ?? '';

    if (!in_array($status, ['Pending', 'Delivered', 'Returned'], true)) {

        $error = 'Invalid parcel status.';
    } else {

        try {

            $sql = "UPDATE parcels SET
                    from_branch = ?,
                    outbound_date = ?,
                    tracking_no = ?,
                    sender_name = ?,
                    amount = ?,
                    rider_name = ?,
                    status = ?
                    WHERE id = ?";

            $stmt = db()->prepare($sql);

            $stmt->execute([
                trim($_POST['from_branch']),
                $_POST['outbound_date'],
                trim($_POST['tracking_no']),
                trim($_POST['sender_name']),
                $_POST['amount'],
                trim($_POST['rider_name']),
                $status,
                (int)$id
            ]);

            header('Location: /web%20dev.%20project/projectsss/app.php?page=parcels');
            exit;
        } catch (PDOException $e) {

            $error = 'Unable to update. Check whether the tracking number already exists.';
        }
    }
}

?>

<!-- PAGE HEADER -->

<div class="dashboard-header">

    <h2>Edit Parcel</h2>

    <p class="text-muted">
        Update the parcel information below.
    </p>

</div>


<!-- EDIT FORM CARD -->

<div class="parcel-form-card">

    <div class="parcel-form-header">

        <h4>Edit Parcel Information</h4>

        <p>
            Tracking Number:
            <strong><?= htmlspecialchars($parcel['tracking_no']) ?></strong>
        </p>

    </div>


    <!-- ERROR MESSAGE -->

    <?php if ($error !== ''): ?>

        <div class="parcel-alert parcel-alert-error">
            <?= htmlspecialchars($error) ?>
        </div>

    <?php endif; ?>


    <!-- EDIT FORM -->

    <form method="POST" class="parcel-form">

        <div class="row">

            <!-- FROM BRANCH -->

            <div class="col-md-6">
                <div class="form-group">

                    <label class="form-label">From Branch *</label>

                    <input
                        type="text"
                        name="from_branch"
                        class="form-control"
                        value="<?= htmlspecialchars($parcel['from_branch']) ?>"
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
                        value="<?= htmlspecialchars($parcel['outbound_date']) ?>"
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
                        value="<?= htmlspecialchars($parcel['tracking_no']) ?>"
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
                        value="<?= htmlspecialchars($parcel['sender_name']) ?>"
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
                        step="0.01"
                        min="0"
                        value="<?= htmlspecialchars($parcel['amount']) ?>"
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
                        value="<?= htmlspecialchars($parcel['rider_name']) ?>"
                        required>

                </div>
            </div>


            <!-- STATUS -->

            <div class="col-md-6">
                <div class="form-group">

                    <label class="form-label">Parcel Status *</label>

                    <select name="status" class="form-select" required>

                        <option value="Pending"
                            <?= $parcel['status'] === 'Pending' ? 'selected' : '' ?>>
                            Pending
                        </option>

                        <option value="Delivered"
                            <?= $parcel['status'] === 'Delivered' ? 'selected' : '' ?>>
                            Delivered
                        </option>

                        <option value="Returned"
                            <?= $parcel['status'] === 'Returned' ? 'selected' : '' ?>>
                            Returned
                        </option>

                    </select>

                </div>
            </div>

        </div>


        <!-- BUTTONS -->

        <div class="d-flex gap-3 mt-3">

            <button type="submit" class="btn-primary-custom">
                Update Parcel
            </button>

            <a href="app.php?page=parcels"
                class="btn-cancel-custom">
                Cancel
            </a>

        </div>

    </form>

</div>