-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Feb 10, 2026 at 05:31 PM
-- Server version: 11.8.3-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u577611106_TSR_DB`
--

DELIMITER $$
--
-- Procedures
--
CREATE DEFINER=`u577611106_PemilikToko`@`127.0.0.1` PROCEDURE `sp_HapusBarang` (IN `p_id` BIGINT)   BEGIN
    UPDATE barang SET deleted_at = NOW() WHERE id = p_id;
END$$

CREATE DEFINER=`u577611106_PemilikToko`@`127.0.0.1` PROCEDURE `sp_HapusKategori` (IN `p_id` BIGINT)   BEGIN
    UPDATE kategori SET deleted_at = NOW() WHERE id = p_id;
END$$

CREATE DEFINER=`u577611106_PemilikToko`@`127.0.0.1` PROCEDURE `sp_HapusPelanggan` (IN `p_id` BIGINT)   BEGIN
    UPDATE pelanggan SET deleted_at = NOW() WHERE id = p_id;
END$$

CREATE DEFINER=`u577611106_PemilikToko`@`127.0.0.1` PROCEDURE `sp_HapusSupplier` (IN `p_id` BIGINT)   BEGIN
    UPDATE supplier SET deleted_at = NOW() WHERE id = p_id;
END$$

CREATE DEFINER=`u577611106_PemilikToko`@`127.0.0.1` PROCEDURE `sp_LaporanPembelian` (IN `p_start_date` DATE, IN `p_end_date` DATE)   BEGIN
    SELECT 
        n.no_nota, n.tanggal, s.nama_supplier, 
        b.kode_barang, b.nama_barang, 
        d.jumlah, d.harga_beli, d.subtotal
    FROM detail_pembelian d
    JOIN nota_pembelian n ON d.id_nota_pembelian = n.id
    JOIN supplier s ON n.id_supplier = s.id
    JOIN barang b ON d.id_barang = b.id
    WHERE n.tanggal BETWEEN p_start_date AND p_end_date
    ORDER BY n.tanggal DESC;
END$$

CREATE DEFINER=`u577611106_PemilikToko`@`127.0.0.1` PROCEDURE `sp_LaporanPenjualan` (IN `p_start_date` DATE, IN `p_end_date` DATE)   BEGIN
    SELECT 
        n.no_nota, n.tanggal, 
        COALESCE(p.nama_pelanggan, 'Umum') as pelanggan,
        b.kode_barang, b.nama_barang, 
        d.jumlah, d.harga_jual, d.subtotal
    FROM detail_penjualan d
    JOIN nota_penjualan n ON d.id_nota_penjualan = n.id
    LEFT JOIN pelanggan p ON n.id_pelanggan = p.id
    JOIN barang b ON d.id_barang = b.id
    WHERE n.tanggal BETWEEN p_start_date AND p_end_date
    ORDER BY n.tanggal DESC;
END$$

CREATE DEFINER=`u577611106_PemilikToko`@`127.0.0.1` PROCEDURE `sp_LihatBarang` ()   BEGIN
    SELECT 
        b.id, 
        b.kode_barang, 
        b.nama_barang, 
        b.harga_beli, 
        b.harga_jual, 
        b.stok, 
        k.nama_kategori -- Fetch category name directly
    FROM barang b
    LEFT JOIN kategori k ON b.id_kategori = k.id
    ORDER BY b.id DESC;
END$$

CREATE DEFINER=`u577611106_PemilikToko`@`127.0.0.1` PROCEDURE `sp_LihatDaftarNotaPembelian` ()   BEGIN
    SELECT 
        n.id, n.no_nota, n.tanggal, s.nama_supplier, 
        n.grand_total, n.jenis_pembayaran
    FROM nota_pembelian n
    JOIN supplier s ON n.id_supplier = s.id
    ORDER BY n.tanggal DESC;
END$$

CREATE DEFINER=`u577611106_PemilikToko`@`127.0.0.1` PROCEDURE `sp_LihatDaftarNotaPenjualan` ()   BEGIN
    SELECT 
        n.id, n.no_nota, n.tanggal, 
        COALESCE(p.nama_pelanggan, 'Umum') as pelanggan, -- Handle null customer
        n.grand_total, n.jenis_pembayaran
    FROM nota_penjualan n
    LEFT JOIN pelanggan p ON n.id_pelanggan = p.id
    ORDER BY n.tanggal DESC;
END$$

CREATE DEFINER=`u577611106_PemilikToko`@`127.0.0.1` PROCEDURE `sp_LihatDaftarReturPembelian` ()   BEGIN
    SELECT 
        r.no_retur, r.tanggal, n.no_nota, b.nama_barang, 
        r.jumlah, r.status, r.total_refund
    FROM retur_pembelian r
    JOIN nota_pembelian n ON r.id_nota_pembelian = n.id
    JOIN barang b ON r.id_barang = b.id
    ORDER BY r.tanggal DESC;
END$$

CREATE DEFINER=`u577611106_PemilikToko`@`127.0.0.1` PROCEDURE `sp_LihatDaftarReturPenjualan` ()   BEGIN
    SELECT 
        r.no_retur, r.tanggal, n.no_nota, b.nama_barang, 
        r.jumlah, r.status, r.total_refund
    FROM retur_penjualan r
    JOIN nota_penjualan n ON r.id_nota_penjualan = n.id
    JOIN barang b ON r.id_barang = b.id
    ORDER BY r.tanggal DESC;
END$$

CREATE DEFINER=`u577611106_PemilikToko`@`127.0.0.1` PROCEDURE `sp_LihatDetailNotaPembelian` (IN `p_no_nota` VARCHAR(255))   BEGIN
    SELECT 
        b.kode_barang, b.nama_barang, 
        d.jumlah, d.harga_beli, d.subtotal
    FROM detail_pembelian d
    JOIN nota_pembelian n ON d.id_nota_pembelian = n.id
    JOIN barang b ON d.id_barang = b.id
    WHERE n.no_nota = p_no_nota;
END$$

CREATE DEFINER=`u577611106_PemilikToko`@`127.0.0.1` PROCEDURE `sp_LihatKartuStok` (IN `p_kode_barang` VARCHAR(255))   BEGIN
    SELECT 
        k.tanggal,
        k.jenis_transaksi,
        k.no_referensi,
        k.masuk,
        k.keluar,
        k.stok_akhir
    FROM kartu_stok k
    JOIN barang b ON k.id_barang = b.id
    WHERE b.kode_barang = p_kode_barang
    ORDER BY k.created_at DESC;
END$$

CREATE DEFINER=`u577611106_PemilikToko`@`127.0.0.1` PROCEDURE `sp_LihatKasKeluar` ()   BEGIN
    SELECT * FROM kas WHERE jenis = 'keluar' ORDER BY created_at DESC;
END$$

CREATE DEFINER=`u577611106_PemilikToko`@`127.0.0.1` PROCEDURE `sp_LihatKasMasuk` ()   BEGIN
    SELECT * FROM kas WHERE jenis = 'masuk' ORDER BY created_at DESC;
END$$

CREATE DEFINER=`u577611106_PemilikToko`@`127.0.0.1` PROCEDURE `sp_LihatKategori` ()   BEGIN
    SELECT * FROM kategori ORDER BY id DESC;
END$$

CREATE DEFINER=`u577611106_PemilikToko`@`127.0.0.1` PROCEDURE `sp_LihatPelanggan` ()   BEGIN
    SELECT * FROM pelanggan ORDER BY id DESC;
END$$

CREATE DEFINER=`u577611106_PemilikToko`@`127.0.0.1` PROCEDURE `sp_LihatRiwayatKas` ()   BEGIN
    SELECT * FROM kas ORDER BY created_at DESC;
END$$

CREATE DEFINER=`u577611106_PemilikToko`@`127.0.0.1` PROCEDURE `sp_LihatSupplier` ()   BEGIN
    SELECT * FROM supplier ORDER BY id DESC;
END$$

CREATE DEFINER=`u577611106_PemilikToko`@`127.0.0.1` PROCEDURE `sp_TambahBarang` (IN `p_kode` VARCHAR(255), IN `p_nama` VARCHAR(255), IN `p_id_kategori` BIGINT, IN `p_harga_beli` DECIMAL(12,2), IN `p_harga_jual` DECIMAL(12,2), IN `p_stok` INT)   BEGIN
    INSERT INTO barang (kode_barang, nama_barang, id_kategori, harga_beli, harga_jual, stok, created_at, updated_at)
    VALUES (p_kode, p_nama, p_id_kategori, p_harga_beli, p_harga_jual, p_stok, NOW(), NOW());
END$$

CREATE DEFINER=`u577611106_PemilikToko`@`127.0.0.1` PROCEDURE `sp_TambahDetailPembelian` (IN `p_no_nota` VARCHAR(255), IN `p_id_barang` BIGINT, IN `p_jumlah` INT, IN `p_harga_beli` DECIMAL(12,2), IN `p_subtotal` DECIMAL(12,2), IN `p_id_user` BIGINT)   BEGIN
    DECLARE v_id_nota BIGINT;
    DECLARE v_tanggal DATE;
    DECLARE v_stok_baru INT;

    -- Ambil ID Nota
    SELECT id, tanggal INTO v_id_nota, v_tanggal FROM nota_pembelian WHERE no_nota = p_no_nota LIMIT 1;

    -- Simpan Detail
    INSERT INTO detail_pembelian (id_nota_pembelian, id_barang, jumlah, harga_beli, subtotal, created_at, updated_at) 
    VALUES (v_id_nota, p_id_barang, p_jumlah, p_harga_beli, p_subtotal, NOW(), NOW());

    -- Update Stok Barang
    UPDATE barang SET stok = stok + p_jumlah WHERE id = p_id_barang;
    SELECT stok INTO v_stok_baru FROM barang WHERE id = p_id_barang;

    -- FIX UTAMA: Ubah 'masuk' jadi 'pembelian' agar diterima oleh Database
    INSERT INTO kartu_stok (id_barang, id_user, tanggal, jenis_transaksi, no_referensi, masuk, keluar, stok_akhir, created_at, updated_at) 
    VALUES (p_id_barang, p_id_user, v_tanggal, 'pembelian', p_no_nota, p_jumlah, 0, v_stok_baru, NOW(), NOW());
END$$

CREATE DEFINER=`u577611106_PemilikToko`@`127.0.0.1` PROCEDURE `sp_TambahDetailPenjualan` (IN `p_no_nota` VARCHAR(255), IN `p_id_barang` BIGINT, IN `p_jumlah` INT, IN `p_harga_jual` DECIMAL(12,2), IN `p_subtotal` DECIMAL(12,2), IN `p_id_user` BIGINT)   BEGIN
    DECLARE v_id_nota BIGINT;
    DECLARE v_tanggal DATE;
    DECLARE v_stok_sisa INT;

    -- Ambil ID Nota
    SELECT id, tanggal INTO v_id_nota, v_tanggal FROM nota_penjualan WHERE no_nota = p_no_nota LIMIT 1;

    -- Simpan Detail
    INSERT INTO detail_penjualan (id_nota_penjualan, id_barang, jumlah, harga_jual, subtotal, created_at, updated_at) 
    VALUES (v_id_nota, p_id_barang, p_jumlah, p_harga_jual, p_subtotal, NOW(), NOW());

    -- Update Stok Barang
    UPDATE barang SET stok = stok - p_jumlah WHERE id = p_id_barang;
    SELECT stok INTO v_stok_sisa FROM barang WHERE id = p_id_barang;

    -- FIX UTAMA: Ubah 'keluar' jadi 'penjualan' agar diterima oleh Database
    INSERT INTO kartu_stok (id_barang, id_user, tanggal, jenis_transaksi, no_referensi, masuk, keluar, stok_akhir, created_at, updated_at) 
    VALUES (p_id_barang, p_id_user, v_tanggal, 'penjualan', p_no_nota, 0, p_jumlah, v_stok_sisa, NOW(), NOW());
END$$

CREATE DEFINER=`u577611106_PemilikToko`@`127.0.0.1` PROCEDURE `sp_TambahKasKeluar` (IN `p_tanggal` DATE, IN `p_keterangan` VARCHAR(255), IN `p_jumlah` DECIMAL(12,2))   BEGIN
    DECLARE v_saldo_akhir DECIMAL(15,2);

    -- 1. Update Wallet (Subtract)
    UPDATE dompet_toko SET saldo_saat_ini = saldo_saat_ini - p_jumlah WHERE id = 1;

    -- 2. Get New Balance
    SELECT saldo_saat_ini INTO v_saldo_akhir FROM dompet_toko WHERE id = 1;

    -- 3. Record History (Store as negative number for visual clarity if desired, or positive with type 'keluar')
    -- Here we store as provided (usually positive input), handled as 'keluar' type
    INSERT INTO kas (tanggal, jenis, keterangan, jumlah, saldo_terakhir, created_at, updated_at)
    VALUES (p_tanggal, 'keluar', p_keterangan, p_jumlah, v_saldo_akhir, NOW(), NOW());
END$$

CREATE DEFINER=`u577611106_PemilikToko`@`127.0.0.1` PROCEDURE `sp_TambahKasMasuk` (IN `p_tanggal` DATE, IN `p_keterangan` VARCHAR(255), IN `p_jumlah` DECIMAL(12,2))   BEGIN
    DECLARE v_saldo_akhir DECIMAL(15,2);

    -- 1. Update Wallet (Add)
    UPDATE dompet_toko SET saldo_saat_ini = saldo_saat_ini + p_jumlah WHERE id = 1;

    -- 2. Get New Balance
    SELECT saldo_saat_ini INTO v_saldo_akhir FROM dompet_toko WHERE id = 1;

    -- 3. Record History
    INSERT INTO kas (tanggal, jenis, keterangan, jumlah, saldo_terakhir, created_at, updated_at)
    VALUES (p_tanggal, 'masuk', p_keterangan, p_jumlah, v_saldo_akhir, NOW(), NOW());
END$$

CREATE DEFINER=`u577611106_PemilikToko`@`127.0.0.1` PROCEDURE `sp_TambahKategori` (IN `p_kode` VARCHAR(255), IN `p_nama` VARCHAR(255))   BEGIN
    INSERT INTO kategori (kode_kategori, nama_kategori, created_at, updated_at)
    VALUES (p_kode, p_nama, NOW(), NOW());
END$$

CREATE DEFINER=`u577611106_PemilikToko`@`127.0.0.1` PROCEDURE `sp_TambahNotaPembelian` (IN `p_no_nota` VARCHAR(255), IN `p_id_supplier` BIGINT, IN `p_tanggal` DATE, IN `p_jenis_pembayaran` VARCHAR(50), IN `p_subtotal` DECIMAL(12,2), IN `p_diskon` DECIMAL(12,2), IN `p_ongkir` DECIMAL(12,2), IN `p_grand_total` DECIMAL(12,2))   BEGIN
    INSERT INTO nota_pembelian (
        no_nota, id_supplier, tanggal, jenis_pembayaran, 
        subtotal, diskon, ongkir, grand_total, created_at, updated_at
    ) VALUES (
        p_no_nota, p_id_supplier, p_tanggal, p_jenis_pembayaran, 
        p_subtotal, p_diskon, p_ongkir, p_grand_total, NOW(), NOW()
    );
END$$

CREATE DEFINER=`u577611106_PemilikToko`@`127.0.0.1` PROCEDURE `sp_TambahNotaPenjualan` (IN `p_no_nota` VARCHAR(255), IN `p_id_pelanggan` BIGINT, IN `p_tanggal` DATE, IN `p_jenis_pembayaran` VARCHAR(50), IN `p_subtotal` DECIMAL(12,2), IN `p_ongkir` DECIMAL(12,2), IN `p_grand_total` DECIMAL(12,2))   BEGIN
    INSERT INTO nota_penjualan (
        no_nota, id_pelanggan, tanggal, jenis_pembayaran, 
        subtotal, ongkir, grand_total, created_at, updated_at
    ) VALUES (
        p_no_nota, p_id_pelanggan, p_tanggal, p_jenis_pembayaran, 
        p_subtotal, p_ongkir, p_grand_total, NOW(), NOW()
    );
END$$

CREATE DEFINER=`u577611106_PemilikToko`@`127.0.0.1` PROCEDURE `sp_TambahPelanggan` (IN `p_kode` VARCHAR(255), IN `p_nama` VARCHAR(255), IN `p_alamat` TEXT, IN `p_kontak` VARCHAR(255), IN `p_email` VARCHAR(255))   BEGIN
    INSERT INTO pelanggan (kode_pelanggan, nama_pelanggan, alamat, kontak, email, created_at, updated_at)
    VALUES (p_kode, p_nama, p_alamat, p_kontak, p_email, NOW(), NOW());
END$$

CREATE DEFINER=`u577611106_PemilikToko`@`127.0.0.1` PROCEDURE `sp_TambahReturPembelian` (IN `p_no_retur` VARCHAR(255), IN `p_no_nota_asal` VARCHAR(255), IN `p_kode_barang` VARCHAR(255), IN `p_tanggal` DATE, IN `p_jumlah` INT, IN `p_sumber` VARCHAR(50), IN `p_catatan` TEXT, IN `p_status` VARCHAR(50), IN `p_total_refund` DECIMAL(12,2), IN `p_ongkir` DECIMAL(12,2), IN `p_id_user` BIGINT)   BEGIN
    DECLARE v_id_nota BIGINT;
    DECLARE v_id_barang BIGINT;

    SELECT id INTO v_id_nota FROM nota_pembelian WHERE no_nota = p_no_nota_asal LIMIT 1;
    SELECT id INTO v_id_barang FROM barang WHERE kode_barang = p_kode_barang LIMIT 1;

    INSERT INTO retur_pembelian (
        no_retur, id_nota_pembelian, id_barang, tanggal, jumlah, sumber_stok, catatan, status, total_refund, ongkir, created_at, updated_at
    ) VALUES (
        p_no_retur, v_id_nota, v_id_barang, p_tanggal, p_jumlah, p_sumber, p_catatan, p_status, p_total_refund, p_ongkir, NOW(), NOW()
    );
END$$

CREATE DEFINER=`u577611106_PemilikToko`@`127.0.0.1` PROCEDURE `sp_TambahReturPenjualan` (IN `p_no_retur` VARCHAR(255), IN `p_no_nota_asal` VARCHAR(255), IN `p_kode_barang` VARCHAR(255), IN `p_tanggal` DATE, IN `p_jumlah` INT, IN `p_kondisi` VARCHAR(50), IN `p_jenis_retur` VARCHAR(50), IN `p_catatan` TEXT, IN `p_status` VARCHAR(50), IN `p_total_refund` DECIMAL(12,2), IN `p_ongkir` DECIMAL(12,2), IN `p_id_user` BIGINT)   BEGIN
    DECLARE v_id_nota BIGINT;
    DECLARE v_id_barang BIGINT;

    -- Get IDs
    SELECT id INTO v_id_nota FROM nota_penjualan WHERE no_nota = p_no_nota_asal LIMIT 1;
    SELECT id INTO v_id_barang FROM barang WHERE kode_barang = p_kode_barang LIMIT 1;

    -- Insert ONLY (No Stock Update Here)
    INSERT INTO retur_penjualan (
        no_retur, id_nota_penjualan, id_barang, tanggal, jumlah, 
        kondisi_barang, jenis_retur, catatan, status, total_refund, ongkir, created_at, updated_at
    ) VALUES (
        p_no_retur, v_id_nota, v_id_barang, p_tanggal, p_jumlah, 
        p_kondisi, p_jenis_retur, p_catatan, p_status, p_total_refund, p_ongkir, NOW(), NOW()
    );
END$$

CREATE DEFINER=`u577611106_PemilikToko`@`127.0.0.1` PROCEDURE `sp_TambahSupplier` (IN `p_kode` VARCHAR(255), IN `p_nama` VARCHAR(255), IN `p_alamat` TEXT, IN `p_kontak` VARCHAR(255), IN `p_catatan` TEXT)   BEGIN
    INSERT INTO supplier (kode_supplier, nama_supplier, alamat, kontak, catatan, created_at, updated_at)
    VALUES (p_kode, p_nama, p_alamat, p_kontak, p_catatan, NOW(), NOW());
END$$

CREATE DEFINER=`u577611106_PemilikToko`@`127.0.0.1` PROCEDURE `sp_UpdateBarang` (IN `p_id` BIGINT, IN `p_nama` VARCHAR(255), IN `p_id_kategori` BIGINT, IN `p_harga_beli` DECIMAL(12,2), IN `p_harga_jual` DECIMAL(12,2))   BEGIN
    UPDATE barang 
    SET nama_barang = p_nama,
        id_kategori = p_id_kategori,
        harga_beli = p_harga_beli,
        harga_jual = p_harga_jual,
        updated_at = NOW()
    WHERE id = p_id;
END$$

CREATE DEFINER=`u577611106_PemilikToko`@`127.0.0.1` PROCEDURE `sp_UpdateKategori` (IN `p_id` BIGINT, IN `p_nama` VARCHAR(255))   BEGIN
    UPDATE kategori 
    SET nama_kategori = p_nama, 
        updated_at = NOW()
    WHERE id = p_id;
END$$

CREATE DEFINER=`u577611106_PemilikToko`@`127.0.0.1` PROCEDURE `sp_UpdatePelanggan` (IN `p_id` BIGINT, IN `p_nama` VARCHAR(255), IN `p_alamat` TEXT, IN `p_kontak` VARCHAR(255), IN `p_email` VARCHAR(255))   BEGIN
    UPDATE pelanggan 
    SET nama_pelanggan = p_nama,
        alamat = p_alamat,
        kontak = p_kontak,
        email = p_email,
        updated_at = NOW()
    WHERE id = p_id;
END$$

CREATE DEFINER=`u577611106_PemilikToko`@`127.0.0.1` PROCEDURE `sp_UpdateStock` (IN `p_id_barang` BIGINT, IN `p_jumlah` INT, IN `p_jenis_transaksi` VARCHAR(50), IN `p_no_referensi` VARCHAR(255), IN `p_kolom_stok` VARCHAR(50), IN `p_tipe_stok_op` VARCHAR(10))   BEGIN
    DECLARE v_saldo_awal INT;
    DECLARE v_saldo_akhir INT;
    DECLARE v_masuk INT DEFAULT 0;
    DECLARE v_keluar INT DEFAULT 0;

    -- 1. Get current stock based on the column name
    SET @sql_saldo_awal = CONCAT('SELECT `', p_kolom_stok, '` INTO @saldo_awal FROM `barang` WHERE `id` = ?');
    PREPARE stmt_saldo_awal FROM @sql_saldo_awal;
    EXECUTE stmt_saldo_awal USING p_id_barang;
    SET v_saldo_awal = @saldo_awal;

    -- 2. Calculate new stock
    IF p_tipe_stok_op = 'Masuk' THEN
        SET v_saldo_akhir = v_saldo_awal + p_jumlah;
        SET v_masuk = p_jumlah;
    ELSE -- 'Keluar'
        SET v_saldo_akhir = v_saldo_awal - p_jumlah;
        SET v_keluar = p_jumlah;
    END IF;

    -- 3. Update stock in 'barang' table
    SET @sql_update = CONCAT('UPDATE `barang` SET `', p_kolom_stok, '` = ? WHERE `id` = ?');
    PREPARE stmt_update FROM @sql_update;
    EXECUTE stmt_update USING v_saldo_akhir, p_id_barang;

    -- 4. Insert into 'kartu_stok'
    INSERT INTO `kartu_stok` (id_barang, id_user, tanggal, jenis_transaksi, no_referensi, masuk, keluar, stok_akhir, created_at, updated_at)
    VALUES (p_id_barang, 
            (SELECT id FROM users WHERE role = 'owner' LIMIT 1), 
            NOW(), 
            p_jenis_transaksi,
            p_no_referensi,
            v_masuk,
            v_keluar,
            v_saldo_akhir,
            NOW(), 
            NOW()
            );
    
    DEALLOCATE PREPARE stmt_saldo_awal;
    DEALLOCATE PREPARE stmt_update;
END$$

CREATE DEFINER=`u577611106_PemilikToko`@`127.0.0.1` PROCEDURE `sp_UpdateSupplier` (IN `p_id` BIGINT, IN `p_nama` VARCHAR(255), IN `p_alamat` TEXT, IN `p_kontak` VARCHAR(255), IN `p_catatan` TEXT)   BEGIN
    UPDATE supplier 
    SET nama_supplier = p_nama,
        alamat = p_alamat,
        kontak = p_kontak,
        catatan = p_catatan,
        updated_at = NOW()
    WHERE id = p_id;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_kategori` bigint(20) UNSIGNED NOT NULL,
  `kode_barang` varchar(255) NOT NULL,
  `nama_barang` varchar(255) NOT NULL,
  `harga_beli` decimal(12,2) NOT NULL,
  `harga_jual` decimal(12,2) NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `stok_rusak` int(11) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`id`, `id_kategori`, `kode_barang`, `nama_barang`, `harga_beli`, `harga_jual`, `stok`, `stok_rusak`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 2, 'BR001', 'Kabel NYA', 12000.00, 15000.00, 1192, 9, '2025-11-18 17:23:16', '2026-01-13 07:03:25', NULL),
