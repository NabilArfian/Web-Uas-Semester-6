-- phpMyAdmin SQL Dump
-- version 5.1.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 05 Des 2025 pada 11.49
-- Versi server: 10.4.17-MariaDB
-- Versi PHP: 8.0.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sepeda`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `artikel`
--

CREATE TABLE `artikel` (
  `id` int(8) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `gambar` varchar(100) NOT NULL,
  `isi` varchar(2000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `artikel`
--

INSERT INTO `artikel` (`id`, `judul`, `gambar`, `isi`) VALUES
(2, '5 Tips Memilih Sepeda Gunung yang Tepat untuk Pemula', 'Gemini_Generated_Image_hx2y8ohx2y8ohx2y.png', 'Bagi Anda yang baru memulai petualangan sepeda gunung (MTB), pilihlah sepeda tipe Trail yang serbaguna dengan suspensi hardtail (hanya di depan) karena lebih terjangkau dan mudah perawatannya. Faktor terpenting adalah memilih ukuran rangka (frame) yang pas dengan postur tubuh Anda untuk kenyamanan dan kontrol maksimal. Terkait roda, ukuran 27.5 inci menawarkan kelincahan sementara 29 inci lebih andal melewati rintangan, keduanya pilihan bagus untuk pemula. Terakhir, tetapkan anggaran yang realistis dan pastikan untuk menyisihkan dana tambahan untuk perlengkapan esensial seperti helm dan sarung tangan.'),
(3, 'Sepeda BMX Keren', 'download (1).jpg', 'Sepeda BMX adalah jenis sepeda yang sangat populer dan menarik perhatian banyak orang. Sepeda ini dirancang khusus untuk melakukan trik dan melompat, sehingga memberikan petualangan yang seru dan tantangan yang menyenangkan. Sepeda BMX cocok bagi mereka yang mencari olahraga yang mengasyikkan, petualangan baru, serta kesempatan untuk memperluas pertemanan. Dengan ukuran yang compact dan fleksibilitasnya, sepeda ini memungkinkan kita menguji keterampilan bersepeda di berbagai medan seperti taman, jalan perkotaan, atau sirkuit BMX khusus.'),
(7, 'Cara Bermain Otopet', 'download (1).jpg', '1. Naiki Papan otopet\r\n2. Lalu kayuh dengan kaki\r\n3. Otopet akan berjalan');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `artikel`
--
ALTER TABLE `artikel`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `artikel`
--
ALTER TABLE `artikel`
  MODIFY `id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
