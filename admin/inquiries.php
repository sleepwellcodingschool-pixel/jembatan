
<?php
require_once '../config/config.php';
requireLogin();

// Handle actions
$message = '';
$messageType = '';

if ($_POST) {
    switch ($_POST['action'] ?? '') {
        case 'update_status':
            $id = (int)$_POST['id'];
            $status = sanitize($_POST['status']);
            $adminNotes = sanitize($_POST['admin_notes'] ?? '');
            
            $stmt = $db->prepare("UPDATE contact_inquiries SET status = ?, admin_notes = ? WHERE id = ?");
            $stmt->bind_param("ssi", $status, $adminNotes, $id);
            
            if ($stmt->execute()) {
                $message = 'Status inquiry berhasil diperbarui';
                $messageType = 'success';
            } else {
                $message = 'Gagal memperbarui status inquiry';
                $messageType = 'error';
            }
            break;
            
        case 'delete':
            $id = (int)$_POST['id'];
            $stmt = $db->prepare("DELETE FROM contact_inquiries WHERE id = ?");
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                $message = 'Inquiry berhasil dihapus';
                $messageType = 'success';
            } else {
                $message = 'Gagal menghapus inquiry';
                $messageType = 'error';
            }
            break;
    }
}

// Get inquiries with pagination
$page = (int)($_GET['page'] ?? 1);
$status = sanitize($_GET['status'] ?? '');
$limit = 20;
$offset = ($page - 1) * $limit;

$whereClause = '';
$params = [];
$types = '';

if (!empty($status)) {
    $whereClause = "WHERE status = ?";
    $params[] = $status;
    $types .= 's';
}

$countQuery = "SELECT COUNT(*) as total FROM contact_inquiries $whereClause";
if (!empty($params)) {
    $stmt = $db->prepare($countQuery);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $total = $stmt->get_result()->fetch_assoc()['total'];
} else {
    $total = $db->query($countQuery)->fetch_assoc()['total'];
}

$totalPages = ceil($total / $limit);

$query = "SELECT * FROM contact_inquiries $whereClause ORDER BY created_at DESC LIMIT $offset, $limit";
if (!empty($params)) {
    $stmt = $db->prepare($query);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $inquiries = $stmt->get_result();
} else {
    $inquiries = $db->query($query);
}

// Get statistics
$stats = [
    'total' => $db->query("SELECT COUNT(*) as count FROM contact_inquiries")->fetch_assoc()['count'],
    'new' => $db->query("SELECT COUNT(*) as count FROM contact_inquiries WHERE status = 'new'")->fetch_assoc()['count'],
    'in_progress' => $db->query("SELECT COUNT(*) as count FROM contact_inquiries WHERE status = 'in_progress'")->fetch_assoc()['count'],
    'resolved' => $db->query("SELECT COUNT(*) as count FROM contact_inquiries WHERE status = 'resolved'")->fetch_assoc()['count']
];

