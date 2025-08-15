<?php
require_once '../config/config.php';
requireLogin();

$message = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create_testimonial':
                $clientName = sanitize($_POST['client_name']);
                $clientPosition = sanitize($_POST['client_position']);
                $testimonial = sanitize($_POST['testimonial']);
                $isActive = isset($_POST['is_active']) ? 1 : 0;
                
                $stmt = $db->prepare("INSERT INTO testimonials (client_name, client_position, testimonial, is_active) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("sssi", $clientName, $clientPosition, $testimonial, $isActive);
                
                if ($stmt->execute()) {
                    $message = 'Testimoni berhasil ditambahkan!';
                } else {
                    $error = 'Gagal menambahkan testimoni.';
                }
                break;
                
            case 'update_testimonial':
                $testimonialId = (int)$_POST['testimonial_id'];
                $clientName = sanitize($_POST['client_name']);
                $clientPosition = sanitize($_POST['client_position']);
                $testimonial = sanitize($_POST['testimonial']);
                $isActive = isset($_POST['is_active']) ? 1 : 0;
                
                $stmt = $db->prepare("UPDATE testimonials SET client_name = ?, client_position = ?, testimonial = ?, is_active = ? WHERE id = ?");
                $stmt->bind_param("sssii", $clientName, $clientPosition, $testimonial, $isActive, $testimonialId);
                
                if ($stmt->execute()) {
                    $message = 'Testimoni berhasil diperbarui!';
                } else {
                    $error = 'Gagal memperbarui testimoni.';
                }
                break;
        }
    }
}

// Handle delete action
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $testimonialId = (int)$_GET['id'];
    $stmt = $db->prepare("DELETE FROM testimonials WHERE id = ?");
    $stmt->bind_param("i", $testimonialId);
    if ($stmt->execute()) {
        $message = 'Testimoni berhasil dihapus!';
    } else {
        $error = 'Gagal menghapus testimoni.';
    }
}

// Get testimonials
$testimonials = $db->query("SELECT * FROM testimonials ORDER BY created_at DESC");

$editTestimonial = null;
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $editId = (int)$_GET['id'];
    $stmt = $db->prepare("SELECT * FROM testimonials WHERE id = ?");
    $stmt->bind_param("i", $editId);
    $stmt->execute();
    $editTestimonial = $stmt->get_result()->fetch_assoc();
}

$pageTitle = 'Kelola Testimoni';
include 'includes/header.php';
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Kelola Testimoni</h1>
</div>

<?php if ($message): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <?php echo $message; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>
<?php if ($error): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <?php echo $error; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<!-- Testimonial Form -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary"><?php echo $editTestimonial ? 'Edit Testimoni' : 'Tambah Testimoni Baru'; ?></h6>
    </div>
    <div class="card-body">
        <form method="POST" action="testimonials.php">
            <input type="hidden" name="action" value="<?php echo $editTestimonial ? 'update_testimonial' : 'create_testimonial'; ?>">
            <?php if ($editTestimonial): ?>
                <input type="hidden" name="testimonial_id" value="<?php echo $editTestimonial['id']; ?>">
            <?php endif; ?>
            
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="client_name" class="form-label">Nama Klien</label>
                    <input type="text" id="client_name" name="client_name" class="form-control" value="<?php echo $editTestimonial['client_name'] ?? ''; ?>" required>
                </div>
                <div class="col-md-6">
                    <label for="client_position" class="form-label">Jabatan/Perusahaan</label>
                    <input type="text" id="client_position" name="client_position" class="form-control" value="<?php echo $editTestimonial['client_position'] ?? ''; ?>">
                </div>
                <div class="col-12">
                    <label for="testimonial" class="form-label">Testimoni</label>
                    <textarea id="testimonial" name="testimonial" rows="4" class="form-control" required><?php echo $editTestimonial['testimonial'] ?? ''; ?></textarea>
                </div>
                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" <?php echo (isset($editTestimonial) && $editTestimonial['is_active']) || !isset($editTestimonial) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="is_active">Tampilkan di website</label>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary mt-3"><?php echo $editTestimonial ? 'Update' : 'Simpan'; ?></button>
            <?php if ($editTestimonial): ?>
                <a href="testimonials.php" class="btn btn-secondary mt-3">Batal Edit</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- Testimonials List -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Testimoni</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Klien</th>
                        <th>Testimoni</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($testimonials && $testimonials->num_rows > 0): ?>
                        <?php while ($item = $testimonials->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($item['client_name']); ?></strong>
                                <br>
                                <small class="text-muted"><?php echo htmlspecialchars($item['client_position']); ?></small>
                            </td>
                            <td><?php echo truncateText(htmlspecialchars($item['testimonial']), 150); ?></td>
                            <td>
                                <span class="badge bg-<?php echo $item['is_active'] ? 'success' : 'secondary'; ?>">
                                    <?php echo $item['is_active'] ? 'Aktif' : 'Nonaktif'; ?>
                                </span>
                            </td>
                            <td>
                                <a href="?action=edit&id=<?php echo $item['id']; ?>" class="btn btn-info btn-sm"><i class="fas fa-edit"></i></a>
                                <a href="?action=delete&id=<?php echo $item['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus testimoni ini?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" class="text-center">Belum ada testimoni.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
