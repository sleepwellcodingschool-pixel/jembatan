
<?php
require_once '../config/config.php';
requireAuth();

if ($_POST) {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'update_hero':
                $settings = [
                    'hero_title' => $_POST['hero_title'],
                    'hero_subtitle' => $_POST['hero_subtitle'],
                    'hero_cta_text' => $_POST['hero_cta_text'],
                    'hero_cta_secondary_text' => $_POST['hero_cta_secondary_text'],
                    'hero_background_image' => $_POST['hero_background_image']
                ];
                
                $success = true;
                foreach ($settings as $key => $value) {
                    if (!updateSetting($key, $value)) {
                        $success = false;
                        break;
                    }
                }
                
                if ($success) {
                    $successMsg = "Pengaturan hero section berhasil diperbarui!";
                } else {
                    $errorMsg = "Gagal memperbarui pengaturan hero section.";
                }
                break;
                
            case 'update_stats':
                $stats = [
                    'stat_articles_number' => $_POST['stat_articles_number'],
                    'stat_articles_text' => $_POST['stat_articles_text'],
                    'stat_success_number' => $_POST['stat_success_number'], 
                    'stat_success_text' => $_POST['stat_success_text'],
                    'stat_partners_number' => $_POST['stat_partners_number'],
                    'stat_partners_text' => $_POST['stat_partners_text'],
                    'stat_support_number' => $_POST['stat_support_number'],
                    'stat_support_text' => $_POST['stat_support_text']
                ];
                
                $success = true;
                foreach ($stats as $key => $value) {
                    if (!updateSetting($key, $value)) {
                        $success = false;
                        break;
                    }
                }
                
                if ($success) {
                    $successMsg = "Statistik berhasil diperbarui!";
                } else {
                    $errorMsg = "Gagal memperbarui statistik.";
                }
                break;
        }
    }
}

// Get current settings
$heroSettings = [
    'hero_title' => getSetting('hero_title', 'Jembatan Menuju Publikasi Ilmiah Berkualitas'),
    'hero_subtitle' => getSetting('hero_subtitle', 'Kami membantu peneliti, akademisi, dan profesional mewujudkan publikasi artikel di jurnal nasional dan internasional bereputasi'),
    'hero_cta_text' => getSetting('hero_cta_text', 'Konsultasi Gratis'),
    'hero_cta_secondary_text' => getSetting('hero_cta_secondary_text', 'Lihat Layanan'),
    'hero_background_image' => getSetting('hero_background_image', 'https://pixabay.com/get/g8335bad221d8d74dbb3242b22d93d85f8b7b73ed6c0633eb0928cc0a74f1d38a22011e715bac45b816fd8aaa593cfbad37e252989e2c355873e2240008dd6d19_1280.jpg')
];

$statsSettings = [
    'stat_articles_number' => getSetting('stat_articles_number', '500+'),
    'stat_articles_text' => getSetting('stat_articles_text', 'Artikel Dipublikasikan'),
    'stat_success_number' => getSetting('stat_success_number', '98%'),
    'stat_success_text' => getSetting('stat_success_text', 'Tingkat Keberhasilan'),
    'stat_partners_number' => getSetting('stat_partners_number', '100+'),
    'stat_partners_text' => getSetting('stat_partners_text', 'Jurnal Partner'),
    'stat_support_number' => getSetting('stat_support_number', '24/7'),
    'stat_support_text' => getSetting('stat_support_text', 'Support')
];

include 'includes/header.php';
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Pengaturan Hero Section</h1>
</div>

<?php if (isset($successMsg)): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <?php echo $successMsg; ?>
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<?php endif; ?>

<?php if (isset($errorMsg)): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <?php echo $errorMsg; ?>
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<?php endif; ?>