$pageTitle = 'Pesan Masuk';
include 'includes/header.php';
?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Pesan Masuk</h1>
        <div>
            <a href="?status=" class="btn btn-outline-primary btn-sm <?php echo empty($status) ? 'active' : ''; ?>">Semua</a>
            <a href="?status=new" class="btn btn-outline-warning btn-sm <?php echo $status === 'new' ? 'active' : ''; ?>">Baru</a>
            <a href="?status=in_progress" class="btn btn-outline-info btn-sm <?php echo $status === 'in_progress' ? 'active' : ''; ?>">Progress</a>
            <a href="?status=resolved" class="btn btn-outline-success btn-sm <?php echo $status === 'resolved' ? 'active' : ''; ?>">Selesai</a>
        </div>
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
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Pesan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo number_format($stats['total']); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-envelope fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Baru</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo number_format($stats['new']); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Progress</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo number_format($stats['in_progress']); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Selesai</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo number_format($stats['resolved']); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Inquiries Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Pesan Masuk</h6>
        </div>
        
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Pengirim</th>
                            <th>Subjek</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($inquiries && $inquiries->num_rows > 0): ?>
                            <?php while ($inquiry = $inquiries->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold"><?php echo htmlspecialchars($inquiry['name']); ?></div>
                                    <div class="text-muted small"><?php echo htmlspecialchars($inquiry['email']); ?></div>
                                    <?php if ($inquiry['phone']): ?>
                                    <div class="text-muted small"><?php echo htmlspecialchars($inquiry['phone']); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="fw-bold"><?php echo htmlspecialchars($inquiry['subject'] ?: 'Tanpa Subjek'); ?></div>
                                    <div class="text-muted small"><?php echo htmlspecialchars(substr($inquiry['message'], 0, 100)) . (strlen($inquiry['message']) > 100 ? '...' : ''); ?></div>
                                </td>
                                <td>
                                    <?php
                                    $statusClass = [
                                        'new' => 'bg-warning',
                                        'in_progress' => 'bg-info', 
                                        'resolved' => 'bg-success',
                                        'closed' => 'bg-secondary'
                                    ];
                                    $statusText = [
                                        'new' => 'Baru',
                                        'in_progress' => 'Progress',
                                        'resolved' => 'Selesai',
                                        'closed' => 'Ditutup'
                                    ];
                                    ?>
                                    <span class="badge <?php echo $statusClass[$inquiry['status']]; ?>">
                                        <?php echo $statusText[$inquiry['status']]; ?>
                                    </span>
                                </td>
                                <td>
                                    <div><?php echo date('d M Y', strtotime($inquiry['created_at'])); ?></div>
                                    <div class="text-muted small"><?php echo date('H:i', strtotime($inquiry['created_at'])); ?></div>
                                </td>
                                <td>
                                    <button onclick="viewInquiry(<?php echo $inquiry['id']; ?>)" 
                                            class="btn btn-sm btn-outline-primary me-1" title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button onclick="deleteInquiry(<?php echo $inquiry['id']; ?>)" 
                                            class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Belum ada pesan masuk</p>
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
                        Menampilkan <?php echo $offset + 1; ?> - <?php echo min($offset + $limit, $total); ?> dari <?php echo $total; ?> pesan
                    </div>
                    <ul class="pagination mb-0">
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a href="?page=<?php echo $page - 1; ?>&status=<?php echo $status; ?>" class="page-link">Previous</a>
                            </li>
                        <?php endif; ?>
                        
                        <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                            <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                                <a href="?page=<?php echo $i; ?>&status=<?php echo $status; ?>" class="page-link"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>
                        
                        <?php if ($page < $totalPages): ?>
                            <li class="page-item">
                                <a href="?page=<?php echo $page + 1; ?>&status=<?php echo $status; ?>" class="page-link">Next</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </nav>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- View Inquiry Modal -->
<div class="modal fade" id="inquiryModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Pesan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="inquiryModalBody">
                <!-- Content loaded via JavaScript -->
            </div>
        </div>
    </div>
</div>

<script>
function viewInquiry(id) {
    fetch(`../api/get-inquiry.php?id=${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const inquiry = data.data;
                const modalBody = document.getElementById('inquiryModalBody');
                modalBody.innerHTML = `
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Nama:</strong><br>
                            ${inquiry.name}
                        </div>
                        <div class="col-md-6">
                            <strong>Email:</strong><br>
                            ${inquiry.email}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Telepon:</strong><br>
                            ${inquiry.phone || '-'}
                        </div>
                        <div class="col-md-6">
                            <strong>Tanggal:</strong><br>
                            ${new Date(inquiry.created_at).toLocaleString('id-ID')}
                        </div>
                    </div>
                    <div class="mb-3">
                        <strong>Subjek:</strong><br>
                        ${inquiry.subject || 'Tanpa subjek'}
                    </div>
                    <div class="mb-3">
                        <strong>Pesan:</strong><br>
                        <div class="border rounded p-3 bg-light">
                            ${inquiry.message.replace(/\n/g, '<br>')}
                        </div>
                    </div>
                    <form onsubmit="updateInquiryStatus(event, ${inquiry.id})">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status:</label>
                                <select name="status" class="form-select" required>
                                    <option value="new" ${inquiry.status === 'new' ? 'selected' : ''}>Baru</option>
                                    <option value="in_progress" ${inquiry.status === 'in_progress' ? 'selected' : ''}>Progress</option>
                                    <option value="resolved" ${inquiry.status === 'resolved' ? 'selected' : ''}>Selesai</option>
                                    <option value="closed" ${inquiry.status === 'closed' ? 'selected' : ''}>Ditutup</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Catatan Admin:</label>
                            <textarea name="admin_notes" rows="3" class="form-control" placeholder="Tambahkan catatan internal...">${inquiry.admin_notes || ''}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Simpan Perubahan
                        </button>
                    </form>
                `;
                
                const modal = new bootstrap.Modal(document.getElementById('inquiryModal'));
                modal.show();
            }
        });
}

function updateInquiryStatus(event, id) {
    event.preventDefault();
    const formData = new FormData(event.target);
    formData.append('action', 'update_status');
    formData.append('id', id);
    
    const form = document.createElement('form');
    form.method = 'post';
    for (let [key, value] of formData.entries()) {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = key;
        input.value = value;
        form.appendChild(input);
    }
    document.body.appendChild(form);
    form.submit();
}

function deleteInquiry(id) {
    if (confirm('Yakin ingin menghapus pesan ini?')) {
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
