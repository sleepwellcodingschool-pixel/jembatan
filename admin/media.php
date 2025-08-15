
<?php
require_once '../config/config.php';
requireLogin();

$pageTitle = "Manajemen Media";

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload'])) {
    $uploadDir = '../uploads/';
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    if (isset($_FILES['media_file']) && $_FILES['media_file']['error'] === 0) {
        $file = $_FILES['media_file'];
        $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file['name']);
        $filePath = $uploadDir . $fileName;
        
        // Check file type
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp', 'application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
        
        if (in_array($file['type'], $allowedTypes)) {
            if (move_uploaded_file($file['tmp_name'], $filePath)) {
                $altText = sanitize($_POST['alt_text'] ?? '');
                
                $stmt = $db->prepare("INSERT INTO media_files (original_name, file_name, file_path, file_type, file_size, alt_text, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
                $stmt->bind_param("ssssss", $file['name'], $fileName, $filePath, $file['type'], $file['size'], $altText);
                
                if ($stmt->execute()) {
                    $successMessage = "File berhasil diupload!";
                } else {
                    $errorMessage = "Gagal menyimpan data file ke database.";
                    unlink($filePath);
                }
            } else {
                $errorMessage = "Gagal mengupload file.";
            }
        } else {
            $errorMessage = "Tipe file tidak diizinkan.";
        }
    } else {
        $errorMessage = "Tidak ada file yang dipilih atau terjadi error.";
    }
}

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    // Get file info
    $stmt = $db->prepare("SELECT file_path FROM media_files WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result && $result->num_rows > 0) {
        $file = $result->fetch_assoc();
        
        // Delete file
        if (file_exists($file['file_path'])) {
            unlink($file['file_path']);
        }
        
        // Delete from database
        $stmt = $db->prepare("DELETE FROM media_files WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $successMessage = "File berhasil dihapus!";
        } else {
            $errorMessage = "Gagal menghapus file.";
        }
    }
}

// Get all media files
$mediaFiles = [];
$result = $db->query("SELECT * FROM media_files ORDER BY created_at DESC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $mediaFiles[] = $row;
    }
}

// Helper function for file size
function formatMediaFileSize($bytes) {
    if ($bytes >= 1073741824) {
        return number_format($bytes / 1073741824, 2) . ' GB';
    } elseif ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' KB';
    } else {
        return $bytes . ' bytes';
    }
}

include 'includes/header.php';
?>

<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Manajemen Media</h1>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadModal">
            <i class="fas fa-upload"></i> Upload File
        </button>
    </div>

    <?php if (isset($successMessage)): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo $successMessage; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($errorMessage)): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?php echo $errorMessage; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Media Gallery -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Gallery Media</h6>
        </div>
        <div class="card-body">
            <?php if (empty($mediaFiles)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-images fa-3x text-gray-300 mb-3"></i>
                    <p class="text-gray-500">Belum ada file yang diupload.</p>
                </div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($mediaFiles as $file): ?>
                        <div class="col-md-3 col-sm-6 mb-4">
                            <div class="card">
                                <div class="card-img-container" style="height: 200px; overflow: hidden;">
                                    <?php if (strpos($file['file_type'], 'image/') === 0): ?>
                                        <img src="../uploads/<?php echo htmlspecialchars($file['file_name']); ?>" 
                                             class="card-img-top" 
                                             style="width: 100%; height: 100%; object-fit: cover;"
                                             alt="<?php echo htmlspecialchars($file['alt_text']); ?>">
                                    <?php else: ?>
                                        <div class="d-flex align-items-center justify-content-center h-100 bg-light">
                                            <i class="fas fa-file fa-3x text-gray-400"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="card-body p-2">
                                    <h6 class="card-title small mb-1" title="<?php echo htmlspecialchars($file['original_name']); ?>">
                                        <?php echo htmlspecialchars(strlen($file['original_name']) > 20 ? substr($file['original_name'], 0, 20) . '...' : $file['original_name']); ?>
                                    </h6>
                                    <p class="card-text small text-muted mb-1">
                                        <?php echo formatMediaFileSize($file['file_size']); ?>
                                    </p>
                                    <p class="card-text small text-muted mb-2">
                                        <?php echo date('d M Y', strtotime($file['created_at'])); ?>
                                    </p>
                                    <div class="btn-group w-100">
                                        <button type="button" class="btn btn-sm btn-primary" onclick="copyToClipboard('../uploads/<?php echo $file['file_name']; ?>')">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                        <a href="../uploads/<?php echo htmlspecialchars($file['file_name']); ?>" target="_blank" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="?delete=<?php echo $file['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus file ini?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Upload Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Upload File</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="media_file" class="form-label">Pilih File</label>
                        <input type="file" class="form-control" name="media_file" id="media_file" required>
                        <div class="form-text">Format yang didukung: JPG, PNG, GIF, WebP, PDF, DOC, DOCX. Maksimal 10MB.</div>
                    </div>
                    <div class="mb-3">
                        <label for="alt_text" class="form-label">Alt Text (Opsional)</label>
                        <input type="text" class="form-control" name="alt_text" id="alt_text" placeholder="Deskripsi gambar">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="upload" class="btn btn-primary">Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(window.location.origin + '/' + text).then(function() {
        alert('URL berhasil disalin ke clipboard!');
    }, function(err) {
        console.error('Gagal menyalin: ', err);
    });
}
</script>

<?php include 'includes/footer.php'; ?>
