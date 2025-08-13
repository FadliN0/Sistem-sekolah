<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Siswa - Dashboard Akademik</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            color: #2d3748;
            line-height: 1.6;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .header-content {
            max-width: 800px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-title h1 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .header-title p {
            opacity: 0.9;
            font-size: 1rem;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
            font-size: 0.9rem;
        }

        .btn-primary {
            background: #4f46e5;
            color: white;
        }

        .btn-primary:hover {
            background: #4338ca;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: #6b7280;
            color: white;
        }

        .btn-secondary:hover {
            background: #4b5563;
        }

        .btn-success {
            background: #10b981;
            color: white;
        }

        .btn-success:hover {
            background: #059669;
        }

        .btn-danger {
            background: #ef4444;
            color: white;
        }

        .btn-danger:hover {
            background: #dc2626;
        }

        /* Alert Messages */
        .alert {
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border-left: 4px solid #10b981;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border-left: 4px solid #ef4444;
        }

        .alert-warning {
            background: #fef3c7;
            color: #92400e;
            border-left: 4px solid #f59e0b;
        }

        /* Form Styles */
        .form-card {
            background: white;
            padding: 2.5rem;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #374151;
        }

        .form-label.required::after {
            content: " *";
            color: #ef4444;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .form-control:invalid {
            border-color: #ef4444;
        }

        .form-control:disabled {
            background-color: #f3f4f6;
            color: #6b7280;
            cursor: not-allowed;
        }

        .form-select {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 0.5rem center;
            background-repeat: no-repeat;
            background-size: 1.5em 1.5em;
            padding-right: 2.5rem;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
        }

        .form-text {
            font-size: 0.85rem;
            color: #6b7280;
            margin-top: 0.25rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #e5e7eb;
        }

        /* Status Badge */
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 1rem;
            display: inline-block;
        }

        .status-aktif {
            background: #d1fae5;
            color: #065f46;
        }

        .status-tidak-aktif {
            background: #fee2e2;
            color: #991b1b;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                text-align: center;
                gap: 1rem;
            }

            .form-card {
                padding: 1.5rem;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .form-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <div class="header-title">
                <h1><i class="fas fa-user-edit"></i> Edit Data Siswa</h1>
                <p>Perbarui Informasi Siswa</p>
            </div>
            <div>
                <a href="<?= site_url('akademik/view_siswa/' . (isset($siswa->nis) ? $siswa->nis : '')); ?>" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="container">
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

        <!-- Form Card -->
        <div class="form-card">
            <!-- Status Badge -->
            <div style="margin-bottom: 2rem;">
                <span class="status-badge <?= (isset($siswa->status) && $siswa->status == 'aktif') ? 'status-aktif' : 'status-tidak-aktif'; ?>">
                    Status: <?= isset($siswa->status) ? ucfirst($siswa->status) : 'Tidak Aktif'; ?>
                </span>
            </div>

            <form action="<?= site_url('siswa/edit_proses'); ?>" method="POST" id="formEditSiswa">
                <!-- Hidden field untuk NIS -->
                <input type="hidden" name="nis_lama" value="<?= isset($siswa->nis) ? htmlspecialchars($siswa->nis) : ''; ?>">
                
                <!-- Data Pribadi -->
                <h3 style="color: #374151; margin-bottom: 1.5rem; padding-bottom: 0.5rem; border-bottom: 2px solid #e5e7eb;">
                    <i class="fas fa-user"></i> Data Pribadi
                </h3>

                <div class="form-row">
                    <div class="form-group">
                        <label for="nis" class="form-label required">NIS (Nomor Induk Siswa)</label>
                        <input type="text" 
                               id="nis" 
                               name="nis" 
                               class="form-control" 
                               value="<?= isset($siswa->nis) ? htmlspecialchars($siswa->nis) : ''; ?>"
                               required
                               maxlength="10"
                               disabled>
                        <div class="form-text">NIS tidak dapat diubah setelah siswa terdaftar</div>
                    </div>

                    <div class="form-group">
                        <label for="name" class="form-label required">Nama Lengkap</label>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               class="form-control" 
                               value="<?= isset($siswa->name) ? htmlspecialchars($siswa->name) : ''; ?>"
                               placeholder="Masukkan nama lengkap siswa" 
                               required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               class="form-control" 
                               value="<?= isset($siswa->email) ? htmlspecialchars($siswa->email) : ''; ?>"
                               placeholder="contoh@email.com">
                    </div>

                    <div class="form-group">
                        <label for="phone" class="form-label">No. Telepon</label>
                        <input type="tel" 
                               id="phone" 
                               name="phone" 
                               class="form-control" 
                               value="<?= isset($siswa->phone) ? htmlspecialchars($siswa->phone) : ''; ?>"
                               placeholder="08xxxxxxxxxx">
                    </div>
                </div>

                <div class="form-group">
                    <label for="address" class="form-label">Alamat</label>
                    <textarea id="address" 
                              name="address" 
                              class="form-control" 
                              rows="3" 
                              placeholder="Masukkan alamat lengkap siswa"><?= isset($siswa->address) ? htmlspecialchars($siswa->address) : ''; ?></textarea>
                </div>

                <!-- Data Akademik -->
                <h3 style="color: #374151; margin: 2rem 0 1.5rem 0; padding-bottom: 0.5rem; border-bottom: 2px solid #e5e7eb;">
                    <i class="fas fa-graduation-cap"></i> Data Akademik
                </h3>

                <div class="form-row">
                    <div class="form-group">
                        <label for="kelas" class="form-label required">Kelas</label>
                        <select id="kelas" name="kelas" class="form-control form-select" required>
                            <option value="">Pilih Kelas</option>
                            <option value="X" <?= (isset($siswa->kelas) && $siswa->kelas == 'X') ? 'selected' : ''; ?>>Kelas X</option>
                            <option value="XI" <?= (isset($siswa->kelas) && $siswa->kelas == 'XI') ? 'selected' : ''; ?>>Kelas XI</option>
                            <option value="XII" <?= (isset($siswa->kelas) && $siswa->kelas == 'XII') ? 'selected' : ''; ?>>Kelas XII</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="jurusan" class="form-label">Jurusan</label>
                        <select id="jurusan" name="jurusan" class="form-control form-select">
                            <option value="">Pilih Jurusan</option>
                            <option value="IPA" <?= (isset($siswa->jurusan) && $siswa->jurusan == 'IPA') ? 'selected' : ''; ?>>IPA</option>
                            <option value="IPS" <?= (isset($siswa->jurusan) && $siswa->jurusan == 'IPS') ? 'selected' : ''; ?>>IPS</option>
                            <option value="BAHASA" <?= (isset($siswa->jurusan) && $siswa->jurusan == 'BAHASA') ? 'selected' : ''; ?>>Bahasa</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="tahun_masuk" class="form-label required">Tahun Masuk</label>
                        <select id="tahun_masuk" name="tahun_masuk" class="form-control form-select" required>
                            <option value="">Pilih Tahun</option>
                            <?php 
                            $current_year = date('Y');
                            for($i = $current_year; $i >= $current_year - 5; $i--): 
                            ?>
                                <option value="<?= $i ?>" <?= (isset($siswa->tahun_masuk) && $siswa->tahun_masuk == $i) ? 'selected' : ''; ?>><?= $i ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="status" class="form-label required">Status</label>
                        <select id="status" name="status" class="form-control form-select" required>
                            <option value="">Pilih Status</option>
                            <option value="aktif" <?= (isset($siswa->status) && $siswa->status == 'aktif') ? 'selected' : ''; ?>>Aktif</option>
                            <option value="tidak_aktif" <?= (isset($siswa->status) && $siswa->status == 'tidak_aktif') ? 'selected' : ''; ?>>Tidak Aktif</option>
                        </select>
                    </div>
                </div>

                <!-- Informasi Tambahan -->
                <div class="alert alert-warning">
                    <i class="fas fa-info-circle"></i>
                    <div>
                        <strong>Perhatian:</strong> 
                        <ul style="margin: 0.5rem 0 0 1rem;">
                            <li>NIS tidak dapat diubah setelah siswa terdaftar</li>
                            <li>Perubahan status akan mempengaruhi akses siswa ke sistem</li>
                            <li>Pastikan data yang dimasukkan sudah benar sebelum menyimpan</li>
                        </ul>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="form-actions">
                    <a href="<?= site_url('akademik/dashboard/' . (isset($siswa->nis) ? $siswa->nis : '')); ?>" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                    <button type="button" class="btn btn-danger" onclick="confirmDelete()">
                        <i class="fas fa-trash"></i> Hapus Siswa
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Validasi form
        document.getElementById('formEditSiswa').addEventListener('submit', function(e) {
            const name = document.getElementById('name').value;
            const kelas = document.getElementById('kelas').value;
            const tahun_masuk = document.getElementById('tahun_masuk').value;
            const status = document.getElementById('status').value;

            if (!name || !kelas || !tahun_masuk || !status) {
                e.preventDefault();
                alert('Mohon lengkapi semua field yang wajib diisi (*)');
                return false;
            }

            // Konfirmasi perubahan status
            const currentStatus = '<?= isset($siswa->status) ? $siswa->status : 'tidak_aktif'; ?>';
            if (status !== currentStatus) {
                const confirmMsg = status === 'tidak_aktif' ? 
                    'Apakah Anda yakin ingin menonaktifkan siswa ini? Siswa tidak akan dapat mengakses sistem.' :
                    'Apakah Anda yakin ingin mengaktifkan siswa ini?';
                
                if (!confirm(confirmMsg)) {
                    e.preventDefault();
                    return false;
                }
            }
        });

        // Auto-format phone number
        document.getElementById('phone').addEventListener('input', function() {
            let value = this.value.replace(/\D/g, '');
            if (value.startsWith('0')) {
                this.value = value;
            }
        });

        // Fungsi konfirmasi hapus
        function confirmDelete() {
            if (confirm('PERINGATAN: Apakah Anda yakin ingin menghapus siswa ini?\n\nTindakan ini akan menghapus:\n- Data pribadi siswa\n- Semua nilai siswa\n- Riwayat akademik\n\nTindakan ini TIDAK DAPAT DIBATALKAN!')) {
                if (confirm('Konfirmasi sekali lagi: Hapus siswa "<?= isset($siswa->name) ? htmlspecialchars($siswa->name) : ''; ?>" secara permanen?')) {
                    window.location.href = '<?= site_url('siswa/hapus/' . (isset($siswa->nis) ? $siswa->nis : '')); ?>';
                }
            }
        }

        // Update status badge secara real-time
        document.getElementById('status').addEventListener('change', function() {
            const statusBadge = document.querySelector('.status-badge');
            const newStatus = this.value;
            
            if (newStatus === 'aktif') {
                statusBadge.className = 'status-badge status-aktif';
                statusBadge.textContent = 'Status: Aktif';
            } else {
                statusBadge.className = 'status-badge status-tidak-aktif';
                statusBadge.textContent = 'Status: Tidak Aktif';
            }
        });
    </script>
</body>
</html>