<?php 
require_once '../config/koneksi.php';
include_once '../components/header.php';

// Ambil semua data penjualan
$sql = "SELECT p.*, pl.nama_pelanggan, k.nama_karyawan, m.nama_metode 
        FROM penjualan p
        JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan
        JOIN karyawan k ON p.id_karyawan = k.id_karyawan
        JOIN metode_pembayaran m ON p.id_metode = m.id_metode
        ORDER BY p.id_penjualan DESC";
$result = mysqli_query($koneksi, $sql);

// Simpan data dalam array supaya modal boleh diloop berasingan di luar jadual
$transaksi_list = [];
while ($row = mysqli_fetch_assoc($result)) {
    $transaksi_list[] = $row;
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-clock-history"></i> Riwayat Penjualan</h3>
        <p class="text-muted mb-0">Senarai rekod transaksi jualan toko.</p>
    </div>
    <a href="tambah.php" class="btn btn-primary shadow-sm"><i class="bi bi-plus-lg"></i> Transaksi Baru</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="ps-3">No. Faktur</th>
                        <th>Tanggal / Waktu</th>
                        <th>Pelanggan</th>
                        <th>Kasir</th>
                        <th>Metode</th>
                        <th>Total Bayar</th>
                        <th class="text-center" width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($transaksi_list)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Belum ada rekod transaksi.</td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($transaksi_list as $row): ?>
                        <tr>
                            <td class="ps-3 fw-bold text-primary"><?= htmlspecialchars($row['no_faktur']); ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($row['tanggal_transaksi'])); ?></td>
                            <td><?= htmlspecialchars($row['nama_pelanggan']); ?></td>
                            <td><?= htmlspecialchars($row['nama_karyawan']); ?></td>
                            <td><span class="badge bg-secondary"><?= htmlspecialchars($row['nama_metode']); ?></span></td>
                            <td class="fw-bold text-success">Rp <?= number_format($row['total_bayar'], 0, ',', '.'); ?></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-info text-white shadow-sm" data-bs-toggle="modal" data-bs-target="#modalDetail<?= $row['id_penjualan']; ?>">
                                    <i class="bi bi-eye"></i> Detail
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL DETAIL TRANSAKSI (Diletakkan di luar jadual) -->
<?php foreach ($transaksi_list as $row): ?>
<div class="modal fade" id="modalDetail<?= $row['id_penjualan']; ?>" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content shadow">
      <div class="modal-header bg-dark text-white">
        <h5 class="modal-title"><i class="bi bi-receipt"></i> Detail Nota: <?= htmlspecialchars($row['no_faktur']); ?></h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <div class="row mb-3 pb-3 border-bottom">
            <div class="col-md-6">
                <small class="text-muted d-block">Pelanggan:</small>
                <strong><?= htmlspecialchars($row['nama_pelanggan']); ?></strong>
                <small class="text-muted d-block mt-2">Kasir Bertugas:</small>
                <strong><?= htmlspecialchars($row['nama_karyawan']); ?></strong>
            </div>
            <div class="col-md-6 text-md-end">
                <small class="text-muted d-block">Tanggal Transaksi:</small>
                <strong><?= date('d F Y, H:i:s', strtotime($row['tanggal_transaksi'])); ?></strong>
                <small class="text-muted d-block mt-2">Metode Pembayaran:</small>
                <span class="badge bg-primary"><?= htmlspecialchars($row['nama_metode']); ?></span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nama Produk</th>
                        <th class="text-center" width="100">Jumlah</th>
                        <th class="text-end" width="150">Harga Satuan</th>
                        <th class="text-end" width="150">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $id_penjualan = $row['id_penjualan'];
                    $q_detail = mysqli_query($koneksi, "SELECT d.*, pr.nama_produk FROM detail_penjualan d JOIN produk pr ON d.id_produk = pr.id_produk WHERE d.id_penjualan = '$id_penjualan'");
                    
                    if (mysqli_num_rows($q_detail) > 0):
                        while ($dt = mysqli_fetch_assoc($q_detail)):
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($dt['nama_produk']); ?></td>
                        <td class="text-center"><?= $dt['jumlah']; ?></td>
                        <td class="text-end">Rp <?= number_format($dt['harga_satuan'], 0, ',', '.'); ?></td>
                        <td class="text-end">Rp <?= number_format($dt['subtotal'], 0, ',', '.'); ?></td>
                    </tr>
                    <?php 
                        endwhile;
                    else:
                    ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted py-3">Tidak ada rincian barang untuk transaksi ini.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td colspan="3" class="text-end">Total Bayar:</td>
                        <td class="text-end text-success fs-6">Rp <?= number_format($row['total_bayar'], 0, ',', '.'); ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>
<?php endforeach; ?>

<?php include_once '../components/footer.php'; ?>