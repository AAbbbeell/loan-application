<?php
session_start();
require 'db-config.php';

if ($_SESSION['role'] != 'user') {
    die("Access denied");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="container dashboard">
    <h2>Request Loan</h2>

    <form method="POST" action="request-loan.php">
        <input type="number" name="amount" placeholder="Enter amount" required>
        <button type="submit">Request Loan</button>
    </form>

    <h2 style="margin-top: 40px;">My Loans</h2>

    <table>
        <tr>
            <th>Amount</th>
            <th>Status</th>
            <th>Date Requested</th>
        </tr>
        <?php
        $user_id = $_SESSION['user_id'];
        $result = $conn->query("SELECT amount, status, created_at FROM loans WHERE user_id = $user_id ORDER BY created_at DESC");
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $statusClass = 'status-' . strtolower($row['status'] ?? 'pending');
        ?>
        <tr>
            <td><?= htmlspecialchars($row['amount']) ?></td>
            <td class="<?= $statusClass ?>">
                <?= ucfirst(htmlspecialchars($row['status'] ?? 'pending')) ?>
            </td>
            <td><?= htmlspecialchars($row['created_at']) ?></td>
        </tr>
        <?php
            }
        } else {
        ?>
        <tr><td colspan="3">No loans found.</td></tr>
        <?php } ?>
    </table>

    <a href="logout.php">Logout</a>
</div>

</body>
</html>

