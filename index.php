<?php
$pageTitle = '';
include 'includes/header.php';

// Get hero settings
$heroTitle = getSetting('hero_title', 'Jembatan Menuju Publikasi Ilmiah Berkualitas');
$heroSubtitle = getSetting('hero_subtitle', 'Kami membantu peneliti, akademisi, dan profesional mewujudkan publikasi artikel di jurnal nasional dan internasional bereputasi');
$heroCtaText = getSetting('hero_cta_text', 'Konsultasi Gratis');
$heroCtaSecondaryText = getSetting('hero_cta_secondary_text', 'Lihat Layanan');
$heroBackgroundImage = getSetting('hero_background_image', '');

// Get services
$services = getServices(6); // Get max 6 services for homepage

// Get testimonials
$testimonials = getTestimonials(6);

// Get blog posts
$blogPosts = getBlogPosts(3);

// Get achievements
$achievements = getAchievements();

// Get advantages
$advantages = getAdvantages();

// Get why choose us data
$whyChooseData = getWhyChooseUs();

// Get FAQ data
$faqs = getFAQs();

// Get operating status
$operatingStatus = getCurrentOperatingStatus();
?>

<!-- Hero Section -->
<section class="relative bg-cover bg-center bg-no-repeat overflow-hidden" style="background-image: url('<?php echo $heroBackgroundImage ?: 'https://images.unsplash.com/photo-1560472354-b33ff0c44a43?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80'; ?>');">
    <div class="absolute inset-0 bg-gradient-to-r from-primary to-secondary opacity-80"></div>
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-32">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div class="text-center lg:text-left">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight mb-6 text-white">
                    <?php echo htmlspecialchars($heroTitle); ?>
                </h1>
                <p class="text-xl lg:text-2xl mb-8 text-blue-100 leading-relaxed">
                    <?php echo htmlspecialchars($heroSubtitle); ?>
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="bg-accent hover:bg-yellow-500 text-gray-900 px-8 py-4 rounded-lg font-semibold text-lg transition-all duration-300 hover:scale-105">
                        <?php echo htmlspecialchars($heroCtaText); ?>
                    </a>
                    <a href="<?php echo SITE_URL; ?>/pages/services.php" class="border-2 border-white text-white hover:bg-white hover:text-primary px-8 py-4 rounded-lg font-semibold text-lg transition-all duration-300">
                        <?php echo htmlspecialchars($heroCtaSecondaryText); ?>
                    </a>
                </div>

                <!-- Operating Status -->
                <?php 
                $operatingStatus = getCurrentOperatingStatus();
                ?>
                <div class="mt-8 inline-flex items-center bg-white bg-opacity-20 backdrop-blur-sm rounded-lg px-6 py-3">
                    <div class="flex items-center">
                        <div class="w-3 h-3 <?php echo $operatingStatus['status'] == 'open' ? 'bg-green-400' : 'bg-yellow-400'; ?> rounded-full mr-3 animate-pulse"></div>
                        <span class="text-sm font-medium"><?php echo $operatingStatus['message']; ?></span>
                    </div>
                </div>
            </div>

            <!-- Hero Image/Illustration -->
            <div class="hidden lg:block">
                <img src="https://images.unsplash.com/photo-1560472354-b33ff0c44a43?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Academic Publishing" class="rounded-2xl shadow-2xl">
            </div>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-4 gap-8 text-center animate-stagger">
            <div class="bg-gray-50 rounded-xl p-6">
                <div class="text-3xl font-bold text-accent mb-2"><?php echo getSetting('stat_articles_number', '500+'); ?></div>
                <div class="text-gray-600 font-medium"><?php echo getSetting('stat_articles_text', 'Artikel Dipublikasikan'); ?></div>
            </div>
            <div class="bg-gray-50 rounded-xl p-6">
                <div class="text-3xl font-bold text-accent mb-2"><?php echo getSetting('stat_success_number', '98%'); ?></div>
                <div class="text-gray-600 font-medium"><?php echo getSetting('stat_success_text', 'Tingkat Keberhasilan'); ?></div>
            </div>
            <div class="bg-gray-50 rounded-xl p-6">
                <div class="text-3xl font-bold text-accent mb-2"><?php echo getSetting('stat_partners_number', '100+'); ?></div>
                <div class="text-gray-600 font-medium"><?php echo getSetting('stat_partners_text', 'Jurnal Partner'); ?></div>
            </div>
            <div class="bg-gray-50 rounded-xl p-6">
                <div class="text-3xl font-bold text-accent mb-2"><?php echo getSetting('stat_support_number', '24/7'); ?></div>
                <div class="text-gray-600 font-medium"><?php echo getSetting('stat_support_text', 'Support'); ?></div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                Layanan Unggulan Kami
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Solusi lengkap untuk setiap tahapan publikasi ilmiah Anda
            </p>
        </div>

        <?php if ($services && $services->num_rows > 0): ?>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php while ($service = $services->fetch_assoc()): ?>
            <div class="card-enhanced p-8 border border-gray-100 hover-lift">
                <div class="text-primary text-4xl mb-6">
                    <i class="<?php echo $service['icon']; ?>"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">
                    <?php echo htmlspecialchars($service['title']); ?>
                </h3>
                <p class="text-gray-600 leading-relaxed mb-6">
                    <?php echo htmlspecialchars($service['description']); ?>
                </p>

                <?php if ($service['price']): ?>
                <div class="bg-gray-50 rounded-lg p-3 mb-6">
                    <div class="text-primary font-semibold"><?php echo htmlspecialchars($service['price']); ?></div>
                </div>
                <?php endif; ?>

                <a href="<?php echo SITE_URL; ?>/pages/contact.php?service=<?php echo urlencode($service['title']); ?>" class="inline-flex items-center text-primary hover:text-secondary font-semibold">
                    Pelajari Lebih Lanjut
                    <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
            <?php endwhile; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-12">
            <i class="fas fa-cogs text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-2xl font-semibold text-gray-600 mb-2">Layanan Segera Hadir</h3>
            <p class="text-gray-500">Informasi layanan akan segera tersedia.</p>
        </div>
        <?php endif; ?>

        <div class="text-center mt-12">
            <a href="<?php echo SITE_URL; ?>/pages/services.php" class="bg-primary hover:bg-secondary text-white px-8 py-4 rounded-lg font-semibold text-lg transition-all duration-300 hover:scale-105">
                Lihat Semua Layanan
            </a>
        </div>
    </div>
