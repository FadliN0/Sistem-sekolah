<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Nilai Siswa</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: #1e293b;
            line-height: 1.6;
        }

        .container {
            background: #ffffff;
            border-radius: 16px;
            padding: 48px;
            width: 100%;
            max-width: 600px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1), 
                        0 1px 2px rgba(0, 0, 0, 0.06);
            border: 1px solid #e2e8f0;
            position: relative;
        }

        .container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #10b981, #059669);
            border-radius: 16px 16px 0 0;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
        }

        h1 {
            color: #0f172a;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 8px;
            letter-spacing: -0.025em;
        }

        .subtitle {
            color: #64748b;
            font-size: 16px;
            font-weight: 400;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 32px;
            padding: 12px 16px;
            background: #f8fafc;
            border-radius: 8px;
            font-size: 14px;
            color: #64748b;
        }

        .breadcrumb a {
            color: #3b82f6;
            text-decoration: none;
            font-weight: 500;
        }

        .breadcrumb a:hover {
            text-decoration: underline;
        }

        .breadcrumb-separator {
            color: #cbd5e1;
        }

        .form-section {
            margin-bottom: 32px;
        }

        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .section-title::before {
            content: '';
            width: 4px;
            height: 20px;
            background: #10b981;
            border-radius: 2px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 500;
            color: #374151;
            letter-spacing: 0.025em;
        }

        .required {
            color: #ef4444;
            margin-left: 4px;
        }

        .form-control {
            width: 100%;
            padding: 16px;
            font-size: 16px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            background: #ffffff;
            transition: all 0.2s ease;
            outline: none;
            font-family: inherit;
        }

        .form-control:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        }

        .form-control:hover:not(:focus) {
            border-color: #9ca3af;
        }

        .form-control[type="number"] {
            -moz-appearance: textfield;
        }

        .form-control[type="number"]::-webkit-outer-spin-button,
        .form-control[type="number"]::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .form-select {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 12px center;
            background-repeat: no-repeat;
            background-size: 16px;
            padding-right: 48px;
            cursor: pointer;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .score-input {
            position: relative;
        }

        .score-input::after {
            content: '/100';
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 14px;
            pointer-events: none;
        }

        .score-input .form-control {
            padding-right: 50px;
        }

        .form-help {
            font-size: 13px;
            color: #64748b;
            margin-top: 4px;
        }

        .btn-group {
            display: flex;
            gap: 12px;
            margin-top: 40px;
        }

        .btn {
            padding: 16px 24px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            border: none;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify justificator: center;
            gap: 8px;
            font-family: inherit;
            letter-spacing: 0.025em;
        }

        .btn-primary {
            background: #10b981;
            color: white;
            flex: 1;
        }

        .btn-primary:hover {
            background: #059669;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
        }

        .btn-primary:active {
            transform: translateY(0);
            box-shadow: 0 2px 8px rgba(16, 185, 129, 0.4);
        }

        .btn-primary:disabled {
            background: #9ca3af;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .btn-secondary {
            background: #ffffff;
            color: #6b7280;
            border: 1px solid #d1d5db;
            flex: 1;
        }

        .btn-secondary:hover {
            background: #f9fafb;
            border-color: #9ca3af;
            color: #374151;
        }

        .btn-secondary:active {
            background: #f3f4f6;
        }

        .validation-summary {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 24px;
            color: #dc2626;
        }

        .validation-summary h3 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .validation-summary ul {
            list-style: none;
        }

        .validation-summary li {
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .validation-summary li::before {
            content: '⚠️';
            font-size: 14px;
        }

        .form-control.error {
            border-color: #ef4444;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
        }

        .error-message {
            color: #ef4444;
            font-size: 13px;
            margin-top: 4px;
            display: flex;
            gap: 4px;
        }

        .error-message::before {
            content: '⚠️';
            font-size: 12px;
        }

        .success-message {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 24px;
            color: #166534;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .success-message::before {
            content: '✅';
            font-size: 16px;
        }

        /* Progressive Enhancement */
        .container {
            animation: slideUp 0.4s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-group {
            animation: fadeIn 0.6s ease-out backwards;
        }

        .form-group:nth-child(1) { animation-delay: 0.1s; }
        .form-group:nth-child(2) { animation-delay: 0.2s; }
        .form-group:nth-child(3) { animation-delay: 0.3s; }
        .form-group:nth-child(4) { animation-delay: 0.4s; }
        .form-group:nth-child(5) { animation-delay: 0.5s; }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Mobile responsiveness */
        @media (max-width: 768px) {
            .container {
                padding: 32px 24px;
                margin: 16px;
            }
            
            h1 {
                font-size: 28px;
            }
            
            .btn-group {
                flex-direction: column;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .section-title {
                font-size: 16px;
            }

            .breadcrumb {
                flex-wrap: wrap;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 24px 20px;
            }
            
            h1 {
                font-size: 24px;
            }
            
            .form-control {
                padding: 14px;
                font-size: 15px;
            }
            
            .btn {
                padding: 14px 20px;
                font-size: 15px;
            }
        }

        /* Accessibility */
        .form-control:focus {
            outline: none;
        }

        @media (prefers-contrast: high) {
            .container {
                border: 2px solid #000;
            }
            
            .form-control {
                border: 2px solid #000;
            }
            
            .btn-primary {
                background: #000;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }

        /* Loading state */
        .loading {
            position: relative;
            pointer-events: none;
        }

        .loading::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.8);
            border-radius: 8px;
        }

        /* Custom focus rings */
        .btn:focus-visible {
            outline: 2px solid #10b981;
            outline-offset: 2px;
        }

        .form-control:focus-visible {
            outline: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="breadcrumb">
            <a href="<?php echo site_url('guru/dashboard'); ?>">Dashboard</a>
            <span class="breadcrumb-separator">›</span>
            <span>Input Nilai Siswa</span>
        </div>

        <div class="header">
            <h1>Input Nilai Siswa</h1>
            <p class="subtitle">Masukkan nilai akademik siswa dengan akurat</p>
        </div>

        <!-- Success Message -->
        <?php if($this->session->flashdata('success')): ?>
            <div class="success-message">
                <?php echo $this->session->flashdata('success'); ?>
            </div>
        <?php endif; ?>

        <!-- Error Message -->
        <?php if($this->session->flashdata('error')): ?>
            <div class="validation-summary">
                <h3>Perhatian! Terdapat kesalahan:</h3>
                <ul>
                    <li><?php echo $this->session->flashdata('error'); ?></li>
                </ul>
            </div>
        <?php endif; ?>

        <!-- Validation Errors -->
        <?php if(validation_errors()): ?>
            <div class="validation-summary">
                <h3>Perhatian! Terdapat kesalahan input:</h3>
                <ul>
                    <?php echo validation_errors('<li>', '</li>'); ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- Form Input Nilai -->
        <?php echo form_open('guru/input_nilai', array('id' => 'formInputNilai')); ?>
        
        <div class="form-section">
            <h2 class="section-title">Informasi Siswa</h2>
            
            <div class="form-group">
                <label for="siswa_id">Pilih Siswa <span class="required">*</span></label>
                <select name="siswa_id" id="siswa_id" class="form-control form-select" required>
                    <option value="">-- Pilih Siswa --</option>
                    <?php if(isset($siswa) && !empty($siswa)): ?>
                        <?php foreach($siswa as $s): ?>
                            <option value="<?php echo htmlspecialchars($s->nis); ?>" <?php echo set_select('siswa_id', $s->nis); ?>>
                                <?php echo htmlspecialchars($s->name); ?>
                            </option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="">Tidak ada siswa tersedia</option>
                    <?php endif; ?>
                </select>
                <div class="form-help">Pilih siswa yang akan dinilai dari daftar</div>
                <?php if(form_error('siswa_id')): ?>
                    <div class="error-message"><?php echo form_error('siswa_id'); ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="mata_pelajaran_id">Mata Pelajaran <span class="required">*</span></label>
                <select name="mata_pelajaran_id" id="mata_pelajaran_id" class="form-control form-select" required>
                    <option value="">-- Pilih Mata Pelajaran --</option>
                    <?php if(isset($mata_pelajaran) && !empty($mata_pelajaran)): ?>
                        <?php foreach($mata_pelajaran as $mp): ?>
                            <option value="<?php echo htmlspecialchars($mp->kode); ?>" <?php echo set_select('mata_pelajaran_id', $mp->kode); ?>>
                                <?php echo htmlspecialchars($mp->nama); ?>
                            </option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="">Tidak ada mata pelajaran tersedia</option>
                    <?php endif; ?>
                </select>
                <div class="form-help">Pilih mata pelajaran yang sesuai</div>
                <?php if(form_error('mata_pelajaran_id')): ?>
                    <div class="error-message"><?php echo form_error('mata_pelajaran_id'); ?></div>
                <?php endif; ?>
            </div>
        </div>

        <div class="form-section">
            <h2 class="section-title">Komponen Nilai</h2>
            
            <div class="form-grid">
                <div class="form-group">
                    <label for="tugas">Nilai Tugas <span class="required">*</span></label>
                    <div class="score-input">
                        <input type="number" class="form-control" name="tugas" id="tugas" 
                               value="<?php echo set_value('tugas'); ?>" 
                               min="0" max="100" required>
                    </div>
                    <div class="form-help">Nilai rata-rata tugas harian</div>
                    <?php if(form_error('tugas')): ?>
                        <div class="error-message"><?php echo form_error('tugas'); ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="formatif">Nilai Formatif <span class="required">*</span></label>
                    <div class="score-input">
                        <input type="number" class="form-control" name="formatif" id="formatif" 
                               value="<?php echo set_value('formatif'); ?>" 
                               min="0" max="100" required>
                    </div>
                    <div class="form-help">Penilaian harian dan kuis</div>
                    <?php if(form_error('formatif')): ?>
                        <div class="error-message"><?php echo form_error('formatif'); ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="uts">Nilai UTS <span class="required">*</span></label>
                    <div class="score-input">
                        <input type="number" class="form-control" name="uts" id="uts" 
                               value="<?php echo set_value('uts'); ?>" 
                               min="0" max="100" required>
                    </div>
                    <div class="form-help">Ujian Tengah Semester</div>
                    <?php if(form_error('uts')): ?>
                        <div class="error-message"><?php echo form_error('uts'); ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="uas">Nilai UAS <span class="required">*</span></label>
                    <div class="score-input">
                        <input type="number" class="form-control" name="uas" id="uas" 
                            value="<?php echo set_value('uas'); ?>" 
                            min="0" max="100" required>
                    </div>
                    <div class="form-help">Ujian Akhir Semester</div>
                    <?php if(form_error('uas')): ?>
                        <div class="error-message"><?php echo form_error('uas'); ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="btn-group">
            <button type="submit" class="btn btn-primary" id="btnSubmit">
                <span>💾</span>
                Simpan Nilai
            </button>
            <a href="<?php echo site_url('guru/dashboard'); ?>" class="btn btn-secondary">
                <span>↩️</span>
                Kembali ke Dashboard
            </a>
        </div>
        
        <?php echo form_close(); ?>
    </div>

    <script>
        // Form validation and enhancement
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('formInputNilai');
            const submitBtn = document.getElementById('btnSubmit');
            const scoreInputs = document.querySelectorAll('input[type="number"]');

            // Real-time validation for score inputs
            scoreInputs.forEach(input => {
                input.addEventListener('input', function() {
                    const value = parseInt(this.value);
                    const errorMsg = this.parentNode.parentNode.querySelector('.error-message');
                    
                    // Remove existing error message
                    if (errorMsg) {
                        errorMsg.remove();
                    }
                    
                    // Remove error class
                    this.classList.remove('error');
                    
                    // Validate range
                    if (value < 0 || value > 100) {
                        this.classList.add('error');
                        const error = document.createElement('div');
                        error.className = 'error-message';
                        error.textContent = 'Nilai harus antara 0-100';
                        this.parentNode.parentNode.appendChild(error);
                    }
                });
            });

            // Form submission handling
            form.addEventListener('submit', function(e) {
                let isValid = true;
                
                // Check all required fields
                const requiredFields = form.querySelectorAll('[required]');
                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        field.classList.add('error');
                        isValid = false;
                    } else {
                        field.classList.remove('error');
                    }
                });

                // Check score ranges
                scoreInputs.forEach(input => {
                    const value = parseInt(input.value);
                    if (value < 0 || value > 100) {
                        input.classList.add('error');
                        isValid = false;
                    }
                });

                if (!isValid) {
                    e.preventDefault();
                    return false;
                }

                // Show loading state
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span>⏳</span> Menyimpan...';
                form.classList.add('loading');
            });

            // Auto-focus first empty field
            const firstEmptyField = form.querySelector('select:not([value]), input:not([value])');
            if (firstEmptyField) {
                firstEmptyField.focus();
            }
        });
    </script>
</body>
</html>