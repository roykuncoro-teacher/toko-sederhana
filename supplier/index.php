<?php 
require_once '../config/koneksi.php';

// Proses Tambah Supplier
if (isset($_POST['tambah_supplier'])) {
    $nama_supplier = mysqli_real_escape_string($koneksi, $_POST['nama_supplier']);
    $kontak        = mysqli_real_escape_string($koneksi, $_POST['kontak']);
    $alamat        = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    
    mysqli_query($koneksi, "INSERT INTO supplier (nama_supplier, kontak, alamat) VALUES ('$nama_supplier', '$kontak', '$alamat')");
    header("Location: index.php");
    exit();
}

// Proses Edit Supplier
if (isset($_POST['edit_supplier'])) {
    $id_supplier   = $_POST['id_supplier'];
    $nama_supplier = mysqli_real_escape_string($koneksi, $_POST['nama_supplier']);
    $kontak        = mysqli_real_escape_string($koneksi, $_POST['kontak']);
    $alamat        = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    mysqli_query($koneksi, "UPDATE supplier SET nama_supplier='$nama_supplier', kontak='$kontak', alamat='$alamat' WHERE id_supplier='$id_supplier'");
    header("Location: index.php");
    exit();
}

// Proses Hapus Supplier
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM supplier WHERE id_supplier='$id'");
    header("Location: index.php");
    exit();
}

include_once '../components/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-truck"></i> Data Supplier</h3>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah"><i class="bi bi-plus-lg"></i> Tambah Supplier</button>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th width="80">ID</th>
                    <th>Nama Supplier</th>
                    <th>Kontak</th>
                    <th>Alamat</th>
                    <th width="120">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = mysqli_query($koneksi, "SELECT * FROM supplier ORDER BY id_supplier DESC");
                while($row = mysqli_fetch_assoc($result)):
                ?>
                <tr>
                    <td><?= $row['id_supplier']; ?></td>
                    <td><?= htmlspecialchars($row['nama_supplier']); ?></td>
                    <td><?= htmlspecialchars($row['kontak']); ?></td>
                    <td><?= htmlspecialchars($row['alamat']); ?></td>
                    <td>
                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row['id_supplier']; ?>"><i class="bi bi-pencil"></i></button>
                        <a href="index.php?hapus=<?= $row['id_supplier']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus supplier ini?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>

                <!-- Modal Edit -->
                <div class="modal fade" id="modalEdit<?= $row['id_supplier']; ?>" tabindex="-1">
                  <div class="modal-dialog">
                    <form action="" method="POST" class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title">Edit Supplier</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <div class="modal-body">
                        <input type="hidden" name="id_supplier" value="<?= $row['id_supplier']; ?>">
                        <div class="mb-3">
                            <label class="form-label">Nama Supplier</label>
                            <input type="text" name="nama_supplier" class="form-control" value="<?= htmlspecialchars($row['nama_supplier']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kontak / Telepon</label>
                            <input type="text" name="kontak" class="form-control" value="<?= htmlspecialchars($row['kontak']); ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="3"><?= htmlspecialchars($row['alamat']); ?></textarea>
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="edit_supplier" class="btn btn-primary">Simpan</button>
                      </div>
                    </form>
                  </div>
                </div>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
  <div class="modal-dialog">
    <form action="" method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Supplier Baru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
            <label class="form-label">Nama Supplier</label>
            <input type="text" name="nama_supplier" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Kontak / No. HP</label>
            <input type="text" name="kontak" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" rows="3"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" name="tambah_supplier" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

<?php include_once '../components/footer.php'; ?>