</section>

<!-- Advantages Section -->
<?php if (!empty($advantages)): ?>
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                Keunggulan Kami
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Yang membuat kami menjadi pilihan terbaik untuk publikasi ilmiah Anda
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php foreach ($advantages as $advantage): ?>
            <div class="text-center p-6 bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300">
                <div class="bg-<?php echo $advantage['color']; ?> <?php echo $advantage['color'] == 'accent' ? 'text-gray-900' : 'text-white'; ?> w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="<?php echo $advantage['icon']; ?> text-2xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-3">
                    <?php echo htmlspecialchars($advantage['title']); ?>
                </h3>
                <p class="text-gray-600 text-sm leading-relaxed">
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
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                <?php echo htmlspecialchars($whyChooseData['title']); ?>
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                <?php echo htmlspecialchars($whyChooseData['description']); ?>
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php foreach ($whyChooseData['items'] as $item): ?>
            <div class="text-center p-6 rounded-xl bg-gray-50 hover:shadow-lg transition-all duration-300 hover:-translate-y-2">
                <div class="bg-primary text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="<?php echo $item['icon']; ?> text-2xl"></i>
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

<!-- Process Section -->
<section class="py-20 bg-gradient-to-r from-primary to-secondary text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">
                Proses Kerja Kami
            </h2>
            <p class="text-xl text-blue-100 max-w-3xl mx-auto">
                Langkah demi langkah menuju publikasi yang sukses
            </p>
        </div>

        <div class="grid md:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="bg-accent text-gray-900 w-16 h-16 rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-6">1</div>
                <h3 class="text-lg font-semibold mb-3">Konsultasi</h3>
                <p class="text-blue-100">Diskusi awal tentang naskah dan target jurnal</p>
            </div>
            <div class="text-center">
                <div class="bg-accent text-gray-900 w-16 h-16 rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-6">2</div>
                <h3 class="text-lg font-semibold mb-3">Analisis & Review</h3>
                <p class="text-blue-100">Evaluasi mendalam dan perbaikan naskah</p>
            </div>
            <div class="text-center">
                <div class="bg-accent text-gray-900 w-16 h-16 rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-6">3</div>
                <h3 class="text-lg font-semibold mb-3">Submission</h3>
                <p class="text-blue-100">Proses pengiriman ke jurnal target</p>
            </div>
            <div class="text-center">
                <div class="bg-accent text-gray-900 w-16 h-16 rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-6">4</div>
                <h3 class="text-lg font-semibold mb-3">Publikasi</h3>
                <p class="text-blue-100">Artikel berhasil dipublikasikan</p>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<?php if ($testimonials && $testimonials->num_rows > 0): ?>
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                Testimoni Klien
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Kepercayaan dan kepuasan klien adalah prioritas utama kami
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php while ($testimonial = $testimonials->fetch_assoc()): ?>
            <div class="bg-white rounded-xl shadow-lg p-8 hover:shadow-xl transition-shadow duration-300">
                <div class="flex items-center mb-6">
                    <div class="flex text-yellow-400">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="fas fa-star <?php echo $i <= $testimonial['rating'] ? '' : 'text-gray-300'; ?>"></i>
                        <?php endfor; ?>
                    </div>
                </div>
                <blockquote class="text-gray-600 leading-relaxed mb-6">
                    "<?php echo htmlspecialchars($testimonial['testimonial']); ?>"
                </blockquote>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-gray-300 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-user text-gray-600"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900"><?php echo htmlspecialchars($testimonial['client_name']); ?></h4>
                        <p class="text-sm text-gray-500"><?php echo htmlspecialchars($testimonial['client_position']); ?></p>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Blog Section -->
