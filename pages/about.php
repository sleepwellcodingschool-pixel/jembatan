
<?php
$pageTitle = 'Tentang Kami';
include '../includes/header.php';

// Get hero settings
$heroSettings = getPageHeroSettings('about');
$heroTitle = !empty($heroSettings['title']) ? $heroSettings['title'] : 'Tentang Kami';
$heroSubtitle = !empty($heroSettings['subtitle']) ? $heroSettings['subtitle'] : 'Mitra terpercaya untuk kesuksesan publikasi ilmiah dan riset Anda';
$heroImage = $heroSettings['image'];

// Get content sections
$aboutSection = getContentSection('about_company');
$missionSection = getContentSection('mission_vision');
$teamSection = getContentSection('our_team');

// Get achievements
$achievements = getAchievements();

// Get testimonials
$testimonials = getTestimonials();
?>

<!-- Hero Section with Parallax -->
<section class="relative bg-gradient-to-br from-primary via-secondary to-accent py-20 overflow-hidden hero-parallax">
    <?php if ($heroImage): ?>
    <div class="absolute inset-0">
        <img src="<?php echo htmlspecialchars($heroImage); ?>" alt="<?php echo htmlspecialchars($heroTitle); ?>" class="w-full h-full object-cover opacity-20">
    </div>
    <div class="absolute inset-0 bg-gradient-to-r from-primary/80 via-secondary/70 to-accent/80"></div>
    <?php endif; ?>

    <!-- Animated background patterns -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-4 -right-4 w-96 h-96 bg-white/10 rounded-full animate-float"></div>
        <div class="absolute top-1/2 -left-8 w-64 h-64 bg-accent/20 rounded-full animate-float-delayed"></div>
        <div class="absolute bottom-10 right-1/4 w-40 h-40 bg-white/15 rounded-full animate-pulse"></div>
        
        <!-- Geometric shapes -->
        <div class="absolute top-1/4 left-1/4 w-8 h-8 bg-accent/30 transform rotate-45 animate-bounce"></div>
        <div class="absolute bottom-1/4 right-1/3 w-6 h-6 bg-white/20 rounded-full animate-ping"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center text-white">
            <h1 class="text-5xl md:text-6xl font-bold mb-6 animate-fade-in-up text-animated">
                <?php echo htmlspecialchars($heroTitle); ?>
            </h1>
            <p class="text-xl md:text-2xl max-w-4xl mx-auto leading-relaxed animate-fade-in-up animation-delay-200 opacity-90">
                <?php echo htmlspecialchars($heroSubtitle); ?>
            </p>
            
            <!-- Scroll indicator -->
            <div class="mt-12 animate-fade-in-up animation-delay-400">
                <a href="#about-content" class="inline-flex flex-col items-center text-white/80 hover:text-white transition-colors duration-300">
                    <span class="text-sm mb-2">Scroll untuk lebih lanjut</span>
                    <i class="fas fa-chevron-down animate-bounce"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- About Content Section -->
<section id="about-content" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php if ($aboutSection): ?>
        <div class="grid lg:grid-cols-2 gap-12 items-center mb-20">
            <div class="animate-fade-in-left">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                    <?php echo htmlspecialchars($aboutSection['title']); ?>
                </h2>
                <div class="text-lg text-gray-600 leading-relaxed space-y-4">
                    <?php echo nl2br(htmlspecialchars($aboutSection['content'])); ?>
                </div>
                <div class="mt-8">
                    <a href="<?php echo SITE_URL; ?>/pages/services.php" class="btn-interactive bg-primary hover:bg-secondary text-white px-8 py-4 rounded-lg font-semibold inline-flex items-center group">
                        Lihat Layanan Kami
                        <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform duration-300"></i>
                    </a>
                </div>
            </div>
            <div class="animate-fade-in-right">
                <?php if ($aboutSection['image']): ?>
                <img src="<?php echo htmlspecialchars($aboutSection['image']); ?>" alt="Tentang Kami" class="w-full rounded-2xl shadow-2xl hover:scale-105 transition-transform duration-500">
                <?php else: ?>
                <div class="w-full h-96 bg-gradient-to-br from-primary to-secondary rounded-2xl flex items-center justify-center">
                    <i class="fas fa-building text-white text-6xl"></i>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Mission & Vision -->
        <?php if ($missionSection): ?>
        <div class="bg-gradient-to-r from-gray-50 to-blue-50 rounded-3xl p-12 mb-20 animate-fade-in-up">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">
                    <?php echo htmlspecialchars($missionSection['title']); ?>
                </h2>
                <div class="w-24 h-1 bg-gradient-to-r from-primary to-secondary mx-auto rounded-full"></div>
            </div>
            
            <div class="grid md:grid-cols-2 gap-8">
                <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-500 hover:-translate-y-2 animate-fade-in-up animation-delay-200">
                    <div class="text-center mb-6">
                        <div class="w-16 h-16 bg-gradient-to-r from-primary to-secondary rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-bullseye text-2xl text-white"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900">Misi</h3>
                    </div>
                    <p class="text-gray-600 leading-relaxed text-center">
                        <?php echo nl2br(htmlspecialchars($missionSection['content'])); ?>
                    </p>
                </div>
                
                <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-500 hover:-translate-y-2 animate-fade-in-up animation-delay-300">
                    <div class="text-center mb-6">
                        <div class="w-16 h-16 bg-gradient-to-r from-accent to-yellow-400 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-eye text-2xl text-gray-900"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900">Visi</h3>
                    </div>
                    <p class="text-gray-600 leading-relaxed text-center">
                        Menjadi mitra terpercaya dalam ekosistem publikasi ilmiah Indonesia yang berkualitas tinggi dan diakui internasional.
                    </p>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Achievements Section -->
