<?php 
require_once '../config/koneksi.php';

if (isset($_POST['simpan'])) {
    $nama_produk = $_POST['nama_produk'];
    $harga_jual  = $_POST['harga_jual'];
    $stok        = $_POST['stok'];
    $id_kategori = $_POST['id_kategori'];
    $id_supplier = $_POST['id_supplier'];

    $insert = "INSERT INTO produk (nama_produk, harga_jual, stok, id_kategori, id_supplier) 
               VALUES ('$nama_produk', '$harga_jual', '$stok', '$id_kategori', '$id_supplier')";
    
    if (mysqli_query($koneksi, $insert)) {
        header("Location: index.php");
        exit();
    }
}

include_once '../components/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">Tambah Produk Baru</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="nama_produk" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Harga Jual (Rp)</label>
                            <input type="number" step="0.01" name="harga_jual" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Stok</label>
                            <input type="number" name="stok" class="form-control" value="0" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="id_kategori" class="form-select" required>
                                <option value="">-- Pilih Kategori --</option>
                                <?php
                                $kategori = mysqli_query($koneksi, "SELECT * FROM kategori_produk");
                                while($k = mysqli_fetch_assoc($kategori)) {
                                    echo "<option value='".$k['id_kategori']."'>".$k['nama_kategori']."</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Supplier</label>
                            <select name="id_supplier" class="form-select" required>
                                <option value="">-- Pilih Supplier --</option>
                                <?php
                                $supplier = mysqli_query($koneksi, "SELECT * FROM supplier");
                                while($s = mysqli_fetch_assoc($supplier)) {
                                    echo "<option value='".$s['id_supplier']."'>".$s['nama_supplier']."</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between mt-3">
                        <a href="index.php" class="btn btn-secondary">Batal</a>
                        <button type="submit" name="simpan" class="btn btn-primary">Simpan Produk</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include_once '../components/footer.php'; ?>