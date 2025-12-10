<?php
ob_start();
session_start();

// redirect if not logged in
if (!(isset($_SESSION['account_loggedin']))) {
    header('Location: index.html');
    exit;
}

$msg = '';
require 'includes/dbOperations.php';

// -----------------------------------------------
// PROCESS FORM SUBMISSION (ADD INVESTMENT)
// -----------------------------------------------
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $userID     = $_SESSION['account_id'];
    $invAccID   = $_POST['invAccID'];       // Investment account ID
    $transDesc  = $_POST['transDesc'];      // Asset name (VOO, BTC…)
    $assetType  = $_POST['assetType'];      // Type (Stock/ETF…)
    $transAmt   = $_POST['transAmt'];       // Value
    $transDate  = $_POST['transDate'];      // Date purchased

    if ($stmt = $con->prepare(
        'INSERT INTO monery_transactions 
        (SYS_USER_ID, TO_ACCOUNT_ID, TRANSACTION_DATE, TRANSACTION_AMOUNT, TRANSACTION_DESC, TRANSACTION_CATEGORY)
        VALUES (?, ?, ?, ?, ?, ?)'
    )) {

        $stmt->bind_param(
            'issdss',
            $userID,
            $invAccID,
            $transDate,
            $transAmt,
            $transDesc,
            $assetType
        );

        if ($stmt->execute()) {
            $msg = "Investment recorded successfully.";
        } else {
            $msg = "Failed to save investment. Try again.";
        }

        $stmt->close();
    }
}
// -----------------------------------------------
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Investments - Mad Money Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="js/charts.js"></script>
</head>

<body class="bg-light">

<main class="container-fluid">
    <section class="row min-vh-100">

        <!-- SIDEBAR -->
        <nav class="col-12 col-md-3 col-lg-2 bg-dark text-white p-3">
            <?php include 'nav.html'; ?>
        </nav>

        <!-- MAIN PAGE -->
        <section class="col-12 col-md-9 col-lg-10 p-4">
            
            <h1 class="mb-4">Investments</h1>
            <h4 style="color:red; margin-left:10rem;"><?php echo $msg; ?></h4>

            <section class="row g-3">

                <!-- LEFT PANEL : ADD INVESTMENT -->
                <section class="col-12 col-lg-5">
                    <section class="border rounded p-3 bg-white mb-4">
                        <h2 class="h5 mb-3">Add Investment</h2>

                        <form action="investments.php" method="post">

                            <!-- SELECT INVESTMENT ACCOUNT -->
                            <label class="form-label">Investment Account</label>
                            <select class="form-select mb-3" name="invAccID" id="invAccID">
                                <?php
                                    require 'includes/dbOperations.php';
                                    $sql = "SELECT sys_account_id, account_name 
                                            FROM money_account 
                                            WHERE sys_user_id = ".$_SESSION['account_id']."
                                            AND account_type = 'Investment'";

                                    $result = mysqli_query($con, $sql);
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        echo "<option value='".$row["sys_account_id"]."'>"
                                            .$row["account_name"]."</option>";
                                    }
                                    mysqli_close($con);
                                ?>
                            </select>

                            <label class="form-label">Asset Name</label>
                            <input type="text" name="transDesc" class="form-control mb-3" placeholder="VOO, BTC, AAPL">

                            <label class="form-label">Asset Type</label>
                            <select name="assetType" class="form-select mb-3">
                                <option>Stock</option>
                                <option>ETF</option>
                                <option>Crypto</option>
                                <option>Bond</option>
                                <option>Other</option>
                            </select>

                            <label class="form-label">Value (USD)</label>
                            <input type="text" class="form-control mb-3" name="transAmt" placeholder="0.00">

                            <label class="form-label">Date</label>
                            <input type="date" class="form-control mb-3" name="transDate">

                            <button type="submit" class="btn btn-primary w-100">Save Investment</button>
                        </form>
                    </section>
                </section>

                <!-- RIGHT PANEL : TABLE + CHART -->
                <section class="col-12 col-lg-7">

                    <!-- RECENT INVESTMENTS TABLE -->
                    <section class="border rounded p-3 bg-white">
                        <h2 class="h5 mb-3">Recent Investments</h2>

                        <table class="table table-sm align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Account</th>
                                    <th>Asset</th>
                                    <th>Type</th>
                                    <th class="text-end">Value</th>
                                </tr>
                            </thead>

                            <tbody>
                            <?php
                                require 'includes/dbOperations.php';

                                $sql =
                                "SELECT t.transaction_date AS dat,
                                        a.account_name AS acc,
                                        t.transaction_desc AS asset,
                                        t.transaction_category AS type,
                                        t.transaction_amount AS val
                                 FROM monery_transactions t
                                 JOIN money_account a
                                     ON t.to_account_id = a.sys_account_id
                                 WHERE t.sys_user_id = ".$_SESSION['account_id']."
                                 AND a.account_type = 'Investment'
                                 ORDER BY t.transaction_date DESC
                                 LIMIT 10";

                                $result = mysqli_query($con, $sql);

                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo "<tr>
                                            <td>".$row["dat"]."</td>
                                            <td>".$row["acc"]."</td>
                                            <td>".$row["asset"]."</td>
                                            <td>".$row["type"]."</td>
                                            <td class='text-end'>$".$row["val"]."</td>
                                          </tr>";
                                }
                                mysqli_close($con);
                            ?>
                            </tbody>
                        </table>
                    </section>

                    <!-- PORTFOLIO CHART -->
                    <section class="mt-4 border rounded p-3 bg-white">
                        <h2 class="h5 mb-3">Portfolio Allocation</h2>
                        <canvas id="investmentsChart"></canvas>
                    </section>

                </section>
            </section>

            <!-- ---------------------------------------------- -->
            <!-- PASS REAL DB VALUES TO JS FOR charts.js        -->
            <!-- ---------------------------------------------- -->
            <?php
            require 'includes/dbOperations.php';

            $labels = [];
            $values = [];

            $sql = 
            "SELECT a.account_name AS asset,
                    SUM(t.transaction_amount) AS total
             FROM monery_transactions t
             JOIN money_account a
                 ON t.to_account_id = a.sys_account_id
             WHERE t.sys_user_id = ".$_SESSION['account_id']."
             AND a.account_type = 'Investment'
             GROUP BY a.account_name";

            $result = mysqli_query($con, $sql);

            while ($row = mysqli_fetch_assoc($result)) {
                $labels[] = $row['asset'];
                $values[] = (float)$row['total'];
            }

            mysqli_close($con);
            ?>

            <script>
                // Make PHP data accessible to charts.js
                var investmentLabels = <?php echo json_encode($labels); ?>;
                var investmentValues = <?php echo json_encode($values); ?>;
            </script>

        </section>

    </section>
</main>

</body>
</html>
