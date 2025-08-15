
<?php
$pageTitle = 'Mengapa Pilih Kami';
include '../includes/header.php';

$whyChooseData = getWhyChooseUs();
?>

<!-- Hero Section -->
<section class="bg-gradient-to-r from-primary to-secondary py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-white">
        <h1 class="text-4xl md:text-5xl font-bold mb-6"><?php echo htmlspecialchars($whyChooseData['title']); ?></h1>
        <p class="text-xl max-w-3xl mx-auto leading-relaxed">
            <?php echo htmlspecialchars($whyChooseData['subtitle']); ?>
        </p>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php if (!empty($whyChooseData['items'])): ?>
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
        <?php else: ?>
        <div class="text-center py-12">
            <i class="fas fa-award text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-2xl font-semibold text-gray-600 mb-2">Konten Sedang Dipersiapkan</h3>
            <p class="text-gray-500">Informasi mengapa pilih kami akan segera tersedia.</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-primary to-secondary">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-white">
        <h2 class="text-3xl md:text-4xl font-bold mb-6">
            Siap Memulai Publikasi Ilmiah Anda?
        </h2>
        <p class="text-xl mb-8 max-w-3xl mx-auto leading-relaxed">
            Bergabunglah dengan ratusan peneliti yang telah mempercayakan publikasi mereka kepada kami
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="bg-accent hover:bg-yellow-500 text-gray-900 px-8 py-4 rounded-lg font-semibold text-lg transition-all duration-300 hover:scale-105">
                Konsultasi Gratis
            </a>
            <a href="<?php echo SITE_URL; ?>/pages/services.php" class="border-2 border-white text-white hover:bg-white hover:text-primary px-8 py-4 rounded-lg font-semibold text-lg transition-all duration-300">
                Lihat Layanan
            </a>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
