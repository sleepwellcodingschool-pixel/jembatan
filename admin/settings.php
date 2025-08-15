<?php
require_once '../config/config.php';
requireLogin();

$message = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'update_general':
                $settings = [
                    'site_title' => sanitize($_POST['site_title']),
                    'site_tagline' => sanitize($_POST['site_tagline']),
                    'site_description' => sanitize($_POST['site_description']),
                    'company_name' => sanitize($_POST['company_name']),
                    'business_field' => sanitize($_POST['business_field']),
                    'hero_title' => sanitize($_POST['hero_title']),
                    'hero_subtitle' => sanitize($_POST['hero_subtitle'])
                ];
                
                $success = true;
                foreach ($settings as $key => $value) {
                    if (!updateSetting($key, $value)) {
                        $success = false;
                        break;
                    }
                }
                
                if ($success) {
                    $message = 'Pengaturan umum berhasil diperbarui!';
                } else {
                    $error = 'Gagal memperbarui pengaturan umum.';
                }
                break;
                
            case 'update_contact':
                $settings = [
                    'contact_email' => sanitize($_POST['contact_email']),
                    'contact_phone' => sanitize($_POST['contact_phone']),
                    'contact_address' => sanitize($_POST['contact_address'])
                ];
                
                $success = true;
                foreach ($settings as $key => $value) {
                    if (!updateSetting($key, $value)) {
                        $success = false;
                        break;
                    }
                }
                
                if ($success) {
                    $message = 'Informasi kontak berhasil diperbarui!';
                } else {
                    $error = 'Gagal memperbarui informasi kontak.';
                }
                break;
                
            case 'update_colors':
                $settings = [
                    'primary_color' => sanitize($_POST['primary_color']),
                    'secondary_color' => sanitize($_POST['secondary_color']),
                    'accent_color' => sanitize($_POST['accent_color'])
                ];
                
                $success = true;
                foreach ($settings as $key => $value) {
                    if (!updateSetting($key, $value)) {
                        $success = false;
                        break;
                    }
                }
                
                if ($success) {
                    $message = 'Pengaturan warna berhasil diperbarui!';
                } else {
                    $error = 'Gagal memperbarui pengaturan warna.';
                }
                break;
                
            case 'update_social':
                $settings = [
                    'social_facebook' => sanitize($_POST['social_facebook']),
                    'social_twitter' => sanitize($_POST['social_twitter']),
                    'social_instagram' => sanitize($_POST['social_instagram']),
                    'social_linkedin' => sanitize($_POST['social_linkedin']),
                    'social_youtube' => sanitize($_POST['social_youtube']),
                    'contact_whatsapp' => sanitize($_POST['contact_whatsapp'])
                ];
                
                $success = true;
                foreach ($settings as $key => $value) {
                    if (!updateSetting($key, $value)) {
                        $success = false;
                        break;
                    }
                }
                
                if ($success) {
                    $message = 'Pengaturan media sosial berhasil diperbarui!';
                } else {
                    $error = 'Gagal memperbarui pengaturan media sosial.';
                }
                break;
                
            case 'update_password':
                $currentPassword = $_POST['current_password'];
                $newPassword = $_POST['new_password'];
                $confirmPassword = $_POST['confirm_password'];
                
                if ($newPassword !== $confirmPassword) {
                    $error = 'Password baru dan konfirmasi password tidak cocok.';
                } else {
                    $stmt = $db->prepare("SELECT password FROM admin_users WHERE id = ?");
                    $stmt->bind_param("i", $_SESSION['admin_id']);
                    $stmt->execute();
                    $user = $stmt->get_result()->fetch_assoc();
                    
                    if (password_verify($currentPassword, $user['password'])) {
                        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                        $stmt = $db->prepare("UPDATE admin_users SET password = ? WHERE id = ?");
                        $stmt->bind_param("si", $hashedPassword, $_SESSION['admin_id']);
                        
                        if ($stmt->execute()) {
                            $message = 'Password berhasil diperbarui!';
                        } else {
                            $error = 'Gagal memperbarui password.';
                        }
                    } else {
                        $error = 'Password saat ini salah.';
                    }
                }
                break;
        }
    }
}

