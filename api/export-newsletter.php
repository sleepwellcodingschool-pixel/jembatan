
<?php
require_once '../config/config.php';

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get newsletter subscribers
$subscribers = $db->query("SELECT email, name, status, created_at FROM newsletter_subscribers ORDER BY created_at DESC");

if (!$subscribers) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error']);
    exit;
}

// Set headers for CSV download
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="newsletter_subscribers_' . date('Y-m-d') . '.csv"');

// Create file pointer
$output = fopen('php://output', 'w');

// Write CSV headers
fputcsv($output, ['Email', 'Nama', 'Status', 'Tanggal Daftar']);

// Write data rows
while ($row = $subscribers->fetch_assoc()) {
    fputcsv($output, [
        $row['email'],
        $row['name'] ?: '-',
        $row['status'] === 'active' ? 'Aktif' : 'Tidak Aktif',
        date('d/m/Y H:i', strtotime($row['created_at']))
    ]);
}

fclose($output);
exit;
?>
