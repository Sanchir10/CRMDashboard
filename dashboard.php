<?php
// db connection
include 'db.php';

// fetch clients
$sql = "SELECT 
            id,
            company_name,
            contact_person,
            email,
            contact_number,
            plan,
            status,
            expiry_date,
            created_at
        FROM clients
        ORDER BY id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CRM Dashboard</title>
    <link rel="stylesheet" href="styles.css">
    <script src="update-status.js"></script>
</head>
<body class="dashboard-page">

<div class="crm-container">

    <div class="dashboard-card">

        <!-- Header -->
        <div class="dashboard-header">
            <h2>Clients Dashboard</h2>
            <a href="add-client.php" class="btn-primary">+ Add Client</a>
        </div>

        <!-- Success Message -->
        <?php if (isset($_GET['success'])) { ?>
            <div class="alert-success">
                Client saved successfully
            </div>
        <?php } ?>

        <!-- Clients Table -->
        <div class="table-wrapper">
            <table class="crm-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Company</th>
                        <th>Contact Person</th>
                        <th>Email</th>
                        <th>Mobile</th>
                        <th>Plan</th>
                        <th>Status</th>
                        <th>Expiry</th>
                        <th>Created</th>
                        <th>Actions</th> 
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (mysqli_num_rows($result) > 0) {
                        $i = 1;
                        while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td>
                                <strong><?php echo htmlspecialchars($row['company_name']); ?></strong>
                            </td>
                            <td><?php echo htmlspecialchars($row['contact_person']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo htmlspecialchars($row['contact_number']); ?></td>
                            <td>
                                <span class="badge-plan">
                                    <?php echo htmlspecialchars($row['plan']); ?>
                                </span>
                            </td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox"
                                        class="status-toggle"
                                        data-id="<?php echo $row['id']; ?>"
                                        <?php echo ($row['status'] === 'Active') ? 'checked' : ''; ?>>
                                    <span class="slider"></span>
                                </label>
                            </td>

                            <td><?php echo date('d M Y', strtotime($row['expiry_date'])); ?></td>
                            <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                            <td>
                                <a href="edit-client.php?id=<?php echo $row['id']; ?>" class="btn-edit">
                                    Edit
                                </a>
                            </td>
                        </tr>
                    <?php
                        }
                    } else {
                    ?>
                        <tr>
                            <td colspan="9" style="text-align:center;">No clients found</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

    </div>

</div>


</body>
</html>
