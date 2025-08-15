<?php
require_once '../config/config.php';
requireLogin();

$message = '';
$error = '';

// Handle actions
if (isset($_GET['action'])) {
    switch ($_GET['action']) {
        case 'delete':
            if (isset($_GET['id'])) {
                $postId = (int)$_GET['id'];
                $stmt = $db->prepare("DELETE FROM blog_posts WHERE id = ?");
                $stmt->bind_param("i", $postId);
                if ($stmt->execute()) {
                    $message = 'Artikel berhasil dihapus!';
                } else {
                    $error = 'Gagal menghapus artikel.';
                }
            }
            break;
            
        case 'toggle-status':
            if (isset($_GET['id'])) {
                $postId = (int)$_GET['id'];
                $stmt = $db->prepare("UPDATE blog_posts SET status = IF(status = 'published', 'draft', 'published') WHERE id = ?");
                $stmt->bind_param("i", $postId);
                if ($stmt->execute()) {
                    $message = 'Status artikel berhasil diubah!';
                } else {
                    $error = 'Gagal mengubah status artikel.';
                }
            }
            break;
    }
}

// Handle form submission for create/edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title']);
    $slug = generateSlug($title);
    $excerpt = sanitize($_POST['excerpt']);
    $content = sanitize($_POST['content']);
    $featuredImage = sanitize($_POST['featured_image']);
    $metaTitle = sanitize($_POST['meta_title']);
    $metaDescription = sanitize($_POST['meta_description']);
    $tags = sanitize($_POST['tags']);
    $status = sanitize($_POST['status']);
    $authorId = $_SESSION['admin_id'];
    
    if (isset($_POST['post_id']) && !empty($_POST['post_id'])) {
        $postId = (int)$_POST['post_id'];
        $stmt = $db->prepare("UPDATE blog_posts SET title = ?, slug = ?, excerpt = ?, content = ?, featured_image = ?, status = ?, meta_title = ?, meta_description = ?, tags = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
        $stmt->bind_param("sssssssssi", $title, $slug, $excerpt, $content, $featuredImage, $status, $metaTitle, $metaDescription, $tags, $postId);
        if ($stmt->execute()) {
            $message = 'Artikel berhasil diperbarui!';
        } else {
            $error = 'Gagal memperbarui artikel.';
        }
    } else {
        $publishedAt = ($status === 'published') ? date('Y-m-d H:i:s') : null;
        $stmt = $db->prepare("INSERT INTO blog_posts (title, slug, excerpt, content, featured_image, author_id, status, meta_title, meta_description, tags, published_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssissss", $title, $slug, $excerpt, $content, $featuredImage, $authorId, $status, $metaTitle, $metaDescription, $tags, $publishedAt);
        if ($stmt->execute()) {
            $message = 'Artikel berhasil dibuat!';
        } else {
            $error = 'Gagal membuat artikel.';
        }
    }
}

// Get blog posts
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 10;
$offset = ($page - 1) * $perPage;

$totalPosts = $db->query("SELECT COUNT(*) as count FROM blog_posts")->fetch_assoc()['count'];
$totalPages = ceil($totalPosts / $perPage);

$posts = $db->query("SELECT bp.*, au.full_name as author_name 
                    FROM blog_posts bp 
                    LEFT JOIN admin_users au ON bp.author_id = au.id 
                    ORDER BY bp.created_at DESC 
                    LIMIT $offset, $perPage");

$editPost = null;
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $stmt = $db->prepare("SELECT * FROM blog_posts WHERE id = ?");
    $stmt->bind_param("i", $editId);
    $stmt->execute();
    $editPost = $stmt->get_result()->fetch_assoc();
}

$pageTitle = 'Kelola Blog';
include 'includes/header.php';
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Kelola Blog</h1>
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

