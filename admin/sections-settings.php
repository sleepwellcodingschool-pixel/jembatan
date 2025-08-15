
<?php
require_once '../config/config.php';
requireLogin();

$message = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'update_advantages':
                for ($i = 1; $i <= 4; $i++) {
                    $icon = sanitize($_POST["advantage_{$i}_icon"]);
                    $title = sanitize($_POST["advantage_{$i}_title"]);
                    $description = sanitize($_POST["advantage_{$i}_description"]);
                    $color = sanitize($_POST["advantage_{$i}_color"]);
                    
                    updateSetting("advantage_{$i}_icon", $icon);
                    updateSetting("advantage_{$i}_title", $title);
                    updateSetting("advantage_{$i}_description", $description);
                    updateSetting("advantage_{$i}_color", $color);
                }
                $message = 'Keunggulan berhasil diperbarui!';
                break;
                
            case 'update_achievements':
                for ($i = 1; $i <= 4; $i++) {
                    $number = sanitize($_POST["achievement_{$i}_number"]);
                    $text = sanitize($_POST["achievement_{$i}_text"]);
                    
                    updateSetting("achievement_{$i}_number", $number);
                    updateSetting("achievement_{$i}_text", $text);
                }
                $message = 'Pencapaian berhasil diperbarui!';
                break;
                
            case 'update_faq':
                for ($i = 1; $i <= 6; $i++) {
                    $question = sanitize($_POST["faq_{$i}_question"]);
                    $answer = sanitize($_POST["faq_{$i}_answer"]);
                    $active = isset($_POST["faq_{$i}_active"]) ? 1 : 0;
                    
                    updateSetting("faq_{$i}_question", $question);
                    updateSetting("faq_{$i}_answer", $answer);
                    updateSetting("faq_{$i}_active", $active);
                }
                $message = 'FAQ berhasil diperbarui!';
                break;
                
            case 'update_why_choose':
                updateSetting('why_choose_title', sanitize($_POST['why_choose_title']));
                updateSetting('why_choose_subtitle', sanitize($_POST['why_choose_subtitle']));
                
                for ($i = 1; $i <= 4; $i++) {
                    $icon = sanitize($_POST["why_choose_{$i}_icon"]);
                    $title = sanitize($_POST["why_choose_{$i}_title"]);
                    $description = sanitize($_POST["why_choose_{$i}_description"]);
                    
                    updateSetting("why_choose_{$i}_icon", $icon);
                    updateSetting("why_choose_{$i}_title", $title);
                    updateSetting("why_choose_{$i}_description", $description);
                }
                $message = 'Mengapa Pilih Kami berhasil diperbarui!';
                break;
        }
    }
}

