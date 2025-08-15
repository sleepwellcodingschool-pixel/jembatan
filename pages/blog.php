<?php
$pageTitle = 'Blog & Berita';
include '../includes/header.php';

// Get hero settings
$heroSettings = getPageHeroSettings('blog');
$heroTitle = !empty($heroSettings['title']) ? $heroSettings['title'] : 'Blog & Berita';
$heroSubtitle = !empty($heroSettings['subtitle']) ? $heroSettings['subtitle'] : 'Informasi terkini seputar dunia publikasi ilmiah dan tips untuk peneliti';
$heroImage = $heroSettings['image'];

// Get search and category filters
$searchQuery = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$categoryFilter = isset($_GET['category']) ? sanitize($_GET['category']) : '';

// Pagination
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$postsPerPage = 9;
$offset = ($page - 1) * $postsPerPage;

// Build query with filters
$whereClause = "bp.status = 'published'";
$params = [];
$types = "";

if (!empty($searchQuery)) {
    $whereClause .= " AND (bp.title LIKE ? OR bp.content LIKE ? OR bp.excerpt LIKE ?)";
    $searchParam = "%$searchQuery%";
    $params = array_merge($params, [$searchParam, $searchParam, $searchParam]);
    $types .= "sss";
}

if (!empty($categoryFilter)) {
    $whereClause .= " AND bp.tags LIKE ?";
    $params[] = "%$categoryFilter%";
    $types .= "s";
}

// Get total count for pagination
$countSql = "SELECT COUNT(*) as total FROM blog_posts bp WHERE $whereClause";
$countStmt = $db->prepare($countSql);
if (!empty($params)) {
    $countStmt->bind_param($types, ...$params);
}
$countStmt->execute();
$totalPosts = $countStmt->get_result()->fetch_assoc()['total'];
$totalPages = ceil($totalPosts / $postsPerPage);

// Get posts
$sql = "SELECT bp.*, au.full_name as author_name 
        FROM blog_posts bp 
        LEFT JOIN admin_users au ON bp.author_id = au.id 
        WHERE $whereClause 
        ORDER BY bp.published_at DESC 
        LIMIT $offset, $postsPerPage";

$stmt = $db->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$posts = $stmt->get_result();

// Get popular tags
$tagsResult = $db->query("SELECT tags FROM blog_posts WHERE status = 'published' AND tags IS NOT NULL AND tags != ''");
$allTags = [];
while ($row = $tagsResult->fetch_assoc()) {
    $postTags = explode(',', $row['tags']);
    foreach ($postTags as $tag) {
        $tag = trim($tag);
        if (!empty($tag)) {
            $allTags[] = $tag;
        }
    }
}
$popularTags = array_slice(array_unique($allTags), 0, 10);
?>

