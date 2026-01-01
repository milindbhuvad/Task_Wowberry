<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); } 
require_once 'config.php';
check_login(); // Verify user via cookie/session
$conn = connect_db();

// --- Data Application: Intelligent Processing ---
// Calculate total credit, total debit, and net balance (Current Assets - Current Liabilities = Net Balance)
$sql_stats = "SELECT 
                SUM(CASE WHEN is_deleted = FALSE THEN credit ELSE 0 END) AS total_credit, 
                SUM(CASE WHEN is_deleted = FALSE THEN debit ELSE 0 END) AS total_debit,
                COUNT(entry_id) AS total_entries 
              FROM Entries";

$result_stats = $conn->query($sql_stats);
$stats = $result_stats->fetch_assoc();

$total_credit = $stats['total_credit'] ?? 0;
$total_debit = $stats['total_debit'] ?? 0;
$net_balance = $total_debit - $total_credit; // Simple Net Balance: Total Debits - Total Credits

// Data Aggregation: Most active accounts (understanding time flow/historic entries)
$sql_top_accounts = "SELECT 
                        account_name, 
                        SUM(credit) AS sum_credit, 
                        SUM(debit) AS sum_debit, 
                        COUNT(entry_id) AS total_count
                     FROM Entries 
                     WHERE is_deleted = FALSE
                     GROUP BY account_name 
                     ORDER BY total_count DESC 
                     LIMIT 5";
$result_top_accounts = $conn->query($sql_top_accounts);

include 'header.php'; // Use a simple header for navigation
?>

<div class="container mt-5">
    <h1 class="mb-4">📊 Dashboard</h1>
    <div class="row">
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-header">Total Debits</div>
                <div class="card-body">
                    <h5 class="card-title">$<?php echo number_format($total_debit, 2); ?></h5>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-header">Total Credits</div>
                <div class="card-body">
                    <h5 class="card-title">$<?php echo number_format($total_credit, 2); ?></h5>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-<?php echo ($net_balance >= 0) ? 'info' : 'danger'; ?> mb-3">
                <div class="card-header">Net Balance (Debits - Credits)</div>
                <div class="card-body">
                    <h5 class="card-title">$<?php echo number_format($net_balance, 2); ?></h5>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-12">
            <h2>Top 5 Active Accounts</h2>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Account</th>
                        <th># Entries</th>
                        <th>Total Debit</th>
                        <th>Total Credit</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result_top_accounts->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['account_name']); ?></td>
                        <td><?php echo $row['total_count']; ?></td>
                        <td>$<?php echo number_format($row['sum_debit'], 2); ?></td>
                        <td>$<?php echo number_format($row['sum_credit'], 2); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>