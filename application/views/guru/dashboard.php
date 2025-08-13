<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Guru</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: #f8fafc;
            color: #1e293b;
            line-height: 1.6;
            min-height: 100vh;
        }

        .header {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: white;
            padding: 24px 0;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .header-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            font-size: 28px;
            font-weight: 700;
            letter-spacing: -0.025em;
        }

        .header-subtitle {
            font-size: 16px;
            opacity: 0.9;
            margin-top: 4px;
        }

        .logout-btn-header {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s ease;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .logout-btn-header:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-1px);
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 32px 24px;
        }

        .alert {
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 24px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideDown 0.3s ease-out;
        }

        .alert-success {
            background: #f0fdf4;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-error {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        .alert::before {
            content: '✓';
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: currentColor;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: bold;
            flex-shrink: 0;
        }

        .alert-error::before {
            content: '!';
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
            text-align: center;
            transition: transform 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .stat-number {
            font-size: 32px;
            font-weight: 700;
            color: #3b82f6;
            display: block;
        }

        .stat-label {
            color: #64748b;
            font-size: 14px;
            font-weight: 500;
            margin-top: 4px;
        }

        .table-container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }

        .table-header {
            padding: 24px 32px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-title {
            font-size: 20px;
            font-weight: 600;
            color: #1e293b;
        }

        .btn {
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.2s ease;
            cursor: pointer;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-align: center;
            justify-content: center;
        }

        .btn-primary {
            background: #3b82f6;
            color: white;
        }

        .btn-primary:hover {
            background: #2563eb;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
        }

        .btn-secondary {
            background: #64748b;
            color: white;
        }

        .btn-secondary:hover {
            background: #475569;
            transform: translateY(-1px);
        }

        .btn-danger {
            background: #ef4444;
            color: white;
        }

        .btn-danger:hover {
            background: #dc2626;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
        }

        .btn-sm {
            padding: 8px 12px;
            font-size: 13px;
        }

        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        th {
            background: #f8fafc;
            padding: 16px 20px;
            text-align: left;
            font-weight: 600;
            color: #374151;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        td {
            padding: 16px 20px;
            border-bottom: 1px solid #f1f5f9;
            color: #64748b;
            vertical-align: middle;
        }

        tr:hover {
            background: #f8fafc;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .student-name {
            font-weight: 600;
            color: #1e293b;
        }

        .subject-name {
            color: #3b82f6;
            font-weight: 500;
        }

        .score {
            font-weight: 600;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 13px;
        }

        .score-excellent {
            background: #dcfce7;
            color: #166534;
        }

        .score-good {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .score-average {
            background: #fef3c7;
            color: #d97706;
        }

        .score-poor {
            background: #fee2e2;
            color: #dc2626;
        }

        .actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .no-data {
            text-align: center;
            padding: 60px 20px;
            color: #94a3b8;
        }

        .no-data-icon {
            font-size: 48px;
            margin-bottom: 16px;
            opacity: 0.5;
        }

        .no-data-text {
            font-size: 18px;
            font-weight: 500;
            margin-bottom: 8px;
        }

        .no-data-subtext {
            font-size: 14px;
            color: #64748b;
        }

        /* Mobile responsiveness */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 16px;
                text-align: center;
            }

            .container {
                padding: 20px 16px;
            }

            .table-header {
                padding: 20px;
                flex-direction: column;
                gap: 16px;
                align-items: stretch;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .actions {
                flex-direction: column;
            }

            .btn {
                justify-content: center;
            }

            th, td {
                padding: 12px 8px;
                font-size: 12px;
            }

            .table-responsive {
                margin: 0 -16px;
            }

            .table-container {
                border-radius: 0;
                border-left: none;
                border-right: none;
            }
        }

        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .header h1 {
                font-size: 24px;
            }

            .header-subtitle {
                font-size: 14px;
            }
        }

        /* Accessibility */
        .btn:focus {
            outline: 2px solid #3b82f6;
            outline-offset: 2px;
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }

        /* Loading states */
        .loading {
            opacity: 0.6;
            pointer-events: none;
        }

        /* Print styles */
        @media print {
            .header {
                background: none !important;
                color: black !important;
                box-shadow: none !important;
            }

            .logout-btn-header,
            .actions {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <div>
                <h1>Dashboard Guru</h1>
                <div class="header-subtitle">Sistem Manajemen Nilai Siswa</div>
            </div>
            <a href="<?= site_url('auth/logout'); ?>" class="logout-btn-header">
                <span>🚪</span>
                Logout
            </a>
        </div>
    </div>

    <div class="container">
        <!-- Alert Messages -->
        <?php if($this->session->flashdata('message')): ?>
            <div class="alert alert-success">
                <?php echo $this->session->flashdata('message'); ?>
            </div>
        <?php endif; ?>
        
        <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-error">
                <?php echo $this->session->flashdata('error'); ?>
            </div>
        <?php endif; ?>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <span class="stat-number"><?php echo !empty($nilai) ? count($nilai) : 0; ?></span>
                <div class="stat-label">Total Siswa</div>
            </div>
            <div class="stat-card">
                <span class="stat-number">
                    <?php 
                    if(!empty($nilai)) {
                        $excellent = 0;
                        foreach($nilai as $n) {
                            if($n->final_score >= 85) $excellent++;
                        }
                        echo $excellent;
                    } else {
                        echo 0;
                    }
                    ?>
                </span>
                <div class="stat-label">Nilai Excellent (≥85)</div>
            </div>
            <div class="stat-card">
                <span class="stat-number">
                    <?php 
                    if(!empty($nilai)) {
                        $total = 0;
                        $count = 0;
                        foreach($nilai as $n) {
                            $total += $n->final_score;
                            $count++;
                        }
                        echo $count > 0 ? number_format($total/$count, 1) : 0;
                    } else {
                        echo 0;
                    }
                    ?>
                </span>
                <div class="stat-label">Rata-rata Nilai</div>
            </div>
            <div class="stat-card">
                <span class="stat-number">
                    <?php 
                    if(!empty($nilai)) {
                        $subjects = array();
                        foreach($nilai as $n) {
                            if(!in_array($n->nama, $subjects)) {
                                $subjects[] = $n->nama;
                            }
                        }
                        echo count($subjects);
                    } else {
                        echo 0;
                    }
                    ?>
                </span>
                <div class="stat-label">Mata Pelajaran</div>
            </div>
        </div>

        <!-- Data Table -->
        <div class="table-container">
            <div class="table-header">
                <h2 class="table-title">Data Nilai Siswa</h2>
                <a href="<?php echo site_url('guru/input_nilai'); ?>" class="btn btn-primary">
                    <span>➕</span>
                    Input Nilai Baru
                </a>
            </div>
            
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Siswa</th>
                            <th>Mata Pelajaran</th>
                            <th>Tugas</th>
                            <th>Formatif</th>
                            <th>UTS</th>
                            <th>UAS</th>
                            <th>Final Score</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($nilai)): ?>
                            <?php foreach($nilai as $n): ?>
                                <tr>
                                    <td><?php echo $n->id; ?></td>
                                    <td class="student-name"><?php echo $n->name; ?></td>
                                    <td class="subject-name"><?php echo $n->nama; ?></td>
                                    <td><?php echo $n->tugas; ?></td>
                                    <td><?php echo $n->formatif; ?></td>
                                    <td><?php echo $n->uts; ?></td>
                                    <td><?php echo $n->uas; ?></td>
                                    <td>
                                        <span class="score <?php 
                                            if($n->final_score >= 85) echo 'score-excellent';
                                            elseif($n->final_score >= 75) echo 'score-good';
                                            elseif($n->final_score >= 65) echo 'score-average';
                                            else echo 'score-poor';
                                        ?>">
                                            <?php echo $n->final_score; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="actions">
                                            <a href="<?php echo site_url('guru/edit_nilai/'.$n->id); ?>" class="btn btn-secondary btn-sm">
                                                <span>✏️</span>
                                                Edit
                                            </a>
                                            <a href="<?php echo site_url('guru/hapus_nilai/'.$n->id); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                                <span>🗑️</span>
                                                Delete
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9">
                                    <div class="no-data">
                                        <div class="no-data-icon">📊</div>
                                        <div class="no-data-text">Belum ada data nilai</div>
                                        <div class="no-data-subtext">Mulai dengan menambahkan nilai siswa baru</div>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>