<!-- Hero Section with Animation -->
<section class="relative bg-gradient-to-r from-primary to-secondary py-20 overflow-hidden">
    <?php if ($heroImage): ?>
    <div class="absolute inset-0">
        <img src="<?php echo htmlspecialchars($heroImage); ?>" alt="<?php echo htmlspecialchars($heroTitle); ?>" class="w-full h-full object-cover opacity-30">
    </div>
    <div class="absolute inset-0 bg-black opacity-40"></div>
    <?php endif; ?>

    <!-- Animated background elements -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-4 -right-4 w-72 h-72 bg-white opacity-10 rounded-full animate-float"></div>
        <div class="absolute top-1/2 -left-8 w-48 h-48 bg-accent opacity-20 rounded-full animate-float-delayed"></div>
        <div class="absolute bottom-10 right-1/4 w-32 h-32 bg-white opacity-15 rounded-full animate-pulse"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center text-white">
            <h1 class="text-4xl md:text-5xl font-bold mb-6 animate-fade-in-up"><?php echo htmlspecialchars($heroTitle); ?></h1>
            <p class="text-xl max-w-3xl mx-auto leading-relaxed animate-fade-in-up animation-delay-200">
                <?php echo htmlspecialchars($heroSubtitle); ?>
            </p>

            <!-- Search Bar -->
            <div class="mt-8 max-w-2xl mx-auto animate-fade-in-up animation-delay-400">
                <form method="GET" class="flex gap-4">
                    <div class="flex-1">
                        <input type="text" name="search" placeholder="Cari artikel..." 
                               value="<?php echo htmlspecialchars($searchQuery); ?>"
                               class="w-full px-6 py-4 rounded-lg text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-4 focus:ring-accent transition-all duration-300">
                    </div>
                    <button type="submit" class="bg-accent hover:bg-yellow-500 text-gray-900 px-8 py-4 rounded-lg font-semibold transition-all duration-300 hover:scale-105">
                        <i class="fas fa-search"></i>
                    </button>
                    <?php if (!empty($searchQuery) || !empty($categoryFilter)): ?>
                    <a href="<?php echo SITE_URL; ?>/pages/blog.php" class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white px-6 py-4 rounded-lg transition-all duration-300">
                        Reset
                    </a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Main Content -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-4 gap-12">
            <!-- Blog Posts -->
            <div class="lg:col-span-3">
                <?php if ($posts && $posts->num_rows > 0): ?>
                    <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-8">
                        <?php 
                        $animationDelay = 0;
                        while ($post = $posts->fetch_assoc()): 
                            $animationDelay += 100;
                        ?>
                        <article class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-500 hover:-translate-y-2 animate-fade-in-up" style="animation-delay: <?php echo $animationDelay; ?>ms;">
                            <!-- Featured Image -->
                            <div class="relative overflow-hidden group">
                                <?php if ($post['featured_image']): ?>
                                <img src="<?php echo $post['featured_image']; ?>" alt="<?php echo $post['title']; ?>" 
                                     class="w-full h-48 object-cover transition-transform duration-500 group-hover:scale-110">
                                <?php else: ?>
                                <div class="w-full h-48 bg-gradient-to-r from-primary to-secondary flex items-center justify-center">
                                    <i class="fas fa-newspaper text-white text-4xl"></i>
                                </div>
                                <?php endif; ?>
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            </div>

                            <div class="p-6">
                                <!-- Meta Info -->
                                <div class="flex items-center text-sm text-gray-500 mb-3">
                                    <i class="fas fa-calendar mr-2 text-primary"></i>
                                    <?php echo formatDate($post['published_at']); ?>
                                    <span class="mx-2">•</span>
                                    <i class="fas fa-user mr-2 text-primary"></i>
                                    <?php echo $post['author_name']; ?>
                                    <span class="mx-2">•</span>
                                    <i class="fas fa-eye mr-2 text-primary"></i>
                                    <?php echo $post['views']; ?>
                                </div>

                                <!-- Title -->
                                <h3 class="text-xl font-bold text-gray-900 mb-3 leading-tight hover:text-primary transition-colors duration-300">
                                    <a href="<?php echo SITE_URL; ?>/pages/blog-detail.php?slug=<?php echo $post['slug']; ?>">
                                        <?php echo htmlspecialchars($post['title']); ?>
                                    </a>
                                </h3>

                                <!-- Excerpt -->
                                <p class="text-gray-600 mb-4 leading-relaxed">
                                    <?php echo truncateText($post['excerpt'] ?: strip_tags($post['content']), 100); ?>
                                </p>

                                <!-- Tags -->
                                <?php if ($post['tags']): ?>
                                <div class="flex flex-wrap gap-2 mb-4">
                                    <?php 
                                    $tags = array_slice(explode(',', $post['tags']), 0, 3);
                                    foreach ($tags as $tag): 
                                        $tag = trim($tag);
                                    ?>
                                    <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded-full text-xs hover:bg-primary hover:text-white transition-colors duration-300 cursor-pointer">
                                        <?php echo $tag; ?>
                                    </span>
                                    <?php endforeach; ?>
                                </div>
                                <?php endif; ?>

                                <!-- Read More -->
                                <a href="<?php echo SITE_URL; ?>/pages/blog-detail.php?slug=<?php echo $post['slug']; ?>" 
                                   class="inline-flex items-center text-primary hover:text-secondary font-semibold group transition-colors duration-300">
                                    Baca Selengkapnya
                                    <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform duration-300"></i>
                                </a>
                            </div>
                        </article>
                        <?php endwhile; ?>
                    </div>

                    <!-- Pagination -->
                    <?php if ($totalPages > 1): ?>
                    <div class="flex justify-center mt-12 animate-fade-in-up animation-delay-600">
                        <nav class="flex space-x-2">
                            <?php if ($page > 1): ?>
                            <a href="?page=<?php echo $page-1; ?><?php echo !empty($searchQuery) ? '&search='.urlencode($searchQuery) : ''; ?><?php echo !empty($categoryFilter) ? '&category='.urlencode($categoryFilter) : ''; ?>" 
                               class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-primary hover:text-white transition-all duration-300">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                            <?php endif; ?>

                            <?php for ($i = max(1, $page-2); $i <= min($totalPages, $page+2); $i++): ?>
                            <a href="?page=<?php echo $i; ?><?php echo !empty($searchQuery) ? '&search='.urlencode($searchQuery) : ''; ?><?php echo !empty($categoryFilter) ? '&category='.urlencode($categoryFilter) : ''; ?>" 
                               class="px-4 py-2 <?php echo $i == $page ? 'bg-primary text-white' : 'bg-gray-200 text-gray-700 hover:bg-primary hover:text-white'; ?> rounded-lg transition-all duration-300">
                                <?php echo $i; ?>
                            </a>
                            <?php endfor; ?>

                            <?php if ($page < $totalPages): ?>
                            <a href="?page=<?php echo $page+1; ?><?php echo !empty($searchQuery) ? '&search='.urlencode($searchQuery) : ''; ?><?php echo !empty($categoryFilter) ? '&category='.urlencode($categoryFilter) : ''; ?>" 
                               class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-primary hover:text-white transition-all duration-300">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                            <?php endif; ?>
                        </nav>
                    </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="text-center py-20 animate-fade-in">
                        <i class="fas fa-search text-6xl text-gray-300 mb-4"></i>
                        <h3 class="text-2xl font-semibold text-gray-600 mb-2">
                            <?php echo !empty($searchQuery) || !empty($categoryFilter) ? 'Tidak Ada Hasil' : 'Belum Ada Artikel'; ?>
                        </h3>
                        <p class="text-gray-500 mb-6">
                            <?php echo !empty($searchQuery) || !empty($categoryFilter) ? 'Coba kata kunci lain atau hapus filter.' : 'Artikel akan segera ditambahkan.'; ?>
                        </p>
                        <?php if (!empty($searchQuery) || !empty($categoryFilter)): ?>
                        <a href="<?php echo SITE_URL; ?>/pages/blog.php" class="bg-primary hover:bg-secondary text-white px-6 py-3 rounded-lg transition-all duration-300">
                            Lihat Semua Artikel
                        </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <!-- Popular Tags -->
                <?php if (!empty($popularTags)): ?>
                <div class="bg-white rounded-xl shadow-lg p-6 mb-8 animate-fade-in-up animation-delay-300">
                    <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-tags text-primary mr-2"></i>
                        Tag Populer
                    </h3>
                    <div class="flex flex-wrap gap-2">
                        <?php foreach ($popularTags as $tag): ?>
                        <a href="?category=<?php echo urlencode($tag); ?>" 
                           class="bg-gray-100 hover:bg-primary hover:text-white text-gray-600 px-3 py-2 rounded-lg text-sm transition-all duration-300 hover:scale-105">
                            <?php echo htmlspecialchars($tag); ?>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Newsletter Signup -->
                <div class="bg-gradient-to-r from-primary to-secondary text-white rounded-xl p-6 animate-fade-in-up animation-delay-400">
                    <h3 class="text-xl font-bold mb-4 flex items-center">
                        <i class="fas fa-envelope text-accent mr-2"></i>
                        Newsletter
                    </h3>
                    <p class="text-blue-100 mb-4">
                        Dapatkan artikel terbaru langsung ke email Anda
                    </p>
                    <form class="space-y-3" id="sidebar-newsletter">
                        <input type="email" placeholder="Email Anda" required
                               class="w-full px-4 py-3 rounded-lg text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-accent">
                        <button type="submit" class="w-full bg-accent hover:bg-yellow-500 text-gray-900 py-3 rounded-lg font-semibold transition-all duration-300 hover:scale-105">
                            Subscribe
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Newsletter subscription
document.getElementById('sidebar-newsletter').addEventListener('submit', async function(e) {
    e.preventDefault();
    const email = this.querySelector('input[type="email"]').value;

    try {
        const response = await fetch('../api/newsletter.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'email=' + encodeURIComponent(email)
        });

        const result = await response.json();

        if (result.success) {
            alert('Terima kasih! Anda berhasil subscribe newsletter.');
            this.reset();
        } else {
            alert('Gagal subscribe: ' + result.message);
        }
    } catch (error) {
        alert('Terjadi kesalahan. Silakan coba lagi.');
    }
});
</script>

<?php include '../includes/footer.php'; ?>