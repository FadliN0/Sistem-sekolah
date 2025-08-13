-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 05 Feb 2025 pada 10.34
-- Versi server: 10.4.27-MariaDB
-- Versi PHP: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `uas_230444020003`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `003_mapel`
--

CREATE TABLE `003_mapel` (
  `id` int(11) NOT NULL,
  `kode` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kelas` varchar(10) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `003_mapel`
--

INSERT INTO `003_mapel` (`id`, `kode`, `nama`, `kelas`, `deskripsi`, `created_at`) VALUES
(1, 'MATH101', 'Matematika', '10', 'Mata pelajaran yang membahas dasar-dasar matematika untuk kelas 10.', '2025-02-05 14:26:21'),
(2, 'IPA101', 'Ilmu Pengetahuan Alam', '10', 'Mata pelajaran yang membahas konsep dasar IPA untuk kelas 10.', '2025-02-05 14:26:21'),
(3, 'BINDO101', 'Bahasa Indonesia', '10', 'Mata pelajaran untuk meningkatkan kemampuan bahasa Indonesia.', '2025-02-05 14:26:21'),
(4, 'ENG101', 'Bahasa Inggris', '10', 'Mata pelajaran untuk meningkatkan kemampuan berbahasa Inggris.', '2025-02-05 14:26:21');

-- --------------------------------------------------------

--
-- Struktur dari tabel `003_nilai`
--

CREATE TABLE `003_nilai` (
  `id` int(11) NOT NULL,
  `nis` varchar(50) NOT NULL,
  `mapel` varchar(50) NOT NULL,
  `tugas` decimal(5,2) NOT NULL DEFAULT 0.00,
  `formatif` decimal(5,2) NOT NULL DEFAULT 0.00,
  `uts` decimal(5,2) NOT NULL DEFAULT 0.00,
  `uas` decimal(5,2) NOT NULL DEFAULT 0.00,
  `final_score` decimal(5,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `003_nilai`
--

INSERT INTO `003_nilai` (`id`, `nis`, `mapel`, `tugas`, `formatif`, `uts`, `uas`, `final_score`) VALUES
(1, 'S001', 'MATH101', '70.00', '85.00', '90.00', '88.00', '86.20');

-- --------------------------------------------------------

--
-- Struktur dari tabel `003_siswa`
--

CREATE TABLE `003_siswa` (
  `nis` varchar(10) NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `kelas` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `003_siswa`
--

INSERT INTO `003_siswa` (`nis`, `name`, `kelas`) VALUES
('S001', 'Fadli Nofrizal', '10(A)'),
('S002', 'Sarah ', '10(B)'),
('S003', 'Muflih', '10(A)');

-- --------------------------------------------------------

--
-- Struktur dari tabel `003_users`
--

CREATE TABLE `003_users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(32) NOT NULL,
  `role` enum('guru','siswa','akademik') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `003_users`
--

INSERT INTO `003_users` (`id`, `username`, `password`, `role`) VALUES
(1, 'guru1', '827ccb0eea8a706c4c34a16891f84e7b', 'guru'),
(2, 'S001', '827ccb0eea8a706c4c34a16891f84e7b', 'siswa'),
(3, 'akademik1', '827ccb0eea8a706c4c34a16891f84e7b', 'akademik');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `003_mapel`
--
ALTER TABLE `003_mapel`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode` (`kode`);

--
-- Indeks untuk tabel `003_nilai`
--
ALTER TABLE `003_nilai`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `003_siswa`
--
ALTER TABLE `003_siswa`
  ADD PRIMARY KEY (`nis`),
  ADD UNIQUE KEY `nis` (`nis`);

--
-- Indeks untuk tabel `003_users`
--
ALTER TABLE `003_users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `003_mapel`
--
ALTER TABLE `003_mapel`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `003_nilai`
--
ALTER TABLE `003_nilai`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `003_users`
--
ALTER TABLE `003_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
