<?php 
require_once '../config/koneksi.php';
include_once '../components/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-truck"></i> Manajemen Pengiriman</h3>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID Pengiriman</th>
                    <th>No Faktur</th>
                    <th>No Resi</th>
                    <th>Alamat Tujuan</th>
                    <th>Tanggal Kirim</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT p.*, j.no_faktur 
                        FROM pengiriman p 
                        JOIN penjualan j ON p.id_penjualan = j.id_penjualan 
                        ORDER BY p.id_pengiriman DESC";
                $result = mysqli_query($koneksi, $sql);
                while($row = mysqli_fetch_assoc($result)):
                ?>
                <tr>
                    <td><?= $row['id_pengiriman']; ?></td>
                    <td><span class="fw-bold"><?= $row['no_faktur']; ?></span></td>
                    <td><?= $row['no_resi'] ? $row['no_resi'] : '<span class="text-muted">-</span>'; ?></td>
                    <td><?= htmlspecialchars($row['alamat_tujuan']); ?></td>
                    <td><?= $row['tanggal_kirim'] ? $row['tanggal_kirim'] : '-'; ?></td>
                    <td>
                        <?php if($row['status_pengiriman'] == 'Diproses'): ?>
                            <span class="badge bg-warning text-dark">Diproses</span>
                        <?php elseif($row['status_pengiriman'] == 'Dikirim'): ?>
                            <span class="badge bg-info">Dikirim</span>
                        <?php else: ?>
                            <span class="badge bg-success">Selesai</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row['id_pengiriman']; ?>">
                            <i class="bi bi-pencil-square"></i> Update
                        </button>
                    </td>
                </tr>

                <!-- Modal Update Pengiriman[cite: 1] -->
                <div class="modal fade" id="modalEdit<?= $row['id_pengiriman']; ?>" tabindex="-1">
                  <div class="modal-dialog">
                    <form action="update_status.php" method="POST" class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title">Update Status Pengiriman</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <div class="modal-body">
                        <input type="hidden" name="id_pengiriman" value="<?= $row['id_pengiriman']; ?>">
                        <div class="mb-3">
                            <label class="form-label">No Resi</label>
                            <input type="text" name="no_resi" class="form-control" value="<?= $row['no_resi']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tanggal Kirim</label>
                            <input type="date" name="tanggal_kirim" class="form-control" value="<?= $row['tanggal_kirim']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status Pengiriman</label>
                            <select name="status_pengiriman" class="form-select">
                                <option value="Diproses" <?= $row['status_pengiriman'] == 'Diproses' ? 'selected' : ''; ?>>Diproses</option>
                                <option value="Dikirim" <?= $row['status_pengiriman'] == 'Dikirim' ? 'selected' : ''; ?>>Dikirim</option>
                                <option value="Selesai" <?= $row['status_pengiriman'] == 'Selesai' ? 'selected' : ''; ?>>Selesai</option>
                            </select>
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                      </div>
                    </form>
                  </div>
                </div>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include_once '../components/footer.php'; ?>