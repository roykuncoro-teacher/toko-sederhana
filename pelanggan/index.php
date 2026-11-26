<?php 
require_once '../config/koneksi.php';

// Proses Tambah Pelanggan
if (isset($_POST['tambah_pelanggan'])) {
    $nama_pelanggan = mysqli_real_escape_string($koneksi, $_POST['nama_pelanggan']);
    $no_hp          = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $alamat         = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $poin_member    = (int)$_POST['poin_member'];

    mysqli_query($koneksi, "INSERT INTO pelanggan (nama_pelanggan, no_hp, alamat, poin_member) VALUES ('$nama_pelanggan', '$no_hp', '$alamat', '$poin_member')");
    header("Location: index.php");
    exit();
}

// Proses Edit Pelanggan
if (isset($_POST['edit_pelanggan'])) {
    $id_pelanggan   = $_POST['id_pelanggan'];
    $nama_pelanggan = mysqli_real_escape_string($koneksi, $_POST['nama_pelanggan']);
    $no_hp          = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $alamat         = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $poin_member    = (int)$_POST['poin_member'];

    mysqli_query($koneksi, "UPDATE pelanggan SET nama_pelanggan='$nama_pelanggan', no_hp='$no_hp', alamat='$alamat', poin_member='$poin_member' WHERE id_pelanggan='$id_pelanggan'");
    header("Location: index.php");
    exit();
}

// Proses Hapus Pelanggan
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM pelanggan WHERE id_pelanggan='$id'");
    header("Location: index.php");
    exit();
}

include_once '../components/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-people"></i> Data Pelanggan</h3>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah"><i class="bi bi-plus-lg"></i> Tambah Pelanggan</button>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th width="80">ID</th>
                    <th>Nama Pelanggan</th>
                    <th>No. HP</th>
                    <th>Alamat</th>
                    <th>Poin Member</th>
                    <th width="120">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = mysqli_query($koneksi, "SELECT * FROM pelanggan ORDER BY id_pelanggan DESC");
                while($row = mysqli_fetch_assoc($result)):
                ?>
                <tr>
                    <td><?= $row['id_pelanggan']; ?></td>
                    <td><?= htmlspecialchars($row['nama_pelanggan']); ?></td>
                    <td><?= htmlspecialchars($row['no_hp']); ?></td>
                    <td><?= htmlspecialchars($row['alamat']); ?></td>
                    <td><span class="badge bg-success"><?= $row['poin_member']; ?> Pts</span></td>
                    <td>
                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row['id_pelanggan']; ?>"><i class="bi bi-pencil"></i></button>
                        <a href="index.php?hapus=<?= $row['id_pelanggan']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus pelanggan ini?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>

                <!-- Modal Edit -->
                <div class="modal fade" id="modalEdit<?= $row['id_pelanggan']; ?>" tabindex="-1">
                  <div class="modal-dialog">
                    <form action="" method="POST" class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title">Edit Pelanggan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <div class="modal-body">
                        <input type="hidden" name="id_pelanggan" value="<?= $row['id_pelanggan']; ?>">
                        <div class="mb-3">
                            <label class="form-label">Nama Pelanggan</label>
                            <input type="text" name="nama_pelanggan" class="form-control" value="<?= htmlspecialchars($row['nama_pelanggan']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">No. HP</label>
                            <input type="text" name="no_hp" class="form-control" value="<?= htmlspecialchars($row['no_hp']); ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="2"><?= htmlspecialchars($row['alamat']); ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Poin Member</label>
                            <input type="number" name="poin_member" class="form-control" value="<?= $row['poin_member']; ?>">
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="edit_pelanggan" class="btn btn-primary">Simpan</button>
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
        <h5 class="modal-title">Tambah Pelanggan Baru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
            <label class="form-label">Nama Pelanggan</label>
            <input type="text" name="nama_pelanggan" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">No. HP</label>
            <input type="text" name="no_hp" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" rows="2"></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Poin Member Awal</label>
            <input type="number" name="poin_member" class="form-control" value="0">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" name="tambah_pelanggan" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

<?php include_once '../components/footer.php'; ?>