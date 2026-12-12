<?php
require_once __DIR__ . '/Auth.php';

Auth::requireLogin();

$page = $_GET['page'] ?? 'dashboard';

if ($page === 'parcels') {
    require __DIR__ . '/views/parcels/index.php';
    exit;
}

if ($page === 'add_parcel') {
    require __DIR__ . '/views/parcels/add.php';
    exit;
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Island Xpress | Dashboard</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <div class="dashboard-wrapper">

        <!-- SIDEBAR -->
        <aside class="sidebar">

            <div class="brand">
                <h3>Island Xpress</h3>
                <p>Courier Management</p>
            </div>

            <ul class="sidebar-menu">

                <li class="active">
                    <a href="app.php?page=dashboard">Dashboard</a>
                </li>

                <li>
                    <a href="app.php?page=parcels">Parcels</a>
                </li>
                <li><a href="#">Deliveries</a></li>
                <li><a href="#">Returns</a></li>
                <li><a href="#">Accounts</a></li>
                <li><a href="#">Deposits</a></li>
                <li><a href="#">Rider Summary</a></li>
                <li><a href="#">Reports</a></li>

            </ul>

            <div class="sidebar-footer">
                <a href="logout.php">Logout</a>
            </div>

        </aside>


        <!-- MAIN CONTENT -->
        <main class="main-content">

            <!-- DASHBOARD HEADING -->
            <div class="dashboard-header">
                <h2>Dashboard</h2>
                <p>Welcome to Island Xpress Management System.</p>
            </div>


            <!-- SUMMARY CARDS -->
            <div class="dashboard-cards">

                <div class="summary-card">
                    <h6>Total Parcels</h6>
                    <h2>250</h2>
                </div>

                <div class="summary-card">
                    <h6>Today's Deliveries</h6>
                    <h2>180</h2>
                </div>

                <div class="summary-card">
                    <h6>Total Deposits</h6>
                    <h2>Rs. 45,000</h2>
                </div>

                <div class="summary-card">
                    <h6>Total Returns</h6>
                    <h2>25</h2>
                </div>

            </div>


            <!-- RECENT PARCEL ACTIVITY -->
            <div class="recent-parcels">

                <div class="section-header">
                    <h4>Recent Parcel Activity</h4>
                    <a href="#">View All</a>
                </div>

                <div class="table-responsive">

                    <table class="table align-middle">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>From Branch</th>
                                <th>Outbound Date</th>
                                <th>Tracking No</th>
                                <th>Sender Name</th>
                                <th>Amount (Rs.)</th>
                                <th>Rider Name</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr>
                                <td>1</td>
                                <td>Puttalam</td>
                                <td>12/12/2026</td>
                                <td>IX001</td>
                                <td>Ahmed</td>
                                <td>250</td>
                                <td>Rider 01</td>
                            </tr>

                            <tr>
                                <td>2</td>
                                <td>Colombo</td>
                                <td>12/12/2026</td>
                                <td>IX002</td>
                                <td>Fathima</td>
                                <td>300</td>
                                <td>Rider 02</td>
                            </tr>

                            <tr>
                                <td>3</td>
                                <td>Chilaw</td>
                                <td>12/12/2026</td>
                                <td>IX003</td>
                                <td>Ameen</td>
                                <td>200</td>
                                <td>Rider 01</td>
                            </tr>

                        </tbody>

                    </table>

                </div>
            </div>

        </main>

    </div>


    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JavaScript -->
    <script src="assets/js/script.js"></script>

</body>

</html>