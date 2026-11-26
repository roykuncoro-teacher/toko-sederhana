<?php 
require_once '../config/koneksi.php';
include_once '../components/header.php';
?>

<div class="row mb-3">
    <div class="col-md-12">
        <h3 class="fw-bold"><i class="bi bi-cart-check"></i> Form Transaksi Kasir</h3>
    </div>
</div>

<form action="proses_simpan.php" method="POST">
    <div class="row">
        <!-- Panel Data Transaksi -->
        <div class="col-md-4">
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-dark text-white">
                    Data Transaksi
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">No Faktur</label>
                        <input type="text" name="no_faktur" class="form-control" value="INV-<?= date('YmdHis'); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pelanggan</label>
                        <select name="id_pelanggan" class="form-select" required>
                            <option value="">-- Pilih Pelanggan --</option>
                            <?php
                            $pelanggan = mysqli_query($koneksi, "SELECT * FROM pelanggan");
                            while($p = mysqli_fetch_assoc($pelanggan)) {
                                echo "<option value='".$p['id_pelanggan']."'>".$p['nama_pelanggan']."</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Karyawan Kasir</label>
                        <select name="id_karyawan" class="form-select" required>
                            <option value="">-- Pilih Karyawan --</option>
                            <?php
                            $karyawan = mysqli_query($koneksi, "SELECT * FROM karyawan");
                            while($k = mysqli_fetch_assoc($karyawan)) {
                                echo "<option value='".$k['id_karyawan']."'>".$k['nama_karyawan']."</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Metode Pembayaran</label>
                        <select name="id_metode" class="form-select" required>
                            <option value="">-- Pilih Pembayaran --</option>
                            <?php
                            $metode = mysqli_query($koneksi, "SELECT * FROM metode_pembayaran");
                            while($m = mysqli_fetch_assoc($metode)) {
                                echo "<option value='".$m['id_metode']."'>".$m['nama_metode']."</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kode Promo (Opsional)</label>
                        <select name="id_promo" id="id_promo" class="form-select" onchange="hitungTotalSatuLayar()">
                            <option value="" data-diskon="0">-- Tanpa Promo --</option>
                            <?php
                            $promo = mysqli_query($koneksi, "SELECT * FROM promo WHERE tanggal_berakhir >= CURDATE()");
                            while($pr = mysqli_fetch_assoc($promo)) {
                                echo "<option value='".$pr['id_promo']."' data-diskon='".$pr['persen_diskon']."'>".$pr['kode_promo']." (Diskon ".$pr['persen_diskon']."%)</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Panel Detail Barang -->
        <div class="col-md-8">
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <span>Detail Barang</span>
                    <button type="button" class="btn btn-sm btn-success" id="btnTambahItem"><i class="bi bi-plus-circle"></i> Tambah Item</button>
                </div>
                <div class="card-body">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Produk</th>
                                <th width="120">Jumlah</th>
                                <th width="180">Subtotal</th>
                                <th width="50">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="containerItem">
                            <!-- Item belanja dimasukkan via JavaScript -->
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="2" class="text-end">Grand Total:</th>
                                <th colspan="2" class="text-success fs-5" id="labelGrandTotal">Rp 0</th>
                            </tr>
                        </tfoot>
                    </table>
                    <div class="d-flex justify-content-end mt-3">
                        <button type="submit" class="btn btn-lg btn-primary"><i class="bi bi-save"></i> Proses Transaksi</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
function hitungTotalSatuLayar() {
    let grandTotal = 0;
    const rows = document.querySelectorAll('#containerItem tr');

    rows.forEach(row => {
        const selectProduk = row.querySelector('.select-produk');
        const inputJumlah = row.querySelector('.input-jumlah');
        const inputSubtotal = row.querySelector('.input-subtotal');

        const selectedOption = selectProduk.options[selectProduk.selectedIndex];
        const harga = parseFloat(selectedOption.getAttribute('data-harga')) || 0;
        const jumlah = parseInt(inputJumlah.value) || 0;

        const subtotal = harga * jumlah;
        inputSubtotal.value = 'Rp ' + subtotal.toLocaleString('id-ID');
        grandTotal += subtotal;
    });

    // Hitung diskon promo
    const selectPromo = document.getElementById('id_promo');
    const diskonPersen = parseFloat(selectPromo.options[selectPromo.selectedIndex].getAttribute('data-diskon')) || 0;
    
    grandTotal = grandTotal - (grandTotal * (diskonPersen / 100));

    document.getElementById('labelGrandTotal').innerText = 'Rp ' + grandTotal.toLocaleString('id-ID');
}

document.getElementById('btnTambahItem').addEventListener('click', function() {
    const container = document.getElementById('containerItem');
    const row = document.createElement('tr');
    
    row.innerHTML = `
        <td>
            <select name="id_produk[]" class="form-select select-produk" onchange="hitungTotalSatuLayar()" required>
                <option value="" data-harga="0">-- Pilih Produk --</option>
                <?php
                $produk = mysqli_query($koneksi, "SELECT * FROM produk WHERE stok > 0");
                while($pr = mysqli_fetch_assoc($produk)) {
                    echo "<option value='".$pr['id_produk']."' data-harga='".$pr['harga_jual']."'>".$pr['nama_produk']." (Rp ".number_format($pr['harga_jual'], 0, ',', '.').")</option>";
                }
                ?>
            </select>
        </td>
        <td>
            <input type="number" name="jumlah[]" class="form-control input-jumlah" value="1" min="1" onchange="hitungTotalSatuLayar()" onkeyup="hitungTotalSatuLayar()" required>
        </td>
        <td>
            <input type="text" class="form-control input-subtotal" value="Rp 0" readonly>
        </td>
        <td>
            <button type="button" class="btn btn-sm btn-danger btnHapusRow"><i class="bi bi-trash"></i></button>
        </td>
    `;
    
    container.appendChild(row);

    row.querySelector('.btnHapusRow').addEventListener('click', function() {
        row.remove();
        hitungTotalSatuLayar();
    });
});

// Jalankan baris pertama secara otomatis saat halaman dibuka
document.getElementById('btnTambahItem').click();
</script>

<?php include_once '../components/footer.php'; ?>