<?php
include("../database/connect.php");

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $status = isset($_POST['status']) ? $_POST['status'] : '';

    if ($id > 0 && !empty($status)) {
        // Validate status to prevent arbitrary strings
        $allowedTypes = ['Ordered', 'Preparing', 'Done', 'Cancelled'];
        if (!in_array($status, $allowedTypes)) {
             echo json_encode(['success' => false, 'message' => 'Invalid status value.']);
             exit;
        }

        $stmt = $conn->prepare("UPDATE kahoodtracker_order SET status=? WHERE id=?");
        $stmt->bind_param("si", $status, $id);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Status updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Database update failed: ' . $conn->error]);
        }
        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid parameters']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
$conn->close();
?>
