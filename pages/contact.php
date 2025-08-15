<?php
$pageTitle = 'Kontak Kami';
include '../includes/header.php';

// Get hero settings
$heroSettings = getPageHeroSettings('contact');
$heroTitle = !empty($heroSettings['title']) ? $heroSettings['title'] : 'Kontak Kami';
$heroSubtitle = !empty($heroSettings['subtitle']) ? $heroSettings['subtitle'] : 'Hubungi kami untuk konsultasi gratis tentang kebutuhan publikasi ilmiah Anda';
$heroImage = $heroSettings['image'];

// Get contact information
$contactEmail = getSetting('contact_email', 'jembararisetdanmedia@gmail.com');
$contactPhone = getSetting('contact_phone', '0822 4198 0834');
$contactAddress = getSetting('contact_address', 'Jl. K.H. Sholeh Iskandar Raya Km. 2, Kedung Badak, Bogor 16161');

// Get contact info
$contactInfo = getContactInfo();
$socialMedia = getSocialMedia();

// Get map settings
$mapSettings = getMapSettings();

// Get operating hours
$operatingHours = getOperatingHours();
$operatingStatus = getCurrentOperatingStatus();

// Check if service is specified in URL
$selectedService = isset($_GET['service']) ? sanitize($_GET['service']) : '';

// Handle form submission
$formSubmitted = false;
$formError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $subject = sanitize($_POST['subject']);
    $message = sanitize($_POST['message']);

    if (empty($name) || empty($email) || empty($message)) {
        $formError = 'Nama, email, dan pesan wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $formError = 'Format email tidak valid.';
    } else {
        if (sendContactEmail($name, $email, $subject, $message)) {
            $formSubmitted = true;
        } else {
            $formError = 'Terjadi kesalahan saat mengirim pesan. Silakan coba lagi.';
        }
    }
}
?>

<!-- Page Header -->
<section class="relative bg-gradient-to-r from-primary to-secondary py-20 text-white overflow-hidden">
    <?php if ($heroImage): ?>
    <div class="absolute inset-0">
        <img src="<?php echo htmlspecialchars($heroImage); ?>" alt="<?php echo htmlspecialchars($heroTitle); ?>" class="w-full h-full object-cover opacity-30">
    </div>
    <div class="absolute inset-0 bg-black opacity-40"></div>
    <?php endif; ?>
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-6"><?php echo htmlspecialchars($heroTitle); ?></h1>
            <p class="text-xl max-w-3xl mx-auto leading-relaxed">
                <?php echo htmlspecialchars($heroSubtitle); ?>
            </p>
        </div>
    </div>
</section>