<?php if ($blogPosts && $blogPosts->num_rows > 0): ?>
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                Artikel & Berita Terbaru
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Informasi dan tips terkini seputar dunia publikasi ilmiah
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <?php while ($post = $blogPosts->fetch_assoc()): ?>
            <article class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                <?php if ($post['featured_image']): ?>
                <img src="<?php echo $post['featured_image']; ?>" alt="<?php echo $post['title']; ?>" class="w-full h-48 object-cover">
                <?php else: ?>
                <div class="w-full h-48 bg-gradient-to-r from-primary to-secondary flex items-center justify-center">
                    <i class="fas fa-newspaper text-white text-4xl"></i>
                </div>
                <?php endif; ?>

                <div class="p-6">
                    <div class="flex items-center text-sm text-gray-500 mb-3">
                        <i class="fas fa-calendar mr-2"></i>
                        <?php echo formatDate($post['published_at']); ?>
                    </div>

                    <h3 class="text-xl font-bold text-gray-900 mb-3 leading-tight">
                        <a href="<?php echo SITE_URL; ?>/pages/blog-detail.php?slug=<?php echo $post['slug']; ?>" class="hover:text-primary transition-colors">
                            <?php echo htmlspecialchars($post['title']); ?>
                        </a>
                    </h3>

                    <p class="text-gray-600 mb-4 leading-relaxed">
                        <?php echo truncateText($post['excerpt'] ?: strip_tags($post['content']), 100); ?>
                    </p>

                    <a href="<?php echo SITE_URL; ?>/pages/blog-detail.php?slug=<?php echo $post['slug']; ?>" class="inline-flex items-center text-primary hover:text-secondary font-semibold">
                        Baca Selengkapnya
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </article>
            <?php endwhile; ?>
        </div>

        <div class="text-center mt-12">
            <a href="<?php echo SITE_URL; ?>/pages/blog.php" class="bg-primary hover:bg-secondary text-white px-8 py-4 rounded-lg font-semibold text-lg transition-all duration-300 hover:scale-105">
                Lihat Semua Artikel
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- FAQ Section -->
<?php if (!empty($faqs)): ?>
<section class="py-20 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                Pertanyaan yang Sering Diajukan
            </h2>
            <p class="text-xl text-gray-600">
                Jawaban untuk pertanyaan umum tentang layanan kami
            </p>
        </div>

        <div class="space-y-6">
            <?php foreach ($faqs as $faq): ?>
            <div class="bg-white border border-gray-200 rounded-lg">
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
<?php endif; ?>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-primary to-secondary text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-6">
            Siap Mewujudkan Publikasi Ilmiah Impian Anda?
        </h2>
        <p class="text-xl mb-8 text-blue-100 leading-relaxed">
            Konsultasikan kebutuhan publikasi Anda dengan tim ahli kami sekarang juga
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="bg-accent hover:bg-yellow-500 text-gray-900 px-8 py-4 rounded-lg font-semibold text-lg transition-all duration-300 hover:scale-105">
                Konsultasi Gratis
            </a>
            <a href="tel:<?php echo str_replace([' ', '-', '(', ')'], '', getSetting('contact_phone', '')); ?>" class="border-2 border-white text-white hover:bg-white hover:text-primary px-8 py-4 rounded-lg font-semibold text-lg transition-all duration-300">
                Hubungi Sekarang
            </a>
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

<?php include 'includes/footer.php'; ?>