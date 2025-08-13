<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Akun Siswa</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4A90E2; /* A fresh blue */
            --secondary-color: #6c757d;
            --background-light: #f0f2f5; /* Lighter background */
            --card-background: #ffffff;
            --text-dark: #333;
            --text-muted: #7f8c8d;
            --border-color: #e0e6ed;
            --success-color: #28a745;
            --danger-color: #dc3545;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--background-light);
            padding: 40px 0;
            line-height: 1.6;
            color: var(--text-dark);
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: var(--card-background);
            padding: 45px; /* Increased padding */
            border-radius: 15px; /* More rounded corners */
            box-shadow: 0 10px 30px rgba(0,0,0,0.09); /* Softer, more spread shadow */
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h2 {
            font-weight: 700; /* Bolder for impact */
            margin-bottom: 35px; /* More space below heading */
            text-align: center;
            color: var(--primary-color); /* Highlight heading with primary color */
            position: relative;
        }

        h2::after {
            content: '';
            display: block;
            width: 60px;
            height: 4px;
            background: var(--primary-color);
            margin: 15px auto 0;
            border-radius: 2px;
        }

        .form-group {
            margin-bottom: 25px; /* More space between form groups */
        }

        .form-group label {
            font-weight: 600; /* Slightly bolder label */
            margin-bottom: 10px; /* Space between label and input */
            display: block;
            color: var(--text-dark);
            font-size: 0.95rem;
        }

        .form-control {
            border: 1px solid var(--border-color);
            border-radius: 10px; /* Slightly more rounded */
            padding: 12px 18px; /* More padding inside inputs */
            font-size: 1rem;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 2px 5px rgba(0,0,0,0.03); /* Subtle input shadow */
        }

        .form-control:focus {
            border-color: var(--primary-color);
            outline: none;
            box-shadow: 0 0 0 3px rgba(74, 144, 226, 0.2); /* Softer focus halo */
            background-color: #fcfdff;
        }

        .btn {
            padding: 12px 28px; /* Generous button padding */
            font-weight: 600; /* Bolder button text */
            border-radius: 10px; /* Matching input border-radius */
            transition: background-color 0.3s ease, transform 0.2s ease, box-shadow 0.3s ease;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: white;
            border: none;
            box-shadow: 0 4px 15px rgba(74, 144, 226, 0.3);
        }

        .btn-primary:hover {
            background-color: #3a7bd2; /* Darker shade on hover */
            transform: translateY(-2px); /* Slight lift effect */
            box-shadow: 0 6px 20px rgba(74, 144, 226, 0.4);
        }

        .btn-primary:active {
            transform: translateY(0);
            box-shadow: 0 2px 10px rgba(74, 144, 226, 0.2);
        }

        .btn-secondary {
            background-color: var(--secondary-color);
            color: white;
            border: none;
            box-shadow: 0 4px 10px rgba(108, 117, 125, 0.2);
        }

        .btn-secondary:hover {
            background-color: #5a6268;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(108, 117, 125, 0.3);
        }

        .btn-secondary:active {
            transform: translateY(0);
            box-shadow: 0 2px 8px rgba(108, 117, 125, 0.15);
        }

        .alert {
            padding: 18px; /* More padding for alerts */
            border-radius: 10px;
            font-size: 0.95rem;
            margin-bottom: 25px; /* More space below alerts */
            animation: slideInTop 0.5s ease-out;
        }

        @keyframes slideInTop {
            from { opacity: 0; transform: translateY(-15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .alert-success {
            background-color: #d4edda;
            color: var(--success-color);
            border-color: #c3e6cb;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: var(--danger-color);
            border-color: #f5c6cb;
        }

        .required {
            color: var(--danger-color);
            font-weight: 700;
            margin-left: 4px;
        }

        .text-muted {
            font-size: 0.85rem; /* Slightly larger muted text */
            color: var(--text-muted) !important;
            margin-top: 5px;
            display: block;
        }

        select.form-control {
            appearance: none; /* Remove default arrow */
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 1rem 1rem;
        }

        .form-group.d-flex {
            justify-content: center;
            gap: 15px; /* Space between buttons */
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Buat Akun Siswa</h2>

        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success" role="alert">
                <?= $this->session->flashdata('success'); ?>
            </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger" role="alert">
                <?= $this->session->flashdata('error'); ?>
            </div>
        <?php endif; ?>

        <?php if (validation_errors()): ?>
            <div class="alert alert-danger" role="alert">
                <?= validation_errors(); ?>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('akademik/tambah_user'); ?>" method="post">
            
            <div class="form-group">
                <label for="nis">Pilih Siswa <span class="required">*</span></label>
                <select name="nis" id="nis" class="form-control" required>
                    <option value="">-- Pilih Siswa --</option>
                    <?php foreach($siswa_list as $siswa): ?>
                        <option value="<?= $siswa->nis ?>" <?= set_select('nis', $siswa->nis); ?>><?= $siswa->nis ?> - <?= $siswa->name ?></option>
                    <?php endforeach; ?>
                </select>
                <small class="text-muted">Siswa yang belum memiliki akun saja yang muncul di sini.</small>
            </div>

            <div class="form-group">
                <label for="password">Password <span class="required">*</span></label>
                <input type="password" name="password" id="password" class="form-control" placeholder="Minimal 5 karakter" required minlength="5">
            </div>

            <div class="form-group">
                <label for="confirm_password">Konfirmasi Password <span class="required">*</span></label>
                <input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder="Ulangi password" required>
            </div>

            <div class="form-group mt-5 d-flex justify-content-center">
                <button type="submit" class="btn btn-primary">Buat Akun</button>
                <a href="<?= site_url('akademik/dashboard'); ?>" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const passwordField = document.getElementById('password');
            const confirmPasswordField = document.getElementById('confirm_password');

            function validatePasswordConfirmation() {
                if (confirmPasswordField.value === '') {
                    confirmPasswordField.setCustomValidity(''); // Allow empty on initial load
                } else if (confirmPasswordField.value !== passwordField.value) {
                    confirmPasswordField.setCustomValidity('Password tidak cocok');
                } else {
                    confirmPasswordField.setCustomValidity('');
                }
            }

            // Real-time validation as user types
            passwordField.addEventListener('input', validatePasswordConfirmation);
            confirmPasswordField.addEventListener('input', validatePasswordConfirmation);

            // Enhance accessibility and user experience for password
            passwordField.addEventListener('focus', function() {
                this.placeholder = 'Ketik password Anda di sini';
            });
            passwordField.addEventListener('blur', function() {
                this.placeholder = 'Minimal 5 karakter';
            });

            confirmPasswordField.addEventListener('focus', function() {
                this.placeholder = 'Ketik ulang password Anda';
            });
            confirmPasswordField.addEventListener('blur', function() {
                this.placeholder = 'Ulangi password';
            });
        });
    </script>

</body>
</html>