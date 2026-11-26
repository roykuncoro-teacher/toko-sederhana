<?php 
require_once '../config/koneksi.php';
include_once '../components/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-box-seam"></i> Daftar Produk</h3>
    <a href="tambah.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Produk</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Supplier</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT p.*, k.nama_kategori, s.nama_supplier 
                        FROM produk p 
                        JOIN kategori_produk k ON p.id_kategori = k.id_kategori 
                        JOIN supplier s ON p.id_supplier = s.id_supplier
                        ORDER BY p.id_produk DESC";
                $result = mysqli_query($koneksi, $sql);
                while($row = mysqli_fetch_assoc($result)):
                ?>
                <tr>
                    <td><?= $row['id_produk']; ?></td>
                    <td><?= htmlspecialchars($row['nama_produk']); ?></td>
                    <td><span class="badge bg-secondary"><?= $row['nama_kategori']; ?></span></td>
                    <td><?= htmlspecialchars($row['nama_supplier']); ?></td>
                    <td>Rp <?= number_format($row['harga_jual'], 2, ',', '.'); ?></td>
                    <td>
                        <span class="badge <?= $row['stok'] > 5 ? 'bg-info' : 'bg-danger'; ?>">
                            <?= $row['stok']; ?>
                        </span>
                    </td>
                    <td>
                        <a href="edit.php?id=<?= $row['id_produk']; ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                        <a href="hapus.php?id=<?= $row['id_produk']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include_once '../components/footer.php'; ?>