(5, 5, 'BR002', 'Panasonic', 22000.00, 23000.00, 147, 0, '2025-11-21 07:35:08', '2025-12-16 19:03:35', NULL),
(8, 5, 'BR003', 'Sharp', 17000.00, 21000.00, 34, 19, '2025-11-23 16:25:04', '2025-11-23 16:25:04', NULL),
(9, 7, 'BR004', 'Cat6', 23000.00, 27000.00, 122, 0, '2025-11-25 20:30:53', '2025-11-25 20:30:53', NULL),
(10, 9, 'BR005', 'Rice Cooker Maspion', 145000.00, 165000.00, 35, 4, '2025-11-25 20:31:46', '2025-11-25 20:31:46', NULL),
(11, 5, 'BR006', 'Philips LED', 0.00, 17000.00, 7, 1, '2025-11-25 20:32:59', '2025-12-03 03:51:25', NULL),
(12, 5, 'BR007', 'Osram', 15000.00, 18000.00, 0, 0, '2025-11-26 02:00:32', '2025-12-19 04:21:31', '2025-12-19 04:21:42'),
(14, 5, 'BR008', 'Kabel UTP1', 23001.00, 26001.00, 34, 0, '2025-11-26 06:20:02', '2025-12-16 12:26:04', '2025-12-16 12:26:09'),
(15, 2, 'BR009', 'Kabel NYM', 18000.00, 21000.00, 0, 0, '2025-11-26 08:26:36', '2025-11-26 08:26:36', NULL),
(16, 2, 'BR010', 'Kabel UTPS', 19000.00, 21000.00, 0, 0, '2025-12-03 03:52:12', '2025-12-14 13:27:54', NULL),
(17, 7, 'BR011', 'Sharp', 1000.00, 500.00, 0, 0, '2025-12-03 03:55:53', '2025-12-03 03:55:53', '2026-01-22 06:35:37'),
(18, 9, 'BR012', 'Karet Seal Anti Bocor', 2222.00, 25000.00, 206, 3, '2025-12-03 03:59:00', '2025-12-16 07:26:23', '2025-12-16 07:26:55'),
(19, 2, 'BR013', 'Kabel 8x2', 20009.00, 29999.00, 0, 0, '2025-12-20 15:10:21', '2025-12-20 15:10:21', '2025-12-20 15:10:26'),
(20, 2, 'BR014', 'Kabel Koaxial', 22000.00, 25000.00, 0, 0, '2026-01-11 13:14:18', '2026-01-11 13:22:57', '2026-01-11 13:23:03'),
(21, 9, 'BR015', 'Rice Cooker LG', 160000.00, 180000.00, 10, 0, '2026-01-22 06:35:06', '2026-01-22 06:35:28', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `detail_pembelian`
--

CREATE TABLE `detail_pembelian` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_nota_pembelian` bigint(20) UNSIGNED NOT NULL,
  `id_barang` bigint(20) UNSIGNED NOT NULL,
  `jumlah` int(11) NOT NULL,
  `harga_beli` decimal(12,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `detail_pembelian`
--

INSERT INTO `detail_pembelian` (`id`, `id_nota_pembelian`, `id_barang`, `jumlah`, `harga_beli`, `subtotal`, `created_at`, `updated_at`) VALUES
(2, 2, 1, 12, 12000.00, 144000.00, '2025-11-23 17:36:25', '2025-11-23 17:36:25'),
(3, 3, 1, 12, 12000.00, 144000.00, '2025-11-23 17:50:20', '2025-11-23 17:50:20'),
(4, 4, 1, 1, 12000.00, 12000.00, '2025-11-25 13:14:09', '2025-11-25 13:14:09'),
(5, 4, 5, 2, 12000.00, 24000.00, '2025-11-25 13:14:09', '2025-11-25 13:14:09'),
(6, 5, 1, 2, 12000.00, 24000.00, '2025-11-25 15:17:35', '2025-11-25 15:17:35'),
(7, 6, 1, 3, 12000.00, 36000.00, '2025-11-25 17:11:38', '2025-11-25 17:11:38'),
(8, 7, 1, 100, 12000.00, 1200000.00, '2025-11-25 18:20:38', '2025-11-25 18:20:38'),
(9, 7, 5, 100, 12000.00, 1200000.00, '2025-11-25 18:20:38', '2025-11-25 18:20:38'),
(10, 7, 8, 100, 17000.00, 1700000.00, '2025-11-25 18:20:38', '2025-11-25 18:20:38'),
(11, 8, 14, 34, 23000.00, 782000.00, '2025-11-26 06:20:38', '2025-11-26 06:20:38'),
(12, 9, 11, 21, 14000.00, 294000.00, '2025-11-26 06:27:44', '2025-11-26 06:27:44'),
(13, 10, 1, 21, 12000.00, 252000.00, '2025-11-26 06:36:26', '2025-11-26 06:36:26'),
(14, 11, 9, 23, 23000.00, 529000.00, '2025-11-26 06:37:49', '2025-11-26 06:37:49'),
(15, 12, 10, 2, 145000.00, 290000.00, '2025-11-26 08:02:48', '2025-11-26 08:02:48'),
(16, 13, 1, 1, 12000.00, 12000.00, '2025-11-26 08:09:07', '2025-11-26 08:09:07'),
(17, 13, 5, 70, 12000.00, 840000.00, '2025-11-26 08:09:07', '2025-11-26 08:09:07'),
(18, 14, 1, 12, 12000.00, 144000.00, '2025-11-26 09:01:04', '2025-11-26 09:01:04'),
(19, 15, 1, 23, 12000.00, 276000.00, '2025-11-26 21:26:00', '2025-11-26 21:26:00'),
(20, 16, 1, 12, 12000.00, 144000.00, '2025-11-26 22:02:17', '2025-11-26 22:02:17'),
(21, 17, 10, 3, 145000.00, 435000.00, '2025-11-26 22:02:40', '2025-11-26 22:02:40'),
(22, 18, 1, 12, 12000.00, 144000.00, '2025-11-27 03:23:58', '2025-11-27 03:23:58'),
(23, 19, 5, 12, 12000.00, 144000.00, '2025-11-27 06:31:46', '2025-11-27 06:31:46'),
(24, 20, 1, 12, 12000.00, 144000.00, '2025-11-27 07:16:54', '2025-11-27 07:16:54'),
(25, 21, 5, 12, 12000.00, 144000.00, '2025-11-27 07:24:36', '2025-11-27 07:24:36'),
(26, 22, 1, 12, 12000.00, 144000.00, '2025-11-27 07:33:48', '2025-11-27 07:33:48'),
(27, 23, 5, 5, 12000.00, 60000.00, '2025-11-27 08:01:56', '2025-11-27 08:01:56'),
(28, 24, 5, 2, 12000.00, 24000.00, '2025-11-27 08:09:03', '2025-11-27 08:09:03'),
(29, 25, 5, 2, 12000.00, 24000.00, '2025-11-27 08:13:08', '2025-11-27 08:13:08'),
(30, 26, 1, 12, 12000.00, 144000.00, '2025-11-27 08:16:44', '2025-11-27 08:16:44'),
(31, 27, 5, 1, 12000.00, 12000.00, '2025-11-27 08:21:17', '2025-11-27 08:21:17'),
(32, 28, 10, 2, 145000.00, 290000.00, '2025-11-27 09:20:09', '2025-11-27 09:20:09'),
(33, 29, 5, 2, 12000.00, 24000.00, '2025-11-27 14:52:11', '2025-11-27 14:52:11'),
(34, 30, 5, 2, 12000.00, 24000.00, '2025-11-27 15:01:09', '2025-11-27 15:01:09'),
(35, 31, 1, 2, 12000.00, 24000.00, '2025-11-27 15:20:35', '2025-11-27 15:20:35'),
(36, 32, 5, 1, 12000.00, 12000.00, '2025-11-27 15:38:20', '2025-11-27 15:38:20'),
(37, 33, 8, 10, 17000.00, 170000.00, '2025-11-27 15:50:28', '2025-11-27 15:50:28'),
(38, 34, 1, 1, 12000.00, 12000.00, '2025-11-27 15:51:28', '2025-11-27 15:51:28'),
(39, 35, 10, 1, 145000.00, 145000.00, '2025-11-27 15:52:30', '2025-11-27 15:52:30'),
(40, 36, 1, 2, 12000.00, 24000.00, '2025-11-27 18:25:54', '2025-11-27 18:25:54'),
(41, 37, 5, 2, 12000.00, 24000.00, '2025-11-27 18:42:30', '2025-11-27 18:42:30'),
(42, 38, 5, 2, 12000.00, 24000.00, '2025-11-27 18:48:30', '2025-11-27 18:48:30'),
(43, 39, 8, 2, 17000.00, 34000.00, '2025-11-27 18:54:03', '2025-11-27 18:54:03'),
(44, 42, 9, 1, 23000.00, 23000.00, '2025-11-27 18:55:28', '2025-11-27 18:55:28'),
(45, 43, 9, 2, 23000.00, 46000.00, '2025-11-27 18:55:49', '2025-11-27 18:55:49'),
(46, 43, 5, 12, 12000.00, 144000.00, '2025-11-27 18:55:49', '2025-11-27 18:55:49'),
(47, 43, 1, 3, 12000.00, 36000.00, '2025-11-27 18:55:49', '2025-11-27 18:55:49'),
(48, 43, 10, 2, 145000.00, 290000.00, '2025-11-27 18:55:49', '2025-11-27 18:55:49'),
(49, 44, 1, 1, 12000.00, 12000.00, '2025-11-27 19:06:04', '2025-11-27 19:06:04'),
(50, 45, 8, 1, 17000.00, 17000.00, '2025-11-27 19:06:13', '2025-11-27 19:06:13'),
(51, 46, 5, 1, 12000.00, 12000.00, '2025-11-28 02:43:28', '2025-11-28 02:43:28'),
(52, 47, 1, 12, 12000.00, 144000.00, '2025-11-28 05:42:29', '2025-11-28 05:42:29'),
(53, 48, 1, 2, 12000.00, 24000.00, '2025-11-28 08:55:05', '2025-11-28 08:55:05'),
(54, 48, 8, 3, 17000.00, 51000.00, '2025-11-28 08:55:05', '2025-11-28 08:55:05'),
(55, 49, 1, 11, 12000.00, 132000.00, '2025-11-28 10:07:36', '2025-11-28 10:07:36'),
(56, 49, 5, 8, 12000.00, 96000.00, '2025-11-28 10:07:36', '2025-11-28 10:07:36'),
(57, 49, 11, 3, 14000.00, 42000.00, '2025-11-28 10:07:36', '2025-11-28 10:07:36'),
(58, 49, 10, 7, 145000.00, 1015000.00, '2025-11-28 10:07:36', '2025-11-28 10:07:36'),
(59, 50, 8, 3, 17000.00, 51000.00, '2025-12-02 07:39:02', '2025-12-02 07:39:02'),
(60, 51, 5, 3, 12000.00, 36000.00, '2025-12-02 19:47:12', '2025-12-02 19:47:12'),
(61, 52, 5, 3, 12000.00, 36000.00, '2025-12-02 19:47:43', '2025-12-02 19:47:43'),
(62, 53, 10, 3, 145000.00, 435000.00, '2025-12-02 19:54:55', '2025-12-02 19:54:55'),
(63, 54, 10, 2, 145000.00, 290000.00, '2025-12-02 20:15:06', '2025-12-02 20:15:06'),
(64, 55, 5, 2, 12000.00, 24000.00, '2025-12-03 01:18:55', '2025-12-03 01:18:55'),
(65, 56, 1, 12, 12000.00, 144000.00, '2025-12-03 03:55:55', '2025-12-03 03:55:55'),
(66, 57, 18, 10, 2222.00, 22220.00, '2025-12-03 04:01:12', '2025-12-03 04:01:12'),
(67, 58, 18, 200, 2222.00, 444400.00, '2025-12-03 04:10:55', '2025-12-03 04:10:55'),
(68, 59, 5, 3, 12000.00, 36000.00, '2025-12-03 04:40:37', '2025-12-03 04:40:37'),
(69, 60, 1, 2, 12000.00, 24000.00, '2025-12-03 04:41:09', '2025-12-03 04:41:09'),
(70, 61, 5, 2, 12000.00, 24000.00, '2025-12-14 16:20:37', '2025-12-14 16:20:37'),
(71, 62, 1, 999, 12000.00, 11988000.00, '2025-12-16 02:14:00', '2025-12-16 02:14:00'),
(72, 63, 1, 100, 12000.00, 1200000.00, '2025-12-16 02:14:45', '2025-12-16 02:14:45'),
(73, 64, 9, 122, 23000.00, 2806000.00, '2025-12-16 02:19:27', '2025-12-16 02:19:27'),
(74, 65, 10, 30, 145000.00, 4350000.00, '2025-12-16 02:30:40', '2025-12-16 02:30:40'),
(75, 66, 18, 7, 2222.00, 15554.00, '2025-12-16 07:26:39', '2025-12-16 07:26:39'),
(76, 67, 5, 4, 22000.00, 88000.00, '2025-12-22 03:45:38', '2025-12-22 03:45:38'),
(77, 68, 8, 2, 17000.00, 34000.00, '2026-01-11 18:13:43', '2026-01-11 18:13:43'),
(78, 69, 8, 2, 17000.00, 34000.00, '2026-01-11 18:41:20', '2026-01-11 18:41:20'),
(79, 70, 21, 10, 160000.00, 1600000.00, '2026-01-22 06:40:14', '2026-01-22 06:40:14'),
(80, 71, 1, 2, 12000.00, 24000.00, '2026-01-29 16:07:42', '2026-01-29 16:07:42');

-- --------------------------------------------------------

--
-- Table structure for table `detail_penjualan`
--

CREATE TABLE `detail_penjualan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_nota_penjualan` bigint(20) UNSIGNED NOT NULL,
  `id_barang` bigint(20) UNSIGNED NOT NULL,
  `jumlah` int(11) NOT NULL,
  `harga_jual` decimal(12,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `detail_penjualan`
--

INSERT INTO `detail_penjualan` (`id`, `id_nota_penjualan`, `id_barang`, `jumlah`, `harga_jual`, `subtotal`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 12, 15000.00, 180000.00, '2025-11-21 07:47:27', '2025-11-21 07:47:27'),
(2, 2, 1, 12, 15000.00, 180000.00, '2025-11-23 18:43:01', '2025-11-23 18:43:01'),
(3, 3, 8, 12, 21000.00, 252000.00, '2025-11-24 15:16:49', '2025-11-24 15:16:49'),
(4, 4, 1, 34, 15000.00, 510000.00, '2025-11-24 15:24:12', '2025-11-24 15:24:12'),
(5, 5, 8, 3, 21000.00, 63000.00, '2025-11-24 16:19:45', '2025-11-24 16:19:45'),
(6, 6, 8, 3, 21000.00, 63000.00, '2025-11-24 17:54:36', '2025-11-24 17:54:36'),
(7, 7, 8, 5, 21000.00, 105000.00, '2025-11-24 18:01:11', '2025-11-24 18:01:11'),
(8, 8, 1, 7, 15000.00, 105000.00, '2025-11-24 18:31:20', '2025-11-24 18:31:20'),
(9, 8, 8, 3, 21000.00, 63000.00, '2025-11-24 18:31:20', '2025-11-24 18:31:20'),
(10, 9, 5, 37, 15000.00, 555000.00, '2025-11-25 17:12:39', '2025-11-25 17:12:39'),
(11, 15, 1, 21, 15000.00, 315000.00, '2025-11-26 09:13:20', '2025-11-26 09:13:20'),
(12, 16, 8, 2, 21000.00, 42000.00, '2025-11-26 09:14:12', '2025-11-26 09:14:12'),
(13, 17, 9, 24, 27000.00, 648000.00, '2025-11-26 21:26:25', '2025-11-26 21:26:25'),
(14, 18, 11, 12, 17000.00, 204000.00, '2025-11-27 06:08:51', '2025-11-27 06:08:51'),
(15, 19, 1, 12, 15000.00, 180000.00, '2025-11-27 06:40:16', '2025-11-27 06:40:16'),
(16, 20, 5, 12, 15000.00, 180000.00, '2025-11-27 07:16:41', '2025-11-27 07:16:41'),
(17, 21, 8, 12, 21000.00, 252000.00, '2025-11-27 07:33:57', '2025-11-27 07:33:57'),
(18, 22, 5, 2, 15000.00, 30000.00, '2025-11-27 09:23:06', '2025-11-27 09:23:06'),
(19, 23, 5, 12, 15000.00, 180000.00, '2025-11-27 14:59:51', '2025-11-27 14:59:51'),
(20, 24, 5, 2, 15000.00, 30000.00, '2025-11-27 15:00:47', '2025-11-27 15:00:47'),
(21, 25, 5, 2, 15000.00, 30000.00, '2025-11-27 15:02:58', '2025-11-27 15:02:58'),
(22, 26, 5, 12, 15000.00, 180000.00, '2025-11-27 15:50:41', '2025-11-27 15:50:41'),
(23, 27, 1, 1, 15000.00, 15000.00, '2025-11-27 17:27:24', '2025-11-27 17:27:24'),
(24, 28, 5, 2, 15000.00, 30000.00, '2025-11-28 02:57:39', '2025-11-28 02:57:39'),
(25, 29, 10, 1, 165000.00, 165000.00, '2025-11-28 04:24:43', '2025-11-28 04:24:43'),
(26, 30, 8, 3, 21000.00, 63000.00, '2025-11-28 10:12:28', '2025-11-28 10:12:28'),
(27, 30, 1, 2, 15000.00, 30000.00, '2025-11-28 10:12:28', '2025-11-28 10:12:28'),
(28, 30, 11, 5, 17000.00, 85000.00, '2025-11-28 10:12:28', '2025-11-28 10:12:28'),
(29, 31, 8, 3, 21000.00, 63000.00, '2025-11-30 18:35:33', '2025-11-30 18:35:33'),
(30, 32, 10, 2, 165000.00, 330000.00, '2025-12-02 07:40:29', '2025-12-02 07:40:29'),
(31, 33, 8, 3, 21000.00, 63000.00, '2025-12-02 19:57:27', '2025-12-02 19:57:27'),
(32, 34, 5, 3, 15000.00, 45000.00, '2025-12-02 20:14:49', '2025-12-02 20:14:49'),
(33, 35, 5, 2, 15000.00, 30000.00, '2025-12-03 02:15:07', '2025-12-03 02:15:07'),
(34, 36, 1, 1, 15000.00, 15000.00, '2025-12-03 03:53:30', '2025-12-03 03:53:30'),
(35, 36, 8, 3, 21000.00, 63000.00, '2025-12-03 03:53:30', '2025-12-03 03:53:30'),
(36, 36, 9, 2, 27000.00, 54000.00, '2025-12-03 03:53:30', '2025-12-03 03:53:30'),
(37, 37, 10, 2, 165000.00, 330000.00, '2025-12-03 03:57:46', '2025-12-03 03:57:46'),
(38, 38, 18, 7, 25000.00, 175000.00, '2025-12-03 04:04:22', '2025-12-03 04:04:22'),
(39, 39, 5, 1, 15000.00, 15000.00, '2025-12-03 04:05:17', '2025-12-03 04:05:17'),
(40, 40, 8, 24, 21000.00, 504000.00, '2025-12-03 04:29:35', '2025-12-03 04:29:35'),
(41, 41, 10, 5, 165000.00, 825000.00, '2025-12-16 02:17:01', '2025-12-16 02:17:01'),
(42, 42, 10, 6, 165000.00, 990000.00, '2025-12-16 02:29:17', '2025-12-16 02:29:17'),
(43, 43, 10, 6, 165000.00, 990000.00, '2025-12-16 02:29:52', '2025-12-16 02:29:52'),
(44, 44, 18, 4, 25000.00, 100000.00, '2025-12-16 07:20:07', '2025-12-16 07:20:07'),
(45, 45, 5, 3, 23000.00, 69000.00, '2025-12-22 03:57:15', '2025-12-22 03:57:15'),
(46, 46, 5, 1, 23000.00, 23000.00, '2025-12-22 03:57:31', '2025-12-22 03:57:31'),
(47, 47, 1, 30, 14000.00, 420000.00, '2025-12-22 04:26:34', '2025-12-22 04:26:34'),
(48, 48, 5, 1, 23000.00, 23000.00, '2026-01-03 07:15:05', '2026-01-03 07:15:05'),
(49, 48, 10, 1, 165000.00, 165000.00, '2026-01-03 07:15:05', '2026-01-03 07:15:05'),
(50, 49, 8, 7, 21000.00, 147000.00, '2026-01-06 07:25:51', '2026-01-06 07:25:51'),
(51, 49, 1, 6, 14000.00, 84000.00, '2026-01-06 07:25:51', '2026-01-06 07:25:51'),
(52, 50, 1, 2, 15000.00, 30000.00, '2026-01-11 18:31:03', '2026-01-11 18:31:03'),
(53, 51, 8, 3, 21000.00, 63000.00, '2026-01-11 18:36:30', '2026-01-11 18:36:30'),
(54, 52, 1, 2, 15000.00, 30000.00, '2026-01-22 06:12:04', '2026-01-22 06:12:04'),
(55, 52, 5, 2, 23000.00, 46000.00, '2026-01-22 06:12:04', '2026-01-22 06:12:04'),
(56, 53, 1, 10, 15000.00, 150000.00, '2026-01-22 06:22:21', '2026-01-22 06:22:21'),
(57, 53, 5, 10, 23000.00, 230000.00, '2026-01-22 06:22:21', '2026-01-22 06:22:21'),
(58, 54, 1, 14, 15000.00, 210000.00, '2026-01-22 06:41:23', '2026-01-22 06:41:23'),
(59, 55, 5, 10, 23000.00, 230000.00, '2026-01-22 06:48:47', '2026-01-22 06:48:47'),
(60, 55, 1, 10, 15000.00, 150000.00, '2026-01-22 06:48:47', '2026-01-22 06:48:47'),
(61, 56, 1, 2, 15000.00, 30000.00, '2026-01-29 16:09:05', '2026-01-29 16:09:05');

-- --------------------------------------------------------

--
-- Table structure for table `dompet_toko`
--

CREATE TABLE `dompet_toko` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `saldo_saat_ini` decimal(15,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dompet_toko`
--

INSERT INTO `dompet_toko` (`id`, `saldo_saat_ini`, `created_at`, `updated_at`) VALUES
(1, 21223861.00, '2025-11-20 02:48:37', '2026-01-29 16:09:05');

-- --------------------------------------------------------

--
-- Table structure for table `kartu_stok`
--

CREATE TABLE `kartu_stok` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_barang` bigint(20) UNSIGNED NOT NULL,
  `id_user` bigint(20) DEFAULT NULL,
  `tanggal` date NOT NULL,
  `jenis_transaksi` enum('pembelian','penjualan','retur_beli','retur_jual','manual','pemusnahan') NOT NULL,
  `no_referensi` varchar(255) DEFAULT NULL,
  `masuk` int(11) NOT NULL DEFAULT 0,
  `keluar` int(11) NOT NULL DEFAULT 0,
  `stok_akhir` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kartu_stok`
--

INSERT INTO `kartu_stok` (`id`, `id_barang`, `id_user`, `tanggal`, `jenis_transaksi`, `no_referensi`, `masuk`, `keluar`, `stok_akhir`, `created_at`, `updated_at`) VALUES
(4, 1, NULL, '2025-11-24', '', 'PJ-24112025-006', 0, 7, -34, '2025-11-24 18:31:20', '2025-11-24 18:31:20'),
(5, 8, NULL, '2025-11-24', '', 'PJ-24112025-006', 0, 3, -24, '2025-11-24 18:31:20', '2025-11-24 18:31:20'),
(6, 1, NULL, '2025-11-25', '', 'PB-25112025-001', 1, 0, -33, '2025-11-25 13:14:09', '2025-11-25 13:14:09'),
(7, 5, NULL, '2025-11-25', '', 'PB-25112025-001', 2, 0, 2, '2025-11-25 13:14:09', '2025-11-25 13:14:09'),
(8, 1, NULL, '2025-11-25', '', 'PB-25112025-002', 2, 0, -31, '2025-11-25 15:17:35', '2025-11-25 15:17:35'),
(9, 1, NULL, '2025-11-25', '', 'PB-25112025-003', 3, 0, -28, '2025-11-25 17:11:38', '2025-11-25 17:11:38'),
(10, 5, NULL, '2025-11-25', '', 'PJ-25112025-001', 0, 37, -35, '2025-11-25 17:12:39', '2025-11-25 17:12:39'),
(11, 1, NULL, '2025-11-25', '', 'PB-25112025-004', 100, 0, 72, '2025-11-25 18:20:38', '2025-11-25 18:20:38'),
(12, 5, NULL, '2025-11-25', '', 'PB-25112025-004', 100, 0, 65, '2025-11-25 18:20:38', '2025-11-25 18:20:38'),
(13, 8, NULL, '2025-11-25', '', 'PB-25112025-004', 100, 0, 76, '2025-11-25 18:20:38', '2025-11-25 18:20:38'),
(14, 14, 2, '2025-11-26', '', 'PB-26112025-001', 34, 0, 34, '2025-11-26 06:20:38', '2025-11-26 06:20:38'),
(15, 11, 2, '2025-11-26', '', 'PB-26112025-002', 21, 0, 21, '2025-11-26 06:27:44', '2025-11-26 06:27:44'),
(16, 1, 2, '2025-11-26', '', 'PB-26112025-003', 21, 0, 93, '2025-11-26 06:36:26', '2025-11-26 06:36:26'),
(17, 9, 2, '2025-11-26', '', 'PB-26112025-004', 23, 0, 23, '2025-11-26 06:37:49', '2025-11-26 06:37:49'),
(18, 10, 2, '2025-11-26', '', 'PB-26112025-005', 2, 0, 2, '2025-11-26 08:02:48', '2025-11-26 08:02:48'),
(19, 1, 2, '2025-11-26', '', 'PB-26112025-006', 1, 0, 94, '2025-11-26 08:09:07', '2025-11-26 08:09:07'),
(20, 5, 2, '2025-11-26', '', 'PB-26112025-006', 70, 0, 135, '2025-11-26 08:09:07', '2025-11-26 08:09:07'),
(21, 1, 2, '2025-11-26', '', 'PB-26112025-007', 12, 0, 106, '2025-11-26 09:01:04', '2025-11-26 09:01:04'),
(22, 1, 2, '2025-11-26', '', 'PJ-26112025-001', 0, 21, 85, '2025-11-26 09:13:20', '2025-11-26 09:13:20'),
(23, 8, 2, '2025-11-26', '', 'PJ-26112025-002', 0, 2, 74, '2025-11-26 09:14:12', '2025-11-26 09:14:12'),
(24, 1, 2, '2025-11-26', 'retur_beli', 'RB-26112025-001', 0, 3, 82, '2025-11-26 09:19:06', '2025-11-26 09:19:06'),
(25, 8, 2, '2025-11-26', 'retur_jual', 'RL-26112025-001', 1, 0, 75, '2025-11-26 09:20:52', '2025-11-26 09:20:52'),
(26, 1, 2, '2025-11-26', '', 'PB-26112025-008', 23, 0, 105, '2025-11-26 21:26:00', '2025-11-26 21:26:00'),
(27, 9, 2, '2025-11-26', '', 'PJ-26112025-003', 0, 24, -1, '2025-11-26 21:26:25', '2025-11-26 21:26:25'),
(28, 1, 2, '2025-11-26', '', 'PB-26112025-009', 12, 0, 117, '2025-11-26 22:02:17', '2025-11-26 22:02:17'),
(29, 10, 2, '2025-11-26', '', 'PB-26112025-010', 3, 0, 5, '2025-11-26 22:02:40', '2025-11-26 22:02:40'),
(30, 1, 2, '2025-11-27', '', 'PB-27112025-001', 12, 0, 129, '2025-11-27 03:23:58', '2025-11-27 03:23:58'),
(31, 11, 2, '2025-11-27', '', 'PJ-27112025-001', 0, 12, 9, '2025-11-27 06:08:51', '2025-11-27 06:08:51'),
(32, 5, 2, '2025-11-27', '', 'PB-27112025-002', 12, 0, 147, '2025-11-27 06:31:46', '2025-11-27 06:31:46'),
(33, 1, 2, '2025-11-27', '', 'PJ-27112025-002', 0, 12, 117, '2025-11-27 06:40:16', '2025-11-27 06:40:16'),
(34, 5, 2, '2025-11-27', '', 'PJ-27112025-003', 0, 12, 135, '2025-11-27 07:16:41', '2025-11-27 07:16:41'),
(35, 1, 2, '2025-11-27', '', 'PB-27112025-003', 12, 0, 129, '2025-11-27 07:16:54', '2025-11-27 07:16:54'),
(36, 5, 2, '2025-11-27', '', 'PB-27112025-004', 12, 0, 147, '2025-11-27 07:24:36', '2025-11-27 07:24:36'),
(37, 1, 2, '2025-11-27', '', 'PB-27112025-005', 12, 0, 141, '2025-11-27 07:33:48', '2025-11-27 07:33:48'),
(38, 8, 2, '2025-11-27', '', 'PJ-27112025-004', 0, 12, 63, '2025-11-27 07:33:57', '2025-11-27 07:33:57'),
(39, 5, 2, '2025-11-27', '', 'PB-27112025-006', 5, 0, 152, '2025-11-27 08:01:56', '2025-11-27 08:01:56'),
(40, 5, 2, '2025-11-27', '', 'PB-27112025-007', 2, 0, 154, '2025-11-27 08:09:03', '2025-11-27 08:09:03'),
(41, 5, 2, '2025-11-27', '', 'PB-27112025-008', 2, 0, 156, '2025-11-27 08:13:08', '2025-11-27 08:13:08'),
(42, 1, 2, '2025-11-27', '', 'PB-27112025-009', 12, 0, 153, '2025-11-27 08:16:44', '2025-11-27 08:16:44'),
(43, 5, 2, '2025-11-27', '', 'PB-27112025-010', 1, 0, 157, '2025-11-27 08:21:17', '2025-11-27 08:21:17'),
(44, 10, 2, '2025-11-27', '', 'PB-27112025-011', 2, 0, 7, '2025-11-27 09:20:09', '2025-11-27 09:20:09'),
(45, 5, 2, '2025-11-27', '', 'PJ-27112025-005', 0, 2, 155, '2025-11-27 09:23:06', '2025-11-27 09:23:06'),
(46, 10, 2, '2025-11-27', 'retur_beli', 'RB-27112025-001', 0, 2, 5, '2025-11-27 09:28:56', '2025-11-27 09:28:56'),
(47, 5, 2, '2025-11-27', '', 'PB-27112025-012', 2, 0, 157, '2025-11-27 14:52:11', '2025-11-27 14:52:11'),
(48, 5, 2, '2025-11-27', '', 'PJ-27112025-006', 0, 12, 145, '2025-11-27 14:59:51', '2025-11-27 14:59:51'),
(49, 5, 2, '2025-11-27', '', 'PJ-27112025-007', 0, 2, 143, '2025-11-27 15:00:47', '2025-11-27 15:00:47'),
(50, 5, 2, '2025-11-27', '', 'PB-27112025-013', 2, 0, 145, '2025-11-27 15:01:09', '2025-11-27 15:01:09'),
(51, 5, 2, '2025-11-27', '', 'PJ-27112025-008', 0, 2, 143, '2025-11-27 15:02:58', '2025-11-27 15:02:58'),
(52, 1, 2, '2025-11-27', '', 'PB-27112025-014', 2, 0, 155, '2025-11-27 15:20:35', '2025-11-27 15:20:35'),
(53, 5, 2, '2025-11-27', '', 'PB-27112025-015', 1, 0, 144, '2025-11-27 15:38:20', '2025-11-27 15:38:20'),
(54, 8, 2, '2025-11-27', '', 'PB-27112025-016', 10, 0, 73, '2025-11-27 15:50:28', '2025-11-27 15:50:28'),
(55, 5, 2, '2025-11-27', '', 'PJ-27112025-009', 0, 12, 132, '2025-11-27 15:50:41', '2025-11-27 15:50:41'),
(56, 1, 2, '2025-11-27', '', 'PB-27112025-017', 1, 0, 156, '2025-11-27 15:51:28', '2025-11-27 15:51:28'),
(57, 10, 2, '2025-11-27', '', 'PB-27112025-018', 1, 0, 6, '2025-11-27 15:52:30', '2025-11-27 15:52:30'),
(58, 1, 2, '2025-11-27', '', 'PJ-27112025-010', 0, 1, 155, '2025-11-27 17:27:24', '2025-11-27 17:27:24'),
(59, 1, 2, '2025-11-27', 'retur_jual', 'RL-27112025-001', 1, 0, 156, '2025-11-27 17:47:57', '2025-11-27 17:47:57'),
(60, 1, 2, '2025-11-27', '', 'PB-27112025-019', 2, 0, 158, '2025-11-27 18:25:54', '2025-11-27 18:25:54'),
(61, 5, 2, '2025-11-27', '', 'PB-27112025-020', 2, 0, 134, '2025-11-27 18:42:30', '2025-11-27 18:42:30'),
(62, 5, 2, '2025-11-27', '', 'PB-27112025-021', 2, 0, 136, '2025-11-27 18:48:30', '2025-11-27 18:48:30'),
(63, 8, 2, '2025-11-27', '', 'PB-27112025-022', 2, 0, 75, '2025-11-27 18:54:03', '2025-11-27 18:54:03'),
(64, 9, 2, '2025-11-27', '', 'PB-27112025-023', 1, 0, 0, '2025-11-27 18:55:28', '2025-11-27 18:55:28'),
(65, 9, 2, '2025-11-27', '', 'PB-27112025-024', 2, 0, 2, '2025-11-27 18:55:49', '2025-11-27 18:55:49'),
(66, 5, 2, '2025-11-27', '', 'PB-27112025-024', 12, 0, 148, '2025-11-27 18:55:49', '2025-11-27 18:55:49'),
(67, 1, 2, '2025-11-27', '', 'PB-27112025-024', 3, 0, 161, '2025-11-27 18:55:49', '2025-11-27 18:55:49'),
(68, 10, 2, '2025-11-27', '', 'PB-27112025-024', 2, 0, 8, '2025-11-27 18:55:49', '2025-11-27 18:55:49'),
(69, 1, 2, '2025-11-27', '', 'PB-27112025-025', 1, 0, 162, '2025-11-27 19:06:04', '2025-11-27 19:06:04'),
(70, 8, 2, '2025-11-27', '', 'PB-28112025-001', 1, 0, 76, '2025-11-27 19:06:13', '2025-11-27 19:06:13'),
(71, 8, 2, '2025-11-27', 'retur_beli', 'RB-27112025-002', 0, 0, 76, '2025-11-27 19:06:45', '2025-11-27 19:06:45'),
(72, 5, 2, '2025-11-28', '', 'PB-28112025-002', 1, 0, 149, '2025-11-28 02:43:28', '2025-11-28 02:43:28'),
(73, 5, 2, '2025-11-28', '', 'PJ-28112025-001', 0, 2, 147, '2025-11-28 02:57:39', '2025-11-28 02:57:39'),
(74, 5, 2, '2025-11-28', 'retur_jual', 'RL-28112025-002', 2, 0, 149, '2025-11-28 03:56:57', '2025-11-28 03:56:57'),
(75, 1, 2, '2025-11-28', 'retur_jual', 'RL-28112025-001', 1, 0, 163, '2025-11-28 03:57:30', '2025-11-28 03:57:30'),
(76, 5, 2, '2025-11-28', 'retur_jual', 'RL-28112025-003', 2, 0, 151, '2025-11-28 04:05:22', '2025-11-28 04:05:22'),
(77, 10, 2, '2025-11-28', '', 'PJ-28112025-002', 0, 1, 7, '2025-11-28 04:24:43', '2025-11-28 04:24:43'),
(78, 1, 2, '2025-11-28', '', 'PB-28112025-003', 12, 0, 175, '2025-11-28 05:42:29', '2025-11-28 05:42:29'),
(79, 1, 2, '2025-11-28', '', 'PB-28112025-004', 2, 0, 177, '2025-11-28 08:55:05', '2025-11-28 08:55:05'),
(80, 8, 2, '2025-11-28', '', 'PB-28112025-004', 3, 0, 79, '2025-11-28 08:55:05', '2025-11-28 08:55:05'),
(81, 1, 2, '2025-11-28', 'retur_beli', 'RB-28112025-001', 0, 2, 175, '2025-11-28 08:56:41', '2025-11-28 08:56:41'),
(82, 1, 2, '2025-11-28', 'manual', 'RB-28112025-001 (Reversal)', 2, 0, 177, '2025-11-28 09:08:52', '2025-11-28 09:08:52'),
(83, 1, 2, '2025-11-28', '', 'PB-28112025-005', 11, 0, 188, '2025-11-28 10:07:36', '2025-11-28 10:07:36'),
(84, 5, 2, '2025-11-28', '', 'PB-28112025-005', 8, 0, 159, '2025-11-28 10:07:36', '2025-11-28 10:07:36'),
(85, 11, 2, '2025-11-28', '', 'PB-28112025-005', 3, 0, 12, '2025-11-28 10:07:36', '2025-11-28 10:07:36'),
(86, 10, 2, '2025-11-28', '', 'PB-28112025-005', 7, 0, 14, '2025-11-28 10:07:36', '2025-11-28 10:07:36'),
(87, 8, 2, '2025-11-28', '', 'PJ-28112025-003', 0, 3, 76, '2025-11-28 10:12:28', '2025-11-28 10:12:28'),
(88, 1, 2, '2025-11-28', '', 'PJ-28112025-003', 0, 2, 186, '2025-11-28 10:12:28', '2025-11-28 10:12:28'),
(89, 11, 2, '2025-11-28', '', 'PJ-28112025-003', 0, 5, 7, '2025-11-28 10:12:28', '2025-11-28 10:12:28'),
(90, 8, 2, '2025-11-28', 'retur_jual', 'RL-28112025-006 (Bagus)', 1, 0, 77, '2025-11-28 12:25:55', '2025-11-28 12:25:55'),
(91, 1, 2, '2025-11-28', 'retur_jual', 'RL-28112025-006 (Rusak)', 1, 0, 186, '2025-11-28 12:25:55', '2025-11-28 12:25:55'),
(92, 11, 2, '2025-11-28', 'retur_jual', 'RL-28112025-006 (Rusak)', 3, 0, 7, '2025-11-28 12:25:55', '2025-11-28 12:25:55'),
(93, 11, 2, '2025-11-28', 'pemusnahan', 'ADJ-20251128122856', 0, 2, 7, '2025-11-28 12:28:56', '2025-11-28 12:28:56'),
(94, 10, 2, '2025-11-28', 'retur_jual', 'RL-28112025-004 (Bagus)', 1, 0, 15, '2025-11-28 13:22:09', '2025-11-28 13:22:09'),
(95, 11, 2, '2025-11-28', 'retur_jual', 'RL-28112025-005 (Bagus)', 2, 0, 9, '2025-11-28 13:22:14', '2025-11-28 13:22:14'),
(96, 1, 2, '2025-11-30', 'retur_beli', 'RB-30112025-001 (Stok utama)', 0, 1, 185, '2025-11-30 18:31:54', '2025-11-30 18:31:54'),
(97, 11, 2, '2025-11-30', 'retur_beli', 'RB-30112025-001 (Stok utama)', 0, 2, 7, '2025-11-30 18:31:54', '2025-11-30 18:31:54'),
(98, 8, 2, '2025-11-30', '', 'PJ-30112025-001', 0, 3, 74, '2025-11-30 18:35:33', '2025-11-30 18:35:33'),
(99, 8, 2, '2025-11-30', 'retur_jual', 'RL-30112025-002 (Bagus)', 1, 0, 75, '2025-11-30 18:39:31', '2025-11-30 18:39:31'),
(100, 8, 2, '2025-11-30', 'retur_jual', 'RL-30112025-001 (Rusak)', 3, 0, 75, '2025-11-30 18:39:48', '2025-11-30 18:39:48'),
(101, 8, 2, '2025-11-30', 'pemusnahan', 'ADJ-20251130184129', 0, 2, 75, '2025-11-30 18:41:29', '2025-11-30 18:41:29'),
(102, 8, 2, '2025-12-02', 'pemusnahan', 'PH-02122025-01 (rusak total)', 0, 1, 75, '2025-12-02 05:06:41', '2025-12-02 05:06:41'),
(103, 8, 2, '2025-12-02', '', 'PB-02122025-001', 3, 0, 78, '2025-12-02 07:39:02', '2025-12-02 07:39:02'),
(104, 10, 2, '2025-12-02', '', 'PJ-02122025-001', 0, 2, 13, '2025-12-02 07:40:29', '2025-12-02 07:40:29'),
(105, 1, 2, '2025-12-02', 'retur_beli', 'RB-02122025-001 (Stok utama)', 0, 2, 183, '2025-12-02 07:41:58', '2025-12-02 07:41:58'),
(106, 8, 2, '2025-12-02', 'retur_beli', 'RB-02122025-001 (Stok utama)', 0, 2, 76, '2025-12-02 07:41:58', '2025-12-02 07:41:58'),
(107, 5, 2, '2025-12-02', 'retur_jual', 'RL-02122025-001 (Rusak)', 2, 0, 159, '2025-12-02 08:42:13', '2025-12-02 08:42:13'),
(108, 5, 2, '2025-12-02', 'pemusnahan', 'PM-02122025-01 (Rusak total)', 0, 1, 159, '2025-12-02 08:57:01', '2025-12-02 08:57:01'),
(109, 1, 2, '2025-12-02', 'manual', 'TR-02122025-01 (Casing kabel beret)', 0, 2, 181, '2025-12-02 16:04:02', '2025-12-02 16:04:02'),
(110, 1, 2, '2025-12-02', 'pemusnahan', 'PM-02122025-02 (Karetnya Robek)', 0, 1, 181, '2025-12-02 19:20:48', '2025-12-02 19:20:48'),
(111, 1, 2, '2025-12-02', 'manual', 'PR-02122025-01 (kawatnya putus)', 0, 3, 178, '2025-12-02 19:21:39', '2025-12-02 19:21:39'),
(112, 5, 2, '2025-12-02', '', 'PB-02122025-002', 3, 0, 162, '2025-12-02 19:47:12', '2025-12-02 19:47:12'),
(113, 5, 2, '2025-12-02', '', 'PB-02122025-003', 3, 0, 165, '2025-12-02 19:47:43', '2025-12-02 19:47:43'),
(114, 10, 2, '2025-12-02', 'pembelian', 'PB-02122025-004', 3, 0, 16, '2025-12-02 19:54:55', '2025-12-02 19:54:55'),
(115, 8, 2, '2025-12-02', 'penjualan', 'PJ-02122025-002', 0, 3, 73, '2025-12-02 19:57:27', '2025-12-02 19:57:27'),
(116, 5, 2, '2025-12-02', 'penjualan', 'PJ-02122025-003', 0, 3, 162, '2025-12-02 20:14:49', '2025-12-02 20:14:49'),
(117, 10, 2, '2025-12-02', 'pembelian', 'PB-02122025-005', 2, 0, 18, '2025-12-02 20:15:06', '2025-12-02 20:15:06'),
(118, 5, 2, '2025-12-03', 'pembelian', 'PB-03122025-001', 2, 0, 164, '2025-12-03 01:18:55', '2025-12-03 01:18:55'),
(119, 1, 2, '2025-12-03', 'pemusnahan', 'PM-03122025-01 (Cacat)', 0, 2, 178, '2025-12-03 01:42:27', '2025-12-03 01:42:27'),
(120, 1, 2, '2025-12-03', 'manual', 'PR-03122025-01 (Cacat)', 0, 2, 176, '2025-12-03 01:53:14', '2025-12-03 01:53:14'),
(121, 1, 2, '2025-12-03', 'pemusnahan', 'PM-03122025-02 (TIdak Bisa di selamatkan)', 0, 1, 176, '2025-12-03 01:53:32', '2025-12-03 01:53:32'),
(122, 5, 3, '2025-12-03', 'penjualan', 'PJ-03122025-001', 0, 2, 162, '2025-12-03 02:15:07', '2025-12-03 02:15:07'),
(123, 5, 2, '2025-12-03', 'retur_jual', 'RL-03122025-001 (Bagus)', 2, 0, 164, '2025-12-03 02:17:16', '2025-12-03 02:17:16'),
(124, 1, 2, '2025-12-03', 'pemusnahan', 'PM-03122025-03 (rusak)', 0, 1, 176, '2025-12-03 02:21:19', '2025-12-03 02:21:19'),
(125, 1, 2, '2025-12-03', 'retur_beli', 'RB-03122025-001 (Stok utama)', 0, 2, 174, '2025-12-03 02:35:17', '2025-12-03 02:35:17'),
(126, 8, 2, '2025-12-03', 'retur_beli', 'RB-02122025-004 (Stok utama)', 0, 2, 71, '2025-12-03 02:36:42', '2025-12-03 02:36:42'),
(127, 8, 2, '2025-12-03', 'retur_beli', 'RB-02122025-003 (Stok utama)', 0, 2, 69, '2025-12-03 02:41:27', '2025-12-03 02:41:27'),
(128, 1, 3, '2025-12-03', 'penjualan', 'PJ-03122025-002', 0, 1, 173, '2025-12-03 03:53:30', '2025-12-03 03:53:30'),
(129, 8, 3, '2025-12-03', 'penjualan', 'PJ-03122025-002', 0, 3, 66, '2025-12-03 03:53:30', '2025-12-03 03:53:30'),
(130, 9, 3, '2025-12-03', 'penjualan', 'PJ-03122025-002', 0, 2, 0, '2025-12-03 03:53:30', '2025-12-03 03:53:30'),
(131, 1, 2, '2025-12-03', 'pembelian', 'PB-03122025-002', 12, 0, 185, '2025-12-03 03:55:55', '2025-12-03 03:55:55'),
(132, 10, 2, '2025-12-03', 'penjualan', 'PJ-03122025-003', 0, 2, 16, '2025-12-03 03:57:46', '2025-12-03 03:57:46'),
(133, 5, 2, '2025-12-03', 'retur_beli', 'RB-03122025-002 (Stok rusak)', 0, 1, 164, '2025-12-03 04:00:23', '2025-12-03 04:00:23'),
(134, 1, 2, '2025-12-03', 'retur_beli', 'RB-03122025-002 (Stok utama)', 0, 10, 175, '2025-12-03 04:00:23', '2025-12-03 04:00:23'),
(135, 18, 2, '2025-12-03', 'pembelian', 'PB-03122025-003', 10, 0, 10, '2025-12-03 04:01:12', '2025-12-03 04:01:12'),
(136, 10, 2, '2025-12-03', 'retur_jual', 'RL-03122025-003 (Bagus)', 1, 0, 17, '2025-12-03 04:02:31', '2025-12-03 04:02:31'),
(137, 10, 2, '2025-12-03', 'retur_jual', 'RL-03122025-003 (Rusak)', 1, 0, 17, '2025-12-03 04:02:31', '2025-12-03 04:02:31'),
(138, 18, 2, '2025-12-03', 'penjualan', 'PJ-03122025-004', 0, 7, 3, '2025-12-03 04:04:22', '2025-12-03 04:04:22'),
(139, 5, 3, '2025-12-03', 'penjualan', 'PJ-03122025-005', 0, 1, 163, '2025-12-03 04:05:17', '2025-12-03 04:05:17'),
(140, 1, 2, '2025-12-03', 'pemusnahan', 'PM-03122025-04 (Kawat hilang setengah)', 0, 1, 175, '2025-12-03 04:07:26', '2025-12-03 04:07:26'),
(141, 1, 2, '2025-12-03', 'manual', 'PR-03122025-02 (Karet Berlubang)', 0, 5, 170, '2025-12-03 04:08:16', '2025-12-03 04:08:16'),
(142, 18, 2, '2025-12-03', 'pembelian', 'PB-03122025-004', 200, 0, 203, '2025-12-03 04:10:55', '2025-12-03 04:10:55'),
(143, 1, 2, '2025-12-03', 'pemusnahan', 'PM-03122025-05 (Rusak)', 0, 2, 170, '2025-12-03 04:21:15', '2025-12-03 04:21:15'),
(144, 8, 3, '2025-12-03', 'penjualan', 'PJ-03122025-006', 0, 24, 42, '2025-12-03 04:29:35', '2025-12-03 04:29:35'),
(145, 5, 2, '2025-12-03', 'pembelian', 'PB-03122025-005', 3, 0, 166, '2025-12-03 04:40:37', '2025-12-03 04:40:37'),
(146, 1, 2, '2025-12-03', 'pembelian', 'PB-03122025-006', 2, 0, 172, '2025-12-03 04:41:09', '2025-12-03 04:41:09'),
(147, 5, 2, '2025-12-14', 'pembelian', 'PB-14122025-001', 2, 0, 168, '2025-12-14 16:20:37', '2025-12-14 16:20:37'),
(148, 8, 2, '2025-12-14', 'retur_jual', 'RL-14122025-001 (Tukar Keluar)', 0, 1, 41, '2025-12-14 16:48:58', '2025-12-14 16:48:58'),
(149, 8, 2, '2025-12-14', 'retur_jual', 'RL-14122025-001 (Masuk Bagus)', 1, 0, 43, '2025-12-14 16:48:58', '2025-12-14 16:48:58'),
(150, 8, 2, '2025-12-14', 'retur_jual', 'RL-14122025-002 (Tukar Keluar)', 0, 3, 39, '2025-12-14 16:53:00', '2025-12-14 16:53:00'),
(151, 8, 2, '2025-12-14', 'retur_jual', 'RL-14122025-002 (Masuk Bagus)', 2, 0, 41, '2025-12-14 16:53:00', '2025-12-14 16:53:00'),
(152, 8, 2, '2025-12-14', 'retur_jual', 'RL-14122025-004 (Masuk Rusak)', 4, 0, 11, '2025-12-14 17:23:41', '2025-12-14 17:23:41'),
(153, 8, 2, '2025-12-14', 'retur_jual', 'RL-14122025-004 (Masuk Bagus)', 2, 0, 43, '2025-12-14 17:23:41', '2025-12-14 17:23:41'),
(154, 8, 2, '2025-12-14', 'retur_jual', 'RL-14122025-004 (Masuk Rusak)', 2, 0, 13, '2025-12-14 17:23:41', '2025-12-14 17:23:41'),
(155, 8, 2, '2025-12-14', 'retur_jual', 'RL-14122025-004 (Tukar Keluar)', 0, 2, 41, '2025-12-14 17:23:41', '2025-12-14 17:23:41'),
(156, 8, 2, '2025-12-14', 'retur_jual', 'RL-14122025-005 (Masuk Rusak)', 2, 0, 15, '2025-12-14 17:24:47', '2025-12-14 17:24:47'),
(157, 8, 2, '2025-12-14', 'retur_jual', 'RL-14122025-005 (Masuk Rusak)', 1, 0, 16, '2025-12-14 17:24:47', '2025-12-14 17:24:47'),
(158, 8, 2, '2025-12-14', 'retur_jual', 'RL-14122025-005 (Tukar Keluar)', 0, 1, 40, '2025-12-14 17:24:47', '2025-12-14 17:24:47'),
(159, 8, 2, '2025-12-14', 'retur_jual', 'RL-14122025-006 (Masuk Rusak)', 2, 0, 18, '2025-12-14 17:31:25', '2025-12-14 17:31:25'),
(160, 8, 2, '2025-12-14', 'retur_jual', 'RL-14122025-006 (Masuk Rusak)', 3, 0, 21, '2025-12-14 17:31:25', '2025-12-14 17:31:25'),
(161, 8, 2, '2025-12-14', 'retur_jual', 'RL-14122025-006 (Tukar Keluar)', 0, 3, 37, '2025-12-14 17:31:25', '2025-12-14 17:31:25'),
(162, 18, 2, '2025-12-14', 'retur_jual', 'RL-14122025-007 (Masuk Rusak)', 3, 0, 3, '2025-12-14 18:04:15', '2025-12-14 18:04:15'),
(163, 1, 2, '2025-12-16', 'pembelian', 'PB-16122025-001', 999, 0, 1171, '2025-12-16 02:14:00', '2025-12-16 02:14:00'),
(164, 1, 2, '2025-12-16', 'pembelian', 'PB-16122025-002', 100, 0, 1271, '2025-12-16 02:14:45', '2025-12-16 02:14:45'),
(165, 10, 2, '2025-12-16', 'penjualan', 'PJ-16122025-001', 0, 5, 12, '2025-12-16 02:17:01', '2025-12-16 02:17:01'),
(166, 9, 2, '2025-12-16', 'pembelian', 'PB-16122025-003', 122, 0, 122, '2025-12-16 02:19:27', '2025-12-16 02:19:27'),
(167, 10, 2, '2025-12-16', 'penjualan', 'PJ-16122025-002', 0, 6, 6, '2025-12-16 02:29:17', '2025-12-16 02:29:17'),
(168, 10, 2, '2025-12-16', 'penjualan', 'PJ-16122025-003', 0, 6, 0, '2025-12-16 02:29:52', '2025-12-16 02:29:52'),
(169, 10, 2, '2025-12-16', 'pembelian', 'PB-16122025-004', 30, 0, 30, '2025-12-16 02:30:40', '2025-12-16 02:30:40'),
(170, 10, 2, '2025-12-16', 'retur_jual', 'RL-16122025-001 (Masuk Rusak)', 2, 0, 3, '2025-12-16 02:32:30', '2025-12-16 02:32:30'),
(171, 10, 2, '2025-12-16', 'retur_jual', 'RL-16122025-001 (Masuk Rusak)', 1, 0, 4, '2025-12-16 02:32:30', '2025-12-16 02:32:30'),
(172, 8, 2, '2025-12-16', 'pemusnahan', 'PM-16122025-01 (b;bkosho;AJfbkhl)', 0, 2, 37, '2025-12-16 02:44:57', '2025-12-16 02:44:57'),
(173, 1, 2, '2025-12-16', 'manual', 'PR-16122025-01 (jkbodihhfbsje)', 0, 3, 1268, '2025-12-16 02:45:12', '2025-12-16 02:45:12'),
(174, 10, 2, '2025-12-16', 'retur_jual', 'RL-16122025-002 (Masuk Bagus)', 3, 0, 33, '2025-12-16 06:05:54', '2025-12-16 06:05:54'),
(175, 10, 2, '2025-12-16', 'retur_jual', 'RL-16122025-003 (Masuk Bagus)', 3, 0, 36, '2025-12-16 06:05:59', '2025-12-16 06:05:59'),
(176, 18, 2, '2025-12-16', 'penjualan', 'PJ-16122025-004', 0, 4, 199, '2025-12-16 07:20:07', '2025-12-16 07:20:07'),
(177, 18, 2, '2025-12-16', 'pembelian', 'PB-16122025-005', 7, 0, 206, '2025-12-16 07:26:39', '2025-12-16 07:26:39'),
(178, 5, 2, '2025-12-22', 'pembelian', 'PB-22122025-001', 4, 0, 172, '2025-12-22 03:45:38', '2025-12-22 03:45:38'),
(179, 5, 2, '2025-12-22', 'penjualan', 'PJ-22122025-001', 0, 3, 169, '2025-12-22 03:57:15', '2025-12-22 03:57:15'),
(180, 5, 2, '2025-12-22', 'penjualan', 'PJ-22122025-002', 0, 1, 168, '2025-12-22 03:57:31', '2025-12-22 03:57:31'),
(181, 1, 2, '2025-12-22', 'penjualan', 'PJ-22122025-003', 0, 30, 1238, '2025-12-22 04:26:34', '2025-12-22 04:26:34'),
(182, 5, 2, '2026-01-03', 'penjualan', 'PJ-03012026-001', 0, 1, 167, '2026-01-03 07:15:05', '2026-01-03 07:15:05'),
(183, 10, 2, '2026-01-03', 'penjualan', 'PJ-03012026-001', 0, 1, 35, '2026-01-03 07:15:05', '2026-01-03 07:15:05'),
(184, 5, 2, '2026-01-03', 'retur_jual', 'RL-22122025-001 (Masuk Bagus)', 2, 0, 169, '2026-01-03 07:16:50', '2026-01-03 07:16:50'),
(185, 8, 2, '2026-01-06', 'penjualan', 'PJ-06012026-001', 0, 7, 30, '2026-01-06 07:25:51', '2026-01-06 07:25:51'),
(186, 1, 2, '2026-01-06', 'penjualan', 'PJ-06012026-001', 0, 6, 1232, '2026-01-06 07:25:51', '2026-01-06 07:25:51'),
(187, 8, 2, '2026-01-11', 'pembelian', 'PB-11012026-001', 2, 0, 32, '2026-01-11 18:13:43', '2026-01-11 18:13:43'),
(188, 1, 2, '2026-01-11', 'penjualan', 'PJ-11012026-001', 0, 2, 1230, '2026-01-11 18:31:03', '2026-01-11 18:31:03'),
(189, 8, 2, '2026-01-11', 'penjualan', 'PJ-12012026-001', 0, 3, 29, '2026-01-11 18:36:30', '2026-01-11 18:36:30'),
(190, 8, 2, '2026-01-11', 'pembelian', 'PB-11012026-002', 2, 0, 31, '2026-01-11 18:41:20', '2026-01-11 18:41:20'),
(191, 1, 2, '2026-01-13', 'pemusnahan', 'PM-13012026-01 (Putus)', 0, 1, 7, '2026-01-13 07:03:25', '2026-01-13 07:03:25'),
(192, 1, 2, '2026-01-13', 'manual', 'PR-13012026-01 (Kulitnya robek robek)', 0, 2, 1228, '2026-01-13 07:04:04', '2026-01-13 07:04:04'),
(193, 1, 9, '2026-01-22', 'penjualan', 'PJ-22012026-001', 0, 2, 1226, '2026-01-22 06:12:04', '2026-01-22 06:12:04'),
(194, 5, 9, '2026-01-22', 'penjualan', 'PJ-22012026-001', 0, 2, 167, '2026-01-22 06:12:04', '2026-01-22 06:12:04'),
(195, 1, 9, '2026-01-22', 'penjualan', 'PJ-22012026-002', 0, 10, 1216, '2026-01-22 06:22:21', '2026-01-22 06:22:21'),
(196, 5, 9, '2026-01-22', 'penjualan', 'PJ-22012026-002', 0, 10, 157, '2026-01-22 06:22:21', '2026-01-22 06:22:21'),
(197, 8, 2, '2026-01-22', 'retur_jual', 'RL-11012026-001 (Masuk Bagus)', 3, 0, 34, '2026-01-22 06:32:56', '2026-01-22 06:32:56'),
(198, 21, 2, '2026-01-22', 'pembelian', 'PB-22012026-001', 10, 0, 10, '2026-01-22 06:40:14', '2026-01-22 06:40:14'),
(199, 1, 2, '2026-01-22', 'penjualan', 'PJ-22012026-003', 0, 14, 1202, '2026-01-22 06:41:23', '2026-01-22 06:41:23'),
(200, 5, 9, '2026-01-22', 'penjualan', 'PJ-22012026-004', 0, 10, 147, '2026-01-22 06:48:47', '2026-01-22 06:48:47'),
(201, 1, 9, '2026-01-22', 'penjualan', 'PJ-22012026-004', 0, 10, 1192, '2026-01-22 06:48:47', '2026-01-22 06:48:47'),
(202, 1, 2, '2026-01-29', 'pembelian', 'PB-29012026-001', 2, 0, 1194, '2026-01-29 16:07:42', '2026-01-29 16:07:42'),
(203, 1, 2, '2026-01-29', 'penjualan', 'PJ-29012026-001', 0, 2, 1192, '2026-01-29 16:09:05', '2026-01-29 16:09:05');

-- --------------------------------------------------------

--
-- Table structure for table `kas`
--

CREATE TABLE `kas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `jenis` enum('masuk','keluar') NOT NULL,
  `keterangan` varchar(255) NOT NULL,
  `jumlah` decimal(12,2) NOT NULL,
  `saldo_terakhir` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kas`
--

INSERT INTO `kas` (`id`, `tanggal`, `jenis`, `keterangan`, `jumlah`, `saldo_terakhir`, `created_at`, `updated_at`) VALUES
(1, '2025-11-20', 'masuk', 'Injeksi Dana', 10000000.00, 10000000.00, '2025-11-20 02:48:37', '2025-11-20 02:48:37'),
(2, '2025-11-20', 'masuk', 'Injeksi V2', 500000.00, 10500000.00, '2025-11-20 03:00:12', '2025-11-20 03:00:12'),
(3, '2025-11-20', 'masuk', 'Injeksi V3', 510000.00, 11010000.00, '2025-11-20 03:00:12', '2025-11-20 03:00:12'),
(4, '2025-11-20', 'masuk', 'Injeksi v3', 642000.00, 11652000.00, '2025-11-20 03:05:07', '2025-11-20 03:05:07'),
(5, '2025-11-20', 'keluar', 'Extract', -100000.00, 11552000.00, '2025-11-20 03:20:49', '2025-11-20 03:20:49'),
(6, '2025-11-20', 'keluar', '2nd Extract', -500000.00, 11052000.00, '2025-11-20 03:21:39', '2025-11-20 03:21:39'),
(9, '2025-11-21', 'masuk', 'Inject V5', 100000.00, 11137000.00, '2025-11-21 07:51:01', '2025-11-21 07:51:01'),
(40, '2025-11-26', 'masuk', 'Injeksi Dana 200', 200000.00, 9463698.00, '2025-11-26 21:32:16', '2025-11-26 21:32:16'),
(41, '2025-11-26', 'keluar', 'Extract Saku 100', 100000.00, 9363698.00, '2025-11-26 21:37:56', '2025-11-26 21:37:56'),
(42, '2025-11-26', 'masuk', 'Saku Kembali', 20000.00, 9383698.00, '2025-11-26 21:45:08', '2025-11-26 21:45:08'),
(69, '2025-11-27', 'keluar', 'Refund Retur Penjualan No: RL-27112025-001', 15000.00, 8660595.00, '2025-11-27 17:47:57', '2025-11-27 17:47:57'),
(70, '2025-11-28', 'keluar', 'Refund Retur Penjualan: RL-28112025-003', 30000.00, 9250595.00, '2025-11-28 04:05:22', '2025-11-28 04:05:22'),
(71, '2025-11-28', 'masuk', 'Test 124', 123133.00, 9682728.00, '2025-11-28 06:29:05', '2025-11-28 06:29:05'),
(72, '2025-11-28', 'keluar', 'TEst12', 213133.00, 9469595.00, '2025-11-28 06:29:16', '2025-11-28 06:29:16'),
(73, '2025-11-28', 'masuk', 'Test 0293', 200000.00, 9669595.00, '2025-11-28 08:49:03', '2025-11-28 08:49:03'),
(74, '2025-11-28', 'keluar', 'Gaji Karyawan', 2000000.00, 7669595.00, '2025-11-28 08:51:56', '2025-11-28 08:51:56'),
(75, '2025-11-28', 'masuk', 'Refund Retur Pembelian: RB-28112025-001', 24000.00, 7781095.00, '2025-11-28 08:56:41', '2025-11-28 08:56:41'),
(76, '2025-11-28', 'keluar', 'Batal Refund Retur Pembelian: RB-28112025-001', 24000.00, 7757095.00, '2025-11-28 09:08:52', '2025-11-28 09:08:52'),
(77, '2025-11-28', 'keluar', 'Refund Retur Penjualan: RL-28112025-006', 87000.00, 9054595.00, '2025-11-28 12:25:55', '2025-11-28 12:25:55'),
(78, '2025-11-28', 'keluar', 'Kerugian Pemusnahan Barang: Philips LED (Pecah dan gosong)', 28000.00, 9026595.00, '2025-11-28 12:28:56', '2025-11-28 12:28:56'),
(79, '2025-11-28', 'keluar', 'Refund Retur Penjualan: RL-28112025-004', 165000.00, 8861595.00, '2025-11-28 13:22:09', '2025-11-28 13:22:09'),
(80, '2025-11-28', 'keluar', 'Refund Retur Penjualan: RL-28112025-005', 34000.00, 8827595.00, '2025-11-28 13:22:14', '2025-11-28 13:22:14'),
(81, '2025-11-30', 'masuk', 'Refund Retur Pembelian: RB-30112025-001', 40000.00, 8867595.00, '2025-11-30 18:31:54', '2025-11-30 18:31:54'),
(82, '2025-11-30', 'keluar', 'Refund Retur Penjualan: RL-30112025-002', 21000.00, 8909595.00, '2025-11-30 18:39:31', '2025-11-30 18:39:31'),
(83, '2025-11-30', 'keluar', 'Refund Retur Penjualan: RL-30112025-001', 63000.00, 8846595.00, '2025-11-30 18:39:48', '2025-11-30 18:39:48'),
(84, '2025-11-30', 'keluar', 'Kerugian Pemusnahan Barang: Sharp (pecah)', 34000.00, 8812595.00, '2025-11-30 18:41:29', '2025-11-30 18:41:29'),
(85, '2025-12-02', 'keluar', 'Kerugian Pemusnahan (PH-02122025-01): Sharp', 17000.00, 8795595.00, '2025-12-02 05:06:41', '2025-12-02 05:06:41'),
(86, '2025-12-02', 'masuk', 'Refund Retur Pembelian: RB-02122025-001', 30000.00, 9206595.00, '2025-12-02 07:41:58', '2025-12-02 07:41:58'),
(87, '2025-12-02', 'keluar', 'Refund Retur Penjualan: RL-02122025-001', 30000.00, 9176595.00, '2025-12-02 08:42:13', '2025-12-02 08:42:13'),
(88, '2025-12-02', 'keluar', 'Kerugian Pemusnahan (PM-02122025-01): Panasonic', 12000.00, 9164595.00, '2025-12-02 08:57:01', '2025-12-02 08:57:01'),
(89, '2025-12-02', 'keluar', 'Kerugian Pemusnahan (PM-02122025-02): Kabel NYA', 12000.00, 9152595.00, '2025-12-02 19:20:48', '2025-12-02 19:20:48'),
(90, '2025-12-03', 'keluar', 'Kerugian Pemusnahan (PM-03122025-01): Kabel NYA', 24000.00, 10057595.00, '2025-12-03 01:42:27', '2025-12-03 01:42:27'),
(91, '2025-12-03', 'keluar', 'Kerugian Pemusnahan (PM-03122025-02): Kabel NYA', 12000.00, 10045595.00, '2025-12-03 01:53:32', '2025-12-03 01:53:32'),
(92, '2025-12-03', 'keluar', 'Refund Retur Penjualan: RL-03122025-001', 30000.00, 10045595.00, '2025-12-03 02:17:16', '2025-12-03 02:17:16'),
(93, '2025-12-03', 'keluar', 'Kerugian Pemusnahan (PM-03122025-03): Kabel NYA', 12000.00, 10033595.00, '2025-12-03 02:21:19', '2025-12-03 02:21:19'),
(94, '2025-12-03', 'masuk', 'Refund Retur Pembelian: RB-03122025-001', 24000.00, 10057595.00, '2025-12-03 02:35:17', '2025-12-03 02:35:17'),
(95, '2025-12-03', 'masuk', 'Refund Retur Pembelian: RB-02122025-004', 34000.00, 10091595.00, '2025-12-03 02:36:42', '2025-12-03 02:36:42'),
(96, '2025-12-03', 'masuk', 'Refund Retur Pembelian: RB-02122025-003', 34000.00, 10125595.00, '2025-12-03 02:41:27', '2025-12-03 02:41:27'),
(97, '2025-12-03', 'masuk', 'Refund Retur Pembelian: RB-03122025-002', 127000.00, 10870595.00, '2025-12-03 04:00:23', '2025-12-03 04:00:23'),
(98, '2025-12-03', 'keluar', 'Refund Retur Penjualan: RL-03122025-003', 330000.00, 10562815.00, '2025-12-03 04:02:31', '2025-12-03 04:02:31'),
(99, '2025-12-03', 'masuk', 'Injeksi Uang Extra', 1000000.00, 11562815.00, '2025-12-03 04:03:49', '2025-12-03 04:03:49'),
(100, '2025-12-03', 'keluar', 'Bayar Listrik', 150000.00, 11587815.00, '2025-12-03 04:04:37', '2025-12-03 04:04:37'),
(101, '2025-12-03', 'keluar', 'Kerugian Pemusnahan (PM-03122025-04): Kabel NYA', 12000.00, 11590815.00, '2025-12-03 04:07:26', '2025-12-03 04:07:26'),
(102, '2025-12-03', 'masuk', 'parkir', 90000.00, 12125215.00, '2025-12-03 04:16:18', '2025-12-03 04:16:18'),
(103, '2025-12-03', 'masuk', 'pemasukan parkir', 90000.00, 12215215.00, '2025-12-03 04:16:50', '2025-12-03 04:16:50'),
(104, '2025-12-03', 'keluar', 'Kerugian Pemusnahan (PM-03122025-05): Kabel NYA', 24000.00, 12191215.00, '2025-12-03 04:21:15', '2025-12-03 04:21:15'),
(105, '2025-12-03', 'masuk', 'Test pemasukan toko 2', 2000000.00, 14695215.00, '2025-12-03 04:36:09', '2025-12-03 04:36:09'),
(106, '2025-12-14', 'keluar', 'Refund Retur Penjualan: RL-14122025-004', 68000.00, 14716415.00, '2025-12-14 17:23:41', '2025-12-14 17:23:41'),
(107, '2025-12-14', 'keluar', 'Refund Retur Penjualan: RL-14122025-005', 42000.00, 14674415.00, '2025-12-14 17:24:47', '2025-12-14 17:24:47'),
(108, '2025-12-14', 'keluar', 'Refund Retur Penjualan: RL-14122025-006', 42000.00, 14632415.00, '2025-12-14 17:31:25', '2025-12-14 17:31:25'),
(109, '2025-12-14', 'keluar', 'Refund Retur Penjualan: RL-14122025-007', 75000.00, 14557415.00, '2025-12-14 18:04:15', '2025-12-14 18:04:15'),
(110, '2025-12-16', 'keluar', 'Refund Retur Penjualan: RL-16122025-001', 495000.00, 22919415.00, '2025-12-16 02:32:30', '2025-12-16 02:32:30'),
(111, '2025-12-16', 'masuk', 'Injeksi Test', 1000000.00, 23919415.00, '2025-12-16 02:36:47', '2025-12-16 02:36:47'),
(112, '2025-12-16', 'keluar', 'Kerugian Pemusnahan (PM-16122025-01): Sharp', 34000.00, 23885415.00, '2025-12-16 02:44:57', '2025-12-16 02:44:57'),
(113, '2025-12-16', 'keluar', 'Refund Retur Penjualan: RL-16122025-002', 495000.00, 23390415.00, '2025-12-16 06:05:54', '2025-12-16 06:05:54'),
(114, '2025-12-16', 'keluar', 'Refund Retur Penjualan: RL-16122025-003', 495000.00, 22895415.00, '2025-12-16 06:05:59', '2025-12-16 06:05:59'),
(115, '2026-01-03', 'keluar', 'Refund Retur Penjualan: RL-22122025-001', 46000.00, 23550861.00, '2026-01-03 07:16:50', '2026-01-03 07:16:50'),
(116, '2026-01-11', 'masuk', 'Injeksi 1', 100000.00, 23906861.00, '2026-01-11 19:46:19', '2026-01-11 19:46:19'),
(117, '2026-01-11', 'keluar', 'Gaji Karyawan', 2000000.00, 21906861.00, '2026-01-11 19:52:00', '2026-01-11 19:52:00'),
(118, '2026-01-12', 'masuk', 'Bunga tabungan toko', 150000.00, 22056861.00, '2026-01-12 04:44:01', '2026-01-12 04:44:01'),
(119, '2026-01-13', 'keluar', 'Kerugian Pemusnahan (PM-13012026-01): Kabel NYA', 12000.00, 22044861.00, '2026-01-13 07:03:25', '2026-01-13 07:03:25'),
(120, '2026-01-22', 'keluar', 'Refund Retur Penjualan: RL-11012026-001', 63000.00, 22447861.00, '2026-01-22 06:32:56', '2026-01-22 06:32:56'),
(121, '2026-01-22', 'masuk', 'Injeksi bunga tabungan 2025', 100000.00, 21157861.00, '2026-01-22 06:45:45', '2026-01-22 06:45:45'),
(122, '2026-01-22', 'keluar', 'reparasi pintu toko', 320000.00, 20837861.00, '2026-01-22 06:46:40', '2026-01-22 06:46:40');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_kategori` varchar(255) NOT NULL,
  `nama_kategori` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id`, `kode_kategori`, `nama_kategori`, `created_at`, `updated_at`, `deleted_at`) VALUES
