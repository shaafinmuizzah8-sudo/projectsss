<?php

require_once __DIR__ . '/Auth.php';

Auth::requireLogin();

$page = $_POST['page'] ?? $_GET['page'] ?? 'dashboard';


/* DELETE PARCEL */

if ($page === 'delete_parcel') {

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Invalid request method.');
    }

    if (
        empty($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])
    ) {
        http_response_code(403);
        exit('Security check failed. Please refresh the page and try again.');
    }

    $id = $_POST['id'] ?? '';

    if (!ctype_digit((string)$id) || (int)$id < 1) {
        exit('Invalid parcel ID.');
    }

    $stmt = db()->prepare("DELETE FROM parcels WHERE id = ?");
    $stmt->execute([(int)$id]);

    header('Location: app.php?page=parcels');
    exit;
}


/* ALLOWED PAGES */

$allowedPages = [
    'dashboard',
    'parcels',
    'add_parcel',
    'edit_parcel',
    'deliveries',
    'returns',
    'third_party',
    'accounts',
    'deposits',
    'rider_summary'
];

if (!in_array($page, $allowedPages, true)) {
    http_response_code(404);
    exit('Page not found.');
}


/* SAVE THIRD PARTY PAYMENT */

if (
    $page === 'third_party' &&
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['save_payment'])
) {

    $date = $_POST['date'] ?? '';
    $received = $_POST['received'] ?? '';

    if (
        !is_string($date) ||
        !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) ||
        !checkdate(
            (int)substr($date, 5, 2),
            (int)substr($date, 8, 2),
            (int)substr($date, 0, 4)
        )
    ) {
        exit('Invalid delivery date.');
    }

    if (!is_numeric($received) || (float)$received < 0) {
        exit('Please enter a valid received amount.');
    }

    $stmt = db()->prepare("
        INSERT INTO third_party_payments
            (delivery_date, actual_received)
        VALUES (?, ?)
        ON DUPLICATE KEY UPDATE
            actual_received = VALUES(actual_received)
    ");

    $stmt->execute([$date, (float)$received]);

    header('Location: app.php?page=third_party&date=' . urlencode($date));
    exit;
}


/* SAVE DEPOSIT */