<!-- Article Form -->
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">
            <?php echo $editPost ? 'Edit Artikel' : 'Buat Artikel Baru'; ?>
        </h6>
        <?php if ($editPost): ?>
            <a href="blog.php" class="btn btn-secondary btn-sm">
                <i class="fas fa-times me-1"></i>Batal Edit
            </a>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <form method="POST">
            <?php if ($editPost): ?>
                <input type="hidden" name="post_id" value="<?php echo $editPost['id']; ?>">
            <?php endif; ?>
            
            <div class="row g-3">
                <div class="col-md-8">
                    <label for="title" class="form-label">Judul Artikel <span class="text-danger">*</span></label>
                    <input type="text" id="title" name="title" required class="form-control" value="<?php echo $editPost ? htmlspecialchars($editPost['title']) : ''; ?>">
                </div>
                <div class="col-md-4">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="draft" <?php echo ($editPost && $editPost['status'] === 'draft') ? 'selected' : ''; ?>>Draft</option>
                        <option value="published" <?php echo ($editPost && $editPost['status'] === 'published') ? 'selected' : ''; ?>>Published</option>
                        <option value="archived" <?php echo ($editPost && $editPost['status'] === 'archived') ? 'selected' : ''; ?>>Archived</option>
                    </select>
                </div>
                <div class="col-12">
                    <label for="content" class="form-label">Konten Artikel <span class="text-danger">*</span></label>
                    <textarea id="content" name="content" rows="10" required class="form-control"><?php echo $editPost ? htmlspecialchars($editPost['content']) : ''; ?></textarea>
                </div>
                <div class="col-12">
                    <label for="excerpt" class="form-label">Ringkasan Artikel</label>
                    <textarea id="excerpt" name="excerpt" rows="3" class="form-control"><?php echo $editPost ? htmlspecialchars($editPost['excerpt']) : ''; ?></textarea>
                </div>
                <div class="col-12">
                    <label for="featured_image" class="form-label">Gambar Utama</label>
                    <div class="input-group">
                        <input type="text" id="featured_image" name="featured_image" class="form-control" value="<?php echo $editPost ? htmlspecialchars($editPost['featured_image']) : ''; ?>" placeholder="URL Gambar...">
                        <button class="btn btn-outline-secondary" type="button" onclick="openImagePicker()"><i class="fas fa-images me-1"></i> Pilih</button>
                    </div>
                </div>
                <div class="col-12">
                    <label for="tags" class="form-label">Tags (pisahkan dengan koma)</label>
                    <input type="text" id="tags" name="tags" class="form-control" value="<?php echo $editPost ? htmlspecialchars($editPost['tags']) : ''; ?>">
                </div>
                <div class="col-md-6">
                    <label for="meta_title" class="form-label">Meta Title (SEO)</label>
                    <input type="text" id="meta_title" name="meta_title" class="form-control" value="<?php echo $editPost ? htmlspecialchars($editPost['meta_title']) : ''; ?>">
                </div>
                <div class="col-md-6">
                    <label for="meta_description" class="form-label">Meta Description (SEO)</label>
                    <input type="text" id="meta_description" name="meta_description" class="form-control" value="<?php echo $editPost ? htmlspecialchars($editPost['meta_description']) : ''; ?>">
                </div>
            </div>
            
            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>
                    <?php echo $editPost ? 'Update Artikel' : 'Simpan Artikel'; ?>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Articles List -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Semua Artikel</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Author</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($posts && $posts->num_rows > 0): ?>
                        <?php while ($post = $posts->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($post['title']); ?></strong>
                                <p class="text-muted small mb-0"><?php echo truncateText($post['excerpt'] ?: strip_tags($post['content']), 100); ?></p>
                            </td>
                            <td><?php echo $post['author_name']; ?></td>
                            <td>
                                <span class="badge bg-<?php echo $post['status'] === 'published' ? 'success' : ($post['status'] === 'draft' ? 'warning' : 'secondary'); ?>">
                                    <?php echo ucfirst($post['status']); ?>
                                </span>
                            </td>
                            <td><?php echo formatDate($post['created_at']); ?></td>
                            <td>
                                <a href="blog.php?edit=<?php echo $post['id']; ?>" class="btn btn-info btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
                                <a href="blog.php?action=toggle-status&id=<?php echo $post['id']; ?>" class="btn btn-warning btn-sm" title="Toggle Status"><i class="fas fa-toggle-on"></i></a>
                                <a href="blog.php?action=delete&id=<?php echo $post['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')" title="Hapus"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center">Belum ada artikel.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <?php if ($totalPages > 1): ?>
        <nav class="mt-3">
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                </li>
                <?php endfor; ?>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</div>

<!-- Image Picker Modal -->
<div class="modal fade" id="imagePickerModal" tabindex="-1" aria-labelledby="imagePickerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imagePickerModalLabel">Pilih Gambar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-2" id="imagePickerGrid">
                    <!-- Images loaded via AJAX -->
                </div>
            </div>
            <div class="modal-footer">
                <a href="media.php" target="_blank" class="btn btn-outline-primary">Buka Media Manager</a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
let imagePickerModal;

document.addEventListener('DOMContentLoaded', function() {
    imagePickerModal = new bootstrap.Modal(document.getElementById('imagePickerModal'));
});

function openImagePicker() {
    imagePickerModal.show();
    loadImages();
}

function loadImages() {
    fetch('../api/get-media.php')
        .then(response => response.json())
        .then(data => {
            const grid = document.getElementById('imagePickerGrid');
            grid.innerHTML = '';
            if (data.length === 0) {
                grid.innerHTML = '<p class="text-muted">Tidak ada gambar di galeri.</p>';
                return;
            }
            data.forEach(image => {
                const col = document.createElement('div');
                col.className = 'col-6 col-sm-4 col-md-3';
                const img = document.createElement('img');
                img.src = '<?php echo SITE_URL ?>/' + image.file_path;
                img.alt = image.original_name;
                img.className = 'img-fluid rounded border cursor-pointer hover-opacity';
                img.onclick = () => selectImageFromPicker('<?php echo SITE_URL ?>/' + image.file_path);
                col.appendChild(img);
                grid.appendChild(col);
            });
        });
}

function selectImageFromPicker(imageUrl) {
    document.getElementById('featured_image').value = imageUrl;
    imagePickerModal.hide();
}
</script>

<?php include 'includes/footer.php'; ?>
