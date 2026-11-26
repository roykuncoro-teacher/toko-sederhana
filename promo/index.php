<?php 
require_once '../config/koneksi.php';

// Proses Promo
if (isset($_POST['tambah_promo'])) {
    $kode_promo       = mysqli_real_escape_string($koneksi, $_POST['kode_promo']);
    $persen_diskon    = (int)$_POST['persen_diskon'];
    $tanggal_berakhir = $_POST['tanggal_berakhir'];

    mysqli_query($koneksi, "INSERT INTO promo (kode_promo, persen_diskon, tanggal_berakhir) VALUES ('$kode_promo', '$persen_diskon', '$tanggal_berakhir')");
    header("Location: index.php");
    exit();
}

// Proses Metode Pembayaran
if (isset($_POST['tambah_metode'])) {
    $nama_metode = mysqli_real_escape_string($koneksi, $_POST['nama_metode']);
    mysqli_query($koneksi, "INSERT INTO metode_pembayaran (nama_metode) VALUES ('$nama_metode')");
    header("Location: index.php");
    exit();
}

include_once '../components/header.php';
?>

<div class="row">
    <!-- TABEL PROMO -->
    <div class="col-md-7 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4><i class="bi bi-percent"></i> Kode Promo</h4>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalPromo"><i class="bi bi-plus-lg"></i> Tambah Promo</button>
        </div>
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Diskon (%)</th>
                            <th>Berakhir Pada</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $q_promo = mysqli_query($koneksi, "SELECT * FROM promo ORDER BY id_promo DESC");
                        while($pr = mysqli_fetch_assoc($q_promo)):
                            $is_active = strtotime($pr['tanggal_berakhir']) >= strtotime(date('Y-m-d'));
                        ?>
                        <tr>
                            <td><span class="badge bg-dark"><?= $pr['kode_promo']; ?></span></td>
                            <td><?= $pr['persen_diskon']; ?>%</td>
                            <td><?= $pr['tanggal_berakhir']; ?></td>
                            <td>
                                <?= $is_active ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-secondary">Kadaluarsa</span>'; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- TABEL METODE PEMBAYARAN -->
    <div class="col-md-5 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4><i class="bi bi-credit-card"></i> Metode Pembayaran</h4>
            <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalMetode"><i class="bi bi-plus-lg"></i> Tambah Metode</button>
        </div>
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nama Metode</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $q_metode = mysqli_query($koneksi, "SELECT * FROM metode_pembayaran ORDER BY id_metode DESC");
                        while($m = mysqli_fetch_assoc($q_metode)):
                        ?>
                        <tr>
                            <td><?= $m['id_metode']; ?></td>
                            <td><?= htmlspecialchars($m['nama_metode']); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Promo -->
<div class="modal fade" id="modalPromo" tabindex="-1">
  <div class="modal-dialog">
    <form action="" method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Promo Baru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
            <label class="form-label">Kode Promo</label>
            <input type="text" name="kode_promo" class="form-control" placeholder="Contoh: DISKON10" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Persen Diskon (%)</label>
            <input type="number" name="persen_diskon" class="form-control" min="1" max="100" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Tanggal Berakhir</label>
            <input type="date" name="tanggal_berakhir" class="form-control" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" name="tambah_promo" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Tambah Metode Pembayaran -->
<div class="modal fade" id="modalMetode" tabindex="-1">
  <div class="modal-dialog">
    <form action="" method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Metode Pembayaran</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
            <label class="form-label">Nama Metode</label>
            <input type="text" name="nama_metode" class="form-control" placeholder="Contoh: Transfer BCA, QRIS, Tunai" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" name="tambah_metode" class="btn btn-success">Simpan</button>
      </div>
    </form>
  </div>
</div>

<?php include_once '../components/footer.php'; ?>