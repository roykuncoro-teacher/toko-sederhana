<?php 
require_once 'config/koneksi.php';
include_once 'components/header.php';

// ==========================================
// 1. FILTER TOTAL PENJUALAN (OMSET)
// ==========================================
$jenis_filter = $_GET['filter'] ?? 'bulan';
$tgl_input   = $_GET['tgl'] ?? date('Y-m-d');
$bln_input   = $_GET['bln'] ?? date('m');
$thn_input   = $_GET['thn'] ?? date('Y');

$where_penjualan = "";
$label_periode   = "Semua Waktu";

if ($jenis_filter === 'hari') {
    $where_penjualan = " WHERE DATE(tanggal_transaksi) = '$tgl_input'";
    $label_periode   = "Tanggal " . date('d/m/Y', strtotime($tgl_input));
} elseif ($jenis_filter === 'bulan') {
    $where_penjualan = " WHERE MONTH(tanggal_transaksi) = '$bln_input' AND YEAR(tanggal_transaksi) = '$thn_input'";
    $nama_bulan      = date('F', mktime(0, 0, 0, (int)$bln_input, 10));
    $label_periode   = "Bulan $nama_bulan $thn_input";
} elseif ($jenis_filter === 'tahun') {
    $where_penjualan = " WHERE YEAR(tanggal_transaksi) = '$thn_input'";
    $label_periode   = "Tahun $thn_input";
}

// Query Total Penjualan & Total Omset
$q_filter_omset = mysqli_query($koneksi, "SELECT COUNT(*) as jml_transaksi, COALESCE(SUM(total_bayar), 0) as total_omset FROM penjualan $where_penjualan");
$d_filter_omset = mysqli_fetch_assoc($q_filter_omset);

// ==========================================
// 2. STATISTIK UMUM DASHBOARD
// ==========================================
$total_produk    = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM produk"))['total'];
$total_pelanggan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pelanggan"))['total'];
$total_transaksi = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM penjualan"))['total'];
$total_pending   = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pengiriman WHERE status_pengiriman = 'Diproses'"))['total'];

