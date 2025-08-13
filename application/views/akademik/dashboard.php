<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Akademik - Sistem Manajemen Sekolah</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/dashboard.css">
  
</head>
<body>
    <div class="dashboard-layout">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-brand">
                    <i class="fas fa-graduation-cap"></i>
                    <div>
                        <div>SMA AKADEMIK</div>
                        <div class="sidebar-subtitle">Sistem Manajemen</div>
                    </div>
                </div>
            </div>
            
            <nav class="sidebar-nav">
                <div class="nav-section">Dashboard</div>
                <div class="nav-item">
                    <a href="#" class="nav-link active">
                        <i class="fas fa-home"></i>
                        <span>Beranda</span>
                    </a>
                </div>
                
                <div class="nav-section">Data Master</div>
                <div class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="fas fa-users"></i>
                        <span>Data Siswa</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="fas fa-chalkboard-teacher"></i>
                        <span>Data Guru</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="fas fa-door-open"></i>
                        <span>Data Kelas</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="fas fa-book"></i>
                        <span>Mata Pelajaran</span>
                    </a>
                </div>
                
                <div class="nav-section">Akademik</div>
                <div class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="fas fa-chart-line"></i>
                        <span>Nilai Siswa</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="fas fa-calendar-check"></i>
                        <span>Absensi</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Jadwal Pelajaran</span>
                    </a>
                </div>
                
                <div class="nav-section">Laporan</div>
                <div class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="fas fa-file-alt"></i>
                        <span>Rapor Siswa</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="fas fa-chart-bar"></i>
                        <span>Statistik</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="fas fa-download"></i>
                        <span>Export Data</span>
                    </a>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Header -->
            <header class="top-header">
                <div class="header-left">
                    <button class="btn btn-outline btn-sm mobile-menu-toggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <nav class="breadcrumb">
                        <div class="breadcrumb-item">
                            <i class="fas fa-home"></i>
                            Dashboard
                        </div>
                        <div class="breadcrumb-item active">
                            Akademik
                        </div>
                    </nav>
                </div>
                
                <div class="header-right">
                    <div class="search-box">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" class="search-input" placeholder="Cari siswa, guru, atau kelas...">
                    </div>
                    
                    <div class="notification-bell">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge"></span>
                    </div>
                    
                    <div class="user-menu">
                        <div class="user-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="user-info">
                            <div class="user-name">Administrator</div>
                            <div class="user-role">Super Admin</div>
                        </div>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                </div>
            </header>

            <!-- Content Container -->
            <div class="content-container">
                <!-- Page Header -->
                <div class="page-header">
                    <div class="page-title">
                        <h1>
                            <i class="fas fa-tachometer-alt"></i>
                            Dashboard Akademik
                        </h1>
                        <div class="page-actions">
                            <a href="<?= site_url('akademik/tambah_user'); ?>" class="btn btn-secondary">
                                <i class="fas fa-user-plus"></i>
                                Tambah User
                            </a>
                            <a href="<?= site_url('auth/logout'); ?>" class="btn btn-secondary">
                                <i class="fas fa-sign-out-alt"></i>
                                Logout
                            </a>
                        </div>
                    </div>
                    <p class="page-subtitle">
                        Sistem Manajemen Data Siswa dan Nilai - Dashboard Utama
                    </p>
                </div>

                <!-- Alert Messages -->
                <?php if ($this->session->flashdata('message')): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <span><?= $this->session->flashdata('message'); ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        <span><?= $this->session->flashdata('error'); ?></span>
                    </div>
                <?php endif; ?>

                <!-- Main Statistics Cards -->
                <div class="stats-grid">
                    <div class="stat-card primary">
                        <div class="stat-header">
                            <div class="stat-content">
                                <div class="stat-number"><?= isset($total_siswa) ? $total_siswa : 0; ?></div>
                                <div class="stat-label">Total Siswa</div>
                                <div class="stat-trend up">
                                    <i class="fas fa-arrow-up"></i>
                                    +12% dari bulan lalu
                                </div>
                            </div>
                            <div class="stat-icon primary">
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                    </div>

                    <div class="stat-card success">
                        <div class="stat-header">
                            <div class="stat-content">
                                <div class="stat-number"><?= isset($siswa_aktif) ? $siswa_aktif : 0; ?></div>
                                <div class="stat-label">Siswa Aktif</div>
                                <div class="stat-trend up">
                                    <i class="fas fa-arrow-up"></i>
                                    +5% minggu ini
                                </div>
                            </div>
                            <div class="stat-icon success">
                                <i class="fas fa-user-graduate"></i>
                            </div>
                        </div>
                    </div>

                    <div class="stat-card warning">
                        <div class="stat-header">
                            <div class="stat-content">
                                <div class="stat-number"><?= isset($total_mapel) ? $total_mapel : 0; ?></div>
                                <div class="stat-label">Mata Pelajaran</div>
                                <div class="stat-trend">
                                    <i class="fas fa-minus"></i>
                                    Stabil
                                </div>
                            </div>
                            <div class="stat-icon warning">
                                <i class="fas fa-book"></i>
                            </div>
                        </div>
                    </div>

                    <div class="stat-card info">
                        <div class="stat-header">
                            <div class="stat-content">
                                <div class="stat-number"><?= isset($total_nilai) ? $total_nilai : 0; ?></div>
                                <div class="stat-label">Total Nilai</div>
                                <div class="stat-trend up">
                                    <i class="fas fa-arrow-up"></i>
                                    +25% bulan ini
                                </div>
                            </div>
                            <div class="stat-icon info">
                                <i class="fas fa-chart-line"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Stats Row -->
                <div class="quick-stats">
                    <div class="quick-stat-card primary">
                        <div class="quick-stat-number">24</div>
                        <div class="quick-stat-label">Siswa Baru</div>
                    </div>
                    <div class="quick-stat-card success">
                        <div class="quick-stat-number">98%</div>
                        <div class="quick-stat-label">Tingkat Kehadiran</div>
                    </div>
                    <div class="quick-stat-card warning">
                        <div class="quick-stat-number">8.5</div>
                        <div class="quick-stat-label">Rata-rata Nilai</div>
                    </div>
                    <div class="quick-stat-card info">
                        <div class="quick-stat-number">15</div>
                        <div class="quick-stat-label">Kelas Aktif</div>
                    </div>
                </div>

                <!-- Students Data Table -->
                <div class="data-section">
                    <div class="section-header">
                        <h2 class="section-title">
                            <i class="fas fa-users"></i>
                            Data Siswa Terbaru
                        </h2>
                        <div class="section-actions">
                            <div class="filter-group">
                                <select class="filter-select">
                                    <option value="">Semua Kelas</option>
                                    <option value="10">Kelas 10</option>
                                    <option value="11">Kelas 11</option>
                                    <option value="12">Kelas 12</option>
                                </select>
                                <select class="filter-select">
                                    <option value="">Semua Status</option>
                                    <option value="aktif">Aktif</option>
                                    <option value="tidak-aktif">Tidak Aktif</option>
                                </select>
                            </div>
                            <a href="<?= site_url('siswa/tambah'); ?>" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus"></i>
                                Tambah Siswa
                            </a>
                        </div>
                    </div>

                    <div class="table-container">
                        <div class="table-wrapper">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>
                                            <input type="checkbox" id="selectAll">
                                        </th>
                                        <th>NIS</th>
                                        <th>Nama Siswa</th>
                                        <th>Kelas</th>
                                        <th>Tanggal Daftar</th>
                                        <th>Total Nilai</th>
                                        <th>Rata-rata</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (isset($siswa_detail) && !empty($siswa_detail)): ?>
                                        <?php foreach ($siswa_detail as $siswa): ?>
                                            <tr>
                                                <td>
                                                    <input type="checkbox" class="row-select" value="<?= $siswa->nis; ?>">
                                                </td>
                                                <td>
                                                    <strong><?= htmlspecialchars($siswa->nis); ?></strong>
                                                </td>
                                                <td>
                                                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                                                        <div class="user-avatar" style="width: 32px; height: 32px; font-size: 0.7rem;">
                                                            <?= strtoupper(substr($siswa->name, 0, 2)); ?>
                                                        </div>
                                                        <div>
                                                            <div style="font-weight: 600;"><?= htmlspecialchars($siswa->name); ?></div>
                                                            <div style="font-size: 0.8rem; color: var(--text-secondary);">Siswa</div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="status-badge" style="background: var(--info-light); color: var(--info-color);">
                                                        <?= isset($siswa->kelas) ? $siswa->kelas : 'X-1'; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <i class="fas fa-calendar-alt" style="color: var(--text-secondary); margin-right: 0.5rem;"></i>
                                                    <?= isset($siswa->tanggal_daftar) ? date('d M Y', strtotime($siswa->tanggal_daftar)) : date('d M Y'); ?>
                                                </td>
                                                <td>
                                                    <span style="font-weight: 600; color: var(--primary-color);">
                                                        <?= $siswa->total_nilai; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?php 
                                                    $average = $siswa->total_nilai > 0 ? round($siswa->total_nilai / 5, 1) : 0;
                                                    $color = $average >= 8 ? 'var(--success-color)' : ($average >= 7 ? 'var(--warning-color)' : 'var(--danger-color)');
                                                    ?>
                                                    <span style="font-weight: 600; color: <?= $color; ?>;">
                                                        <?= $average; ?>
                                                    </span>
                                                </td>
                                                <!-- <td>
                                                    <span class="status-badge <?= ($siswa->status == 'Aktif') ? 'status-aktif' : 'status-tidak-aktif'; ?>">
                                                        <i class="fas fa-circle" style="font-size: 0.5rem;"></i>
                                                        <?= $siswa->status; ?>
                                                    </span>
                                                </td> -->
                                                <td>
                                                    <div class="action-buttons">
                                                        <a href="<?= site_url('akademik/view_siswa/' . $siswa->nis); ?>" 
                                                           class="btn btn-info btn-sm" 
                                                           title="Lihat Detail">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                        <a href="<?= site_url('akademik/edit_siswa/' . $siswa->nis); ?>" 
                                                           class="btn btn-warning btn-sm" 
                                                           title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <button class="btn btn-danger btn-sm" 
                                                                title="Hapus"
                                                                onclick="confirmDelete('<?= $siswa->nis; ?>', '<?= $siswa->name; ?>')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="9">
                                                <div class="empty-state">
                                                    <i class="fas fa-users"></i>
                                                    <h3>Belum Ada Data Siswa</h3>
                                                    <p>Mulai dengan menambahkan siswa pertama ke sistem.</p>
                                                    <a href="<?= site_url('siswa/tambah'); ?>" class="btn btn-primary" style="margin-top: 1rem;">
                                                        <i class="fas fa-plus"></i>
                                                        Tambah Siswa Pertama
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Table Footer with Pagination -->
                        <?php if (isset($siswa_detail) && !empty($siswa_detail)): ?>
                        <div style="padding: 1rem 2rem; border-top: 1px solid var(--border-color); display: flex; justify-content: between; align-items: center; background: var(--secondary-light);">
                            <div style="color: var(--text-secondary); font-size: 0.9rem;">
                                Menampilkan <?= count($siswa_detail); ?> dari <?= isset($total_siswa) ? $total_siswa : count($siswa_detail); ?> siswa
                            </div>
                            <div style="display: flex; gap: 0.5rem;">
                                <button class="btn btn-outline btn-sm">
                                    <i class="fas fa-chevron-left"></i>
                                    Sebelumnya
                                </button>
                                <button class="btn btn-primary btn-sm">1</button>
                                <button class="btn btn-outline btn-sm">2</button>
                                <button class="btn btn-outline btn-sm">3</button>
                                <button class="btn btn-outline btn-sm">
                                    Selanjutnya
                                    <i class="fas fa-chevron-right"></i>
                                </button>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Recent Activities Section -->
                <div class="data-section">
                    <div class="section-header">
                        <h2 class="section-title">
                            <i class="fas fa-clock"></i>
                            Aktivitas Terbaru
                        </h2>
                        <div class="section-actions">
                            <button class="btn btn-outline btn-sm">
                                <i class="fas fa-refresh"></i>
                                Refresh
                            </button>
                        </div>
                    </div>
                    
                    <div style="padding: 2rem;">
                        <div style="display: flex; flex-direction: column; gap: 1rem;">
                            <div style="display: flex; align-items: center; gap: 1rem; padding: 1rem; background: var(--secondary-light); border-radius: var(--radius); border-left: 4px solid var(--success-color);">
                                <div style="width: 40px; height: 40px; background: var(--success-color); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white;">
                                    <i class="fas fa-user-plus"></i>
                                </div>
                                <div style="flex: 1;">
                                    <div style="font-weight: 600;">Siswa baru ditambahkan</div>
                                    <div style="font-size: 0.9rem; color: var(--text-secondary);">Ahmad Rizki telah didaftarkan ke kelas X-1</div>
                                </div>
                                <div style="font-size: 0.8rem; color: var(--text-secondary);">
                                    2 jam yang lalu
                                </div>
                            </div>
                            
                            <div style="display: flex; align-items: center; gap: 1rem; padding: 1rem; background: var(--secondary-light); border-radius: var(--radius); border-left: 4px solid var(--info-color);">
                                <div style="width: 40px; height: 40px; background: var(--info-color); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white;">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                                <div style="flex: 1;">
                                    <div style="font-weight: 600;">Nilai ujian diupdate</div>
                                    <div style="font-size: 0.9rem; color: var(--text-secondary);">Mata pelajaran Matematika untuk kelas XI-2</div>
                                </div>
                                <div style="font-size: 0.8rem; color: var(--text-secondary);">
                                    5 jam yang lalu
                                </div>
                            </div>
                            
                            <div style="display: flex; align-items: center; gap: 1rem; padding: 1rem; background: var(--secondary-light); border-radius: var(--radius); border-left: 4px solid var(--warning-color);">
                                <div style="width: 40px; height: 40px; background: var(--warning-color); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white;">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </div>
                                <div style="flex: 1;">
                                    <div style="font-weight: 600;">Reminder backup data</div>
                                    <div style="font-size: 0.9rem; color: var(--text-secondary);">Lakukan backup data sistem secara berkala</div>
                                </div>
                                <div style="font-size: 0.8rem; color: var(--text-secondary);">
                                    1 hari yang lalu
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- JavaScript -->
    <script>
        // Mobile menu toggle
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
            const sidebar = document.querySelector('.sidebar');
            
            if (mobileMenuToggle) {
                mobileMenuToggle.addEventListener('click', function() {
                    sidebar.classList.toggle('open');
                });
            }
            
            // Select all checkbox functionality
            const selectAllCheckbox = document.getElementById('selectAll');
            const rowCheckboxes = document.querySelectorAll('.row-select');
            
            if (selectAllCheckbox) {
                selectAllCheckbox.addEventListener('change', function() {
                    rowCheckboxes.forEach(checkbox => {
                        checkbox.checked = this.checked;
                    });
                });
            }
            
            // Search functionality
            const searchInput = document.querySelector('.search-input');
            if (searchInput) {
                searchInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        // Implement search functionality
                        console.log('Searching for:', this.value);
                    }
                });
            }
        });
        
        // Confirm delete function
        function confirmDelete(nis, name) {
            if (confirm(`Apakah Anda yakin ingin menghapus siswa ${name} (${nis})?`)) {
                // Implement delete functionality
                window.location.href = `<?= site_url('akademik/delete_siswa/'); ?>${nis}`;
            }
        }
        
        // Auto hide alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.opacity = '0';
                    alert.style.transform = 'translateY(-20px)';
                    setTimeout(() => {
                        alert.remove();
                    }, 300);
                }, 5000);
            });
        });
    </script>
</body>
</html>