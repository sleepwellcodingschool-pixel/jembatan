
<?php
require_once '../config/config.php';

header('Content-Type: application/json');

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

if (!isset($_GET['id'])) {
    echo json_encode(['success' => false, 'error' => 'ID required']);
    exit;
}

$id = (int)$_GET['id'];

$stmt = $db->prepare("SELECT * FROM contact_inquiries WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$inquiry = $stmt->get_result()->fetch_assoc();

if (!$inquiry) {
    echo json_encode(['success' => false, 'error' => 'Inquiry not found']);
    exit;
}

echo json_encode([
    'success' => true,
    'data' => $inquiry
]);
?>