if (
    $page === 'deposits' &&
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['save_deposit'])
) {

    $depositDate = $_POST['deposit_date'] ?? '';
    $bankName = trim($_POST['bank_name'] ?? '');
    $amount = $_POST['deposit_amount'] ?? '';

    if (
        !is_string($depositDate) ||
        !preg_match('/^\d{4}-\d{2}-\d{2}$/', $depositDate) ||
        !checkdate(
            (int)substr($depositDate, 5, 2),
            (int)substr($depositDate, 8, 2),
            (int)substr($depositDate, 0, 4)
        )
    ) {
        exit('Invalid deposit date.');
    }

    if ($bankName === '' || strlen($bankName) > 100) {
        exit('Please enter a valid bank name.');
    }

    if (
        !is_numeric($amount) ||
        (float)$amount <= 0 ||
        (float)$amount > 99999999.99
    ) {
        exit('Please enter a valid deposit amount.');
    }

    $stmt = db()->prepare("
        INSERT INTO account_deposits
            (deposit_date, bank_name, amount)
        VALUES (?, ?, ?)
    ");

    $stmt->execute([
        $depositDate,
        $bankName,
        (float)$amount
    ]);

    header('Location: app.php?page=deposits&deposit_saved=1');
    exit;
}


/* UPDATE DEPOSIT */

if (
    $page === 'deposits' &&
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['update_deposit'])
) {

    $id = $_POST['deposit_id'] ?? '';
    $depositDate = $_POST['deposit_date'] ?? '';
    $bankName = trim($_POST['bank_name'] ?? '');
    $amount = $_POST['deposit_amount'] ?? '';

    if (!ctype_digit((string)$id) || (int)$id <= 0) {
        exit('Invalid deposit ID.');
    }

    if (
        !is_string($depositDate) ||
        !preg_match('/^\d{4}-\d{2}-\d{2}$/', $depositDate) ||
        !checkdate(
            (int)substr($depositDate, 5, 2),
            (int)substr($depositDate, 8, 2),
            (int)substr($depositDate, 0, 4)
        )
    ) {
        exit('Invalid deposit date.');
    }

    if ($bankName === '' || strlen($bankName) > 100) {
        exit('Invalid bank name.');
    }

    if (
        !is_numeric($amount) ||
        (float)$amount <= 0 ||
        (float)$amount > 99999999.99
    ) {
        exit('Invalid deposit amount.');
    }

    $stmt = db()->prepare("
        UPDATE account_deposits
        SET deposit_date = ?, bank_name = ?, amount = ?
        WHERE id = ?
    ");

    $stmt->execute([
        $depositDate,
        $bankName,
        (float)$amount,
        (int)$id
    ]);

    header('Location: app.php?page=deposits&deposit_updated=1');
    exit;
}


/* DELETE DEPOSIT */

if (
    $page === 'deposits' &&
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['delete_deposit'])
) {

    $id = $_POST['deposit_id'] ?? '';

    if (!ctype_digit((string)$id) || (int)$id <= 0) {
        exit('Invalid deposit ID.');
    }

    $stmt = db()->prepare("
        DELETE FROM account_deposits
        WHERE id = ?
    ");

    $stmt->execute([(int)$id]);

    header('Location: app.php?page=deposits&deposit_deleted=1');
    exit;
}


/* LOAD SHARED LAYOUT */

require __DIR__ . '/views/layout.php';


/* PAGE CONTENT */

if ($page === 'dashboard') {

    $totalParcels = db()->query(
        "SELECT COUNT(*) FROM parcels"
    )->fetchColumn();

    $deliveredParcels = db()->query(
        "SELECT COUNT(*) FROM parcels WHERE status = 'Delivered'"
    )->fetchColumn();

    $pendingParcels = db()->query(
        "SELECT COUNT(*) FROM parcels WHERE status = 'Pending'"
    )->fetchColumn();

    $returnedParcels = db()->query(
        "SELECT COUNT(*) FROM parcels WHERE status = 'Returned'"
    )->fetchColumn();

?>

    <div class="dashboard-header">
        <h2>Dashboard</h2>
        <p>Welcome to Island Xpress Management System.</p>
    </div>

    <div class="dashboard-cards">

        <div class="summary-card">
            <h6>Total Parcels</h6>
            <h2><?= $totalParcels ?></h2>
        </div>

        <div class="summary-card">
            <h6>Delivered Parcels</h6>
            <h2><?= $deliveredParcels ?></h2>
        </div>

        <div class="summary-card">
            <h6>Pending Parcels</h6>
            <h2><?= $pendingParcels ?></h2>
        </div>

        <div class="summary-card">
            <h6>Returned Parcels</h6>
            <h2><?= $returnedParcels ?></h2>
        </div>

    </div>

    <div class="recent-parcels">

        <div class="section-header">
            <h4>Delivered Parcels Report</h4>
            <a href="app.php?page=third_party">View Report</a>
        </div>

        <p>
            Total delivered parcels:
            <strong><?= $deliveredParcels ?></strong>
        </p>

    </div>

<?php

} elseif ($page === 'parcels') {

    require __DIR__ . '/views/parcels/index.php';
} elseif ($page === 'add_parcel') {

    require __DIR__ . '/views/parcels/add.php';
} elseif ($page === 'edit_parcel') {

    require __DIR__ . '/views/parcels/edit.php';
} elseif ($page === 'deliveries') {

    require __DIR__ . '/views/deliveries/index.php';
} elseif ($page === 'returns') {

    require __DIR__ . '/views/returns/index.php';
} elseif ($page === 'third_party') {

    require __DIR__ . '/views/reports/third_party.php';
} elseif ($page === 'accounts') {

    require __DIR__ . '/views/accounts/index.php';
} elseif ($page === 'deposits') {

    require __DIR__ . '/views/deposits/index.php';
} elseif ($page === 'rider_summary') {

    require __DIR__ . '/views/rider_summary/index.php';
}

?>

</main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/web%20dev.%20project/projectsss/assets/js/script.js"></script>

</body>

</html>