<?php if (!empty($achievements)): ?>
<section class="py-20 bg-primary text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 animate-fade-in-up">
            <h2 class="text-4xl md:text-5xl font-bold mb-6">
                Pencapaian Kami
            </h2>
            <p class="text-xl text-blue-100 max-w-3xl mx-auto">
                Prestasi yang telah kami raih dalam melayani klien dan membangun kepercayaan
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php foreach ($achievements as $index => $achievement): ?>
            <div class="text-center animate-fade-in-up" style="animation-delay: <?php echo ($index * 150); ?>ms;">
                <div class="text-5xl md:text-6xl font-bold text-accent mb-2" data-count="<?php echo $achievement['number']; ?>" data-duration="2000">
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

<!-- Team Section -->
<?php if ($teamSection): ?>
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 animate-fade-in-up">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                <?php echo htmlspecialchars($teamSection['title']); ?>
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Tim profesional dan berpengalaman yang siap membantu kesuksesan Anda
            </p>
            <div class="w-24 h-1 bg-gradient-to-r from-primary to-secondary mx-auto mt-6 rounded-full"></div>
        </div>

        <div class="text-center animate-fade-in-up animation-delay-200">
            <div class="text-lg text-gray-600 leading-relaxed max-w-4xl mx-auto">
                <?php echo nl2br(htmlspecialchars($teamSection['content'])); ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Testimonials Section -->
<?php if ($testimonials && $testimonials->num_rows > 0): ?>
<section class="py-20 bg-gradient-to-r from-gray-50 to-blue-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 animate-fade-in-up">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                Apa Kata <span class="text-gradient">Klien</span> Kami
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Testimoni dari klien yang telah merasakan manfaat layanan kami
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php 
            $delay = 0;
            while ($testimonial = $testimonials->fetch_assoc()): 
                $delay += 150;
            ?>
            <div class="bg-white rounded-xl p-8 shadow-lg hover:shadow-xl transition-all duration-500 hover:-translate-y-2 animate-fade-in-up" style="animation-delay: <?php echo $delay; ?>ms;">
                <div class="flex items-center mb-4">
                    <div class="text-yellow-400 text-lg">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="fas fa-star"></i>
                        <?php endfor; ?>
                    </div>
                </div>
                
                <blockquote class="text-gray-600 mb-6 italic leading-relaxed">
                    "<?php echo htmlspecialchars($testimonial['content']); ?>"
                </blockquote>
                
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-gradient-to-r from-primary to-secondary rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-user text-white"></i>
                    </div>
                    <div>
                        <div class="font-semibold text-gray-900">
                            <?php echo htmlspecialchars($testimonial['client_name']); ?>
                        </div>
                        <div class="text-sm text-gray-500">
                            <?php echo htmlspecialchars($testimonial['client_position']); ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-primary to-secondary text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="animate-fade-in-up">
            <h2 class="text-4xl md:text-5xl font-bold mb-6">
                Mari Berkolaborasi
            </h2>
            <p class="text-xl text-blue-100 mb-8 leading-relaxed">
                Bergabunglah dengan ribuan peneliti dan akademisi yang telah mempercayai layanan kami
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="btn-interactive bg-accent hover:bg-yellow-400 text-gray-900 px-8 py-4 rounded-lg font-bold text-lg">
                    <i class="fas fa-handshake mr-2"></i>
                    Mulai Kerjasama
                </a>
                <a href="<?php echo SITE_URL; ?>/pages/services.php" class="btn-interactive bg-white/20 hover:bg-white/30 backdrop-blur-sm text-white px-8 py-4 rounded-lg font-bold text-lg border-2 border-white/30">
                    <i class="fas fa-eye mr-2"></i>
                    Lihat Layanan
                </a>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
