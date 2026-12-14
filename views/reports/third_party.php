<?php
require_once dirname(__DIR__, 2) . '/config.php';

/* COMPANY DETAILS */
$companyName = 'Island Xpress (Pvt) Ltd';
$branch = 'PUTTALAM';
$riderName = 'SHADIR';
$vehicleNo = 'WB 7711';
$route = 'PUTTALAM - AANAMADU - MADHURANKULIYA';

/* BANK DETAILS */
$bankName = 'Amana';
$bankBranch = 'Puttalam';
$accountNumber = '0110-16318-1001';

/* PAYMENT DETAILS */
$rate = 200;

/* GET LATEST DELIVERY DATE */
$latestDate = db()->query("
    SELECT MAX(outbound_date)
    FROM parcels
    WHERE status = 'Delivered'
")->fetchColumn();

/* SELECT DELIVERY DATE */
$selectedDate = $_POST['date'] ?? ($_GET['date'] ?? ($latestDate ?: date('Y-m-d')));

/* VALIDATE DATE */
if (
    !is_string($selectedDate) ||
    !preg_match('/^\d{4}-\d{2}-\d{2}$/', $selectedDate) ||
    !checkdate(
        (int) substr($selectedDate, 5, 2),
        (int) substr($selectedDate, 8, 2),
        (int) substr($selectedDate, 0, 4)
    )
) {
    $selectedDate = $latestDate ?: date('Y-m-d');
}

/* SAVE ACTUAL RECEIVED AMOUNT */
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['save_payment'])
) {
    $received = $_POST['received'] ?? '';

    if (is_numeric($received) && (float)$received >= 0) {

        $stmt = db()->prepare("
            INSERT INTO third_party_payments
                (delivery_date, actual_received)
            VALUES (?, ?)
            ON DUPLICATE KEY UPDATE
                actual_received = VALUES(actual_received)
        ");

        $stmt->execute([
            $selectedDate,
            (float)$received
        ]);
    }

    header(
        "Location: app.php?page=third_party&date=" .
            urlencode($selectedDate)
    );
    exit;
}

/* GET DELIVERED PARCELS */
$stmt = db()->prepare("
    SELECT outbound_date, tracking_no, sender_name
    FROM parcels
    WHERE status = 'Delivered'
    AND outbound_date = ?
    ORDER BY id ASC
");

$stmt->execute([$selectedDate]);
$parcels = $stmt->fetchAll();

/* CALCULATE TOTALS */
$quantity = count($parcels);
$totalAmount = $quantity * $rate;

/* LOAD SAVED PAYMENT */
$stmt = db()->prepare("
    SELECT actual_received
    FROM third_party_payments
    WHERE delivery_date = ?
");

$stmt->execute([$selectedDate]);

$savedPayment = $stmt->fetchColumn();

$actualReceived = ($savedPayment !== false)
    ? (float)$savedPayment
    : 0;

/* BALANCE */
$balance = $totalAmount - $actualReceived;
?>

<div class="dashboard-header">
    <h2>3rd Party Format</h2>
    <p>Island Xpress Delivery Reimbursement Report</p>
</div>

<div class="parcel-table-card">
    <div style="padding:25px;">

        <h3 style="text-align:center;">
            <?= htmlspecialchars($companyName) ?>
        </h3>

        <h4 style="text-align:center;">
            THIRD PARTY DELIVERY REPORT
        </h4>

        <hr>

        <!-- COMPANY INFORMATION -->
        <h5>Company Information</h5>

        <table class="parcel-table">
            <tr>
                <th>Branch</th>
                <td><?= htmlspecialchars($branch) ?></td>

                <th>Rider Name</th>
                <td><?= htmlspecialchars($riderName) ?></td>
            </tr>

            <tr>
                <th>Vehicle Number</th>
                <td><?= htmlspecialchars($vehicleNo) ?></td>

                <th>Route</th>
                <td><?= htmlspecialchars($route) ?></td>
            </tr>

            <tr>
                <th>Bank</th>
                <td><?= htmlspecialchars($bankName) ?></td>

                <th>Bank Branch</th>
                <td><?= htmlspecialchars($bankBranch) ?></td>
            </tr>

            <tr>
                <th>Account Number</th>
                <td colspan="3">
                    <?= htmlspecialchars($accountNumber) ?>
                </td>
            </tr>
        </table>

        <hr>

        <!-- SELECT DELIVERY DATE -->
        <form method="GET" action="app.php"
            style="display:flex;gap:15px;align-items:end;flex-wrap:wrap;margin-bottom:20px;">

            <input type="hidden" name="page" value="third_party">

            <div>
                <label for="date">Delivery Date</label>

                <input
                    type="date"
                    id="date"
                    name="date"
                    value="<?= htmlspecialchars($selectedDate) ?>"
                    class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">
                View Report
            </button>
        </form>

        <!-- DELIVERY DETAILS -->
        <h5>Delivery Details</h5>

        <table class="parcel-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Outbound Date</th>
                    <th>Tracking Number</th>
                    <th>Rider Name</th>
                    <th>Rate (Rs.)</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($parcels as $index => $parcel): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>

                        <td>
                            <?= htmlspecialchars($parcel['outbound_date']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($parcel['tracking_no']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($riderName) ?>
                        </td>

                        <td>
                            <?= number_format($rate, 2) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (empty($parcels)): ?>
                    <tr>
                        <td colspan="5">
                            No delivered parcels found.
                        </td>
                    </tr>
                <?php endif; ?>

            </tbody>

            <tfoot>
                <tr>
                    <th colspan="4">Total Quantity</th>
                    <th><?= $quantity ?></th>
                </tr>

                <tr>
                    <th colspan="4">Total Amount</th>
                    <th>Rs. <?= number_format($totalAmount, 2) ?></th>
                </tr>
            </tfoot>
        </table>

        <hr>

        <!-- PAYMENT SUMMARY -->
        <h5>Payment Summary</h5>

        <form method="POST" action="app.php"
            style="margin-bottom:20px;display:flex;gap:15px;align-items:end;flex-wrap:wrap;">

            <input type="hidden" name="page" value="third_party">

            <input type="hidden" name="save_payment" value="1">

            <input
                type="hidden"
                name="date"
                value="<?= htmlspecialchars($selectedDate) ?>">

            <div>
                <label for="received">
                    Actual Received Amount (Rs.)
                </label>

                <input
                    type="number"
                    id="received"
                    name="received"
                    min="0"
                    step="0.01"
                    value="<?= htmlspecialchars((string)$actualReceived) ?>"
                    class="form-control"
                    required>
            </div>

            <button type="submit" class="btn btn-primary">
                Save Payment
            </button>
        </form>

        <table class="parcel-table">
            <tr>
                <th>Total Claim Amount</th>
                <td>
                    Rs. <?= number_format($totalAmount, 2) ?>
                </td>
            </tr>

            <tr>
                <th>Actual Received Amount</th>
                <td>
                    Rs. <?= number_format($actualReceived, 2) ?>
                </td>
            </tr>

            <tr>
                <th>Balance Outstanding</th>
                <td>
                    Rs. <?= number_format($balance, 2) ?>
                </td>
            </tr>
        </table>

        <hr>

        <!-- AUTHORIZATION -->
        <h5>Authorization</h5>

        <div style="display:flex;justify-content:space-between;gap:20px;flex-wrap:wrap;margin-top:50px;">

            <div>Prepared By: __________________</div>

            <div>Checked By: __________________</div>

            <div>Approved By: __________________</div>

        </div>

    </div>
</div>