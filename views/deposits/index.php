<?php

require_once dirname(__DIR__, 2) . '/config.php';

/* GET ALL DEPOSITS */

$stmt = db()->query("
    SELECT *
    FROM account_deposits
    ORDER BY deposit_date DESC, id DESC
");

$deposits = $stmt->fetchAll();

/* TOTAL DEPOSITED */

$totalDeposited = db()->query("
    SELECT COALESCE(SUM(amount), 0)
    FROM account_deposits
")->fetchColumn();

/* TOTAL DELIVERED PARCEL AMOUNT */

$totalAccount = db()->query("
    SELECT COALESCE(SUM(amount), 0)
    FROM parcels
    WHERE status = 'Delivered'
")->fetchColumn();

/* OUTSTANDING BALANCE */

$balance = (float)$totalAccount - (float)$totalDeposited;

?>

<div class="dashboard-header">
    <h2>Deposits</h2>
    <p>Manage bank deposits and outstanding balance.</p>
</div>

<?php if (isset($_GET['deposit_saved'])): ?>
    <div class="alert alert-success">
        Deposit saved successfully.
    </div>
<?php endif; ?>

<?php if (isset($_GET['deposit_updated'])): ?>
    <div class="alert alert-success">
        Deposit updated successfully.
    </div>
<?php endif; ?>

<?php if (isset($_GET['deposit_deleted'])): ?>
    <div class="alert alert-success">
        Deposit deleted successfully.
    </div>
<?php endif; ?>


<!-- SUMMARY CARDS -->

<div class="dashboard-cards">

    <div class="summary-card">
        <h6>Total Account Amount</h6>
        <h2>Rs. <?= number_format((float)$totalAccount, 2) ?></h2>
    </div>

    <div class="summary-card">
        <h6>Total Deposited</h6>
        <h2>Rs. <?= number_format((float)$totalDeposited, 2) ?></h2>
    </div>

    <div class="summary-card">
        <h6>Outstanding Balance</h6>
        <h2>Rs. <?= number_format($balance, 2) ?></h2>
    </div>

</div>


<!-- ADD DEPOSIT -->

<div class="recent-parcels">

    <h4>Add New Deposit</h4>

    <form method="POST" action="app.php?page=deposits">

        <input type="hidden" name="page" value="deposits">

        <div class="row">

            <div class="col-md-4 mb-3">
                <label class="form-label">Deposit Date</label>
                <input
                    type="date"
                    name="deposit_date"
                    class="form-control"
                    required>
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Bank Name</label>
                <input
                    type="text"
                    name="bank_name"
                    class="form-control"
                    maxlength="100"
                    placeholder="Enter bank name"
                    required>
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Deposit Amount (Rs.)</label>
                <input
                    type="number"
                    name="deposit_amount"
                    class="form-control"
                    step="0.01"
                    min="0.01"
                    placeholder="Enter amount"
                    required>
            </div>

        </div>

        <button
            type="submit"
            name="save_deposit"
            class="btn btn-primary">
            Save Deposit
        </button>

    </form>

</div>


<!-- DEPOSIT RECORDS -->

<div class="recent-parcels">

    <h4>Deposit Records</h4>

    <div class="table-responsive">

        <table class="table table-bordered table-striped">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Deposit Date</th>
                    <th>Bank Name</th>
                    <th>Amount (Rs.)</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php if (empty($deposits)): ?>

                    <tr>
                        <td colspan="5" class="text-center">
                            No deposit records found.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($deposits as $index => $deposit): ?>

                        <tr>

                            <td><?= $index + 1 ?></td>

                            <td>
                                <?= htmlspecialchars($deposit['deposit_date']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($deposit['bank_name']) ?>
                            </td>

                            <td>
                                <?= number_format((float)$deposit['amount'], 2) ?>
                            </td>

                            <td>

                                <details>
                                    <summary class="btn btn-sm btn-warning">
                                        Edit
                                    </summary>

                                    <form
                                        method="POST"
                                        action="app.php?page=deposits"
                                        class="mt-2">

                                        <input
                                            type="hidden"
                                            name="page"
                                            value="deposits">

                                        <input
                                            type="hidden"
                                            name="deposit_id"
                                            value="<?= (int)$deposit['id'] ?>">

                                        <input
                                            type="date"
                                            name="deposit_date"
                                            class="form-control mb-2"
                                            value="<?= htmlspecialchars($deposit['deposit_date']) ?>"
                                            required>

                                        <input
                                            type="text"
                                            name="bank_name"
                                            class="form-control mb-2"
                                            value="<?= htmlspecialchars($deposit['bank_name']) ?>"
                                            maxlength="100"
                                            required>

                                        <input
                                            type="number"
                                            name="deposit_amount"
                                            class="form-control mb-2"
                                            step="0.01"
                                            min="0.01"
                                            value="<?= htmlspecialchars((string)$deposit['amount']) ?>"
                                            required>

                                        <button
                                            type="submit"
                                            name="update_deposit"
                                            class="btn btn-success btn-sm">
                                            Update
                                        </button>

                                    </form>

                                </details>

                                <form
                                    method="POST"
                                    action="app.php?page=deposits"
                                    class="mt-2"
                                    onsubmit="return confirm('Are you sure you want to delete this deposit?');">

                                    <input
                                        type="hidden"
                                        name="page"
                                        value="deposits">

                                    <input
                                        type="hidden"
                                        name="deposit_id"
                                        value="<?= (int)$deposit['id'] ?>">

                                    <button
                                        type="submit"
                                        name="delete_deposit"
                                        class="btn btn-danger btn-sm">
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>

            <tfoot>
                <tr>
                    <th colspan="3">Total Deposited</th>
                    <th colspan="2">
                        Rs. <?= number_format((float)$totalDeposited, 2) ?>
                    </th>
                </tr>
            </tfoot>

        </table>

    </div>

</div>