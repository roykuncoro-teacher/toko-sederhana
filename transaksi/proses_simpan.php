<?php
require_once '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $no_faktur    = mysqli_real_escape_string($koneksi, $_POST['no_faktur']);
    $id_pelanggan = (int)$_POST['id_pelanggan'];
    $id_karyawan  = (int)$_POST['id_karyawan'];
    $id_metode    = (int)$_POST['id_metode'];
    $id_promo     = !empty($_POST['id_promo']) ? (int)$_POST['id_promo'] : "NULL";

    $id_produk_arr = $_POST['id_produk'] ?? [];
    $jumlah_arr    = $_POST['jumlah'] ?? [];

    if (empty($id_produk_arr)) {
        echo "<script>alert('Pilih minimal satu produk!'); window.location='tambah.php';</script>";
        exit();
    }

    // 1. Simpan Header Transaksi Awal
    $query_penjualan = "INSERT INTO penjualan (no_faktur, total_bayar, id_pelanggan, id_karyawan, id_metode, id_promo) 
                        VALUES ('$no_faktur', 0, '$id_pelanggan', '$id_karyawan', '$id_metode', $id_promo)";
    
    if (mysqli_query($koneksi, $query_penjualan)) {
        $id_penjualan = mysqli_insert_id($koneksi);
        $total_kotor = 0;

        // 2. Simpan Detail Produk & Potong Stok
        for ($i = 0; $i < count($id_produk_arr); $i++) {
            $id_produk = (int)$id_produk_arr[$i];
            $jumlah    = (int)$jumlah_arr[$i];

            if ($id_produk > 0 && $jumlah > 0) {
                // Ambil harga jual saat ini
                $q_harga = mysqli_query($koneksi, "SELECT harga_jual FROM produk WHERE id_produk = '$id_produk'");
                $data_produk = mysqli_fetch_assoc($q_harga);

                if ($data_produk) {
                    $harga_satuan = $data_produk['harga_jual'];
                    $subtotal     = $harga_satuan * $jumlah;
                    $total_kotor += $subtotal;

                    // Simpan ke detail_penjualan
                    mysqli_query($koneksi, "INSERT INTO detail_penjualan (id_penjualan, id_produk, jumlah, harga_satuan, subtotal) 
                                            VALUES ('$id_penjualan', '$id_produk', '$jumlah', '$harga_satuan', '$subtotal')");

                    // Kurangi stok produk
                    mysqli_query($koneksi, "UPDATE produk SET stok = stok - $jumlah WHERE id_produk = '$id_produk'");
                }
            }
        }

        // 3. Hitung Diskon Promo
        $diskon_persen = 0;
        if ($id_promo !== "NULL") {
            $q_promo = mysqli_query($koneksi, "SELECT persen_diskon FROM promo WHERE id_promo = '$id_promo'");
            if ($d_promo = mysqli_fetch_assoc($q_promo)) {
                $diskon_persen = $d_promo['persen_diskon'];
            }
        }

        $total_bayar = $total_kotor - ($total_kotor * ($diskon_persen / 100));

        // 4. Update Total Bayar Akhir
        mysqli_query($koneksi, "UPDATE penjualan SET total_bayar = '$total_bayar' WHERE id_penjualan = '$id_penjualan'");

        // 5. Tambahkan Data Pengiriman Otomatis
        $no_resi = "RESI-" . date('YmdHis');
        $q_pelanggan = mysqli_query($koneksi, "SELECT alamat FROM pelanggan WHERE id_pelanggan = '$id_pelanggan'");
        $d_pelanggan = mysqli_fetch_assoc($q_pelanggan);
        $alamat_tujuan = mysqli_real_escape_string($koneksi, $d_pelanggan['alamat'] ?? '-');

        mysqli_query($koneksi, "INSERT INTO pengiriman (id_penjualan, no_resi, alamat_tujuan, status_pengiriman) 
                                VALUES ('$id_penjualan', '$no_resi', '$alamat_tujuan', 'Diproses')");

        header("Location: index.php");
        exit();
    } else {
        echo "Gagal menyimpan transaksi: " . mysqli_error($koneksi);
    }
}
?>