<!-- Contact Form & Info -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12">
            <!-- Contact Form -->
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-6">Kirim Pesan</h2>

                <?php if ($formSubmitted): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                        <div class="flex">
                            <i class="fas fa-check-circle mr-3 mt-1"></i>
                            <div>
                                <strong>Pesan berhasil dikirim!</strong>
                                <p class="text-sm mt-1">Terima kasih atas pesan Anda. Tim kami akan segera merespons dalam 1x24 jam.</p>
                            </div>
                        </div>
                    </div>
                <?php elseif ($formError): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                        <div class="flex">
                            <i class="fas fa-exclamation-circle mr-3 mt-1"></i>
                            <div>
                                <strong>Error!</strong>
                                <p class="text-sm mt-1"><?php echo $formError; ?></p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <form method="POST" class="space-y-6" id="contact-form">
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                Nama Lengkap <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="name" name="name" required 
                                   value="<?php echo isset($_POST['name']) ? $_POST['name'] : ''; ?>"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                Email <span class="text-red-500">*</span>
                            </label>
                            <input type="email" id="email" name="email" required 
                                   value="<?php echo isset($_POST['email']) ? $_POST['email'] : ''; ?>"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
                        </div>
                    </div>

                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                                Nomor Telepon
                            </label>
                            <input type="tel" id="phone" name="phone" 
                                   value="<?php echo isset($_POST['phone']) ? $_POST['phone'] : ''; ?>"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
                        </div>
                        <div>
                            <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">
                                Subjek
                            </label>
                            <select id="subject" name="subject" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
                                <option value="">Pilih subjek...</option>
                                <option value="Konsultasi Publikasi Jurnal" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Konsultasi Publikasi Jurnal') || $selectedService == 'Konsultasi Publikasi Jurnal' ? 'selected' : ''; ?>>Konsultasi Publikasi Jurnal</option>
                                <option value="Manajemen Naskah & Submission" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Manajemen Naskah & Submission') || $selectedService == 'Manajemen Naskah & Submission' ? 'selected' : ''; ?>>Manajemen Naskah & Submission</option>
                                <option value="Proofreading & Editing Akademik" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Proofreading & Editing Akademik') || $selectedService == 'Proofreading & Editing Akademik' ? 'selected' : ''; ?>>Proofreading & Editing Akademik</option>
                                <option value="Terjemahan Akademik Profesional" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Terjemahan Akademik Profesional') || $selectedService == 'Terjemahan Akademik Profesional' ? 'selected' : ''; ?>>Terjemahan Akademik Profesional</option>
                                <option value="Monitoring & Follow Up" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Monitoring & Follow Up') || $selectedService == 'Monitoring & Follow Up' ? 'selected' : ''; ?>>Monitoring & Follow Up</option>
                                <option value="Informasi Umum" <?php echo isset($_POST['subject']) && $_POST['subject'] == 'Informasi Umum' ? 'selected' : ''; ?>>Informasi Umum</option>
                                <option value="Lainnya" <?php echo isset($_POST['subject']) && $_POST['subject'] == 'Lainnya' ? 'selected' : ''; ?>>Lainnya</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-700 mb-2">
                            Pesan <span class="text-red-500">*</span>
                        </label>
                        <textarea id="message" name="message" rows="6" required 
                                  placeholder="Jelaskan kebutuhan Anda..."
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary resize-vertical"><?php echo isset($_POST['message']) ? $_POST['message'] : ''; ?></textarea>
                    </div>

                    <button type="submit" class="w-full bg-primary hover:bg-secondary text-white py-3 px-6 rounded-lg font-semibold text-lg transition-all duration-300 hover:scale-105">
                        <i class="fas fa-paper-plane mr-2"></i>
                        Kirim Pesan
                    </button>
                </form>
            </div>

            <!-- Contact Information -->
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-6">Informasi Kontak</h2>

                <!-- Contact Cards -->
                <div class="space-y-6 mb-8">
                    <!-- Address -->
                    <div class="bg-gray-50 rounded-xl p-6">
                        <div class="flex items-start space-x-4">
                            <div class="bg-primary text-white p-3 rounded-lg">
                                <i class="fas fa-map-marker-alt text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Alamat Kantor</h3>
                                <p class="text-gray-600 leading-relaxed"><?php echo $contactAddress; ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="bg-gray-50 rounded-xl p-6">
                        <div class="flex items-start space-x-4">
                            <div class="bg-secondary text-white p-3 rounded-lg">
                                <i class="fas fa-envelope text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Email</h3>
                                <a href="mailto:<?php echo $contactEmail; ?>" class="text-primary hover:text-secondary font-medium">
                                    <?php echo $contactEmail; ?>
                                </a>
                                <p class="text-gray-600 text-sm mt-1">Respons dalam 1x24 jam</p>
                            </div>
                        </div>
                    </div>

                    <!-- WhatsApp -->
                    <div class="bg-gray-50 rounded-xl p-6">
                        <div class="flex items-start space-x-4">
                            <div class="bg-green-500 text-white p-3 rounded-lg">
                                <i class="fab fa-whatsapp text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">WhatsApp</h3>
                                <a href="https://wa.me/<?php echo str_replace([' ', '-', '(', ')'], '', $contactPhone); ?>" target="_blank" class="text-green-600 hover:text-green-700 font-medium">
                                    <?php echo $contactPhone; ?>
                                </a>
                                <p class="text-gray-600 text-sm mt-1">Chat langsung dengan tim kami</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Office Hours -->
                    <div class="bg-white rounded-xl shadow-lg p-8 hover-lift animate-fade-in-up animation-delay-400">
                        <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-clock text-primary mr-3"></i>
                            Jam Operasional
                        </h3>
                        <div class="space-y-2 text-gray-600">
                            <?php foreach ($operatingHours as $day): ?>
                            <div class="flex justify-between">
                                <span><?php echo $day['name']; ?></span>
                                <?php if ($day['is_open']): ?>
                                <span class="font-semibold"><?php echo $day['open_time']; ?> - <?php echo $day['close_time']; ?></span>
                                <?php else: ?>
                                <span class="font-semibold text-red-500">Tutup</span>
                                <?php endif; ?>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="mt-4 p-3 <?php echo $operatingStatus['status'] == 'open' ? 'bg-green-50' : 'bg-yellow-50'; ?> rounded-lg">
                            <p class="text-sm <?php echo $operatingStatus['status'] == 'open' ? 'text-green-600' : 'text-yellow-600'; ?> flex items-center">
                                <i class="fas fa-circle <?php echo $operatingStatus['status'] == 'open' ? 'text-green-400' : 'text-yellow-400'; ?> mr-2"></i>
                                <?php echo $operatingStatus['message']; ?>
                            </p>
                        </div>
                    </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
        <?php if ($mapSettings['enabled'] && !empty($mapSettings['embed_url'])): ?>
        <div class="mt-16 animate-fade-in-up animation-delay-600">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="p-8 border-b border-gray-200">
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">
                        <?php echo htmlspecialchars($mapSettings['title']); ?>
                    </h3>
                    <p class="text-gray-600">
                        <?php echo htmlspecialchars($mapSettings['description']); ?>
                    </p>
                    <?php if ($mapSettings['address']): ?>
                    <p class="text-sm text-gray-500 mt-2">
                        <i class="fas fa-map-marker-alt mr-1"></i>
                        <?php echo htmlspecialchars($mapSettings['address']); ?>
                    </p>
                    <?php endif; ?>
                </div>
                <div class="h-96">
                    <iframe 
                        src="<?php echo htmlspecialchars($mapSettings['embed_url']); ?>" 
                        width="100%" 
                        height="100%" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
        <?php endif; ?>

