<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
</head>
<body>

    <div class="container">
        <h2>Dashboard Siswa</h2>

        <!-- Pesan Flash -->
        <?php if ($this->session->flashdata('message')): ?>
            <div class="alert alert-success">
                <?= $this->session->flashdata('message'); ?>
            </div>
        <?php endif; ?>

        <h3>Nilai Anda</h3>

        <?php if (!empty($nilai)): ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Mata Pelajaran</th>
                        <th>Tugas</th>
                        <th>Formatif</th>
                        <th>UTS</th>
                        <th>UAS</th>
                        <th>Nilai Akhir</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($nilai as $n): ?>
                        <tr>
                            <td><?= $n->nama_mapel; ?></td>
                            <td><?= $n->tugas; ?></td>
                            <td><?= $n->formatif; ?></td>
                            <td><?= $n->uts; ?></td>
                            <td><?= $n->uas; ?></td>
                            <td><?= number_format($n->final_score, 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Anda belum memiliki nilai untuk semester ini.</p>
        <?php endif; ?>

        <a href="<?= site_url('auth/logout'); ?>" class="btn btn-danger">Logout</a>
    </div>

</body>
</html>
