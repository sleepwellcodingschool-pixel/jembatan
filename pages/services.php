
<?php
$pageTitle = 'Layanan Kami';
include '../includes/header.php';

// Get hero settings
$heroSettings = getPageHeroSettings('services');
$heroTitle = !empty($heroSettings['title']) ? $heroSettings['title'] : 'Layanan Kami';
$heroSubtitle = !empty($heroSettings['subtitle']) ? $heroSettings['subtitle'] : 'Solusi lengkap untuk kebutuhan publikasi dan riset Anda';
$heroImage = $heroSettings['image'];

// Get services from database
$services = getServices();

// Get advantages
$advantages = getAdvantages();

// Get why choose us data
$whyChooseData = getWhyChooseUs();

// Get achievements
$achievements = getAchievements();

// Get FAQs
$faqs = getFAQs();
?>

<!-- Hero Section with Enhanced Animation -->
<section class="relative bg-gradient-to-br from-primary via-secondary to-accent py-20 overflow-hidden">
    <?php if ($heroImage): ?>
    <div class="absolute inset-0">
        <img src="<?php echo htmlspecialchars($heroImage); ?>" alt="<?php echo htmlspecialchars($heroTitle); ?>" class="w-full h-full object-cover opacity-20">
    </div>
    <div class="absolute inset-0 bg-gradient-to-r from-primary/80 to-secondary/80"></div>
    <?php endif; ?>

    <!-- Animated background elements -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-4 -right-4 w-96 h-96 bg-white/10 rounded-full animate-float"></div>
        <div class="absolute top-1/2 -left-8 w-64 h-64 bg-accent/20 rounded-full animate-float-delayed"></div>
        <div class="absolute bottom-10 right-1/4 w-40 h-40 bg-white/15 rounded-full animate-pulse"></div>
        <div class="absolute top-1/4 left-1/4 w-24 h-24 bg-accent/30 rounded-full animate-bounce"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center text-white">
            <h1 class="text-5xl md:text-6xl font-bold mb-6 animate-fade-in-up text-animated">
                <?php echo htmlspecialchars($heroTitle); ?>
            </h1>
            <p class="text-xl md:text-2xl max-w-4xl mx-auto leading-relaxed animate-fade-in-up animation-delay-200 opacity-90">
                <?php echo htmlspecialchars($heroSubtitle); ?>
            </p>
            
            <!-- CTA Buttons -->
            <div class="mt-10 flex flex-col sm:flex-row gap-4 justify-center animate-fade-in-up animation-delay-400">
                <a href="#services" class="btn-interactive bg-accent hover:bg-yellow-400 text-gray-900 px-8 py-4 rounded-lg font-bold text-lg hover-lift">
                    <i class="fas fa-rocket mr-2"></i>
                    Lihat Layanan
                </a>
                <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="btn-interactive bg-white/20 hover:bg-white/30 backdrop-blur-sm text-white px-8 py-4 rounded-lg font-bold text-lg border-2 border-white/30 hover-glow">
                    <i class="fas fa-phone mr-2"></i>
                    Konsultasi Gratis
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Services Grid Section -->
<section id="services" class="py-20 bg-gradient-to-b from-white to-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 animate-fade-in-up">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                Layanan <span class="text-gradient">Unggulan</span> Kami
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Kami menyediakan berbagai layanan berkualitas tinggi untuk mendukung kesuksesan penelitian dan publikasi Anda
            </p>
            <div class="w-24 h-1 bg-gradient-to-r from-primary to-secondary mx-auto mt-6 rounded-full"></div>
        </div>

        <?php if ($services && $services->num_rows > 0): ?>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 animate-cards">
            <?php 
            $delay = 0;
            while ($service = $services->fetch_assoc()): 
                $delay += 100;
            ?>
            <div class="card-enhanced group hover-lift" style="animation-delay: <?php echo $delay; ?>ms;">
                <!-- Service Icon -->
                <div class="text-center mb-6">
                    <div class="w-20 h-20 bg-gradient-to-r from-primary to-secondary rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                        <i class="<?php echo htmlspecialchars($service['icon']); ?> text-2xl text-white"></i>
                    </div>
                </div>

                <div class="p-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4 group-hover:text-primary transition-colors duration-300">
                        <?php echo htmlspecialchars($service['title']); ?>
                    </h3>
                    
                    <p class="text-gray-600 mb-6 leading-relaxed">
                        <?php echo htmlspecialchars($service['description']); ?>
                    </p>

                    <?php if (!empty($service['features'])): ?>
                    <ul class="space-y-2 mb-6">
                        <?php 
                        $features = explode("\n", $service['features']);
                        foreach ($features as $feature):
                            if (trim($feature)):
                        ?>
                        <li class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <?php echo htmlspecialchars(trim($feature)); ?>
                        </li>
                        <?php 
                            endif;
                        endforeach; 
                        ?>
                    </ul>
                    <?php endif; ?>

                    <?php if (!empty($service['price'])): ?>
                    <div class="text-center mb-6">
                        <span class="text-3xl font-bold text-primary">
                            <?php echo htmlspecialchars($service['price']); ?>
                        </span>
                    </div>
                    <?php endif; ?>

                    <div class="text-center">
                        <a href="<?php echo SITE_URL; ?>/pages/contact.php?service=<?php echo urlencode($service['title']); ?>" 
                           class="btn-interactive bg-primary hover:bg-secondary text-white px-6 py-3 rounded-lg font-semibold inline-flex items-center group">
                            Pesan Sekarang
                            <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform duration-300"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-20 animate-fade-in">
            <i class="fas fa-tools text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-2xl font-semibold text-gray-600 mb-2">Layanan Segera Hadir</h3>
            <p class="text-gray-500">Kami sedang mempersiapkan layanan terbaik untuk Anda.</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Advantages Section -->
