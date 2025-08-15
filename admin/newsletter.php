
<?php
require_once '../config/config.php';
requireLogin();

// Handle actions
$action = $_GET['action'] ?? '';
$message = '';
$messageType = '';

if ($_POST) {
    switch ($_POST['action'] ?? '') {
        case 'delete':
            $id = (int)$_POST['id'];
            $stmt = $db->prepare("DELETE FROM newsletter_subscribers WHERE id = ?");
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                $message = 'Subscriber berhasil dihapus';
                $messageType = 'success';
            } else {
                $message = 'Gagal menghapus subscriber';
                $messageType = 'error';
            }
            break;
            
        case 'toggle_status':
            $id = (int)$_POST['id'];
            $status = $_POST['status'] === 'active' ? 'unsubscribed' : 'active';
            
            $stmt = $db->prepare("UPDATE newsletter_subscribers SET status = ? WHERE id = ?");
            $stmt->bind_param("si", $status, $id);
            
            if ($stmt->execute()) {
                $message = 'Status subscriber berhasil diubah';
                $messageType = 'success';
            } else {
                $message = 'Gagal mengubah status subscriber';
                $messageType = 'error';
            }
            break;
    }
}

// Get subscribers with pagination
$page = (int)($_GET['page'] ?? 1);
$limit = 20;
$offset = ($page - 1) * $limit;

$countQuery = "SELECT COUNT(*) as total FROM newsletter_subscribers";
$totalResult = $db->query($countQuery);
$total = $totalResult->fetch_assoc()['total'];
$totalPages = ceil($total / $limit);

$subscribers = $db->query("SELECT * FROM newsletter_subscribers ORDER BY created_at DESC LIMIT $offset, $limit");

// Get statistics
$stats = [
    'total' => $total,
    'active' => $db->query("SELECT COUNT(*) as count FROM newsletter_subscribers WHERE status = 'active'")->fetch_assoc()['count'],
    'unsubscribed' => $db->query("SELECT COUNT(*) as count FROM newsletter_subscribers WHERE status = 'unsubscribed'")->fetch_assoc()['count']
];

$pageTitle = 'Newsletter';
include 'includes/header.php';
?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Newsletter</h1>
    </div>
    
    <?php if ($message): ?>
    <div class="alert alert-<?php echo $messageType === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
        <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-circle'; ?> me-2"></i>
        <?php echo $message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
    
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Subscribers</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo number_format($stats['total']); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Aktif</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo number_format($stats['active']); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Unsubscribed</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo number_format($stats['unsubscribed']); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-times-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Subscribers Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Newsletter Subscribers</h6>
            <button class="btn btn-success btn-sm">
                <i class="fas fa-download me-1"></i>Export CSV
            </button>
        </div>
        
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Email</th>
                            <th>Nama</th>
                            <th>Status</th>
                            <th>Tanggal Daftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($subscribers && $subscribers->num_rows > 0): ?>
                            <?php while ($subscriber = $subscribers->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold"><?php echo htmlspecialchars($subscriber['email']); ?></div>
                                </td>
                                <td><?php echo htmlspecialchars($subscriber['name'] ?: '-'); ?></td>
                                <td>
                                    <span class="badge <?php echo $subscriber['status'] === 'active' ? 'bg-success' : 'bg-danger'; ?>">
                                        <?php echo $subscriber['status'] === 'active' ? 'Aktif' : 'Unsubscribed'; ?>
                                    </span>
                                </td>
                                <td><?php echo date('d M Y H:i', strtotime($subscriber['created_at'])); ?></td>
                                <td>
                                    <button onclick="toggleStatus(<?php echo $subscriber['id']; ?>, '<?php echo $subscriber['status']; ?>')" 
                                            class="btn btn-sm btn-outline-primary me-1" title="Toggle Status">
                                        <i class="fas fa-toggle-<?php echo $subscriber['status'] === 'active' ? 'on' : 'off'; ?>"></i>
                                    </button>
                                    <button onclick="deleteSubscriber(<?php echo $subscriber['id']; ?>)" 
                                            class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    <i class="fas fa-envelope fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Belum ada subscribers</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
            <nav aria-label="Page navigation" class="mt-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-muted small">
                        Menampilkan <?php echo $offset + 1; ?> - <?php echo min($offset + $limit, $total); ?> dari <?php echo $total; ?> subscribers
                    </div>
                    <ul class="pagination mb-0">
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a href="?page=<?php echo $page - 1; ?>" class="page-link">Previous</a>
                            </li>
                        <?php endif; ?>
                        
                        <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                            <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                                <a href="?page=<?php echo $i; ?>" class="page-link"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>
                        
                        <?php if ($page < $totalPages): ?>
                            <li class="page-item">
                                <a href="?page=<?php echo $page + 1; ?>" class="page-link">Next</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </nav>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function toggleStatus(id, currentStatus) {
    const newStatus = currentStatus === 'active' ? 'unsubscribed' : 'active';
    const message = newStatus === 'active' ? 'mengaktifkan' : 'menonaktifkan';
    
    if (confirm(`Yakin ingin ${message} subscriber ini?`)) {
        const form = document.createElement('form');
        form.method = 'post';
        form.innerHTML = `
            <input type="hidden" name="action" value="toggle_status">
            <input type="hidden" name="id" value="${id}">
            <input type="hidden" name="status" value="${currentStatus}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}

function deleteSubscriber(id) {
    if (confirm('Yakin ingin menghapus subscriber ini?')) {
        const form = document.createElement('form');
        form.method = 'post';
        form.innerHTML = `
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="${id}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<?php include 'includes/footer.php'; ?>
