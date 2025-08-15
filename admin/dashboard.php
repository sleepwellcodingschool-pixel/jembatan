
<?php
require_once '../config/config.php';
requireLogin();

// Get statistics
$totalPosts = $db->query("SELECT COUNT(*) as count FROM blog_posts")->fetch_assoc()['count'];
$publishedPosts = $db->query("SELECT COUNT(*) as count FROM blog_posts WHERE status = 'published'")->fetch_assoc()['count'];
$totalInquiries = $db->query("SELECT COUNT(*) as count FROM contact_inquiries")->fetch_assoc()['count'];
$newInquiries = $db->query("SELECT COUNT(*) as count FROM contact_inquiries WHERE status = 'new'")->fetch_assoc()['count'];
$totalTestimonials = $db->query("SELECT COUNT(*) as count FROM testimonials WHERE is_active = 1")->fetch_assoc()['count'];
$totalSubscribers = $db->query("SELECT COUNT(*) as count FROM newsletter_subscribers WHERE status = 'active'")->fetch_assoc()['count'];

// Get recent activities
$recentPosts = $db->query("SELECT * FROM blog_posts ORDER BY created_at DESC LIMIT 5");
$recentInquiries = $db->query("SELECT * FROM contact_inquiries ORDER BY created_at DESC LIMIT 5");

$pageTitle = 'Dashboard';
include 'includes/header.php';
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
        <p class="text-muted mt-1">Selamat datang kembali, <?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?>!</p>
    </div>
    <a href="blog.php" class="btn btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50 me-2"></i>
        Buat Artikel Baru
    </a>
</div>

<!-- Content Row -->
<div class="row">
    <!-- Card 1: Total Artikel -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-start border-start-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col me-2">
                        <div class="text-xs fw-bold text-primary text-uppercase mb-1">Total Artikel</div>
                        <div class="h5 mb-0 fw-bold text-gray-800"><?php echo $totalPosts; ?></div>
                        <small class="text-muted"><?php echo $publishedPosts; ?> dipublikasikan</small>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-newspaper fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Card 2: Pesan Masuk -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-start border-start-danger shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col me-2">
                        <div class="text-xs fw-bold text-danger text-uppercase mb-1">Pesan Masuk</div>
                        <div class="h5 mb-0 fw-bold text-gray-800"><?php echo $totalInquiries; ?></div>
                        <small class="text-danger"><?php echo $newInquiries; ?> pesan baru</small>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-envelope-open-text fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Card 3: Testimoni -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-start border-start-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col me-2">
                        <div class="text-xs fw-bold text-warning text-uppercase mb-1">Testimoni Aktif</div>
                        <div class="h5 mb-0 fw-bold text-gray-800"><?php echo $totalTestimonials; ?></div>
                        <small class="text-muted">Ditampilkan di web</small>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-star fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Card 4: Subscribers -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-start border-start-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col me-2">
                        <div class="text-xs fw-bold text-success text-uppercase mb-1">Subscribers</div>
                        <div class="h5 mb-0 fw-bold text-gray-800"><?php echo $totalSubscribers; ?></div>
                        <small class="text-muted">Newsletter aktif</small>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Content Row -->
<div class="row">
    <!-- Area Chart -->
    <div class="col-xl-8 col-lg-7">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 fw-bold text-primary">Analitik Pengunjung</h6>
            </div>
            <div class="card-body">
                <div class="chart-area" style="height: 320px;">
                    <div class="h-100 d-flex align-items-center justify-content-center">
                        <div class="text-center">
                            <i class="fas fa-chart-area fa-3x text-gray-300 mb-3"></i>
                            <p class="text-muted">Data grafik akan ditampilkan di sini</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Inquiries -->
    <div class="col-xl-4 col-lg-5">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 fw-bold text-primary">Pesan Terbaru</h6>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <?php if ($recentInquiries && $recentInquiries->num_rows > 0): ?>
                        <?php while ($inquiry = $recentInquiries->fetch_assoc()): ?>
                        <a href="inquiries.php?view=<?php echo $inquiry['id']; ?>" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1 text-dark"><?php echo htmlspecialchars($inquiry['name']); ?></h6>
                                <small class="text-muted"><?php echo timeAgo($inquiry['created_at']); ?></small>
                            </div>
                            <p class="mb-1 text-truncate"><?php echo htmlspecialchars($inquiry['subject'] ?: 'Tanpa subjek'); ?></p>
                        </a>
                        <?php endwhile; ?>
                        <a href="inquiries.php" class="list-group-item list-group-item-action text-center text-primary">Lihat Semua Pesan</a>
                    <?php else: ?>
                        <div class="text-center p-5 text-muted">
                            <i class="fas fa-envelope-open fa-3x mb-3 text-gray-300"></i>
                            <p>Belum ada pesan masuk</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Posts Table -->
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 fw-bold text-primary">Artikel Terbaru</h6>
        <a href="blog.php" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($recentPosts && $recentPosts->num_rows > 0): ?>
                        <?php while ($post = $recentPosts->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($post['title']); ?></td>
                            <td>
                                <span class="badge <?php echo $post['status'] == 'published' ? 'bg-success' : 'bg-warning'; ?>">
                                    <?php echo ucfirst($post['status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('d M Y', strtotime($post['created_at'])); ?></td>
                            <td>
                                <a href="blog.php?edit=<?php echo $post['id']; ?>" class="btn btn-sm btn-info">Edit</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">
                                <i class="fas fa-newspaper fa-3x mb-3 text-gray-300"></i>
                                <p>Belum ada artikel yang dibuat.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