<!-- FAQ Section -->
<section class="py-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Pertanyaan yang Sering Diajukan</h2>
            <p class="text-lg text-gray-600">Jawaban untuk pertanyaan umum tentang layanan kami</p>
        </div>

        <div class="space-y-6">
            <!-- FAQ Item 1 -->
            <div class="border border-gray-200 rounded-lg">
                <button class="w-full px-6 py-4 text-left focus:outline-none" onclick="toggleFAQ(1)">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-900">Berapa lama proses publikasi artikel?</h3>
                        <i class="fas fa-chevron-down text-gray-500 transform transition-transform" id="faq-icon-1"></i>
                    </div>
                </button>
                <div class="hidden px-6 pb-4" id="faq-content-1">
                    <p class="text-gray-600 leading-relaxed">
                        Waktu publikasi bervariasi tergantung jurnal target dan kompleksitas naskah. Umumnya, proses memerlukan 3-12 bulan. 
                        Kami akan memberikan estimasi waktu yang realistis setelah evaluasi awal naskah Anda.
                    </p>
                </div>
            </div>

            <?php 
            $faqs = getFAQs();
            foreach ($faqs as $faq): 
            ?>
            <div class="border border-gray-200 rounded-lg">
                <button class="w-full px-6 py-4 text-left focus:outline-none" onclick="toggleFAQ(<?php echo $faq['id']; ?>)">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-900"><?php echo htmlspecialchars($faq['question']); ?></h3>
                        <i class="fas fa-chevron-down text-gray-500 transform transition-transform" id="faq-icon-<?php echo $faq['id']; ?>"></i>
                    </div>
                </button>
                <div class="hidden px-6 pb-4" id="faq-content-<?php echo $faq['id']; ?>">
                    <p class="text-gray-600 leading-relaxed">
                        <?php echo nl2br(htmlspecialchars($faq['answer'])); ?>
                    </p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script>
function toggleFAQ(id) {
    const content = document.getElementById(`faq-content-${id}`);
    const icon = document.getElementById(`faq-icon-${id}`);

    if (content.classList.contains('hidden')) {
        content.classList.remove('hidden');
        icon.style.transform = 'rotate(180deg)';
    } else {
        content.classList.add('hidden');
        icon.style.transform = 'rotate(0deg)';
    }
}
</script>

<?php include '../includes/footer.php'; ?>