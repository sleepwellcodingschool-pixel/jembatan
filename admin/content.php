<?php
require_once '../config/config.php';
requireLogin();

$message = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'update_content':
                $sectionKey = sanitize($_POST['section_key']);
                $title = sanitize($_POST['title']);
                $content = sanitize($_POST['content']);
                $imageUrl = sanitize($_POST['image_url']);
                $isActive = isset($_POST['is_active']) ? 1 : 0;
                
                $stmt = $db->prepare("UPDATE content_sections SET title = ?, content = ?, image_url = ?, is_active = ? WHERE section_key = ?");
                $stmt->bind_param("sssis", $title, $content, $imageUrl, $isActive, $sectionKey);
                
                if ($stmt->execute()) {
                    $message = 'Konten berhasil diperbarui!';
                } else {
                    $error = 'Gagal memperbarui konten.';
                }
                break;
        }
    }
}

// Get content sections
$contentSections = $db->query("SELECT * FROM content_sections ORDER BY sort_order ASC");

$pageTitle = 'Kelola Halaman';
include 'includes/header.php';
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Kelola Halaman & Konten</h1>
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

<div class="row">
    <div class="col-12">
        <div class="accordion" id="contentAccordion">
            <?php $i = 0; while ($section = $contentSections->fetch_assoc()): $i++; ?>
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading-<?php echo $section['section_key']; ?>">
                    <button class="accordion-button <?php echo $i > 1 ? 'collapsed' : ''; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-<?php echo $section['section_key']; ?>" aria-expanded="<?php echo $i === 1 ? 'true' : 'false'; ?>" aria-controls="collapse-<?php echo $section['section_key']; ?>">
                        <?php echo ucwords(str_replace('_', ' ', $section['section_key'])); ?>
                    </button>
                </h2>
                <div id="collapse-<?php echo $section['section_key']; ?>" class="accordion-collapse collapse <?php echo $i === 1 ? 'show' : ''; ?>" aria-labelledby="heading-<?php echo $section['section_key']; ?>" data-bs-parent="#contentAccordion">
                    <div class="accordion-body">
                        <form method="POST">
                            <input type="hidden" name="action" value="update_content">
                            <input type="hidden" name="section_key" value="<?php echo $section['section_key']; ?>">
                            
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" role="switch" id="isActive-<?php echo $section['section_key']; ?>" name="is_active" <?php echo $section['is_active'] ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="isActive-<?php echo $section['section_key']; ?>">Aktifkan seksi ini</label>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Judul</label>
                                <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($section['title']); ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Konten</label>
                                <textarea name="content" rows="8" class="form-control"><?php echo htmlspecialchars($section['content']); ?></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">URL Gambar</label>
                                <div class="input-group">
                                    <input type="text" name="image_url" class="form-control" value="<?php echo htmlspecialchars($section['image_url']); ?>">
                                    <button class="btn btn-outline-secondary" type="button" onclick="openImagePicker(this)">Pilih Gambar</button>
                                </div>
                                <?php if ($section['image_url']): ?>
                                <div class="mt-2">
                                    <img src="<?php echo $section['image_url']; ?>" alt="Preview" class="img-thumbnail" style="max-height: 100px;">
                                </div>
                                <?php endif; ?>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Simpan Perubahan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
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
        </div>
    </div>
</div>

<script>
let imagePickerModal;
let currentImageInput = null;

document.addEventListener('DOMContentLoaded', function() {
    imagePickerModal = new bootstrap.Modal(document.getElementById('imagePickerModal'));
});

function openImagePicker(button) {
    currentImageInput = button.previousElementSibling;
    imagePickerModal.show();
    loadImages();
}

function loadImages() {
    fetch('../api/get-media.php')
        .then(response => response.json())
        .then(data => {
            const grid = document.getElementById('imagePickerGrid');
            grid.innerHTML = '';
            data.forEach(image => {
                const col = document.createElement('div');
                col.className = 'col-6 col-sm-4 col-md-3';
                const img = document.createElement('img');
                img.src = '<?php echo SITE_URL ?>/' + image.file_path;
                img.alt = image.original_name;
                img.className = 'img-fluid rounded border cursor-pointer';
                img.onclick = () => selectImage(image.file_path);
                col.appendChild(img);
                grid.appendChild(col);
            });
        });
}

function selectImage(imageUrl) {
    if (currentImageInput) {
        currentImageInput.value = '<?php echo SITE_URL ?>/' + imageUrl;
    }
    imagePickerModal.hide();
}
</script>

<?php include 'includes/footer.php'; ?>
