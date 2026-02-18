<?php
include 'db.php';

ob_clean(); // 🔥 clears any accidental output

if (isset($_POST['id'], $_POST['status'])) {

    $id = (int) $_POST['id'];
    $status = ($_POST['status'] === 'Active') ? 'Active' : 'Blocked';

    $stmt = $conn->prepare("UPDATE clients SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);

    if ($stmt->execute()) {
        echo 'success';
        exit;
    }
}

echo 'error';
exit;