(2, 'K002', 'Kabel Listrik', '2025-11-18 16:55:27', '2025-11-18 16:55:27', NULL),
(5, 'K003', 'Bola Lampu', '2025-11-18 17:23:35', '2025-11-18 17:23:35', NULL),
(7, 'K004', 'Kabel LAN', '2025-11-21 07:36:11', '2025-11-21 07:36:11', NULL),
(9, 'K005', 'Peralatan Dapur', '2025-11-23 16:26:02', '2026-01-11 13:32:32', NULL),
(10, 'K006', 'AC', '2025-12-03 03:52:57', '2025-12-14 13:10:58', '2025-12-14 13:11:03'),
(11, 'K007', 'Perangkat Keras', '2026-01-11 13:29:22', '2026-01-11 13:29:22', '2026-01-11 13:32:54'),
(12, 'K008', 'Elektronik Rumah', '2026-01-22 06:36:22', '2026-01-22 06:36:59', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `nota_pembelian`
--

CREATE TABLE `nota_pembelian` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `no_nota` varchar(255) NOT NULL,
  `id_supplier` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `jenis_pembayaran` enum('cash','transfer') NOT NULL,
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `diskon` decimal(12,2) NOT NULL DEFAULT 0.00,
  `ongkir` decimal(12,2) NOT NULL DEFAULT 0.00,
  `grand_total` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `nota_pembelian`
--

INSERT INTO `nota_pembelian` (`id`, `no_nota`, `id_supplier`, `tanggal`, `jenis_pembayaran`, `subtotal`, `diskon`, `ongkir`, `grand_total`, `created_at`, `updated_at`) VALUES
(2, 'PB-23112025-001', 1, '2025-11-23', 'cash', 144000.00, 17280.00, 0.00, 126720.00, '2025-11-23 17:36:25', '2025-11-23 17:36:25'),
(3, 'PB-23112025-002', 1, '2025-11-23', 'cash', 144000.00, 17280.00, 0.00, 126720.00, '2025-11-23 17:50:20', '2025-11-23 17:50:20'),
(4, 'PB-25112025-001', 1, '2025-11-25', 'cash', 36000.00, 2160.00, 12000.00, 45840.00, '2025-11-25 13:14:09', '2025-11-25 13:14:09'),
(5, 'PB-25112025-002', 1, '2025-11-25', 'cash', 24000.00, 0.00, 0.00, 24000.00, '2025-11-25 15:17:35', '2025-11-25 15:17:35'),
(6, 'PB-25112025-003', 1, '2025-11-25', 'cash', 36000.00, 10800.00, 30000.00, 55200.00, '2025-11-25 17:11:38', '2025-11-25 17:11:38'),
(7, 'PB-25112025-004', 1, '2025-11-25', 'cash', 4100000.00, 2050000.00, 50000.00, 2100000.00, '2025-11-25 18:20:38', '2025-11-25 18:20:38'),
(8, 'PB-26112025-001', 7, '2025-11-26', 'cash', 782000.00, 391000.00, 40000.00, 431000.00, '2025-11-26 06:20:38', '2025-11-26 06:20:38'),
(9, 'PB-26112025-002', 6, '2025-11-26', 'cash', 294000.00, 147000.00, 10000.00, 157000.00, '2025-11-26 06:27:44', '2025-11-26 06:27:44'),
(10, 'PB-26112025-003', 7, '2025-11-26', 'cash', 252000.00, 12600.00, 10000.00, 249400.00, '2025-11-26 06:36:26', '2025-11-26 06:36:26'),
(11, 'PB-26112025-004', 8, '2025-11-26', 'cash', 529000.00, 211600.00, 3000.00, 320400.00, '2025-11-26 06:37:49', '2025-11-26 06:37:49'),
(12, 'PB-26112025-005', 1, '2025-11-26', 'cash', 290000.00, 0.00, 0.00, 290000.00, '2025-11-26 08:02:48', '2025-11-26 08:02:48'),
(13, 'PB-26112025-006', 7, '2025-11-26', 'transfer', 852000.00, 85200.00, 10000.00, 776800.00, '2025-11-26 08:09:07', '2025-11-26 08:09:07'),
(14, 'PB-26112025-007', 1, '2025-11-26', 'cash', 144000.00, 28800.00, 10000.00, 125200.00, '2025-11-26 09:01:04', '2025-11-26 09:01:04'),
(15, 'PB-26112025-008', 1, '2025-11-26', 'cash', 276000.00, 55200.00, 15555.00, 236355.00, '2025-11-26 21:26:00', '2025-11-26 21:26:00'),
(16, 'PB-26112025-009', 4, '2025-11-26', 'cash', 144000.00, 0.00, 0.00, 144000.00, '2025-11-26 22:02:17', '2025-11-26 22:02:17'),
(17, 'PB-26112025-010', 5, '2025-11-26', 'cash', 435000.00, 0.00, 0.00, 435000.00, '2025-11-26 22:02:40', '2025-11-26 22:02:40'),
(18, 'PB-27112025-001', 1, '2025-11-27', 'cash', 144000.00, 30240.00, 12.00, 113772.00, '2025-11-27 03:23:58', '2025-11-27 03:23:58'),
(19, 'PB-27112025-002', 5, '2025-11-27', 'cash', 144000.00, 0.00, 0.00, 144000.00, '2025-11-27 06:31:46', '2025-11-27 06:31:46'),
(20, 'PB-27112025-003', 4, '2025-11-27', 'cash', 144000.00, 0.00, 0.00, 144000.00, '2025-11-27 07:16:54', '2025-11-27 07:16:54'),
(21, 'PB-27112025-004', 1, '2025-11-27', 'cash', 144000.00, 0.00, 0.00, 144000.00, '2025-11-27 07:24:36', '2025-11-27 07:24:36'),
(22, 'PB-27112025-005', 4, '2025-11-27', 'cash', 144000.00, 0.00, 0.00, 144000.00, '2025-11-27 07:33:48', '2025-11-27 07:33:48'),
(23, 'PB-27112025-006', 1, '2025-11-27', 'cash', 60000.00, 13800.00, 10000.00, 56200.00, '2025-11-27 08:01:56', '2025-11-27 08:01:56'),
(24, 'PB-27112025-007', 1, '2025-11-27', 'cash', 24000.00, 0.00, 0.00, 24000.00, '2025-11-27 08:09:03', '2025-11-27 08:09:03'),
(25, 'PB-27112025-008', 1, '2025-11-27', 'cash', 24000.00, 0.00, 0.00, 24000.00, '2025-11-27 08:13:08', '2025-11-27 08:13:08'),
(26, 'PB-27112025-009', 4, '2025-11-27', 'cash', 144000.00, 0.00, 0.00, 144000.00, '2025-11-27 08:16:44', '2025-11-27 08:16:44'),
(27, 'PB-27112025-010', 4, '2025-11-27', 'cash', 12000.00, 0.00, 0.00, 12000.00, '2025-11-27 08:21:17', '2025-11-27 08:21:17'),
(28, 'PB-27112025-011', 7, '2025-11-27', 'cash', 290000.00, 66700.00, 122222.00, 345522.00, '2025-11-27 09:20:09', '2025-11-27 09:20:09'),
(29, 'PB-27112025-012', 1, '2025-11-27', 'cash', 24000.00, 0.00, 0.00, 24000.00, '2025-11-27 14:52:11', '2025-11-27 14:52:11'),
(30, 'PB-27112025-013', 5, '2025-11-27', 'cash', 24000.00, 5280.00, 13333.00, 32053.00, '2025-11-27 15:01:09', '2025-11-27 15:01:09'),
(31, 'PB-27112025-014', 4, '2025-11-27', 'cash', 24000.00, 0.00, 0.00, 24000.00, '2025-11-27 15:20:35', '2025-11-27 15:20:35'),
(32, 'PB-27112025-015', 1, '2025-11-27', 'cash', 12000.00, 0.00, 0.00, 12000.00, '2025-11-27 15:38:20', '2025-11-27 15:38:20'),
(33, 'PB-27112025-016', 4, '2025-11-27', 'cash', 170000.00, 0.00, 0.00, 170000.00, '2025-11-27 15:50:28', '2025-11-27 15:50:28'),
(34, 'PB-27112025-017', 1, '2025-11-27', 'cash', 12000.00, 0.00, 0.00, 12000.00, '2025-11-27 15:51:28', '2025-11-27 15:51:28'),
(35, 'PB-27112025-018', 4, '2025-11-27', 'cash', 145000.00, 0.00, 0.00, 145000.00, '2025-11-27 15:52:30', '2025-11-27 15:52:30'),
(36, 'PB-27112025-019', 4, '2025-11-27', 'cash', 24000.00, 0.00, 0.00, 24000.00, '2025-11-27 18:25:54', '2025-11-27 18:25:54'),
(37, 'PB-27112025-020', 5, '2025-11-27', 'cash', 24000.00, 0.00, 0.00, 24000.00, '2025-11-27 18:42:30', '2025-11-27 18:42:30'),
(38, 'PB-27112025-021', 5, '2025-11-27', 'cash', 24000.00, 0.00, 0.00, 24000.00, '2025-11-27 18:48:30', '2025-11-27 18:48:30'),
(39, 'PB-27112025-022', 4, '2025-11-27', 'cash', 34000.00, 0.00, 0.00, 34000.00, '2025-11-27 18:54:03', '2025-11-27 18:54:03'),
(42, 'PB-27112025-023', 4, '2025-11-27', 'cash', 23000.00, 0.00, 0.00, 23000.00, '2025-11-27 18:55:28', '2025-11-27 18:55:28'),
(43, 'PB-27112025-024', 6, '2025-11-27', 'cash', 516000.00, 0.00, 0.00, 516000.00, '2025-11-27 18:55:49', '2025-11-27 18:55:49'),
(44, 'PB-27112025-025', 4, '2025-11-27', 'cash', 12000.00, 0.00, 0.00, 12000.00, '2025-11-27 19:06:04', '2025-11-27 19:06:04'),
(45, 'PB-28112025-001', 5, '2025-11-27', 'cash', 17000.00, 0.00, 0.00, 17000.00, '2025-11-27 19:06:13', '2025-11-27 19:06:13'),
(46, 'PB-28112025-002', 4, '2025-11-28', 'cash', 12000.00, 0.00, 0.00, 12000.00, '2025-11-28 02:43:28', '2025-11-28 02:43:28'),
(47, 'PB-28112025-003', 5, '2025-11-28', 'cash', 144000.00, 0.00, 0.00, 144000.00, '2025-11-28 05:42:29', '2025-11-28 05:42:29'),
(48, 'PB-28112025-004', 4, '2025-11-28', 'cash', 75000.00, 7500.00, 20000.00, 87500.00, '2025-11-28 08:55:05', '2025-11-28 08:55:05'),
(49, 'PB-28112025-005', 4, '2025-11-28', 'cash', 1285000.00, 128500.00, 50000.00, 1206500.00, '2025-11-28 10:07:36', '2025-11-28 10:07:36'),
(50, 'PB-02122025-001', 1, '2025-12-02', 'cash', 51000.00, 0.00, 0.00, 51000.00, '2025-12-02 07:39:02', '2025-12-02 07:39:02'),
(51, 'PB-02122025-002', 4, '2025-12-02', 'cash', 36000.00, 0.00, 0.00, 36000.00, '2025-12-02 19:47:12', '2025-12-02 19:47:12'),
(52, 'PB-02122025-003', 1, '2025-12-02', 'cash', 36000.00, 0.00, 0.00, 36000.00, '2025-12-02 19:47:43', '2025-12-02 19:47:43'),
(53, 'PB-02122025-004', 5, '2025-12-02', 'cash', 435000.00, 0.00, 0.00, 435000.00, '2025-12-02 19:54:55', '2025-12-02 19:54:55'),
(54, 'PB-02122025-005', 5, '2025-12-02', 'cash', 290000.00, 0.00, 0.00, 290000.00, '2025-12-02 20:15:06', '2025-12-02 20:15:06'),
(55, 'PB-03122025-001', 1, '2025-12-03', 'cash', 24000.00, 0.00, 0.00, 24000.00, '2025-12-03 01:18:55', '2025-12-03 01:18:55'),
(56, 'PB-03122025-002', 4, '2025-12-03', 'cash', 144000.00, 0.00, 0.00, 144000.00, '2025-12-03 03:55:55', '2025-12-03 03:55:55'),
(57, 'PB-03122025-003', 10, '2025-12-03', 'transfer', 22220.00, 0.00, 0.00, 22220.00, '2025-12-03 04:01:12', '2025-12-03 04:01:12'),
(58, 'PB-03122025-004', 7, '2025-12-03', 'cash', 444400.00, 0.00, 0.00, 444400.00, '2025-12-03 04:10:55', '2025-12-03 04:10:55'),
(59, 'PB-03122025-005', 1, '2025-12-03', 'cash', 36000.00, 0.00, 0.00, 36000.00, '2025-12-03 04:40:37', '2025-12-03 04:40:37'),
(60, 'PB-03122025-006', 4, '2025-12-03', 'cash', 24000.00, 0.00, 0.00, 24000.00, '2025-12-03 04:41:09', '2025-12-03 04:41:09'),
(61, 'PB-14122025-001', 5, '2025-12-14', 'cash', 24000.00, 4800.00, 10000.00, 29200.00, '2025-12-14 16:20:37', '2025-12-14 16:20:37'),
(62, 'PB-16122025-001', 1, '2025-12-16', 'cash', 11988000.00, 0.00, 0.00, 11988000.00, '2025-12-16 02:14:00', '2025-12-16 02:14:00'),
(63, 'PB-16122025-002', 4, '2025-12-16', 'cash', 1200000.00, 0.00, 0.00, 1200000.00, '2025-12-16 02:14:45', '2025-12-16 02:14:45'),
(64, 'PB-16122025-003', 1, '2025-12-16', 'cash', 2806000.00, 0.00, 0.00, 2806000.00, '2025-12-16 02:19:27', '2025-12-16 02:19:27'),
(65, 'PB-16122025-004', 5, '2025-12-16', 'cash', 4350000.00, 0.00, 0.00, 4350000.00, '2025-12-16 02:30:40', '2025-12-16 02:30:40'),
(66, 'PB-16122025-005', 7, '2025-12-16', 'cash', 15554.00, 0.00, 0.00, 15554.00, '2025-12-16 07:26:39', '2025-12-16 07:26:39'),
(67, 'PB-22122025-001', 4, '2025-12-22', 'cash', 88000.00, 0.00, 0.00, 88000.00, '2025-12-22 03:45:38', '2025-12-22 03:45:38'),
(68, 'PB-11012026-001', 4, '2026-01-11', 'cash', 34000.00, 0.00, 0.00, 34000.00, '2026-01-11 18:13:43', '2026-01-11 18:13:43'),
(69, 'PB-11012026-002', 6, '2026-01-11', 'cash', 34000.00, 0.00, 0.00, 34000.00, '2026-01-11 18:41:20', '2026-01-11 18:41:20'),
(70, 'PB-22012026-001', 13, '2026-01-22', 'cash', 1600000.00, 0.00, 0.00, 1600000.00, '2026-01-22 06:40:14', '2026-01-22 06:40:14'),
(71, 'PB-29012026-001', 1, '2026-01-29', 'cash', 24000.00, 0.00, 0.00, 24000.00, '2026-01-29 16:07:42', '2026-01-29 16:07:42');

-- --------------------------------------------------------

--
-- Table structure for table `nota_penjualan`
--

CREATE TABLE `nota_penjualan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `no_nota` varchar(255) NOT NULL,
  `id_pelanggan` bigint(20) UNSIGNED DEFAULT NULL,
  `tanggal` date NOT NULL,
  `jenis_pembayaran` enum('cash','transfer') NOT NULL,
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `ongkir` decimal(12,2) NOT NULL DEFAULT 0.00,
  `grand_total` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `nota_penjualan`
--

INSERT INTO `nota_penjualan` (`id`, `no_nota`, `id_pelanggan`, `tanggal`, `jenis_pembayaran`, `subtotal`, `ongkir`, `grand_total`, `created_at`, `updated_at`) VALUES
(1, 'PJ-21112025-001', 1, '2025-11-21', 'cash', 180000.00, 0.00, 180000.00, '2025-11-21 07:47:27', '2025-11-21 07:47:27'),
(2, 'PJ-23112025-001', 1, '2025-11-23', 'cash', 180000.00, 12000.00, 192000.00, '2025-11-23 18:43:01', '2025-11-23 18:43:01'),
(3, 'PJ-24112025-001', 1, '2025-11-24', 'cash', 252000.00, 5000.00, 257000.00, '2025-11-24 15:16:49', '2025-11-24 15:16:49'),
(4, 'PJ-24112025-002', 1, '2025-11-24', 'transfer', 510000.00, 60000.00, 570000.00, '2025-11-24 15:24:12', '2025-11-24 15:24:12'),
(5, 'PJ-24112025-003', 1, '2025-11-24', 'cash', 63000.00, 0.00, 63000.00, '2025-11-24 16:19:45', '2025-11-24 16:19:45'),
(6, 'PJ-24112025-004', 1, '2025-11-24', 'cash', 63000.00, 21111.00, 84111.00, '2025-11-24 17:54:36', '2025-11-24 17:54:36'),
(7, 'PJ-24112025-005', 1, '2025-11-24', 'cash', 105000.00, 31111.00, 136111.00, '2025-11-24 18:01:11', '2025-11-24 18:01:11'),
(8, 'PJ-24112025-006', 1, '2025-11-24', 'cash', 168000.00, 24000.00, 192000.00, '2025-11-24 18:31:20', '2025-11-24 18:31:20'),
(9, 'PJ-25112025-001', 3, '2025-11-25', 'cash', 555000.00, 30000.00, 585000.00, '2025-11-25 17:12:39', '2025-11-25 17:12:39'),
(15, 'PJ-26112025-001', 3, '2025-11-26', 'cash', 315000.00, 21111.00, 336111.00, '2025-11-26 09:13:20', '2025-11-26 09:13:20'),
(16, 'PJ-26112025-002', 1, '2025-11-26', 'cash', 42000.00, 0.00, 42000.00, '2025-11-26 09:14:12', '2025-11-26 09:14:12'),
(17, 'PJ-26112025-003', 5, '2025-11-26', 'cash', 648000.00, 0.00, 648000.00, '2025-11-26 21:26:25', '2025-11-26 21:26:25'),
(18, 'PJ-27112025-001', 3, '2025-11-27', 'cash', 204000.00, 0.00, 204000.00, '2025-11-27 06:08:51', '2025-11-27 06:08:51'),
(19, 'PJ-27112025-002', 1, '2025-11-27', 'cash', 180000.00, 0.00, 180000.00, '2025-11-27 06:40:16', '2025-11-27 06:40:16'),
(20, 'PJ-27112025-003', 1, '2025-11-27', 'cash', 180000.00, 12222.00, 192222.00, '2025-11-27 07:16:41', '2025-11-27 07:16:41'),
(21, 'PJ-27112025-004', 1, '2025-11-27', 'cash', 252000.00, 0.00, 252000.00, '2025-11-27 07:33:57', '2025-11-27 07:33:57'),
(22, 'PJ-27112025-005', 1, '2025-11-27', 'cash', 30000.00, 0.00, 30000.00, '2025-11-27 09:23:06', '2025-11-27 09:23:06'),
(23, 'PJ-27112025-006', 1, '2025-11-27', 'cash', 180000.00, 0.00, 180000.00, '2025-11-27 14:59:51', '2025-11-27 14:59:51'),
(24, 'PJ-27112025-007', 1, '2025-11-27', 'cash', 30000.00, 0.00, 30000.00, '2025-11-27 15:00:47', '2025-11-27 15:00:47'),
(25, 'PJ-27112025-008', 3, '2025-11-27', 'cash', 30000.00, 2222.00, 32222.00, '2025-11-27 15:02:58', '2025-11-27 15:02:58'),
(26, 'PJ-27112025-009', 1, '2025-11-27', 'cash', 180000.00, 0.00, 180000.00, '2025-11-27 15:50:41', '2025-11-27 15:50:41'),
(27, 'PJ-27112025-010', 3, '2025-11-27', 'cash', 15000.00, 0.00, 15000.00, '2025-11-27 17:27:24', '2025-11-27 17:27:24'),
(28, 'PJ-28112025-001', 3, '2025-11-28', 'cash', 30000.00, 0.00, 30000.00, '2025-11-28 02:57:39', '2025-11-28 02:57:39'),
(29, 'PJ-28112025-002', 3, '2025-11-28', 'cash', 165000.00, 0.00, 165000.00, '2025-11-28 04:24:43', '2025-11-28 04:24:43'),
(30, 'PJ-28112025-003', 1, '2025-11-28', 'cash', 178000.00, 0.00, 178000.00, '2025-11-28 10:12:28', '2025-11-28 10:12:28'),
(31, 'PJ-30112025-001', 3, '2025-11-30', 'cash', 63000.00, 0.00, 63000.00, '2025-11-30 18:35:33', '2025-11-30 18:35:33'),
(32, 'PJ-02122025-001', 3, '2025-12-02', 'cash', 330000.00, 0.00, 330000.00, '2025-12-02 07:40:29', '2025-12-02 07:40:29'),
(33, 'PJ-02122025-002', 1, '2025-12-02', 'cash', 63000.00, 0.00, 63000.00, '2025-12-02 19:57:27', '2025-12-02 19:57:27'),
(34, 'PJ-02122025-003', 3, '2025-12-02', 'cash', 45000.00, 0.00, 45000.00, '2025-12-02 20:14:49', '2025-12-02 20:14:49'),
(35, 'PJ-03122025-001', 3, '2025-12-03', 'cash', 30000.00, 0.00, 30000.00, '2025-12-03 02:15:07', '2025-12-03 02:15:07'),
(36, 'PJ-03122025-002', 6, '2025-12-03', 'cash', 132000.00, 0.00, 132000.00, '2025-12-03 03:53:30', '2025-12-03 03:53:30'),
(37, 'PJ-03122025-003', 3, '2025-12-03', 'cash', 330000.00, 12000.00, 342000.00, '2025-12-03 03:57:46', '2025-12-03 03:57:46'),
(38, 'PJ-03122025-004', 8, '2025-12-03', 'cash', 175000.00, 0.00, 175000.00, '2025-12-03 04:04:22', '2025-12-03 04:04:22'),
(39, 'PJ-03122025-005', 9, '2025-12-03', 'cash', 15000.00, 0.00, 15000.00, '2025-12-03 04:05:17', '2025-12-03 04:05:17'),
(40, 'PJ-03122025-006', 6, '2025-12-03', 'cash', 504000.00, 0.00, 504000.00, '2025-12-03 04:29:35', '2025-12-03 04:29:35'),
(41, 'PJ-16122025-001', 1, '2025-12-16', 'cash', 825000.00, 0.00, 825000.00, '2025-12-16 02:17:01', '2025-12-16 02:17:01'),
(42, 'PJ-16122025-002', 1, '2025-12-16', 'cash', 990000.00, 0.00, 990000.00, '2025-12-16 02:29:17', '2025-12-16 02:29:17'),
(43, 'PJ-16122025-003', 1, '2025-12-16', 'cash', 990000.00, 20000.00, 1010000.00, '2025-12-16 02:29:52', '2025-12-16 02:29:52'),
(44, 'PJ-16122025-004', 3, '2025-12-16', 'cash', 100000.00, 0.00, 100000.00, '2025-12-16 07:20:07', '2025-12-16 07:20:07'),
(45, 'PJ-22122025-001', 3, '2025-12-22', 'cash', 69000.00, 0.00, 69000.00, '2025-12-22 03:57:15', '2025-12-22 03:57:15'),
(46, 'PJ-22122025-002', 1, '2025-12-22', 'cash', 23000.00, 0.00, 23000.00, '2025-12-22 03:57:31', '2025-12-22 03:57:31'),
(47, 'PJ-22122025-003', 1, '2025-12-22', 'cash', 420000.00, 0.00, 420000.00, '2025-12-22 04:26:34', '2025-12-22 04:26:34'),
(48, 'PJ-03012026-001', 10, '2026-01-03', 'transfer', 188000.00, 5000.00, 193000.00, '2026-01-03 07:15:05', '2026-01-03 07:15:05'),
(49, 'PJ-06012026-001', 3, '2026-01-06', 'cash', 231000.00, 0.00, 231000.00, '2026-01-06 07:25:51', '2026-01-06 07:25:51'),
(50, 'PJ-11012026-001', 11, '2026-01-11', 'cash', 30000.00, 0.00, 30000.00, '2026-01-11 18:31:03', '2026-01-11 18:31:03'),
(51, 'PJ-12012026-001', 11, '2026-01-11', 'cash', 63000.00, 0.00, 63000.00, '2026-01-11 18:36:30', '2026-01-11 18:36:30'),
(52, 'PJ-22012026-001', 1, '2026-01-22', 'cash', 76000.00, 10000.00, 86000.00, '2026-01-22 06:12:04', '2026-01-22 06:12:04'),
(53, 'PJ-22012026-002', 3, '2026-01-22', 'cash', 380000.00, 0.00, 380000.00, '2026-01-22 06:22:21', '2026-01-22 06:22:21'),
(54, 'PJ-22012026-003', 11, '2026-01-22', 'cash', 210000.00, 0.00, 210000.00, '2026-01-22 06:41:23', '2026-01-22 06:41:23'),
(55, 'PJ-22012026-004', 13, '2026-01-22', 'cash', 380000.00, 0.00, 380000.00, '2026-01-22 06:48:47', '2026-01-22 06:48:47'),
(56, 'PJ-29012026-001', 11, '2026-01-29', 'cash', 30000.00, 0.00, 30000.00, '2026-01-29 16:09:05', '2026-01-29 16:09:05');

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_pelanggan` varchar(255) NOT NULL,
  `nama_pelanggan` varchar(255) NOT NULL,
  `alamat` text DEFAULT NULL,
  `kontak` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id`, `kode_pelanggan`, `nama_pelanggan`, `alamat`, `kontak`, `email`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'P001', 'Sentosa', 'jagalan viii No 82', '081387768986', 'sentosa.thabest@gmail.com', '2025-11-19 17:24:50', '2026-01-11 14:30:09', NULL),
(3, 'P002', 'Rendy', 'Jl.Sejati no 21', '08164645998', 'rendy@gmail.com', '2025-11-24 16:20:28', '2025-11-24 16:20:28', NULL),
(4, 'P003', 'Jerriccho', 'JL Kinglsey 21', '081561221', 'Jerry10n@gmail.com', '2025-11-26 02:09:59', '2025-11-26 02:10:01', '2025-11-26 02:10:01'),
(5, 'P004', 'IKADO', NULL, NULL, NULL, '2025-11-26 07:56:49', '2025-11-27 05:17:54', '2025-11-27 05:17:54'),
(6, 'P005', 'Edwin Karamoy', 'Pattimura no 3', '08128376235', 'edwin@ikado.ac.id', '2025-12-03 03:50:55', '2025-12-03 04:00:06', NULL),
(7, 'P006', 'Aurels', 'Jl.Suparman no 29', '0816545142245', 'aurel@gmail.com', '2025-12-03 03:54:49', '2025-12-03 03:54:55', '2025-12-03 03:54:55'),
(8, 'P007', 'Mbah Mijan', 'kawah merapi', 'telepon belum masuk desa', 'mijanganteks@email.com', '2025-12-03 03:56:01', '2025-12-03 03:56:01', NULL),
(9, 'P008', 'Devina Karamoy', '-', '-', '-@gmail.com', '2025-12-03 04:05:00', '2025-12-03 04:05:36', '2025-12-03 04:05:36'),
(10, 'P009', 'cash', 'no', '00001111', NULL, '2026-01-03 07:13:23', '2026-01-03 07:13:23', '2026-01-22 06:38:49'),
(11, 'P010', 'Guests', '-', '0000000000000', 'none@gmail.com', '2026-01-11 13:52:19', '2026-01-22 06:38:45', NULL),
(12, 'P011', 'The One', 'dadlafknld', '0813877689863', 'dalioszrosss@gmail.com', '2026-01-11 13:57:46', '2026-01-11 13:57:46', '2026-01-11 13:57:50'),
(13, 'P012', 'Deksen', 'Ikado', '0812345678', 'dedek@ikado.ac.id', '2026-01-22 06:45:15', '2026-01-22 06:45:15', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `retur_pembelian`
--

CREATE TABLE `retur_pembelian` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `no_retur` varchar(255) NOT NULL,
  `id_nota_pembelian` bigint(20) UNSIGNED NOT NULL,
  `id_barang` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `jumlah` int(11) NOT NULL,
  `sumber_stok` enum('stok_utama','stok_rusak') DEFAULT 'stok_utama',
  `catatan` text DEFAULT NULL,
  `status` enum('diterima','ditolak','pending') NOT NULL,
  `total_refund` decimal(12,2) NOT NULL,
  `ongkir` decimal(12,2) DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `retur_pembelian`
--

INSERT INTO `retur_pembelian` (`id`, `no_retur`, `id_nota_pembelian`, `id_barang`, `tanggal`, `jumlah`, `sumber_stok`, `catatan`, `status`, `total_refund`, `ongkir`, `created_at`, `updated_at`) VALUES
(1, 'RB-24112025-001', 3, 1, '2025-11-24', 4, 'stok_utama', '-', 'diterima', 48000.00, 12000.00, '2025-11-24 14:33:55', '2025-11-24 14:33:55'),
(2, 'RB-24112025-002', 3, 1, '2025-11-24', 4, 'stok_utama', 'Kabel tidak berfungsi', 'diterima', 48000.00, 12000.00, '2025-11-24 16:51:28', '2025-11-24 16:51:28'),
(3, 'RB-26112025-001', 14, 1, '2025-11-26', 3, 'stok_utama', '-', 'diterima', 36000.00, 0.00, '2025-11-26 09:19:06', '2025-11-26 09:19:06'),
(4, 'RB-27112025-001', 28, 10, '2025-11-27', 2, 'stok_utama', '-', 'diterima', 290000.00, 0.00, '2025-11-27 09:28:56', '2025-11-27 09:28:56'),
(5, 'RB-27112025-002', 45, 8, '2025-11-27', 0, 'stok_utama', '-', 'diterima', 0.00, 0.00, '2025-11-27 19:06:45', '2025-11-27 19:06:45'),
(6, 'RB-28112025-001', 48, 1, '2025-11-28', 2, 'stok_utama', '-', 'pending', 24000.00, 0.00, '2025-11-28 08:56:03', '2025-11-28 09:08:52'),
(9, 'RB-28112025-002', 49, 1, '2025-11-28', 1, 'stok_rusak', '-', 'pending', 80.00, 0.00, '2025-11-28 12:43:38', '2025-11-28 12:43:38'),
(10, 'RB-28112025-002', 49, 5, '2025-11-28', 3, 'stok_utama', '-', 'pending', 360.00, 0.00, '2025-11-28 12:43:38', '2025-11-28 12:43:38'),
(11, 'RB-28112025-002', 49, 11, '2025-11-28', 1, 'stok_rusak', '-', 'pending', 100.00, 0.00, '2025-11-28 12:43:38', '2025-11-28 12:43:38'),
(12, 'RB-28112025-002', 49, 10, '2025-11-28', 3, 'stok_utama', '-', 'pending', 4350.00, 0.00, '2025-11-28 12:43:38', '2025-11-28 12:43:38'),
(13, 'RB-28112025-003', 49, 1, '2025-11-28', 1, 'stok_utama', '-', 'pending', 120.00, 0.00, '2025-11-28 13:20:53', '2025-11-28 13:20:53'),
(14, 'RB-28112025-003', 49, 11, '2025-11-28', 1, 'stok_utama', '-', 'pending', 140.00, 0.00, '2025-11-28 13:20:53', '2025-11-28 13:20:53'),
(15, 'RB-28112025-004', 49, 1, '2025-11-28', 1, 'stok_utama', '-', 'pending', 120.00, 0.00, '2025-11-28 13:21:16', '2025-11-28 13:21:16'),
(16, 'RB-28112025-004', 49, 11, '2025-11-28', 1, 'stok_utama', '-', 'pending', 140.00, 0.00, '2025-11-28 13:21:16', '2025-11-28 13:21:16'),
(17, 'RB-29112025-001', 49, 1, '2025-11-29', 1, 'stok_utama', '-', 'pending', 50.00, 0.00, '2025-11-29 06:51:33', '2025-11-29 06:51:33'),
(18, 'RB-29112025-001', 49, 11, '2025-11-29', 3, 'stok_utama', '-', 'pending', 450.00, 0.00, '2025-11-29 06:51:33', '2025-11-29 06:51:33'),
(19, 'RB-29112025-002', 49, 1, '2025-11-29', 2, 'stok_utama', '-', 'pending', 240.00, 0.00, '2025-11-29 06:54:32', '2025-11-29 06:54:32'),
(20, 'RB-29112025-002', 49, 11, '2025-11-29', 3, 'stok_utama', '-', 'pending', 420.00, 0.00, '2025-11-29 06:54:32', '2025-11-29 06:54:32'),
(21, 'RB-29112025-003', 49, 1, '2025-11-29', 1, 'stok_utama', '-', 'pending', 12000.00, 0.00, '2025-11-29 07:13:20', '2025-11-29 07:13:20'),
(22, 'RB-29112025-003', 49, 11, '2025-11-29', 3, 'stok_utama', '-', 'pending', 42000.00, 0.00, '2025-11-29 07:13:20', '2025-11-29 07:13:20'),
(23, 'RB-29112025-004', 49, 1, '2025-11-29', 3, 'stok_utama', '-', 'pending', 36000.00, 0.00, '2025-11-29 08:54:34', '2025-11-29 08:54:34'),
(24, 'RB-29112025-004', 49, 11, '2025-11-29', 3, 'stok_utama', '-', 'pending', 42000.00, 0.00, '2025-11-29 08:54:34', '2025-11-29 08:54:34'),
(25, 'RB-30112025-001', 49, 1, '2025-11-30', 1, 'stok_utama', '-', 'diterima', 12000.00, 0.00, '2025-11-30 18:31:47', '2025-11-30 18:31:54'),
(26, 'RB-30112025-001', 49, 11, '2025-11-30', 2, 'stok_utama', '-', 'diterima', 28000.00, 0.00, '2025-11-30 18:31:47', '2025-11-30 18:31:54'),
(27, 'RB-30112025-002', 48, 1, '2025-11-30', 2, 'stok_utama', '-', 'pending', 24000.00, 0.00, '2025-11-30 19:20:32', '2025-11-30 19:20:32'),
(28, 'RB-30112025-002', 48, 8, '2025-11-30', 2, 'stok_utama', '-', 'pending', 34000.00, 0.00, '2025-11-30 19:20:32', '2025-11-30 19:20:32'),
(29, 'RB-02122025-001', 48, 1, '2025-12-02', 2, 'stok_utama', '-', 'diterima', 16000.00, 0.00, '2025-12-02 07:41:08', '2025-12-02 07:41:58'),
(30, 'RB-02122025-001', 48, 8, '2025-12-02', 2, 'stok_utama', '-', 'diterima', 14000.00, 0.00, '2025-12-02 07:41:08', '2025-12-02 07:41:58'),
(31, 'RB-02122025-002', 50, 8, '2025-12-02', 2, 'stok_rusak', '-', 'pending', 14000.00, 0.00, '2025-12-02 07:43:52', '2025-12-02 07:43:52'),
(32, 'RB-02122025-003', 50, 8, '2025-12-02', 2, 'stok_utama', '-', 'diterima', 34000.00, 0.00, '2025-12-02 07:59:33', '2025-12-03 02:41:27'),
(33, 'RB-02122025-004', 50, 8, '2025-12-02', 2, 'stok_utama', '-', 'diterima', 34000.00, 0.00, '2025-12-02 18:36:01', '2025-12-03 02:36:42'),
(34, 'RB-03122025-001', 55, 1, '2025-12-03', 2, 'stok_utama', '-', 'diterima', 24000.00, 0.00, '2025-12-03 01:22:22', '2025-12-03 02:35:17'),
(35, 'RB-03122025-002', 55, 5, '2025-12-03', 1, 'stok_rusak', '-', 'diterima', 7000.00, 0.00, '2025-12-03 03:59:38', '2025-12-03 04:00:23'),
(36, 'RB-03122025-002', 55, 1, '2025-12-03', 10, 'stok_utama', '-', 'diterima', 120000.00, 0.00, '2025-12-03 03:59:38', '2025-12-03 04:00:23'),
(37, 'RB-16122025-001', 63, 8, '2025-12-16', 2, 'stok_utama', '-', 'ditolak', 4444.00, 2222.00, '2025-12-16 02:28:50', '2026-01-11 20:02:10'),
(38, 'RB-11012026-001', 64, 1, '2026-01-11', 4, 'stok_utama', '-', 'pending', 48000.00, 0.00, '2026-01-11 19:12:49', '2026-01-11 19:12:49'),
(39, 'RB-11012026-002', 64, 1, '2026-01-11', 23, 'stok_utama', '-', 'pending', 276000.00, 0.00, '2026-01-11 19:18:40', '2026-01-11 19:18:40'),
(40, 'RB-22012026-001', 64, 1, '2026-01-22', 5, 'stok_rusak', '-', 'pending', 30000.00, 0.00, '2026-01-22 06:43:00', '2026-01-22 06:43:00');

-- --------------------------------------------------------

--
-- Table structure for table `retur_penjualan`
--

CREATE TABLE `retur_penjualan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `no_retur` varchar(255) NOT NULL,
  `id_nota_penjualan` bigint(20) UNSIGNED NOT NULL,
  `id_barang` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `jumlah` int(11) NOT NULL,
  `jenis_retur` enum('refund','tukar_barang') NOT NULL DEFAULT 'refund',
  `kondisi_barang` enum('bagus','rusak') DEFAULT 'bagus',
  `catatan` text DEFAULT NULL,
  `status` enum('diterima','ditolak','pending') NOT NULL,
  `total_refund` decimal(12,2) NOT NULL,
  `ongkir` decimal(12,2) DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `retur_penjualan`
--

INSERT INTO `retur_penjualan` (`id`, `no_retur`, `id_nota_penjualan`, `id_barang`, `tanggal`, `jumlah`, `jenis_retur`, `kondisi_barang`, `catatan`, `status`, `total_refund`, `ongkir`, `created_at`, `updated_at`) VALUES
(1, 'RL-24112025-001', 3, 8, '2025-11-24', 2, 'refund', 'bagus', 'Rusak', 'diterima', 42000.00, 7000.00, '2025-11-24 17:03:31', '2025-11-24 17:03:31'),
(2, 'RL-26112025-001', 16, 8, '2025-11-26', 1, 'refund', 'bagus', '-', 'diterima', 21000.00, 0.00, '2025-11-26 09:20:52', '2025-11-26 09:20:52'),
(3, 'RL-27112025-001', 27, 1, '2025-11-27', 1, 'refund', 'bagus', '-', 'diterima', 15000.00, 0.00, '2025-11-27 17:47:57', '2025-11-27 17:47:57'),
(4, 'RL-28112025-001', 27, 1, '2025-11-28', 1, 'refund', 'bagus', '-', 'diterima', 15000.00, 0.00, '2025-11-28 03:36:06', '2025-11-28 03:57:30'),
(5, 'RL-28112025-002', 28, 5, '2025-11-28', 2, 'refund', 'bagus', '-', 'diterima', 30000.00, 0.00, '2025-11-28 03:38:54', '2025-11-28 03:56:57'),
(6, 'RL-28112025-003', 25, 5, '2025-11-28', 2, 'refund', 'bagus', '-', 'diterima', 30000.00, 0.00, '2025-11-28 04:04:51', '2025-11-28 04:05:22'),
(7, 'RL-28112025-004', 29, 10, '2025-11-28', 1, 'refund', 'bagus', '-', 'diterima', 165000.00, 0.00, '2025-11-28 08:50:56', '2025-11-28 13:22:09'),
(8, 'RL-28112025-005', 30, 11, '2025-11-28', 2, 'refund', 'bagus', 'lampu putus', 'diterima', 34000.00, 0.00, '2025-11-28 10:17:16', '2025-11-28 13:22:14'),
(11, 'RL-28112025-006', 30, 8, '2025-11-28', 1, 'refund', 'bagus', '-', 'diterima', 21000.00, 0.00, '2025-11-28 12:09:34', '2025-11-28 12:25:55'),
(12, 'RL-28112025-006', 30, 1, '2025-11-28', 1, 'refund', 'rusak', '-', 'diterima', 15000.00, 0.00, '2025-11-28 12:09:34', '2025-11-28 12:25:55'),
(13, 'RL-28112025-006', 30, 11, '2025-11-28', 3, 'refund', 'rusak', '-', 'diterima', 51000.00, 0.00, '2025-11-28 12:09:34', '2025-11-28 12:25:55'),
(14, 'RL-30112025-001', 31, 8, '2025-11-30', 3, 'refund', 'rusak', '-', 'diterima', 63000.00, 0.00, '2025-11-30 18:38:53', '2025-11-30 18:39:48'),
(15, 'RL-30112025-002', 31, 8, '2025-11-30', 1, 'refund', 'bagus', '-', 'diterima', 21000.00, 0.00, '2025-11-30 18:39:08', '2025-11-30 18:39:31'),
(16, 'RL-30112025-003', 24, 5, '2025-11-30', 1, 'refund', 'bagus', '-', 'pending', 15000.00, 0.00, '2025-11-30 19:35:12', '2025-11-30 19:35:12'),
(17, 'RL-02122025-001', 26, 5, '2025-12-02', 2, 'refund', 'rusak', '-', 'diterima', 30000.00, 0.00, '2025-12-02 08:38:32', '2025-12-02 08:42:13'),
(18, 'RL-02122025-002', 33, 8, '2025-12-02', 3, 'refund', 'rusak', '-', 'pending', 63000.00, 0.00, '2025-12-02 20:13:54', '2025-12-02 20:13:54'),
(19, 'RL-02122025-003', 33, 8, '2025-12-02', 3, 'refund', 'rusak', '-', 'pending', 63000.00, 0.00, '2025-12-02 20:19:09', '2025-12-02 20:19:09'),
(20, 'RL-02122025-003', 33, 8, '2025-12-02', 3, 'refund', 'bagus', '-', 'pending', 63000.00, 0.00, '2025-12-02 20:19:09', '2025-12-02 20:19:09'),
(21, 'RL-02122025-004', 34, 5, '2025-12-02', 2, 'refund', 'bagus', '-', 'pending', 30000.00, 0.00, '2025-12-02 20:23:46', '2025-12-02 20:23:46'),
(22, 'RL-02122025-004', 34, 5, '2025-12-02', 1, 'refund', 'rusak', '-', 'pending', 15000.00, 0.00, '2025-12-02 20:23:46', '2025-12-02 20:23:46'),
(23, 'RL-02122025-005', 33, 8, '2025-12-02', 2, 'refund', 'bagus', '-', 'pending', 42000.00, 0.00, '2025-12-02 20:35:13', '2025-12-02 20:35:13'),
(24, 'RL-02122025-005', 33, 8, '2025-12-02', 1, 'refund', 'rusak', '-', 'pending', 21000.00, 0.00, '2025-12-02 20:35:13', '2025-12-02 20:35:13'),
(25, 'RL-03122025-001', 34, 5, '2025-12-03', 2, 'refund', 'bagus', '-', 'diterima', 30000.00, 0.00, '2025-12-03 01:14:41', '2025-12-03 02:17:16'),
(26, 'RL-03122025-002', 36, 8, '2025-12-03', 3, 'refund', 'bagus', '-', 'pending', 63000.00, 0.00, '2025-12-03 03:57:55', '2025-12-03 03:57:55'),
(27, 'RL-03122025-003', 37, 10, '2025-12-03', 1, 'refund', 'bagus', '-', 'diterima', 165000.00, 0.00, '2025-12-03 04:02:04', '2025-12-03 04:02:31'),
(28, 'RL-03122025-003', 37, 10, '2025-12-03', 1, 'refund', 'rusak', '-', 'diterima', 165000.00, 0.00, '2025-12-03 04:02:04', '2025-12-03 04:02:31'),
(29, 'RL-14122025-001', 40, 8, '2025-12-14', 2, 'refund', 'rusak', '-', 'diterima', 22222.00, 12222.00, '2025-12-14 16:48:58', '2025-12-14 16:48:58'),
(30, 'RL-14122025-001', 40, 8, '2025-12-14', 1, 'tukar_barang', 'bagus', '-', 'diterima', 0.00, 0.00, '2025-12-14 16:48:58', '2025-12-14 16:48:58'),
(31, 'RL-14122025-002', 40, 8, '2025-12-14', 3, 'tukar_barang', 'rusak', '-', 'diterima', 0.00, 0.00, '2025-12-14 16:53:00', '2025-12-14 16:53:00'),
(32, 'RL-14122025-002', 40, 8, '2025-12-14', 2, 'refund', 'bagus', '-', 'diterima', 42000.00, 0.00, '2025-12-14 16:53:00', '2025-12-14 16:53:00'),
(33, 'RL-14122025-003', 40, 8, '2025-12-14', 2, 'refund', 'rusak', '-', 'diterima', 42000.00, 0.00, '2025-12-14 17:10:22', '2025-12-14 17:10:22'),
(34, 'RL-14122025-004', 40, 8, '2025-12-14', 4, 'refund', 'rusak', '-', 'diterima', 26000.00, 0.00, '2025-12-14 17:23:04', '2025-12-14 17:23:41'),
(35, 'RL-14122025-004', 40, 8, '2025-12-14', 2, 'refund', 'bagus', '-', 'diterima', 42000.00, 0.00, '2025-12-14 17:23:04', '2025-12-14 17:23:41'),
(36, 'RL-14122025-004', 40, 8, '2025-12-14', 2, 'tukar_barang', 'rusak', '-', 'diterima', 0.00, 0.00, '2025-12-14 17:23:04', '2025-12-14 17:23:41'),
(37, 'RL-14122025-005', 40, 8, '2025-12-14', 2, 'refund', 'rusak', '-', 'diterima', 42000.00, 0.00, '2025-12-14 17:24:39', '2025-12-14 17:24:47'),
(38, 'RL-14122025-005', 40, 8, '2025-12-14', 1, 'tukar_barang', 'rusak', '-', 'diterima', 0.00, 0.00, '2025-12-14 17:24:39', '2025-12-14 17:24:47'),
(39, 'RL-14122025-006', 40, 8, '2025-12-14', 2, 'refund', 'rusak', '-', 'diterima', 42000.00, 0.00, '2025-12-14 17:31:14', '2025-12-14 17:31:25'),
(40, 'RL-14122025-006', 40, 8, '2025-12-14', 3, 'tukar_barang', 'rusak', '-', 'diterima', 0.00, 0.00, '2025-12-14 17:31:14', '2025-12-14 17:31:25'),
(41, 'RL-14122025-007', 38, 18, '2025-12-14', 3, 'refund', 'rusak', '-', 'diterima', 75000.00, 0.00, '2025-12-14 18:03:39', '2025-12-14 18:04:15'),
(42, 'RL-16122025-001', 43, 10, '2025-12-16', 2, 'refund', 'rusak', '-', 'diterima', 330000.00, 0.00, '2025-12-16 02:32:07', '2025-12-16 02:32:30'),
(43, 'RL-16122025-001', 43, 10, '2025-12-16', 1, 'refund', 'rusak', '-', 'diterima', 165000.00, 0.00, '2025-12-16 02:32:07', '2025-12-16 02:32:30'),
(44, 'RL-16122025-002', 43, 10, '2025-12-16', 3, 'refund', 'bagus', '-', 'diterima', 495000.00, 0.00, '2025-12-16 02:32:48', '2025-12-16 06:05:54'),
(45, 'RL-16122025-003', 42, 10, '2025-12-16', 3, 'refund', 'bagus', '-', 'diterima', 495000.00, 0.00, '2025-12-16 06:05:43', '2025-12-16 06:05:59'),
(46, 'RL-16122025-004', 42, 10, '2025-12-16', 3, 'tukar_barang', 'rusak', '-', 'pending', 0.00, 0.00, '2025-12-16 06:25:40', '2025-12-16 06:25:40'),
(47, 'RL-16122025-005', 39, 5, '2025-12-16', 1, 'refund', 'bagus', '-', 'pending', 15000.00, 0.00, '2025-12-16 06:31:24', '2025-12-16 06:31:24'),
(48, 'RL-17122025-001', 41, 10, '2025-12-17', 2, 'refund', 'bagus', '-', 'pending', 330000.00, 0.00, '2025-12-17 06:50:53', '2025-12-17 06:50:53'),
(49, 'RL-17122025-002', 41, 10, '2025-12-17', 1, 'refund', 'bagus', '-', 'pending', 165000.00, 0.00, '2025-12-17 06:51:03', '2025-12-17 06:51:03'),
(50, 'RL-22122025-001', 45, 5, '2025-12-22', 2, 'refund', 'bagus', '-', 'diterima', 46000.00, 0.00, '2025-12-22 04:25:47', '2026-01-03 07:16:50'),
(51, 'RL-22122025-002', 47, 1, '2025-12-22', 3, 'refund', 'bagus', '-', 'pending', 42000.00, 0.00, '2025-12-22 04:26:45', '2025-12-22 04:26:45'),
(52, 'RL-11012026-001', 51, 8, '2026-01-11', 3, 'refund', 'bagus', '-', 'diterima', 63000.00, 0.00, '2026-01-11 19:33:47', '2026-01-22 06:32:56'),
(53, 'RL-11012026-002', 50, 1, '2026-01-11', 2, 'refund', 'bagus', '-', 'ditolak', 30000.00, 0.00, '2026-01-11 19:39:06', '2026-01-11 20:10:38'),
(54, 'RL-22012026-001', 54, 1, '2026-01-22', 5, 'refund', 'bagus', '-', 'pending', 75000.00, 0.00, '2026-01-22 06:44:41', '2026-01-22 06:44:41'),
(55, 'RL-27012026-001', 55, 5, '2026-01-27', 4, 'refund', 'bagus', '-', 'pending', 92000.00, 0.00, '2026-01-27 18:39:51', '2026-01-27 18:39:51'),
(56, 'RL-28012026-001', 55, 1, '2026-01-28', 2, 'refund', 'bagus', '-', 'pending', 30000.00, 0.00, '2026-01-28 04:27:20', '2026-01-28 04:27:20'),
(57, 'RL-28012026-001', 55, 5, '2026-01-28', 3, 'refund', 'bagus', '-', 'pending', 69000.00, 0.00, '2026-01-28 04:27:20', '2026-01-28 04:27:20');

-- --------------------------------------------------------

--
-- Table structure for table `supplier`
--

CREATE TABLE `supplier` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_supplier` varchar(255) NOT NULL,
  `nama_supplier` varchar(255) NOT NULL,
  `alamat` text DEFAULT NULL,
  `kontak` varchar(255) DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `supplier`
--

INSERT INTO `supplier` (`id`, `kode_supplier`, `nama_supplier`, `alamat`, `kontak`, `catatan`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'S001', 'PT Petir', 'Jl.Patimura no 21', '081354684564', 'Jualan Kabel listrik saja tidak ada ethernet dsb', '2025-11-18 17:22:23', '2025-11-19 17:11:16', NULL),
(4, 'S002', 'PT Cahaya', 'JL Jagalan VII 12', '0816955454', 'Jualan lampu murah', '2025-11-21 07:40:23', '2025-11-21 07:40:23', NULL),
(5, 'S003', 'PT Sukses', 'Jl. Pegunungan no 26', '081345616', 'Supplier Alat Masak', '2025-11-26 03:19:04', '2025-11-26 03:19:18', NULL),
(6, 'S004', 'PT Suci', 'Jl. Pensucian no 42', '0813945194', 'Supplier lampu kedua', '2025-11-26 03:20:05', '2025-11-26 03:20:05', NULL),
(7, 'S005', 'PT Kabel Agung', 'Jl. Sulawesi no 48', '0849655169', 'Supplier kabel ke 2', '2025-11-26 03:21:06', '2025-11-26 03:21:06', NULL),
(8, 'S006', 'PT Jaringan Sukses', 'JL. Rejeki no 23', '0813689542', 'Supplier kabel Lan', '2025-11-26 03:21:47', '2025-11-26 03:21:47', NULL),
(9, 'S007', 'PT IKADO', '-', '-', '-', '2025-11-26 07:53:05', '2025-11-26 07:53:26', '2025-11-27 05:17:58'),
(10, 'S008', 'Koh Xin Ting', 'Jembatan suramadu blok 98 no 123 daerah surabaya utara kodepos 60111 Surabaya Indonesia utara ujung jembatan sebelah kanan depan mabes polri samping kiri kantor kelurahan agak depan belok kiri kecamatan asemrowo', 'ga punya telpon', 'supplier karet pengaman', '2025-12-03 03:53:55', '2025-12-03 04:02:38', '2025-12-14 13:43:59'),
(11, 'S009', 'PT Nanjaya Raya', 'Jl Pertama no 29', '08134497955', 'Supply Peralatan Dapur', '2026-01-11 14:52:39', '2026-01-11 14:55:14', NULL),
(12, 'S010', 'PT Sukyur', 'Jl Berkat no 23', '0813468855', 'Jualan Elektronik Rumah Tangga', '2026-01-11 14:53:21', '2026-01-11 14:53:21', '2026-01-11 14:54:38'),
(13, 'S011', 'PT LG', 'jl.pahlawan no 108-121', '08167999330', 'Menyediakan stok barang elektronik rumah tangga LG', '2026-01-22 06:38:14', '2026-01-22 06:38:14', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','staff','owner') NOT NULL DEFAULT 'staff',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `temp_access_expires_at` timestamp NULL DEFAULT NULL,
  `verification_code` varchar(6) DEFAULT NULL,
  `code_expires_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `password`, `role`, `created_at`, `updated_at`, `deleted_at`, `temp_access_expires_at`, `verification_code`, `code_expires_at`) VALUES
