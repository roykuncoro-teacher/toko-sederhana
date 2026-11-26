<?php 
require_once '../config/koneksi.php';

// Proses Jabatan
if (isset($_POST['tambah_jabatan'])) {
    $nama_jabatan = mysqli_real_escape_string($koneksi, $_POST['nama_jabatan']);
    $gaji_pokok   = $_POST['gaji_pokok'];
    mysqli_query($koneksi, "INSERT INTO jabatan (nama_jabatan, gaji_pokok) VALUES ('$nama_jabatan', '$gaji_pokok')");
    header("Location: index.php");
    exit();
}

// Proses Karyawan
if (isset($_POST['tambah_karyawan'])) {
    $nama_karyawan = mysqli_real_escape_string($koneksi, $_POST['nama_karyawan']);
    $email         = mysqli_real_escape_string($koneksi, $_POST['email']);
    $no_hp         = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $id_jabatan    = $_POST['id_jabatan'];

    mysqli_query($koneksi, "INSERT INTO karyawan (nama_karyawan, email, no_hp, id_jabatan) VALUES ('$nama_karyawan', '$email', '$no_hp', '$id_jabatan')");
    header("Location: index.php");
    exit();
}

if (isset($_GET['hapus_karyawan'])) {
    $id = $_GET['hapus_karyawan'];
    mysqli_query($koneksi, "DELETE FROM karyawan WHERE id_karyawan='$id'");
    header("Location: index.php");
    exit();
}

include_once '../components/header.php';
?>

<div class="mb-3">
    <h3><i class="bi bi-person-badge"></i> Data Karyawan & Jabatan</h3>
</div>

<ul class="nav nav-tabs mb-3" id="karyawanTab" role="tablist">
  <li class="nav-item" role="presentation">
    <button class="nav-link active" id="karyawan-tab" data-bs-toggle="tab" data-bs-target="#karyawan-pane" type="button">Data Karyawan</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" id="jabatan-tab" data-bs-toggle="tab" data-bs-target="#jabatan-pane" type="button">Data Jabatan</button>
  </li>
</ul>

<div class="tab-content" id="karyawanTabContent">
  <!-- TAB DATA KARYAWAN -->
  <div class="tab-pane fade show active" id="karyawan-pane" role="tabpanel">
    <div class="d-flex justify-content-end mb-3">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahKaryawan"><i class="bi bi-plus-lg"></i> Tambah Karyawan</button>
    </div>
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nama Karyawan</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Jabatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q_karyawan = mysqli_query($koneksi, "SELECT k.*, j.nama_jabatan FROM karyawan k JOIN jabatan j ON k.id_jabatan = j.id_jabatan ORDER BY k.id_karyawan DESC");
                    while($row = mysqli_fetch_assoc($q_karyawan)):
                    ?>
                    <tr>
                        <td><?= $row['id_karyawan']; ?></td>
                        <td><?= htmlspecialchars($row['nama_karyawan']); ?></td>
                        <td><?= htmlspecialchars($row['email']); ?></td>
                        <td><?= htmlspecialchars($row['no_hp']); ?></td>
                        <td><span class="badge bg-info text-dark"><?= $row['nama_jabatan']; ?></span></td>
                        <td>
                            <a href="index.php?hapus_karyawan=<?= $row['id_karyawan']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data karyawan ini?')"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
  </div>

  <!-- TAB DATA JABATAN -->
  <div class="tab-pane fade" id="jabatan-pane" role="tabpanel">
    <div class="d-flex justify-content-end mb-3">
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambahJabatan"><i class="bi bi-plus-lg"></i> Tambah Jabatan</button>
    </div>
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nama Jabatan</th>
                        <th>Gaji Pokok</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q_jabatan = mysqli_query($koneksi, "SELECT * FROM jabatan ORDER BY id_jabatan DESC");
                    while($j = mysqli_fetch_assoc($q_jabatan)):
                    ?>
                    <tr>
                        <td><?= $j['id_jabatan']; ?></td>
                        <td><?= htmlspecialchars($j['nama_jabatan']); ?></td>
                        <td>Rp <?= number_format($j['gaji_pokok'], 2, ',', '.'); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
  </div>
</div>

<!-- Modal Tambah Karyawan -->
<div class="modal fade" id="modalTambahKaryawan" tabindex="-1">
  <div class="modal-dialog">
    <form action="" method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Karyawan Baru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
            <label class="form-label">Nama Karyawan</label>
            <input type="text" name="nama_karyawan" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">No. HP</label>
            <input type="text" name="no_hp" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Jabatan</label>
            <select name="id_jabatan" class="form-select" required>
                <option value="">-- Pilih Jabatan --</option>
                <?php
                $jabatan = mysqli_query($koneksi, "SELECT * FROM jabatan");
                while($j = mysqli_fetch_assoc($jabatan)) {
                    echo "<option value='".$j['id_jabatan']."'>".$j['nama_jabatan']."</option>";
                }
                ?>
            </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" name="tambah_karyawan" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Tambah Jabatan -->
<div class="modal fade" id="modalTambahJabatan" tabindex="-1">
  <div class="modal-dialog">
    <form action="" method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Jabatan Baru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
            <label class="form-label">Nama Jabatan</label>
            <input type="text" name="nama_jabatan" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Gaji Pokok (Rp)</label>
            <input type="number" step="0.01" name="gaji_pokok" class="form-control" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" name="tambah_jabatan" class="btn btn-success">Simpan</button>
      </div>
    </form>
  </div>
</div>

<?php include_once '../components/footer.php'; ?>