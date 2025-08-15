
<?php
require_once '../config/config.php';
requireAuth();

if ($_POST) {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add_service':
                $stmt = $db->prepare("INSERT INTO services (title, description, icon, price, features, is_active) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("sssssi", 
                    $_POST['title'], 
                    $_POST['description'], 
                    $_POST['icon'], 
                    $_POST['price'], 
                    $_POST['features'], 
                    $_POST['is_active']
                );
                if ($stmt->execute()) {
                    $success = "Layanan berhasil ditambahkan!";
                } else {
                    $error = "Gagal menambahkan layanan!";
                }
                break;
                
            case 'edit_service':
                $stmt = $db->prepare("UPDATE services SET title=?, description=?, icon=?, price=?, features=?, is_active=? WHERE id=?");
                $stmt->bind_param("sssssii", 
                    $_POST['title'], 
                    $_POST['description'], 
                    $_POST['icon'], 
                    $_POST['price'], 
                    $_POST['features'], 
                    $_POST['is_active'],
                    $_POST['service_id']
                );
                if ($stmt->execute()) {
                    $success = "Layanan berhasil diperbarui!";
                } else {
                    $error = "Gagal memperbarui layanan!";
                }
                break;
                
            case 'delete_service':
                $stmt = $db->prepare("DELETE FROM services WHERE id=?");
                $stmt->bind_param("i", $_POST['service_id']);
                if ($stmt->execute()) {
                    $success = "Layanan berhasil dihapus!";
                } else {
                    $error = "Gagal menghapus layanan!";
                }
                break;
        }
    }
}

// Get all services
$result = $db->query("SELECT * FROM services ORDER BY id DESC");
$services = $result->fetch_all(MYSQLI_ASSOC);

include 'includes/header.php';
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Pengaturan Layanan</h1>
    <button class="btn btn-primary" data-toggle="modal" data-target="#addServiceModal">
        <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Layanan
    </button>
</div>

<?php if (isset($success)): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <?php echo $success; ?>
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<?php endif; ?>

<?php if (isset($error)): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <?php echo $error; ?>
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Layanan</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Judul</th>
                        <th>Deskripsi</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($services as $service): ?>
                    <tr>
                        <td><?php echo $service['id']; ?></td>
                        <td>
                            <i class="<?php echo htmlspecialchars($service['icon']); ?> mr-2"></i>
                            <?php echo htmlspecialchars($service['title']); ?>
                        </td>
                        <td><?php echo substr(htmlspecialchars($service['description']), 0, 100) . '...'; ?></td>
                        <td><?php echo htmlspecialchars($service['price']); ?></td>
                        <td>
                            <span class="badge badge-<?php echo $service['is_active'] ? 'success' : 'secondary'; ?>">
                                <?php echo $service['is_active'] ? 'Aktif' : 'Nonaktif'; ?>
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-info edit-service" data-service='<?php echo json_encode($service); ?>'>
                                <i class="fas fa-edit"></i>
                            </button>
                            <form method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
                                <input type="hidden" name="action" value="delete_service">
                                <input type="hidden" name="service_id" value="<?php echo $service['id']; ?>">
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Service Modal -->
<div class="modal fade" id="addServiceModal" tabindex="-1" role="dialog" aria-labelledby="addServiceModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addServiceModalLabel">Tambah Layanan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add_service">
                    
                    <div class="form-group">
                        <label for="title">Judul Layanan</label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Deskripsi</label>
                        <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="icon">Icon (FontAwesome class)</label>
                        <input type="text" class="form-control" id="icon" name="icon" placeholder="fas fa-cog" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="price">Harga</label>
                        <input type="text" class="form-control" id="price" name="price" placeholder="Mulai dari Rp 500.000">
                    </div>
                    
                    <div class="form-group">
                        <label for="features">Fitur (pisahkan dengan baris baru)</label>
                        <textarea class="form-control" id="features" name="features" rows="4" placeholder="Fitur 1&#10;Fitur 2&#10;Fitur 3"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" checked>
                            <label class="form-check-label" for="is_active">
                                Aktifkan layanan
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Service Modal -->
<div class="modal fade" id="editServiceModal" tabindex="-1" role="dialog" aria-labelledby="editServiceModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editServiceModalLabel">Edit Layanan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="edit_service">
                    <input type="hidden" name="service_id" id="edit_service_id">
                    
                    <div class="form-group">
                        <label for="edit_title">Judul Layanan</label>
                        <input type="text" class="form-control" id="edit_title" name="title" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_description">Deskripsi</label>
                        <textarea class="form-control" id="edit_description" name="description" rows="4" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_icon">Icon (FontAwesome class)</label>
                        <input type="text" class="form-control" id="edit_icon" name="icon" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_price">Harga</label>
                        <input type="text" class="form-control" id="edit_price" name="price">
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_features">Fitur (pisahkan dengan baris baru)</label>
                        <textarea class="form-control" id="edit_features" name="features" rows="4"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="edit_is_active" name="is_active" value="1">
                            <label class="form-check-label" for="edit_is_active">
                                Aktifkan layanan
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Edit service functionality
    document.querySelectorAll('.edit-service').forEach(button => {
        button.addEventListener('click', function() {
            const service = JSON.parse(this.dataset.service);
            
            document.getElementById('edit_service_id').value = service.id;
            document.getElementById('edit_title').value = service.title;
            document.getElementById('edit_description').value = service.description;
            document.getElementById('edit_icon').value = service.icon;
            document.getElementById('edit_price').value = service.price;
            document.getElementById('edit_features').value = service.features;
            document.getElementById('edit_is_active').checked = service.is_active == 1;
            
            $('#editServiceModal').modal('show');
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>
