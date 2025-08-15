
<!-- Sidebar -->
<nav id="sidebar" class="sidebar">
    <!-- Brand -->
    <div class="sidebar-brand">
        <div class="d-flex align-items-center">
            <div class="brand-icon">
                <i class="fas fa-times-circle"></i>
            </div>
            <span class="brand-text">Gentelella Alela!</span>
        </div>
    </div>

    <!-- User Profile -->
    <div class="sidebar-profile">
        <div class="d-flex align-items-center p-3">
            <div class="profile-avatar">
                <img src="../assets/images/user-avatar.jpg" alt="User" class="rounded-circle" style="width: 40px; height: 40px;" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGNpcmNsZSBjeD0iMjAiIGN5PSIyMCIgcj0iMjAiIGZpbGw9IiM2Q0FDRTQiLz4KPHN2ZyB4PSI4IiB5PSI4IiB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0id2hpdGUiPgo8cGF0aCBkPSJNMTIgMTJjMi4yMSAwIDQtMS43OSA0LTRzLTEuNzktNC00LTQtNCAxLjc5LTQgNCAxLjc5IDQgNCA0em0wIDJjLTIuNjcgMC04IDEuMzQtOCA0djJoMTZ2LTJjMC0yLjY2LTUuMzMtNC04LTR6Ii8+Cjwvc3ZnPgo8L3N2Zz4K';">
            </div>
            <div class="profile-info ms-3">
                <div class="profile-greeting">Welcome,</div>
                <div class="profile-name"><?php echo $_SESSION['admin_name'] ?? 'Admin'; ?></div>
            </div>
        </div>
    </div>

    <!-- Navigation Menu -->
    <div class="sidebar-menu">
        <!-- General Section -->
        <div class="menu-section">
            <div class="menu-section-title">GENERAL</div>
            
            <!-- Home/Dashboard -->
            <div class="menu-item dropdown">
                <a href="dashboard.php" class="menu-link <?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active' : ''; ?>">
                    <i class="fas fa-home menu-icon"></i>
                    <span class="menu-text">Home</span>
                    <i class="fas fa-chevron-down dropdown-icon"></i>
                </a>
                <div class="submenu">
                    <a href="dashboard.php" class="submenu-link">Dashboard</a>
                    <a href="dashboard.php?view=analytics" class="submenu-link">Dashboard2</a>
                    <a href="dashboard.php?view=stats" class="submenu-link">Dashboard3</a>
                </div>
            </div>

            <!-- Forms -->
            <div class="menu-item dropdown">
                <a href="#" class="menu-link">
                    <i class="fas fa-edit menu-icon"></i>
                    <span class="menu-text">Forms</span>
                    <i class="fas fa-chevron-down dropdown-icon"></i>
                </a>
                <div class="submenu">
                    <a href="inquiries.php" class="submenu-link <?php echo (basename($_SERVER['PHP_SELF']) == 'inquiries.php') ? 'active' : ''; ?>">Contact Inquiries</a>
                    <a href="newsletter.php" class="submenu-link <?php echo (basename($_SERVER['PHP_SELF']) == 'newsletter.php') ? 'active' : ''; ?>">Newsletter</a>
                    <a href="testimonials.php" class="submenu-link <?php echo (basename($_SERVER['PHP_SELF']) == 'testimonials.php') ? 'active' : ''; ?>">Testimonials</a>
                </div>
            </div>

            <!-- UI Elements -->
            <div class="menu-item dropdown">
                <a href="#" class="menu-link">
                    <i class="fas fa-laptop menu-icon"></i>
                    <span class="menu-text">UI Elements</span>
                    <i class="fas fa-chevron-down dropdown-icon"></i>
                </a>
                <div class="submenu">
                    <a href="content.php" class="submenu-link <?php echo (basename($_SERVER['PHP_SELF']) == 'content.php') ? 'active' : ''; ?>">Content Sections</a>
                    <a href="hero-settings.php" class="submenu-link <?php echo (basename($_SERVER['PHP_SELF']) == 'hero-settings.php') ? 'active' : ''; ?>">Hero Settings</a>
                    <a href="page-hero-settings.php" class="submenu-link <?php echo (basename($_SERVER['PHP_SELF']) == 'page-hero-settings.php') ? 'active' : ''; ?>">Page Hero Settings</a>
                    <a href="sections-settings.php" class="submenu-link <?php echo (basename($_SERVER['PHP_SELF']) == 'sections-settings.php') ? 'active' : ''; ?>">Sections Settings</a>
                </div>
            </div>

            <!-- Tables -->
            <div class="menu-item dropdown">
                <a href="#" class="menu-link">
                    <i class="fas fa-table menu-icon"></i>
                    <span class="menu-text">Tables</span>
                    <i class="fas fa-chevron-down dropdown-icon"></i>
                </a>
                <div class="submenu">
                    <a href="blog.php" class="submenu-link <?php echo (basename($_SERVER['PHP_SELF']) == 'blog.php') ? 'active' : ''; ?>">Blog Posts</a>
                    <a href="services-settings.php" class="submenu-link <?php echo (basename($_SERVER['PHP_SELF']) == 'services-settings.php') ? 'active' : ''; ?>">Services</a>
                    <a href="media.php" class="submenu-link <?php echo (basename($_SERVER['PHP_SELF']) == 'media.php') ? 'active' : ''; ?>">Media Library</a>
                </div>
            </div>

            <!-- Data Presentation -->
            <div class="menu-item dropdown">
                <a href="#" class="menu-link">
                    <i class="fas fa-chart-bar menu-icon"></i>
                    <span class="menu-text">Data Presentation</span>
                    <i class="fas fa-chevron-down dropdown-icon"></i>
                </a>
                <div class="submenu">
                    <a href="dashboard.php?view=reports" class="submenu-link">Reports</a>
                    <a href="dashboard.php?view=analytics" class="submenu-link">Analytics</a>
                    <a href="dashboard.php?view=charts" class="submenu-link">Charts</a>
                </div>
            </div>

            <!-- Layouts -->
            <div class="menu-item">
                <a href="settings.php" class="menu-link <?php echo (basename($_SERVER['PHP_SELF']) == 'settings.php') ? 'active' : ''; ?>">
                    <i class="fas fa-file menu-icon"></i>
                    <span class="menu-text">Layouts</span>
                </a>
            </div>
        </div>

        <!-- Live On Section -->
        <div class="menu-section">
            <div class="menu-section-title">LIVE ON</div>
            
            <!-- Additional Pages -->
            <div class="menu-item dropdown">
                <a href="#" class="menu-link">
                    <i class="fas fa-bug menu-icon"></i>
                    <span class="menu-text">Additional Pages</span>
                    <i class="fas fa-chevron-down dropdown-icon"></i>
                </a>
                <div class="submenu">
                    <a href="operating-hours.php" class="submenu-link <?php echo (basename($_SERVER['PHP_SELF']) == 'operating-hours.php') ? 'active' : ''; ?>">Operating Hours</a>
                    <a href="map-settings.php" class="submenu-link <?php echo (basename($_SERVER['PHP_SELF']) == 'map-settings.php') ? 'active' : ''; ?>">Map Settings</a>
                    <a href="chat.php" class="submenu-link <?php echo (basename($_SERVER['PHP_SELF']) == 'chat.php') ? 'active' : ''; ?>">Live Chat</a>
                </div>
            </div>

            <!-- Extras -->
            <div class="menu-item dropdown">
                <a href="#" class="menu-link">
                    <i class="fas fa-folder menu-icon"></i>
                    <span class="menu-text">Extras</span>
                    <i class="fas fa-chevron-down dropdown-icon"></i>
                </a>
                <div class="submenu">
                    <a href="settings.php?tab=general" class="submenu-link">General Settings</a>
                    <a href="settings.php?tab=contact" class="submenu-link">Contact Settings</a>
                    <a href="settings.php?tab=social" class="submenu-link">Social Media</a>
                </div>
            </div>

            <!-- Multilevel Menu -->
            <div class="menu-item dropdown">
                <a href="#" class="menu-link">
                    <i class="fas fa-sitemap menu-icon"></i>
                    <span class="menu-text">Multilevel Menu</span>
                    <i class="fas fa-chevron-down dropdown-icon"></i>
                </a>
                <div class="submenu">
                    <a href="#" class="submenu-link">Level One</a>
                    <a href="#" class="submenu-link">Level Two</a>
                    <a href="#" class="submenu-link">Level Three</a>
                </div>
            </div>

            <!-- Landing Page -->
            <div class="menu-item">
                <a href="../index.php" target="_blank" class="menu-link">
                    <i class="fas fa-laptop-code menu-icon"></i>
                    <span class="menu-text">Landing Page</span>
                    <span class="menu-badge badge-success">Coming Soon</span>
                </a>
            </div>
        </div>
    </div>
</nav>

<script>
// Sidebar dropdown functionality
document.addEventListener('DOMContentLoaded', function() {
    const dropdownItems = document.querySelectorAll('.menu-item.dropdown .menu-link');
    
    dropdownItems.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            const parent = this.parentElement;
            const submenu = parent.querySelector('.submenu');
            const dropdownIcon = this.querySelector('.dropdown-icon');
            
            // Close other dropdowns
            document.querySelectorAll('.menu-item.dropdown').forEach(dropdown => {
                if (dropdown !== parent) {
                    dropdown.classList.remove('active');
                    dropdown.querySelector('.submenu').style.display = 'none';
                    dropdown.querySelector('.dropdown-icon').classList.remove('rotated');
                }
            });
            
            // Toggle current dropdown
            parent.classList.toggle('active');
            if (submenu.style.display === 'block') {
                submenu.style.display = 'none';
                dropdownIcon.classList.remove('rotated');
            } else {
                submenu.style.display = 'block';
                dropdownIcon.classList.add('rotated');
            }
        });
    });
});
</script>
