<?php

require_once dirname(__DIR__, 2) . '/config.php';

$message = '';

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

        $message = 'Parcel saved successfully!';
    } catch (PDOException $e) {
        $message = 'Could not save parcel. Check whether the tracking number already exists.';
    }
}
?>

<?php if ($message !== ''): ?>
    <div class="alert alert-success">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

<h2>Add New Parcel</h2>
<p>Enter the parcel details below.</p>

<form method="POST" action="">

    <div class="mb-3">
        <label class="form-label">From Branch</label>
        <input type="text" name="from_branch" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Outbound Date</label>
        <input type="date" name="outbound_date" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Tracking Number</label>
        <input type="text" name="tracking_no" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Sender Name</label>
        <input type="text" name="sender_name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Amount (Rs.)</label>
        <input type="number" name="amount" class="form-control"
            step="0.01" min="0" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Rider Name</label>
        <input type="text" name="rider_name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select" required>
            <option value="Pending">Pending</option>
            <option value="Delivered">Delivered</option>
            <option value="Returned">Returned</option>
        </select>
    </div>

    <button type="submit" name="save_parcel" class="btn btn-primary">
        Save Parcel
    </button>

    <a href="app.php?page=parcels" class="btn btn-secondary">
        Cancel
    </a>

</form>