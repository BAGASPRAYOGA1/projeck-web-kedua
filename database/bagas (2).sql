-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 31 Jan 2026 pada 04.10
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bagas`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id_admin`, `username`, `password`) VALUES
(1, 'admin', 'admin123');

-- --------------------------------------------------------

--
-- Struktur dari tabel `daftar`
--

CREATE TABLE `daftar` (
  `id` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `nama_ortu` varchar(100) NOT NULL,
  `umur` int(11) NOT NULL,
  `tinggi` int(11) NOT NULL,
  `telepon` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `posisi` varchar(50) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `daftar`
--

INSERT INTO `daftar` (`id`, `nama_lengkap`, `nama_ortu`, `umur`, `tinggi`, `telepon`, `email`, `posisi`, `foto`, `created_at`) VALUES
(1, 'bagas', 'dede', 20, 175, '0812345678787', 'bbgaf@gmail.com', 'Kiper', 'Cuplikan layar 2025-12-19 084643.png', '2026-01-18 02:13:13'),
(3, 'coba coba', 'didi', 15, 166, '089786985897', 'bbgaf@gmail.com', 'Gelandang', 'Cuplikan layar 2025-12-19 084907.png', '2026-01-18 02:17:48');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jadwal_latihan`
--

CREATE TABLE `jadwal_latihan` (
  `id_jadwal` int(11) NOT NULL,
  `hari` varchar(10) NOT NULL,
  `waktu` varchar(20) NOT NULL,
  `kelompok_usia` varchar(50) NOT NULL,
  `materi_latihan` varchar(100) NOT NULL,
  `pelatih` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jadwal_latihan`
--

INSERT INTO `jadwal_latihan` (`id_jadwal`, `hari`, `waktu`, `kelompok_usia`, `materi_latihan`, `pelatih`) VALUES
(1, 'Senin', '15.30 - 17.00', 'U-10', 'Teknik Dasar Dribbling', 'Coach Maualana'),
(2, 'Selasa', '15.30 - 17.00', 'U-12', 'Passing & Kontrol Bola', 'Coach Budi & Maualana'),
(3, 'Rabu', '15.30 - 17.00', 'U-14', 'Formasi & Taktik Tim', 'Coach Eko & Maualana'),
(4, 'Kamis', '15.30 - 17.00', 'U-10 & U-12', 'Mini Game & Simulasi Pertandingan', 'Coach Andi & Budi'),
(5, 'Jumat', '15.30 - 17.00', 'U-14', 'Latihan Fisik & Sprint', 'Coach Deni & Maualana'),
(6, 'Sabtu', '07.00 - 09.00', 'Semua Usia', 'Friendly Match / Uji Tanding', 'Koordinator Lapangann');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pemain`
--

CREATE TABLE `pemain` (
  `id_pemain` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `posisi` varchar(50) NOT NULL,
  `no_punggung` int(11) NOT NULL,
  `tinggi_badan` int(3) NOT NULL,
  `berat_badan` int(3) NOT NULL,
  `angkatan` year(4) NOT NULL,
  `gol` int(4) DEFAULT 0,
  `assist` int(4) DEFAULT 0,
  `status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pemain`
--

INSERT INTO `pemain` (`id_pemain`, `nama`, `posisi`, `no_punggung`, `tinggi_badan`, `berat_badan`, `angkatan`, `gol`, `assist`, `status`) VALUES
(1, 'Rendo', 'Kiper', 99, 185, 78, '2023', 0, 0, 'aktif'),
(2, 'Fari', 'Bek', 2, 180, 75, '2022', 3, 1, 'aktif'),
(3, 'Edi', 'Bek', 3, 178, 72, '2022', 1, 2, 'cedera'),
(4, 'Rian', 'Bek', 4, 176, 70, '2023', 0, 3, 'aktif'),
(5, 'Rendi', 'Bek', 5, 174, 68, '2021', 5, 4, 'aktif'),
(6, 'Dani', 'Gelandang', 6, 182, 77, '2023', 2, 1, 'aktif'),
(7, 'Riki', 'Gelandang', 7, 179, 74, '2022', 1, 3, 'aktif'),
(8, 'Riko', 'Gelandang', 8, 183, 80, '2021', 7, 2, 'aktif'),
(9, 'Ari', 'Gelandang', 9, 177, 71, '2023', 0, 1, 'cedera'),
(10, 'Diki', 'Penyerang', 10, 175, 69, '2022', 4, 5, 'aktif'),
(11, 'Ezra', 'Penyerang', 11, 181, 76, '2021', 6, 3, 'aktif'),
(12, 'Konate', 'Bek', 12, 178, 72, '2023', 0, 2, 'aktif'),
(13, 'Nadeo', 'Bek', 13, 180, 75, '2022', 2, 4, 'aktif'),
(14, 'Arga', 'Bek', 14, 176, 70, '2021', 3, 2, 'aktif'),
(15, 'Dimas', 'Bek', 15, 182, 78, '2023', 1, 1, 'cedera'),
(16, 'Budi', 'Gelandang', 16, 179, 73, '2022', 5, 3, 'aktif'),
(17, 'Diko', 'Gelandang', 17, 177, 71, '2021', 2, 2, 'aktif'),
(18, 'Koja', 'Gelandang', 18, 183, 79, '2023', 0, 0, 'aktif'),
(19, 'Danu', 'Penyerang', 19, 180, 75, '2022', 4, 2, 'aktif'),
(20, 'Nuki', 'Penyerang', 20, 178, 72, '2021', 6, 5, 'aktif'),
(21, 'Kinu', 'Penyerang', 21, 176, 70, '2023', 1, 1, 'aktif'),
(22, 'Pratu', 'Kiper', 22, 182, 77, '2022', 0, 0, 'aktif');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indeks untuk tabel `daftar`
--
ALTER TABLE `daftar`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `jadwal_latihan`
--
ALTER TABLE `jadwal_latihan`
  ADD PRIMARY KEY (`id_jadwal`);

--
-- Indeks untuk tabel `pemain`
--
ALTER TABLE `pemain`
  ADD PRIMARY KEY (`id_pemain`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `daftar`
--
ALTER TABLE `daftar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `jadwal_latihan`
--
ALTER TABLE `jadwal_latihan`
  MODIFY `id_jadwal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `pemain`
--
ALTER TABLE `pemain`
  MODIFY `id_pemain` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