// ==========================================
// 3. QUERY ANALISIS PRODUK, PELANGGAN & KARYAWAN
// ==========================================
// Top 5 Barang Paling Laku
$res_top = mysqli_query($koneksi, "SELECT p.nama_produk, k.nama_kategori, p.stok, COALESCE(SUM(d.jumlah), 0) AS total_terjual 
                                   FROM produk p 
                                   LEFT JOIN detail_penjualan d ON p.id_produk = d.id_produk 
                                   LEFT JOIN kategori_produk k ON p.id_kategori = k.id_kategori 
                                   GROUP BY p.id_produk ORDER BY total_terjual DESC LIMIT 5");

// Top 5 Barang Kurang Laku
$res_bottom = mysqli_query($koneksi, "SELECT p.nama_produk, k.nama_kategori, p.stok, COALESCE(SUM(d.jumlah), 0) AS total_terjual 
                                      FROM produk p 
                                      LEFT JOIN detail_penjualan d ON p.id_produk = d.id_produk 
                                      LEFT JOIN kategori_produk k ON p.id_kategori = k.id_kategori 
                                      GROUP BY p.id_produk ORDER BY total_terjual ASC LIMIT 5");

// Pelanggan Terbanyak Beli
$res_top_customer = mysqli_query($koneksi, "SELECT pl.nama_pelanggan, pl.no_hp, COUNT(p.id_penjualan) AS total_transaksi, COALESCE(SUM(p.total_bayar), 0) AS total_belanja 
                                            FROM pelanggan pl 
                                            JOIN penjualan p ON pl.id_pelanggan = p.id_pelanggan 
                                            GROUP BY pl.id_pelanggan ORDER BY total_belanja DESC LIMIT 5");

// Karyawan Penjualan Terbanyak
$res_top_employee = mysqli_query($koneksi, "SELECT k.nama_karyawan, j.nama_jabatan, COUNT(p.id_penjualan) AS total_transaksi, COALESCE(SUM(p.total_bayar), 0) AS total_omset 
                                            FROM karyawan k 
                                            JOIN penjualan p ON k.id_karyawan = p.id_karyawan 
                                            JOIN jabatan j ON k.id_jabatan = j.id_jabatan 
                                            GROUP BY k.id_karyawan ORDER BY total_omset DESC LIMIT 5");
?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold"><i class="bi bi-speedometer2"></i> Dashboard Overview</h2>
        <p class="text-muted mb-0">Selamat datang di sistem manajemen toko.</p>
    </div>
</div>

<!-- CARDS STATISTIK HEADER -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white shadow-sm border-0">
            <div class="card-body">
                <h6>Total Produk</h6>
                <h3 class="fw-bold mb-0"><?= $total_produk; ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white shadow-sm border-0">
            <div class="card-body">
                <h6>Total Pelanggan</h6>
                <h3 class="fw-bold mb-0"><?= $total_pelanggan; ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white shadow-sm border-0">
            <div class="card-body">
                <h6>Total Transaksi</h6>
                <h3 class="fw-bold mb-0"><?= $total_transaksi; ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-dark shadow-sm border-0">
            <div class="card-body">
                <h6>Pengiriman Diproses</h6>
                <h3 class="fw-bold mb-0"><?= $total_pending; ?></h3>
            </div>
        </div>
    </div>
</div>

<!-- PANEL FILTER TOTAL PENJUALAN (OMSET) -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-dark text-white py-3">
        <h5 class="card-title mb-0"><i class="bi bi-funnel-fill"></i> Filter Total Penjualan & Omset</h5>
    </div>
    <div class="card-body bg-light">
        <form method="GET" action="index.php" class="row g-3 align-items-end mb-3">
            <div class="col-md-3">
                <label class="form-label fw-bold">Filter Berdasarkan</label>
                <select name="filter" id="filterType" class="form-select" onchange="toggleFilterInput()">
                    <option value="semua" <?= $jenis_filter === 'semua' ? 'selected' : ''; ?>>Semua Waktu</option>
                    <option value="hari" <?= $jenis_filter === 'hari' ? 'selected' : ''; ?>>Per Hari</option>
                    <option value="bulan" <?= $jenis_filter === 'bulan' ? 'selected' : ''; ?>>Per Bulan</option>
                    <option value="tahun" <?= $jenis_filter === 'tahun' ? 'selected' : ''; ?>>Per Tahun</option>
                </select>
            </div>

            <!-- Input Tanggal (Hari) -->
            <div class="col-md-3 filter-group" id="groupHari">
                <label class="form-label fw-bold">Pilih Tanggal</label>
                <input type="date" name="tgl" class="form-control" value="<?= $tgl_input; ?>">
            </div>

            <!-- Input Bulan (Bulan) -->
            <div class="col-md-2 filter-group" id="groupBulan">
                <label class="form-label fw-bold">Pilih Bulan</label>
                <select name="bln" class="form-select">
                    <?php
                    for ($m = 1; $m <= 12; $m++) {
                        $m_str = str_pad($m, 2, '0', STR_PAD_LEFT);
                        $m_name = date('F', mktime(0, 0, 0, $m, 10));
                        $selected = ($m_str == $bln_input) ? 'selected' : '';
                        echo "<option value='$m_str' $selected>$m_name</option>";
                    }
                    ?>
                </select>
            </div>

            <!-- Input Tahun (Bulan & Tahun) -->
            <div class="col-md-2 filter-group" id="groupTahun">
                <label class="form-label fw-bold">Pilih Tahun</label>
                <select name="thn" class="form-select">
                    <?php
                    $thn_sekarang = date('Y');
                    for ($y = $thn_sekarang; $y >= $thn_sekarang - 5; $y--) {
                        $selected = ($y == $thn_input) ? 'selected' : '';
                        echo "<option value='$y' $selected>$y</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> Tampilkan</button>
            </div>
        </form>

        <hr>

        <div class="row align-items-center mt-3">
            <div class="col-md-6 border-end">
                <small class="text-muted d-block text-uppercase fw-bold">Periode Terpilih</small>
                <h4 class="fw-bold text-dark mb-0"><i class="bi bi-calendar-event"></i> <?= $label_periode; ?></h4>
            </div>
            <div class="col-md-3 text-md-center border-end my-2 my-md-0">
                <small class="text-muted d-block text-uppercase fw-bold">Jumlah Transaksi</small>
                <h3 class="fw-bold text-primary mb-0"><?= number_format($d_filter_omset['jml_transaksi']); ?></h3>
            </div>
            <div class="col-md-3 text-md-end">
                <small class="text-muted d-block text-uppercase fw-bold">Total Omset Penjualan</small>
                <h3 class="fw-bold text-success mb-0">Rp <?= number_format($d_filter_omset['total_omset'], 0, ',', '.'); ?></h3>
            </div>
        </div>
    </div>
</div>

<!-- TABEL TRANSAKSI TERKINI -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white font-weight-bold py-3">
                <i class="bi bi-receipt"></i> Transaksi Terkini
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No Faktur</th>
                                <th>Tanggal</th>
                                <th>Total Bayar</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $res_recent = mysqli_query($koneksi, "SELECT no_faktur, tanggal_transaksi, total_bayar FROM penjualan ORDER BY tanggal_transaksi DESC LIMIT 5");
                            while($row = mysqli_fetch_assoc($res_recent)):
                            ?>
                            <tr>
                                <td class="fw-bold text-primary"><?= $row['no_faktur']; ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($row['tanggal_transaksi'])); ?></td>
                                <td class="fw-bold">Rp <?= number_format($row['total_bayar'], 0, ',', '.'); ?></td>
                                <td><span class="badge bg-success">Selesai</span></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ANALISIS PELANGGAN TERBANYAK & KARYAWAN TERBANYAK -->
<div class="row mb-4">
    <!-- Pelanggan Terbanyak Beli -->
    <div class="col-md-6 mb-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-primary text-white py-3 fw-bold">
                <i class="bi bi-person-heart me-1"></i> Pelanggan Terbanyak Beli (Top Customer)
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Pelanggan</th>
                                <th>No. HP</th>
                                <th class="text-center">Transaksi</th>
                                <th class="text-end">Total Belanja</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($res_top_customer) > 0): ?>
                                <?php while($tc = mysqli_fetch_assoc($res_top_customer)): ?>
                                <tr>
                                    <td class="fw-bold"><?= htmlspecialchars($tc['nama_pelanggan']); ?></td>
                                    <td><?= htmlspecialchars($tc['no_hp'] ?? '-'); ?></td>
                                    <td class="text-center"><span class="badge bg-info text-dark"><?= $tc['total_transaksi']; ?>x</span></td>
                                    <td class="text-end fw-bold text-success">Rp <?= number_format($tc['total_belanja'], 0, ',', '.'); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">Belum ada data belanja pelanggan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Karyawan Penjualan Terbanyak -->
    <div class="col-md-6 mb-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-info text-white py-3 fw-bold">
                <i class="bi bi-trophy-fill me-1"></i> Karyawan Penjualan Terbanyak (Top Sales)
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Karyawan</th>
                                <th>Jabatan</th>
                                <th class="text-center">Transaksi</th>
                                <th class="text-end">Total Sales</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($res_top_employee) > 0): ?>
                                <?php while($te = mysqli_fetch_assoc($res_top_employee)): ?>
                                <tr>
                                    <td class="fw-bold"><?= htmlspecialchars($te['nama_karyawan']); ?></td>
                                    <td><span class="badge bg-secondary"><?= htmlspecialchars($te['nama_jabatan']); ?></span></td>
                                    <td class="text-center"><span class="badge bg-primary"><?= $te['total_transaksi']; ?>x</span></td>
                                    <td class="text-end fw-bold text-success">Rp <?= number_format($te['total_omset'], 0, ',', '.'); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">Belum ada data penjualan karyawan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ANALISIS BARANG PALING LAKU & KURANG LAKU -->
<div class="row mb-5">
    <!-- Barang Paling Laku -->
    <div class="col-md-6 mb-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-success text-white py-3 fw-bold">
                <i class="bi bi-graph-up-arrow me-1"></i> 5 Barang Paling Laku (Top Seller)
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th class="text-center">Terjual</th>
                                <th class="text-center">Sisa Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($res_top) > 0): ?>
                                <?php while($top = mysqli_fetch_assoc($res_top)): ?>
                                <tr>
                                    <td class="fw-bold"><?= htmlspecialchars($top['nama_produk']); ?></td>
                                    <td><span class="badge bg-secondary"><?= htmlspecialchars($top['nama_kategori'] ?? '-'); ?></span></td>
                                    <td class="text-center"><span class="badge bg-success fs-6"><?= $top['total_terjual']; ?></span></td>
                                    <td class="text-center"><?= $top['stok']; ?></td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">Belum ada data penjualan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Barang Kurang Laku -->
    <div class="col-md-6 mb-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-danger text-white py-3 fw-bold">
                <i class="bi bi-graph-down-arrow me-1"></i> 5 Barang Kurang Laku (Slow Moving)
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th class="text-center">Terjual</th>
                                <th class="text-center">Sisa Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($res_bottom) > 0): ?>
                                <?php while($bot = mysqli_fetch_assoc($res_bottom)): ?>
                                <tr>
                                    <td class="fw-bold"><?= htmlspecialchars($bot['nama_produk']); ?></td>
                                    <td><span class="badge bg-secondary"><?= htmlspecialchars($bot['nama_kategori'] ?? '-'); ?></span></td>
                                    <td class="text-center"><span class="badge bg-warning text-dark fs-6"><?= $bot['total_terjual']; ?></span></td>
                                    <td class="text-center"><?= $bot['stok']; ?></td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">Belum ada data penjualan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleFilterInput() {
    const filter = document.getElementById('filterType').value;
    const groupHari = document.getElementById('groupHari');
    const groupBulan = document.getElementById('groupBulan');
    const groupTahun = document.getElementById('groupTahun');

    groupHari.style.display = 'none';
    groupBulan.style.display = 'none';
    groupTahun.style.display = 'none';

    if (filter === 'hari') {
        groupHari.style.display = 'block';
    } else if (filter === 'bulan') {
        groupBulan.style.display = 'block';
        groupTahun.style.display = 'block';
    } else if (filter === 'tahun') {
        groupTahun.style.display = 'block';
    }
}

// Jalankan saat pertama kali dimuat
document.addEventListener('DOMContentLoaded', toggleFilterInput);
</script>

<?php include_once 'components/footer.php'; ?>