$pageTitle = 'Pengaturan Konten Website';
include 'includes/header.php';
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Pengaturan Konten Website</h1>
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
        <ul class="nav nav-tabs card-header-tabs" id="sectionsTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="advantages-tab" data-bs-toggle="tab" data-bs-target="#advantages" type="button" role="tab">Keunggulan</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="why-choose-tab" data-bs-toggle="tab" data-bs-target="#why-choose" type="button" role="tab">Mengapa Pilih Kami</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="achievements-tab" data-bs-toggle="tab" data-bs-target="#achievements" type="button" role="tab">Pencapaian</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="faq-tab" data-bs-toggle="tab" data-bs-target="#faq" type="button" role="tab">FAQ</button>
            </li>
        </ul>
    </div>
    <div class="card-body">
        <div class="tab-content" id="sectionsTabsContent">
            
            <!-- Advantages Tab -->
            <div class="tab-pane fade show active" id="advantages" role="tabpanel">
                <form method="POST">
                    <input type="hidden" name="action" value="update_advantages">
                    <h5 class="mb-3">Keunggulan Kami</h5>
                    
                    <?php for ($i = 1; $i <= 4; $i++): ?>
                    <div class="card mb-3">
                        <div class="card-header">
                            <h6 class="mb-0">Keunggulan <?php echo $i; ?></h6>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Icon (FontAwesome class)</label>
                                    <input type="text" name="advantage_<?php echo $i; ?>_icon" class="form-control" 
                                           value="<?php echo htmlspecialchars(getSetting("advantage_{$i}_icon", '')); ?>" 
                                           placeholder="fas fa-network-wired">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Warna Background</label>
                                    <select name="advantage_<?php echo $i; ?>_color" class="form-control">
                                        <option value="primary" <?php echo getSetting("advantage_{$i}_color", 'primary') == 'primary' ? 'selected' : ''; ?>>Primary</option>
                                        <option value="secondary" <?php echo getSetting("advantage_{$i}_color", 'primary') == 'secondary' ? 'selected' : ''; ?>>Secondary</option>
                                        <option value="accent" <?php echo getSetting("advantage_{$i}_color", 'primary') == 'accent' ? 'selected' : ''; ?>>Accent</option>
                                        <option value="green-500" <?php echo getSetting("advantage_{$i}_color", 'primary') == 'green-500' ? 'selected' : ''; ?>>Green</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Judul</label>
                                    <input type="text" name="advantage_<?php echo $i; ?>_title" class="form-control" 
                                           value="<?php echo htmlspecialchars(getSetting("advantage_{$i}_title", '')); ?>">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Deskripsi</label>
                                    <textarea name="advantage_<?php echo $i; ?>_description" class="form-control" rows="3"><?php echo htmlspecialchars(getSetting("advantage_{$i}_description", '')); ?></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endfor; ?>
                    
                    <button type="submit" class="btn btn-primary">Simpan Keunggulan</button>
                </form>
            </div>

            <!-- Why Choose Us Tab -->
            <div class="tab-pane fade" id="why-choose" role="tabpanel">
                <form method="POST">
                    <input type="hidden" name="action" value="update_why_choose">
                    <h5 class="mb-3">Mengapa Pilih Kami</h5>
                    
                    <div class="row g-3 mb-4">
                        <div class="col-12">
                            <label class="form-label">Judul Section</label>
                            <input type="text" name="why_choose_title" class="form-control" 
                                   value="<?php echo htmlspecialchars(getSetting('why_choose_title', 'Mengapa Pilih Kami?')); ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Subtitle</label>
                            <textarea name="why_choose_subtitle" class="form-control" rows="2"><?php echo htmlspecialchars(getSetting('why_choose_subtitle', 'Alasan mengapa kami menjadi pilihan terbaik untuk publikasi ilmiah Anda')); ?></textarea>
                        </div>
                    </div>
                    
                    <?php for ($i = 1; $i <= 4; $i++): ?>
                    <div class="card mb-3">
                        <div class="card-header">
                            <h6 class="mb-0">Alasan <?php echo $i; ?></h6>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Icon (FontAwesome class)</label>
                                    <input type="text" name="why_choose_<?php echo $i; ?>_icon" class="form-control" 
                                           value="<?php echo htmlspecialchars(getSetting("why_choose_{$i}_icon", '')); ?>" 
                                           placeholder="fas fa-award">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Judul</label>
                                    <input type="text" name="why_choose_<?php echo $i; ?>_title" class="form-control" 
                                           value="<?php echo htmlspecialchars(getSetting("why_choose_{$i}_title", '')); ?>">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Deskripsi</label>
                                    <textarea name="why_choose_<?php echo $i; ?>_description" class="form-control" rows="3"><?php echo htmlspecialchars(getSetting("why_choose_{$i}_description", '')); ?></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endfor; ?>
                    
                    <button type="submit" class="btn btn-primary">Simpan Mengapa Pilih Kami</button>
                </form>
            </div>

            <!-- Achievements Tab -->
            <div class="tab-pane fade" id="achievements" role="tabpanel">
                <form method="POST">
                    <input type="hidden" name="action" value="update_achievements">
                    <h5 class="mb-3">Pencapaian & Statistik</h5>
                    
                    <?php for ($i = 1; $i <= 4; $i++): ?>
                    <div class="card mb-3">
                        <div class="card-header">
                            <h6 class="mb-0">Pencapaian <?php echo $i; ?></h6>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Angka/Persentase</label>
                                    <input type="text" name="achievement_<?php echo $i; ?>_number" class="form-control" 
                                           value="<?php echo htmlspecialchars(getSetting("achievement_{$i}_number", '')); ?>" 
                                           placeholder="500+">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Deskripsi</label>
                                    <input type="text" name="achievement_<?php echo $i; ?>_text" class="form-control" 
                                           value="<?php echo htmlspecialchars(getSetting("achievement_{$i}_text", '')); ?>" 
                                           placeholder="Artikel Dipublikasikan">
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endfor; ?>
                    
                    <button type="submit" class="btn btn-primary">Simpan Pencapaian</button>
                </form>
            </div>

            <!-- FAQ Tab -->
            <div class="tab-pane fade" id="faq" role="tabpanel">
                <form method="POST">
                    <input type="hidden" name="action" value="update_faq">
                    <h5 class="mb-3">Pertanyaan yang Sering Diajukan</h5>
                    
                    <?php for ($i = 1; $i <= 6; $i++): ?>
                    <div class="card mb-3">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">FAQ <?php echo $i; ?></h6>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" 
                                       name="faq_<?php echo $i; ?>_active" 
                                       value="1" 
                                       <?php echo getSetting("faq_{$i}_active", 0) ? 'checked' : ''; ?>>
                                <label class="form-check-label">Aktif</label>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Pertanyaan</label>
                                <input type="text" name="faq_<?php echo $i; ?>_question" class="form-control" 
                                       value="<?php echo htmlspecialchars(getSetting("faq_{$i}_question", '')); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Jawaban</label>
                                <textarea name="faq_<?php echo $i; ?>_answer" class="form-control" rows="4"><?php echo htmlspecialchars(getSetting("faq_{$i}_answer", '')); ?></textarea>
                            </div>
                        </div>
                    </div>
                    <?php endfor; ?>
                    
                    <button type="submit" class="btn btn-primary">Simpan FAQ</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