<div class="row">
    <!-- Hero Settings -->
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Hero Section</h6>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="action" value="update_hero">
                    
                    <div class="form-group">
                        <label for="hero_title">Judul Utama</label>
                        <input type="text" class="form-control" id="hero_title" name="hero_title" value="<?php echo htmlspecialchars($heroSettings['hero_title']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="hero_subtitle">Subtitle</label>
                        <textarea class="form-control" id="hero_subtitle" name="hero_subtitle" rows="3" required><?php echo htmlspecialchars($heroSettings['hero_subtitle']); ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="hero_cta_text">Teks Tombol Utama</label>
                                <input type="text" class="form-control" id="hero_cta_text" name="hero_cta_text" value="<?php echo htmlspecialchars($heroSettings['hero_cta_text']); ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="hero_cta_secondary_text">Teks Tombol Kedua</label>
                                <input type="text" class="form-control" id="hero_cta_secondary_text" name="hero_cta_secondary_text" value="<?php echo htmlspecialchars($heroSettings['hero_cta_secondary_text']); ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="hero_background_image">URL Gambar Background</label>
                        <input type="url" class="form-control" id="hero_background_image" name="hero_background_image" value="<?php echo htmlspecialchars($heroSettings['hero_background_image']); ?>">
                        <small class="form-text text-muted">Masukkan URL gambar untuk background hero section</small>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Simpan Hero Section</button>
                </form>
            </div>
        </div>
        
        <!-- Statistics Settings -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Statistik Hero</h6>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="action" value="update_stats">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="stat_articles_number">Angka Artikel</label>
                                <input type="text" class="form-control" id="stat_articles_number" name="stat_articles_number" value="<?php echo htmlspecialchars($statsSettings['stat_articles_number']); ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="stat_articles_text">Teks Artikel</label>
                                <input type="text" class="form-control" id="stat_articles_text" name="stat_articles_text" value="<?php echo htmlspecialchars($statsSettings['stat_articles_text']); ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="stat_success_number">Angka Keberhasilan</label>
                                <input type="text" class="form-control" id="stat_success_number" name="stat_success_number" value="<?php echo htmlspecialchars($statsSettings['stat_success_number']); ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="stat_success_text">Teks Keberhasilan</label>
                                <input type="text" class="form-control" id="stat_success_text" name="stat_success_text" value="<?php echo htmlspecialchars($statsSettings['stat_success_text']); ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="stat_partners_number">Angka Partner</label>
                                <input type="text" class="form-control" id="stat_partners_number" name="stat_partners_number" value="<?php echo htmlspecialchars($statsSettings['stat_partners_number']); ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="stat_partners_text">Teks Partner</label>
                                <input type="text" class="form-control" id="stat_partners_text" name="stat_partners_text" value="<?php echo htmlspecialchars($statsSettings['stat_partners_text']); ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="stat_support_number">Angka Support</label>
                                <input type="text" class="form-control" id="stat_support_number" name="stat_support_number" value="<?php echo htmlspecialchars($statsSettings['stat_support_number']); ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="stat_support_text">Teks Support</label>
                                <input type="text" class="form-control" id="stat_support_text" name="stat_support_text" value="<?php echo htmlspecialchars($statsSettings['stat_support_text']); ?>">
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-success">Simpan Statistik</button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Preview -->
    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Preview Hero</h6>
            </div>
            <div class="card-body">
                <div class="mini-hero-preview" style="background: linear-gradient(135deg, #1e40af, #3b82f6); color: white; padding: 20px; border-radius: 8px; position: relative; overflow: hidden;">
                    <?php if ($heroSettings['hero_background_image']): ?>
                    <div style="position: absolute; inset: 0; opacity: 0.2;">
                        <img src="<?php echo $heroSettings['hero_background_image']; ?>" style="width: 100%; height: 100%; object-fit: cover;" alt="Hero Background">
                    </div>
                    <?php endif; ?>
                    <div style="position: relative; z-index: 10;">
                        <h3 style="font-size: 16px; font-weight: bold; margin-bottom: 8px;"><?php echo htmlspecialchars($heroSettings['hero_title']); ?></h3>
                        <p style="font-size: 12px; margin-bottom: 12px; opacity: 0.9;"><?php echo substr(htmlspecialchars($heroSettings['hero_subtitle']), 0, 100) . '...'; ?></p>
                        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                            <span style="background: #fbbf24; color: #000; padding: 4px 8px; border-radius: 4px; font-size: 10px; font-weight: 500;"><?php echo htmlspecialchars($heroSettings['hero_cta_text']); ?></span>
                            <span style="border: 1px solid white; padding: 4px 8px; border-radius: 4px; font-size: 10px; font-weight: 500;"><?php echo htmlspecialchars($heroSettings['hero_cta_secondary_text']); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Preview Statistik</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <div style="background: rgba(30, 64, 175, 0.1); padding: 12px; border-radius: 8px;">
                            <div style="color: #fbbf24; font-weight: bold; font-size: 18px;"><?php echo htmlspecialchars($statsSettings['stat_articles_number']); ?></div>
                            <div style="font-size: 10px; color: #666;"><?php echo htmlspecialchars($statsSettings['stat_articles_text']); ?></div>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div style="background: rgba(30, 64, 175, 0.1); padding: 12px; border-radius: 8px;">
                            <div style="color: #fbbf24; font-weight: bold; font-size: 18px;"><?php echo htmlspecialchars($statsSettings['stat_success_number']); ?></div>
                            <div style="font-size: 10px; color: #666;"><?php echo htmlspecialchars($statsSettings['stat_success_text']); ?></div>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div style="background: rgba(30, 64, 175, 0.1); padding: 12px; border-radius: 8px;">
                            <div style="color: #fbbf24; font-weight: bold; font-size: 18px;"><?php echo htmlspecialchars($statsSettings['stat_partners_number']); ?></div>
                            <div style="font-size: 10px; color: #666;"><?php echo htmlspecialchars($statsSettings['stat_partners_text']); ?></div>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div style="background: rgba(30, 64, 175, 0.1); padding: 12px; border-radius: 8px;">
                            <div style="color: #fbbf24; font-weight: bold; font-size: 18px;"><?php echo htmlspecialchars($statsSettings['stat_support_number']); ?></div>
                            <div style="font-size: 10px; color: #666;"><?php echo htmlspecialchars($statsSettings['stat_support_text']); ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
