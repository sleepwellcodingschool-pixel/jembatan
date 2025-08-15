
<?php
require_once '../config/config.php';
requireAuth();

if ($_POST) {
    $settings = [
        'map_enabled' => $_POST['map_enabled'] ?? 0,
        'map_embed_url' => $_POST['map_embed_url'] ?? '',
        'map_title' => $_POST['map_title'] ?? '',
        'map_description' => $_POST['map_description'] ?? '',
        'map_address' => $_POST['map_address'] ?? ''
    ];
    
    foreach ($settings as $key => $value) {
        updateSetting($key, $value);
    }
    
    $success = "Pengaturan peta berhasil disimpan!";
}

$mapEnabled = getSetting('map_enabled', 0);
$mapEmbedUrl = getSetting('map_embed_url', '');
$mapTitle = getSetting('map_title', 'JEMBARA RISET DAN MEDIA');
$mapDescription = getSetting('map_description', 'Kantor Pusat');
$mapAddress = getSetting('map_address', 'Jl. K.H. Sholeh Iskandar Raya Km. 2, Kedung Badak, Bogor 16161');

include 'includes/header.php';
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Pengaturan Peta</h1>
</div>

<?php if (isset($success)): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <?php echo $success; ?>
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Konfigurasi Peta</h6>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="form-group">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="map_enabled" name="map_enabled" value="1" <?php echo $mapEnabled ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="map_enabled">
                                Aktifkan Peta
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="map_embed_url">URL Google Maps Embed</label>
                        <textarea class="form-control" id="map_embed_url" name="map_embed_url" rows="4" placeholder="Paste URL embed Google Maps di sini..."><?php echo htmlspecialchars($mapEmbedUrl); ?></textarea>
                        <small class="form-text text-muted">
                            <strong>Cara mendapatkan URL:</strong><br>
                            1. Buka <a href="https://maps.google.com" target="_blank">Google Maps</a><br>
                            2. Cari lokasi Anda<br>
                            3. Klik "Share" atau "Bagikan"<br>
                            4. Pilih tab "Embed a map"<br>
                            5. Copy URL yang ada di dalam src="..." dari iframe code
                        </small>
                    </div>

                    <div class="form-group">
                        <label for="map_address">Alamat Lengkap</label>
                        <textarea class="form-control" id="map_address" name="map_address" rows="3" placeholder="Alamat lengkap lokasi"><?php echo htmlspecialchars($mapAddress); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="map_title">Judul Lokasi</label>
                        <input type="text" class="form-control" id="map_title" name="map_title" value="<?php echo htmlspecialchars($mapTitle); ?>" placeholder="Nama Lokasi">
                    </div>

                    <div class="form-group">
                        <label for="map_description">Deskripsi Lokasi</label>
                        <textarea class="form-control" id="map_description" name="map_description" rows="3" placeholder="Deskripsi lokasi"><?php echo htmlspecialchars($mapDescription); ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Preview Peta</h6>
            </div>
            <div class="card-body">
                <div id="map-preview" style="height: 300px; background: #f8f9fc; border: 1px solid #e3e6f0; border-radius: 5px;">
                    <?php if (!empty($mapEmbedUrl)): ?>
                        <iframe 
                            src="<?php echo htmlspecialchars($mapEmbedUrl); ?>"
                            width="100%" 
                            height="100%" 
                            style="border:0; border-radius: 5px;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    <?php else: ?>
                        <div class="d-flex align-items-center justify-content-center h-100">
                            <p class="text-muted text-center">Preview peta akan muncul di sini setelah URL embed dimasukkan</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Panduan</h6>
            </div>
            <div class="card-body">
                <div class="text-sm">
                    <p><strong>Langkah-langkah:</strong></p>
                    <ol class="pl-3">
                        <li>Buka <a href="https://maps.google.com" target="_blank">Google Maps</a></li>
                        <li>Cari lokasi kantor Anda</li>
                        <li>Klik tombol "Share" (ikon berbagi)</li>
                        <li>Pilih tab "Embed a map"</li>
                        <li>Copy URL dari atribut src="..." pada kode iframe</li>
                        <li>Paste URL tersebut ke field "URL Google Maps Embed"</li>
                    </ol>
                    <p class="text-muted mt-2"><small>Contoh URL: https://www.google.com/maps/embed?pb=...</small></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