(2, 'Pemilik', 'pemilik', 'sentosa.taken@gmail.com', '$2y$12$Yhnmr/Lr3OR5re6TXokUc.jgltNr2baj9FmKMLDbbtjZgG6Uru4jS', 'owner', '2025-11-25 17:42:37', '2026-01-09 05:11:56', NULL, NULL, '968321', '2026-01-09 05:21:56'),
(6, 'staf 2', 'Staf 2', 'staff_6@sumberrejeki.com', '$2y$12$tZcn94Jyi/KnXrXG6oB9OOt1xH3J6rVQb9pXQUG06JgVBE6OEwxKe', 'staff', '2025-12-14 11:29:46', '2025-12-14 11:29:55', '2025-12-14 11:29:55', NULL, NULL, NULL),
(7, 'staf 2', 'Staf 3', 'staff_7@sumberrejeki.com', '$2y$12$g70wGRz93xPsameIUVjjA.362cLgwXat4AIEovCMIe1xo7JDpupfC', 'staff', '2025-12-14 11:35:43', '2025-12-14 11:35:55', '2025-12-14 11:35:55', NULL, NULL, NULL),
(8, 'Staf Test', 'Test', 'staff_8@sumberrejeki.com', '$2y$12$j34h1kz9wZOBymXiSDMnEeXpIYbpdReJIx98Ns2.d8F5IR73njKDS', 'staff', '2025-12-16 07:29:34', '2025-12-19 09:26:36', NULL, '2025-12-19 09:56:36', NULL, NULL),
(9, 'dedek', 'dedek', 'dedek@ikado.ac.id', '$2y$12$CZot8u5k5aG5GN8BA966m.GawKmZ2o7tu8/pb7huih5dGnpSIPJHu', 'staff', '2025-12-22 06:15:01', '2026-01-22 06:09:19', NULL, NULL, NULL, NULL),
(10, 'Staf Jual', 'Viery', 'viery.tanugogo@gmail.com', '$2y$12$LmXdQmUDRUDttxWl/Zn4ouCYrzXVeO4dMhtlqath725UAUuwehI1W', 'staff', '2026-01-22 05:01:52', '2026-01-22 05:01:52', NULL, NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_barang` (`kode_barang`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indexes for table `detail_pembelian`
--
ALTER TABLE `detail_pembelian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_nota_pembelian` (`id_nota_pembelian`),
  ADD KEY `id_barang` (`id_barang`);

--
-- Indexes for table `detail_penjualan`
--
ALTER TABLE `detail_penjualan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_nota_penjualan` (`id_nota_penjualan`),
  ADD KEY `id_barang` (`id_barang`);

--
-- Indexes for table `dompet_toko`
--
ALTER TABLE `dompet_toko`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kartu_stok`
--
ALTER TABLE `kartu_stok`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_barang` (`id_barang`);

--
-- Indexes for table `kas`
--
ALTER TABLE `kas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_kategori` (`kode_kategori`);

--
-- Indexes for table `nota_pembelian`
--
ALTER TABLE `nota_pembelian`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `no_nota` (`no_nota`),
  ADD KEY `id_supplier` (`id_supplier`);

--
-- Indexes for table `nota_penjualan`
--
ALTER TABLE `nota_penjualan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `no_nota` (`no_nota`),
  ADD KEY `id_pelanggan` (`id_pelanggan`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_pelanggan` (`kode_pelanggan`);

--
-- Indexes for table `retur_pembelian`
--
ALTER TABLE `retur_pembelian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_nota_pembelian` (`id_nota_pembelian`),
  ADD KEY `id_barang` (`id_barang`);

--
-- Indexes for table `retur_penjualan`
--
ALTER TABLE `retur_penjualan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_nota_penjualan` (`id_nota_penjualan`),
  ADD KEY `id_barang` (`id_barang`);

--
-- Indexes for table `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_supplier` (`kode_supplier`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `barang`
--
ALTER TABLE `barang`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `detail_pembelian`
--
ALTER TABLE `detail_pembelian`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=81;

--
-- AUTO_INCREMENT for table `detail_penjualan`
--
ALTER TABLE `detail_penjualan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `dompet_toko`
--
ALTER TABLE `dompet_toko`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `kartu_stok`
--
ALTER TABLE `kartu_stok`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=204;

--
-- AUTO_INCREMENT for table `kas`
--
ALTER TABLE `kas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=123;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `nota_pembelian`
--
ALTER TABLE `nota_pembelian`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- AUTO_INCREMENT for table `nota_penjualan`
--
ALTER TABLE `nota_penjualan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `retur_pembelian`
--
ALTER TABLE `retur_pembelian`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `retur_penjualan`
--
ALTER TABLE `retur_penjualan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `supplier`
--
ALTER TABLE `supplier`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `barang`
--
ALTER TABLE `barang`
  ADD CONSTRAINT `barang_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `detail_pembelian`
--
ALTER TABLE `detail_pembelian`
  ADD CONSTRAINT `detail_pembelian_ibfk_1` FOREIGN KEY (`id_nota_pembelian`) REFERENCES `nota_pembelian` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_pembelian_ibfk_2` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id`);

--
-- Constraints for table `detail_penjualan`
--
ALTER TABLE `detail_penjualan`
  ADD CONSTRAINT `detail_penjualan_ibfk_1` FOREIGN KEY (`id_nota_penjualan`) REFERENCES `nota_penjualan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_penjualan_ibfk_2` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id`);

--
-- Constraints for table `kartu_stok`
--
ALTER TABLE `kartu_stok`
  ADD CONSTRAINT `kartu_stok_ibfk_1` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id`);

--
-- Constraints for table `nota_pembelian`
--
ALTER TABLE `nota_pembelian`
  ADD CONSTRAINT `nota_pembelian_ibfk_1` FOREIGN KEY (`id_supplier`) REFERENCES `supplier` (`id`);

--
-- Constraints for table `nota_penjualan`
--
ALTER TABLE `nota_penjualan`
  ADD CONSTRAINT `nota_penjualan_ibfk_1` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id`);

--
-- Constraints for table `retur_pembelian`
--
ALTER TABLE `retur_pembelian`
  ADD CONSTRAINT `retur_pembelian_ibfk_1` FOREIGN KEY (`id_nota_pembelian`) REFERENCES `nota_pembelian` (`id`),
  ADD CONSTRAINT `retur_pembelian_ibfk_2` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id`);

--
-- Constraints for table `retur_penjualan`
--
ALTER TABLE `retur_penjualan`
  ADD CONSTRAINT `retur_penjualan_ibfk_1` FOREIGN KEY (`id_nota_penjualan`) REFERENCES `nota_penjualan` (`id`),
  ADD CONSTRAINT `retur_penjualan_ibfk_2` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