<?php if (!empty($advantages)): ?>
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 animate-fade-in-up">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                Keunggulan <span class="text-gradient">Kami</span>
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Mengapa memilih layanan kami untuk kebutuhan publikasi dan riset Anda
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 animate-stagger">
            <?php foreach ($advantages as $index => $advantage): ?>
            <div class="text-center group animate-fade-in-up" style="animation-delay: <?php echo ($index * 150); ?>ms;">
                <div class="w-16 h-16 bg-gradient-to-r from-primary to-secondary rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                    <i class="<?php echo htmlspecialchars($advantage['icon']); ?> text-2xl text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-primary transition-colors duration-300">
                    <?php echo htmlspecialchars($advantage['title']); ?>
                </h3>
                <p class="text-gray-600 leading-relaxed">
                    <?php echo htmlspecialchars($advantage['description']); ?>
                </p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Why Choose Us Section -->
<?php if (!empty($whyChooseData['items'])): ?>
<section class="py-20 bg-gradient-to-r from-gray-50 to-blue-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 animate-fade-in-up">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                <?php echo htmlspecialchars($whyChooseData['title']); ?>
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                <?php echo htmlspecialchars($whyChooseData['subtitle']); ?>
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($whyChooseData['items'] as $index => $item): ?>
            <div class="bg-white rounded-xl p-8 shadow-lg hover:shadow-xl transition-all duration-500 hover:-translate-y-2 animate-fade-in-up" style="animation-delay: <?php echo ($index * 100); ?>ms;">
                <div class="w-12 h-12 bg-gradient-to-r from-primary to-secondary rounded-lg flex items-center justify-center mb-6">
                    <i class="<?php echo htmlspecialchars($item['icon']); ?> text-xl text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">
                    <?php echo htmlspecialchars($item['title']); ?>
                </h3>
                <p class="text-gray-600 leading-relaxed">
                    <?php echo htmlspecialchars($item['description']); ?>
                </p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Achievements Section -->
<?php if (!empty($achievements)): ?>
<section class="py-20 bg-primary text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 animate-fade-in-up">
            <h2 class="text-4xl md:text-5xl font-bold mb-6">
                Pencapaian Kami
            </h2>
            <p class="text-xl text-blue-100 max-w-3xl mx-auto">
                Prestasi yang telah kami raih dalam melayani klien
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php foreach ($achievements as $index => $achievement): ?>
            <div class="text-center animate-fade-in-up" style="animation-delay: <?php echo ($index * 150); ?>ms;">
                <div class="text-5xl md:text-6xl font-bold text-accent mb-2" data-count="<?php echo $achievement['number']; ?>">
                    0
                </div>
                <div class="text-lg font-semibold mb-2">
                    <?php echo htmlspecialchars($achievement['title']); ?>
                </div>
                <p class="text-blue-200 text-sm">
                    <?php echo htmlspecialchars($achievement['description']); ?>
                </p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- FAQ Section -->
<?php if (!empty($faqs)): ?>
<section class="py-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 animate-fade-in-up">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                Pertanyaan <span class="text-gradient">Umum</span>
            </h2>
            <p class="text-xl text-gray-600">
                Jawaban untuk pertanyaan yang sering diajukan tentang layanan kami
            </p>
        </div>

        <div class="space-y-4">
            <?php foreach ($faqs as $index => $faq): ?>
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-md transition-all duration-300 animate-fade-in-up" style="animation-delay: <?php echo ($index * 100); ?>ms;">
                <button class="w-full px-6 py-4 text-left flex justify-between items-center faq-toggle" data-target="faq-<?php echo $index; ?>">
                    <span class="text-lg font-semibold text-gray-900">
                        <?php echo htmlspecialchars($faq['question']); ?>
                    </span>
                    <i class="fas fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                </button>
                <div id="faq-<?php echo $index; ?>" class="faq-content px-6 pb-4 text-gray-600 leading-relaxed" style="display: none;">
                    <?php echo nl2br(htmlspecialchars($faq['answer'])); ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-primary to-secondary text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="animate-fade-in-up">
            <h2 class="text-4xl md:text-5xl font-bold mb-6">
                Siap Memulai Proyek Anda?
            </h2>
            <p class="text-xl text-blue-100 mb-8 leading-relaxed">
                Hubungi kami sekarang untuk konsultasi gratis dan dapatkan solusi terbaik untuk kebutuhan publikasi dan riset Anda
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="btn-interactive bg-accent hover:bg-yellow-400 text-gray-900 px-8 py-4 rounded-lg font-bold text-lg">
                    <i class="fas fa-phone mr-2"></i>
                    Hubungi Kami
                </a>
                <a href="https://wa.me/<?php echo getSetting('contact_whatsapp', '6282241980834'); ?>" target="_blank" class="btn-interactive bg-green-500 hover:bg-green-600 text-white px-8 py-4 rounded-lg font-bold text-lg">
                    <i class="fab fa-whatsapp mr-2"></i>
                    WhatsApp
                </a>
            </div>
        </div>
    </div>
</section>

<script>
// FAQ Toggle functionality
document.querySelectorAll('.faq-toggle').forEach(button => {
    button.addEventListener('click', function() {
        const target = document.getElementById(this.getAttribute('data-target'));
        const icon = this.querySelector('i');
        
        if (target.style.display === 'none' || target.style.display === '') {
            target.style.display = 'block';
            target.style.animation = 'slideInUp 0.3s ease-out';
            icon.style.transform = 'rotate(180deg)';
        } else {
            target.style.display = 'none';
            icon.style.transform = 'rotate(0deg)';
        }
    });
});
</script>

<?php include '../includes/footer.php'; ?>
