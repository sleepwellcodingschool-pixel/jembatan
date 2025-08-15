
<?php
require_once '../config/config.php';
requireAuth();

if ($_POST) {
    if (isset($_POST['action']) && $_POST['action'] == 'update_page_hero') {
        $settings = [
            'about_hero_title' => $_POST['about_hero_title'],
            'about_hero_subtitle' => $_POST['about_hero_subtitle'],
            'about_hero_image' => $_POST['about_hero_image'],
            'services_hero_title' => $_POST['services_hero_title'],
            'services_hero_subtitle' => $_POST['services_hero_subtitle'],
            'services_hero_image' => $_POST['services_hero_image'],
            'blog_hero_title' => $_POST['blog_hero_title'],
            'blog_hero_subtitle' => $_POST['blog_hero_subtitle'],
            'blog_hero_image' => $_POST['blog_hero_image'],
            'contact_hero_title' => $_POST['contact_hero_title'],
            'contact_hero_subtitle' => $_POST['contact_hero_subtitle'],
            'contact_hero_image' => $_POST['contact_hero_image']
        ];
        
        $success = true;
        foreach ($settings as $key => $value) {
            if (!updateSetting($key, $value)) {
                $success = false;
                break;
            }
        }
        
        if ($success) {
            $successMsg = "Pengaturan hero halaman berhasil diperbarui!";
        } else {
            $errorMsg = "Gagal memperbarui pengaturan hero halaman.";
        }
    }
}

// Get current page hero settings
$pageHeroSettings = [
    'about_hero_title' => getSetting('about_hero_title', 'Tentang Kami'),
    'about_hero_subtitle' => getSetting('about_hero_subtitle', 'Mengenal lebih dalam tentang JEMBARA RISET DAN MEDIA'),
    'about_hero_image' => getSetting('about_hero_image', ''),
    'services_hero_title' => getSetting('services_hero_title', 'Layanan Kami'),
    'services_hero_subtitle' => getSetting('services_hero_subtitle', 'Solusi lengkap untuk kebutuhan publikasi ilmiah dan riset Anda'),
    'services_hero_image' => getSetting('services_hero_image', ''),
    'blog_hero_title' => getSetting('blog_hero_title', 'Blog & Berita'),
    'blog_hero_subtitle' => getSetting('blog_hero_subtitle', 'Informasi terkini seputar dunia publikasi ilmiah dan tips untuk peneliti'),
    'blog_hero_image' => getSetting('blog_hero_image', ''),
    'contact_hero_title' => getSetting('contact_hero_title', 'Kontak Kami'),
    'contact_hero_subtitle' => getSetting('contact_hero_subtitle', 'Hubungi kami untuk konsultasi gratis tentang kebutuhan publikasi ilmiah Anda'),
    'contact_hero_image' => getSetting('contact_hero_image', '')
];

include 'includes/header.php';
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Pengaturan Hero Halaman</h1>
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

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Hero Section Setiap Halaman</h6>
    </div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="action" value="update_page_hero">
            
            <!-- About Page Hero -->
            <div class="mb-4">
                <h5 class="text-primary">Halaman Tentang Kami</h5>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="about_hero_title">Judul Hero</label>
                            <input type="text" class="form-control" id="about_hero_title" name="about_hero_title" value="<?php echo htmlspecialchars($pageHeroSettings['about_hero_title']); ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="about_hero_image">URL Gambar Background</label>
                            <input type="url" class="form-control" id="about_hero_image" name="about_hero_image" value="<?php echo htmlspecialchars($pageHeroSettings['about_hero_image']); ?>">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="about_hero_subtitle">Subtitle Hero</label>
                    <textarea class="form-control" id="about_hero_subtitle" name="about_hero_subtitle" rows="2"><?php echo htmlspecialchars($pageHeroSettings['about_hero_subtitle']); ?></textarea>
                </div>
            </div>

            <!-- Services Page Hero -->
            <div class="mb-4">
                <h5 class="text-primary">Halaman Layanan</h5>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="services_hero_title">Judul Hero</label>
                            <input type="text" class="form-control" id="services_hero_title" name="services_hero_title" value="<?php echo htmlspecialchars($pageHeroSettings['services_hero_title']); ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="services_hero_image">URL Gambar Background</label>
                            <input type="url" class="form-control" id="services_hero_image" name="services_hero_image" value="<?php echo htmlspecialchars($pageHeroSettings['services_hero_image']); ?>">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="services_hero_subtitle">Subtitle Hero</label>
                    <textarea class="form-control" id="services_hero_subtitle" name="services_hero_subtitle" rows="2"><?php echo htmlspecialchars($pageHeroSettings['services_hero_subtitle']); ?></textarea>
                </div>
            </div>

            <!-- Blog Page Hero -->
            <div class="mb-4">
                <h5 class="text-primary">Halaman Blog</h5>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="blog_hero_title">Judul Hero</label>
                            <input type="text" class="form-control" id="blog_hero_title" name="blog_hero_title" value="<?php echo htmlspecialchars($pageHeroSettings['blog_hero_title']); ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="blog_hero_image">URL Gambar Background</label>
                            <input type="url" class="form-control" id="blog_hero_image" name="blog_hero_image" value="<?php echo htmlspecialchars($pageHeroSettings['blog_hero_image']); ?>">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="blog_hero_subtitle">Subtitle Hero</label>
                    <textarea class="form-control" id="blog_hero_subtitle" name="blog_hero_subtitle" rows="2"><?php echo htmlspecialchars($pageHeroSettings['blog_hero_subtitle']); ?></textarea>
                </div>
            </div>

            <!-- Contact Page Hero -->
            <div class="mb-4">
                <h5 class="text-primary">Halaman Kontak</h5>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="contact_hero_title">Judul Hero</label>
                            <input type="text" class="form-control" id="contact_hero_title" name="contact_hero_title" value="<?php echo htmlspecialchars($pageHeroSettings['contact_hero_title']); ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="contact_hero_image">URL Gambar Background</label>
                            <input type="url" class="form-control" id="contact_hero_image" name="contact_hero_image" value="<?php echo htmlspecialchars($pageHeroSettings['contact_hero_image']); ?>">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="contact_hero_subtitle">Subtitle Hero</label>
                    <textarea class="form-control" id="contact_hero_subtitle" name="contact_hero_subtitle" rows="2"><?php echo htmlspecialchars($pageHeroSettings['contact_hero_subtitle']); ?></textarea>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">Simpan Semua Pengaturan Hero</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
