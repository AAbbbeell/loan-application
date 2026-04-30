<?php
session_start();
require 'db-config.php';

if ($_SESSION['role'] != 'admin') {
    die("Access denied");
}

$result = $conn->query("
    SELECT loans.*, users.name 
    FROM loans 
    JOIN users ON loans.user_id = users.id
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="container dashboard">
    <h2>All Loan Requests</h2>

    <table>
        <tr>
            <th>User</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Date Requested</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { 
            $statusClass = 'status-' . strtolower($row['status'] ?? 'pending');
        ?>
        <tr>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['amount']) ?></td>
            <td class="<?= $statusClass ?>">
                <?= ucfirst(htmlspecialchars($row['status'] ?? 'pending')) ?>
            </td>
            <td><?= htmlspecialchars($row['created_at']) ?></td>
            <td>
                <a class="action-btn approve" href="update-loan.php?id=<?= $row['id'] ?>&status=approved">Approve</a>
                <a class="action-btn reject" href="update-loan.php?id=<?= $row['id'] ?>&status=rejected">Reject</a>
            </td>
        </tr>
        <?php } ?>
    </table>

    <a href="logout.php">Logout</a>
</div>

</body>
</html>