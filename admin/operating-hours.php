
<?php
require_once '../config/config.php';
requireAuth();

if ($_POST) {
    if (isset($_POST['action']) && $_POST['action'] === 'update_hours') {
        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
        $success = true;
        
        foreach ($days as $day) {
            $isOpen = isset($_POST[$day . '_open']) ? 1 : 0;
            $openTime = $_POST[$day . '_open_time'] ?? '';
            $closeTime = $_POST[$day . '_close_time'] ?? '';
            
            updateSetting($day . '_open', $isOpen);
            updateSetting($day . '_open_time', $openTime);
            updateSetting($day . '_close_time', $closeTime);
        }
        
        // Update timezone
        updateSetting('operating_timezone', $_POST['timezone'] ?? 'Asia/Jakarta');
        
        if ($success) {
            $successMsg = "Jam operasional berhasil diperbarui!";
        }
    }
}

// Get current operating hours
$days = [
    'monday' => 'Senin',
    'tuesday' => 'Selasa', 
    'wednesday' => 'Rabu',
    'thursday' => 'Kamis',
    'friday' => 'Jumat',
    'saturday' => 'Sabtu',
    'sunday' => 'Minggu'
];

$timezone = getSetting('operating_timezone', 'Asia/Jakarta');

include 'includes/header.php';
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Pengaturan Jam Operasional</h1>
</div>

<?php if (isset($successMsg)): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <?php echo $successMsg; ?>
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Jam Operasional</h6>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="action" value="update_hours">
                    
                    <div class="form-group">
                        <label for="timezone">Zona Waktu</label>
                        <select class="form-control" id="timezone" name="timezone">
                            <option value="Asia/Jakarta" <?php echo $timezone === 'Asia/Jakarta' ? 'selected' : ''; ?>>WIB (Asia/Jakarta)</option>
                            <option value="Asia/Makassar" <?php echo $timezone === 'Asia/Makassar' ? 'selected' : ''; ?>>WITA (Asia/Makassar)</option>
                            <option value="Asia/Jayapura" <?php echo $timezone === 'Asia/Jayapura' ? 'selected' : ''; ?>>WIT (Asia/Jayapura)</option>
                        </select>
                    </div>
                    
                    <hr>
                    
                    <?php foreach ($days as $dayKey => $dayName): ?>
                    <?php 
                        $isOpen = getSetting($dayKey . '_open', 1);
                        $openTime = getSetting($dayKey . '_open_time', '09:00');
                        $closeTime = getSetting($dayKey . '_close_time', '17:00');
                    ?>
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" id="<?php echo $dayKey; ?>_open" name="<?php echo $dayKey; ?>_open" value="1" <?php echo $isOpen ? 'checked' : ''; ?>>
                                <label class="form-check-label font-weight-bold" for="<?php echo $dayKey; ?>_open">
                                    <?php echo $dayName; ?>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-muted">Jam Buka</label>
                            <input type="time" class="form-control" name="<?php echo $dayKey; ?>_open_time" value="<?php echo $openTime; ?>" <?php echo !$isOpen ? 'disabled' : ''; ?>>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-muted">Jam Tutup</label>
                            <input type="time" class="form-control" name="<?php echo $dayKey; ?>_close_time" value="<?php echo $closeTime; ?>" <?php echo !$isOpen ? 'disabled' : ''; ?>>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    
                    <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Preview Jam Operasional</h6>
            </div>
            <div class="card-body">
                <div class="small text-muted mb-3">Zona Waktu: <?php echo $timezone; ?></div>
                <?php foreach ($days as $dayKey => $dayName): ?>
                <?php 
                    $isOpen = getSetting($dayKey . '_open', 1);
                    $openTime = getSetting($dayKey . '_open_time', '09:00');
                    $closeTime = getSetting($dayKey . '_close_time', '17:00');
                ?>
                <div class="d-flex justify-content-between align-items-center py-1">
                    <span class="font-weight-bold"><?php echo $dayName; ?></span>
                    <span class="<?php echo $isOpen ? 'text-success' : 'text-danger'; ?>">
                        <?php echo $isOpen ? $openTime . ' - ' . $closeTime : 'Tutup'; ?>
                    </span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle checkbox changes
    document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const dayKey = this.name.replace('_open', '');
            const openTimeInput = document.querySelector(`input[name="${dayKey}_open_time"]`);
            const closeTimeInput = document.querySelector(`input[name="${dayKey}_close_time"]`);
            
            openTimeInput.disabled = !this.checked;
            closeTimeInput.disabled = !this.checked;
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>