// Get current settings
$generalSettings = ['site_title' => getSetting('site_title'), 'site_tagline' => getSetting('site_tagline'), 'site_description' => getSetting('site_description'), 'company_name' => getSetting('company_name'), 'business_field' => getSetting('business_field'), 'hero_title' => getSetting('hero_title'), 'hero_subtitle' => getSetting('hero_subtitle')];
$contactSettings = ['contact_email' => getSetting('contact_email'), 'contact_phone' => getSetting('contact_phone'), 'contact_address' => getSetting('contact_address')];
$colorSettings = ['primary_color' => getSetting('primary_color'), 'secondary_color' => getSetting('secondary_color'), 'accent_color' => getSetting('accent_color')];
$adminUsers = $db->query("SELECT id, username, email, full_name, created_at FROM admin_users ORDER BY created_at DESC");

$pageTitle = 'Pengaturan';
include 'includes/header.php';
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Pengaturan</h1>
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

<div class="card shadow">
    <div class="card-header">
        <ul class="nav nav-tabs card-header-tabs" id="settingsTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="general-tab" data-bs-toggle="tab" data-bs-target="#general" type="button" role="tab" aria-controls="general" aria-selected="true">Umum</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button" role="tab" aria-controls="contact" aria-selected="false">Kontak</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="appearance-tab" data-bs-toggle="tab" data-bs-target="#appearance" type="button" role="tab" aria-controls="appearance" aria-selected="false">Tampilan</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="social-tab" data-bs-toggle="tab" data-bs-target="#social" type="button" role="tab" aria-controls="social" aria-selected="false">Media Sosial</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="security-tab" data-bs-toggle="tab" data-bs-target="#security" type="button" role="tab" aria-controls="security" aria-selected="false">Keamanan</button>
            </li>
        </ul>
    </div>
    <div class="card-body">
        <div class="tab-content" id="settingsTabsContent">
            <!-- General Settings Tab -->
            <div class="tab-pane fade show active" id="general" role="tabpanel" aria-labelledby="general-tab">
                <form method="POST">
                    <input type="hidden" name="action" value="update_general">
                    <h5 class="mb-3">Pengaturan Umum</h5>
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Nama Website</label><input type="text" name="site_title" class="form-control" value="<?php echo htmlspecialchars($generalSettings['site_title']); ?>" required></div>
                        <div class="col-md-6"><label class="form-label">Nama Perusahaan</label><input type="text" name="company_name" class="form-control" value="<?php echo htmlspecialchars($generalSettings['company_name']); ?>" required></div>
                        <div class="col-12"><label class="form-label">Tagline</label><input type="text" name="site_tagline" class="form-control" value="<?php echo htmlspecialchars($generalSettings['site_tagline']); ?>"></div>
                        <div class="col-12"><label class="form-label">Bidang Usaha</label><input type="text" name="business_field" class="form-control" value="<?php echo htmlspecialchars($generalSettings['business_field']); ?>"></div>
                        <div class="col-12"><label class="form-label">Deskripsi Website</label><textarea name="site_description" rows="3" class="form-control"><?php echo htmlspecialchars($generalSettings['site_description']); ?></textarea></div>
                        <div class="col-12"><label class="form-label">Judul Hero Section</label><input type="text" name="hero_title" class="form-control" value="<?php echo htmlspecialchars($generalSettings['hero_title']); ?>"></div>
                        <div class="col-12"><label class="form-label">Subtitle Hero Section</label><textarea name="hero_subtitle" rows="3" class="form-control"><?php echo htmlspecialchars($generalSettings['hero_subtitle']); ?></textarea></div>
                    </div>
                    <button type="submit" class="btn btn-primary mt-3">Simpan Pengaturan</button>
                </form>
            </div>
            <!-- Contact Settings Tab -->
            <div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="contact-tab">
                <form method="POST">
                    <input type="hidden" name="action" value="update_contact">
                    <h5 class="mb-3">Informasi Kontak</h5>
                    <div class="mb-3"><label class="form-label">Email</label><input type="email" name="contact_email" class="form-control" value="<?php echo htmlspecialchars($contactSettings['contact_email']); ?>" required></div>
                    <div class="mb-3"><label class="form-label">Nomor Telepon</label><input type="text" name="contact_phone" class="form-control" value="<?php echo htmlspecialchars($contactSettings['contact_phone']); ?>"></div>
                    <div class="mb-3"><label class="form-label">Alamat</label><textarea name="contact_address" rows="4" class="form-control"><?php echo htmlspecialchars($contactSettings['contact_address']); ?></textarea></div>
                    <button type="submit" class="btn btn-primary">Simpan Kontak</button>
                </form>
            </div>
            <!-- Appearance Settings Tab -->
            <div class="tab-pane fade" id="appearance" role="tabpanel" aria-labelledby="appearance-tab">
                <form method="POST">
                    <input type="hidden" name="action" value="update_colors">
                    <h5 class="mb-3">Pengaturan Tampilan</h5>
                    <div class="row g-3">
                        <div class="col-md-4"><label class="form-label">Warna Primer</label><input type="color" name="primary_color" class="form-control form-control-color" value="<?php echo $colorSettings['primary_color']; ?>"></div>
                        <div class="col-md-4"><label class="form-label">Warna Sekunder</label><input type="color" name="secondary_color" class="form-control form-control-color" value="<?php echo $colorSettings['secondary_color']; ?>"></div>
                        <div class="col-md-4"><label class="form-label">Warna Aksen</label><input type="color" name="accent_color" class="form-control form-control-color" value="<?php echo $colorSettings['accent_color']; ?>"></div>
                    </div>
                    <button type="submit" class="btn btn-primary mt-3">Simpan Warna</button>
                </form>
            </div>
            <!-- Social Media Tab -->
            <div class="tab-pane fade" id="social" role="tabpanel" aria-labelledby="social-tab">
                <form method="POST">
                    <input type="hidden" name="action" value="update_social">
                    <h5 class="mb-3">Media Sosial</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Facebook URL</label>
                            <input type="url" name="social_facebook" class="form-control" value="<?php echo htmlspecialchars(getSetting('social_facebook', '')); ?>" placeholder="https://facebook.com/...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Twitter URL</label>
                            <input type="url" name="social_twitter" class="form-control" value="<?php echo htmlspecialchars(getSetting('social_twitter', '')); ?>" placeholder="https://twitter.com/...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Instagram URL</label>
                            <input type="url" name="social_instagram" class="form-control" value="<?php echo htmlspecialchars(getSetting('social_instagram', '')); ?>" placeholder="https://instagram.com/...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">LinkedIn URL</label>
                            <input type="url" name="social_linkedin" class="form-control" value="<?php echo htmlspecialchars(getSetting('social_linkedin', '')); ?>" placeholder="https://linkedin.com/...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">YouTube URL</label>
                            <input type="url" name="social_youtube" class="form-control" value="<?php echo htmlspecialchars(getSetting('social_youtube', '')); ?>" placeholder="https://youtube.com/...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">WhatsApp (Nomor)</label>
                            <input type="tel" name="contact_whatsapp" class="form-control" value="<?php echo htmlspecialchars(getSetting('contact_whatsapp', '')); ?>" placeholder="6282241980834">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary mt-3">Simpan Media Sosial</button>
                </form>
            </div>

            <!-- Security Tab -->
            <div class="tab-pane fade" id="security" role="tabpanel" aria-labelledby="security-tab">
                <form method="POST">
                    <input type="hidden" name="action" value="update_password">
                    <h5 class="mb-3">Ganti Password</h5>
                    <div class="mb-3"><label class="form-label">Password Saat Ini</label><input type="password" name="current_password" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Password Baru</label><input type="password" name="new_password" class="form-control" required minlength="6"></div>
                    <div class="mb-3"><label class="form-label">Konfirmasi Password Baru</label><input type="password" name="confirm_password" class="form-control" required minlength="6"></div>
                    <button type="submit" class="btn btn-danger">Ganti Password</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
