<?php
header('Content-Type: application/json');
include 'db.php';

// Check if 'systemid' is passed in the request
if (!isset($_GET['email']) || empty($_GET['email'])) {
    echo json_encode(['error' => 'email is required']);
    exit;
}

$email = $_GET['email'];

// Prepare SQL (note: removed ss reference, as it wasn’t joined)
$sql = "SELECT *
        FROM clients cs
        WHERE cs.email = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

$response = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $response[] = $row;
    }
} else {
    $response = ['message' => 'No data found for this email'];
}

echo json_encode($response);

$conn->close();
?>
