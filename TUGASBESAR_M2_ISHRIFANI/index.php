<?php
require_once 'koneksi.php';

$pesan = '';
$tipe_pesan = '';

if (isset($_GET['hapus'])) {
    $id_hapus = (int) $_GET['hapus'];
    $delete = mysqli_query($koneksi, "DELETE FROM alat_olahraga WHERE id = $id_hapus");
    
    if ($delete) {
        header("Location: index.php?pesan=sukses_hapus");
        exit();
    } else {
        header("Location: index.php?pesan=gagal");
        exit();
    }
}

if (isset($_POST['simpan'])) {
    $kode_alat    = mysqli_real_escape_string($koneksi, trim($_POST['kode_alat']));
    $nama_alat    = mysqli_real_escape_string($koneksi, trim($_POST['nama_alat']));
    $kategori     = mysqli_real_escape_string($koneksi, trim($_POST['kategori']));
    $kondisi      = mysqli_real_escape_string($koneksi, trim($_POST['kondisi']));
    $tarif_sewa   = (int) $_POST['tarif_sewa'];
    $satuan_tarif = mysqli_real_escape_string($koneksi, trim($_POST['satuan_tarif']));
    $stok         = (int) $_POST['stok'];
    $keterangan   = mysqli_real_escape_string($koneksi, trim($_POST['keterangan']));

    if (empty($kode_alat) || empty($nama_alat) || $tarif_sewa <= 0 || $stok < 0) {
        $pesan = "Semua field bertanda bintang (*) wajib diisi dengan benar!";
        $tipe_pesan = "danger";
    } else {
        $cek = mysqli_query($koneksi, "SELECT id FROM alat_olahraga WHERE kode_alat = '$kode_alat'");
        if (mysqli_num_rows($cek) > 0) {
            $pesan = "Kode Alat '$kode_alat' sudah digunakan! Gunakan kode unik.";
            $tipe_pesan = "danger";
        } else {
            $insert = mysqli_query($koneksi, "INSERT INTO alat_olahraga 
                (kode_alat, nama_alat, kategori, kondisi, tarif_sewa, satuan_tarif, stok, keterangan) 
                VALUES ('$kode_alat', '$nama_alat', '$kategori', '$kondisi', '$tarif_sewa', '$satuan_tarif', '$stok', '$keterangan')");
            
            if ($insert) {
                header("Location: index.php?pesan=sukses_tambah");
                exit();
            } else {
                $pesan = "Gagal menyimpan: " . mysqli_error($koneksi);
                $tipe_pesan = "danger";
            }
        }
    }
}

if (isset($_POST['update'])) {
    $id_edit      = (int) $_POST['id'];
    $kode_alat    = mysqli_real_escape_string($koneksi, trim($_POST['kode_alat']));
    $nama_alat    = mysqli_real_escape_string($koneksi, trim($_POST['nama_alat']));
    $kategori     = mysqli_real_escape_string($koneksi, trim($_POST['kategori']));
    $kondisi      = mysqli_real_escape_string($koneksi, trim($_POST['kondisi']));
    $tarif_sewa   = (int) $_POST['tarif_sewa'];
    $satuan_tarif = mysqli_real_escape_string($koneksi, trim($_POST['satuan_tarif']));
    $stok         = (int) $_POST['stok'];
    $keterangan   = mysqli_real_escape_string($koneksi, trim($_POST['keterangan']));

    if (empty($kode_alat) || empty($nama_alat) || $tarif_sewa <= 0 || $stok < 0) {
        $pesan = "Field bertanda bintang (*) wajib diisi!";
        $tipe_pesan = "danger";
    } else {
        $cek = mysqli_query($koneksi, "SELECT id FROM alat_olahraga WHERE kode_alat = '$kode_alat' AND id != $id_edit");
        if (mysqli_num_rows($cek) > 0) {
            $pesan = "Kode Alat '$kode_alat' sudah digunakan pada perlengkapan lain!";
            $tipe_pesan = "danger";
        } else {
            $update = mysqli_query($koneksi, "UPDATE alat_olahraga SET 
                        kode_alat    = '$kode_alat',
                        nama_alat    = '$nama_alat',
                        kategori     = '$kategori',
                        kondisi      = '$kondisi',
                        tarif_sewa   = '$tarif_sewa',
                        satuan_tarif = '$satuan_tarif',
                        stok         = '$stok',
                        keterangan   = '$keterangan'
                       WHERE id = $id_edit");

            if ($update) {
                header("Location: index.php?pesan=sukses_edit");
                exit();
            } else {
                $pesan = "Gagal memperbarui: " . mysqli_error($koneksi);
                $tipe_pesan = "danger";
            }
        }
    }
}

$is_edit = false;
$id_val          = '';
$kode_alat_val    = '';
$nama_alat_val    = '';
$kategori_val     = 'Raket';
$kondisi_val      = 'Baik';
$tarif_sewa_val   = '15000';
$satuan_tarif_val = 'per jam';
$stok_val         = '5';
$keterangan_val   = '';

if (isset($_GET['edit'])) {
    $id_target = (int) $_GET['edit'];
    $ambil = mysqli_query($koneksi, "SELECT * FROM alat_olahraga WHERE id = $id_target");
    if (mysqli_num_rows($ambil) > 0) {
        $data_edit = mysqli_fetch_assoc($ambil);
        $is_edit          = true;
        $id_val           = $data_edit['id'];
        $kode_alat_val    = $data_edit['kode_alat'];
        $nama_alat_val    = $data_edit['nama_alat'];
        $kategori_val     = $data_edit['kategori'];
        $kondisi_val      = $data_edit['kondisi'];
        $tarif_sewa_val   = $data_edit['tarif_sewa'];
        $satuan_tarif_val = $data_edit['satuan_tarif'];
        $stok_val         = $data_edit['stok'];
        $keterangan_val   = $data_edit['keterangan'];
    }
}

if (isset($_GET['pesan'])) {
    if ($_GET['pesan'] == 'sukses_tambah') {
        $pesan = "Data perlengkapan olahraga baru berhasil ditambahkan!";
        $tipe_pesan = "success";
    } elseif ($_GET['pesan'] == 'sukses_edit') {
        $pesan = "Perubahan data perlengkapan olahraga berhasil disimpan!";
        $tipe_pesan = "success";
    } elseif ($_GET['pesan'] == 'sukses_hapus') {
        $pesan = "Data perlengkapan berhasil dihapus dari database!";
        $tipe_pesan = "success";
    } elseif ($_GET['pesan'] == 'gagal') {
        $pesan = "Terjadi kesalahan pada sistem database!";
        $tipe_pesan = "danger";
    }
}

$search   = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, trim($_GET['search'])) : '';
$kategori = isset($_GET['kategori']) ? mysqli_real_escape_string($koneksi, trim($_GET['kategori'])) : '';
$kondisi  = isset($_GET['kondisi']) ? mysqli_real_escape_string($koneksi, trim($_GET['kondisi'])) : '';

$where = [];
if (!empty($search)) {
    $where[] = "(kode_alat LIKE '%$search%' OR nama_alat LIKE '%$search%' OR keterangan LIKE '%$search%')";
}
if (!empty($kategori)) {
    $where[] = "kategori = '$kategori'";
}
if (!empty($kondisi)) {
    $where[] = "kondisi = '$kondisi'";
}

$sql = "SELECT * FROM alat_olahraga";
if (count($where) > 0) {
    $sql .= " WHERE " . implode(' AND ', $where);
}
$sql .= " ORDER BY id DESC";
$result = mysqli_query($koneksi, $sql);

// Statistik Cepat
$stat_total = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total, SUM(stok) as total_stok FROM alat_olahraga"));
$stat_baik  = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as jml FROM alat_olahraga WHERE kondisi = 'Baik'"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Rental Alat Olahraga (1 File) - Individu B</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Header Aplikasi -->
    <header class="header">
        <div class="container header-content">
            <div>
                <h1>Sistem Rental Perlengkapan Olahraga</h1>
            </div>
        </div>
    </header>

    <main class="container main-content">

        <?php if (!empty($pesan)): ?>
            <div class="alert alert-<?= $tipe_pesan; ?>">
                <?= $pesan; ?>
            </div>
        <?php endif; ?>

        <div class="crud-layout">
            <section class="card form-card">
                <div class="card-header">
                    <h2><?= $is_edit ? 'Edit Data Perlengkapan' : '➕ Tambah Perlengkapan Baru'; ?></h2>
                    <p class="subtitle">
                        <?= $is_edit ? 'Perbarui data yang dipilih di bawah ini.' : 'Masukkan data alat olahraga baru ke inventaris.'; ?>
                    </p>
                </div>

                <form action="index.php" method="POST" class="crud-form">
                    <?php if ($is_edit): ?>
                        <input type="hidden" name="id" value="<?= $id_val; ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="kode_alat">Kode Alat <span class="required">*</span></label>
                        <input type="text" id="kode_alat" name="kode_alat" required 
                               placeholder="Contoh: RKT-001, BOL-001, RMP-001" 
                               value="<?= htmlspecialchars($kode_alat_val); ?>">
                    </div>

                    <div class="form-group">
                        <label for="nama_alat">Nama Perlengkapan <span class="required">*</span></label>
                        <input type="text" id="nama_alat" name="nama_alat" required 
                               placeholder="Contoh: Raket Badminton Yonex Nanoray" 
                               value="<?= htmlspecialchars($nama_alat_val); ?>">
                    </div>

                    <div class="form-row">
                        <div class="form-group col-half">
                            <label for="kategori">Kategori <span class="required">*</span></label>
                            <select id="kategori" name="kategori" required>
                                <option value="Raket" <?= $kategori_val == 'Raket' ? 'selected' : ''; ?>>Raket</option>
                                <option value="Bola" <?= $kategori_val == 'Bola' ? 'selected' : ''; ?>>Bola</option>
                                <option value="Rompi" <?= $kategori_val == 'Rompi' ? 'selected' : ''; ?>>Rompi</option>
                                <option value="Lainnya" <?= $kategori_val == 'Lainnya' ? 'selected' : ''; ?>>Lainnya</option>
                            </select>
                        </div>

                        <div class="form-group col-half">
                            <label for="kondisi">Kondisi Fisik <span class="required">*</span></label>
                            <select id="kondisi" name="kondisi" required>
                                <option value="Baik" <?= $kondisi_val == 'Baik' ? 'selected' : ''; ?>>Baik</option>
                                <option value="Cukup/Layak" <?= $kondisi_val == 'Cukup/Layak' ? 'selected' : ''; ?>>Cukup/Layak</option>
                                <option value="Perlu Perbaikan" <?= $kondisi_val == 'Perlu Perbaikan' ? 'selected' : ''; ?>>Perlu Perbaikan</option>
                                <option value="Rusak" <?= $kondisi_val == 'Rusak' ? 'selected' : ''; ?>>Rusak</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-half">
                            <label for="tarif_sewa">Tarif Sewa (Rp) <span class="required">*</span></label>
                            <input type="number" id="tarif_sewa" name="tarif_sewa" min="0" step="500" required 
                                   placeholder="15000" value="<?= htmlspecialchars($tarif_sewa_val); ?>">
                        </div>
                        <div class="form-group col-half">
                            <label for="satuan_tarif">Satuan Tarif <span class="required">*</span></label>
                            <select id="satuan_tarif" name="satuan_tarif" required>
                                <option value="per jam" <?= $satuan_tarif_val == 'per jam' ? 'selected' : ''; ?>>per jam</option>
                                <option value="per sesi" <?= $satuan_tarif_val == 'per sesi' ? 'selected' : ''; ?>>per sesi</option>
                                <option value="per hari" <?= $satuan_tarif_val == 'per hari' ? 'selected' : ''; ?>>per hari</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="stok">Jumlah Stok Unit <span class="required">*</span></label>
                        <input type="number" id="stok" name="stok" min="0" required 
                               placeholder="1" value="<?= htmlspecialchars($stok_val); ?>">
                    </div>
                    <div class="form-group">
                        <label for="keterangan">Keterangan / Spesifikasi</label>
                        <textarea id="keterangan" name="keterangan" rows="2" 
                                  placeholder="Grip, senar, ukuran nomor dada rompi..."><?= htmlspecialchars($keterangan_val); ?></textarea>
                    </div>

                    <div class="form-actions-inline">
                        <?php if ($is_edit): ?>
                            <button type="submit" name="update" class="btn btn-primary">Simpan Perubahan</button>
                            <a href="index.php" class="btn btn-secondary">Batal Edit</a>
                        <?php else: ?>
                            <button type="submit" name="simpan" class="btn btn-primary">+ Simpan Perlengkapan</button>
                            <button type="reset" class="btn btn-outline">Reset Form</button>
                        <?php endif; ?>
                    </div>
                </form>
            </section>
            <section class="card table-card">
                <form action="index.php" method="GET" class="filter-bar">
                    <div class="filter-input-wrap">
                        <input type="text" name="search" placeholder="Cari kode, nama alat, spesifikasi..." value="<?= htmlspecialchars($search); ?>">
                    </div>
                    <div class="filter-select-wrap">
                        <select name="kategori">
                            <option value="">Semua Kategori</option>
                            <option value="Raket" <?= $kategori == 'Raket' ? 'selected' : ''; ?>>Raket</option>
                            <option value="Bola" <?= $kategori == 'Bola' ? 'selected' : ''; ?>>Bola</option>
                            <option value="Rompi" <?= $kategori == 'Rompi' ? 'selected' : ''; ?>>Rompi</option>
                            <option value="Lainnya" <?= $kategori == 'Lainnya' ? 'selected' : ''; ?>>Lainnya</option>
                        </select>
                    </div>
                    <div class="filter-select-wrap">
                        <select name="kondisi">
                            <option value="">Semua Kondisi</option>
                            <option value="Baik" <?= $kondisi == 'Baik' ? 'selected' : ''; ?>>Baik</option>
                            <option value="Cukup/Layak" <?= $kondisi == 'Cukup/Layak' ? 'selected' : ''; ?>>Cukup/Layak</option>
                            <option value="Perlu Perbaikan" <?= $kondisi == 'Perlu Perbaikan' ? 'selected' : ''; ?>>Perlu Perbaikan</option>
                            <option value="Rusak" <?= $kondisi == 'Rusak' ? 'selected' : ''; ?>>Rusak</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-secondary btn-sm">Cari</button>
                    <?php if (!empty($search) || !empty($kategori) || !empty($kondisi)): ?>
                        <a href="index.php" class="btn btn-outline btn-sm">Reset</a>
                    <?php endif; ?>
                </form>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th width="6%">No</th>
                                <th width="14%">Kode</th>
                                <th>Nama Perlengkapan</th>
                                <th width="12%">Kategori</th>
                                <th width="14%">Kondisi</th>
                                <th width="16%">Tarif Sewa</th>
                                <th width="8%">Stok</th>
                                <th width="15%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($result) > 0): ?>
                                <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                                    <tr <?= ($is_edit && $id_val == $row['id']) ? 'class="row-active-edit"' : ''; ?>>
                                        <td><?= $no++; ?></td>
                                        <td><code class="code-badge"><?= htmlspecialchars($row['kode_alat']); ?></code></td>
                                        <td>
                                            <strong><?= htmlspecialchars($row['nama_alat']); ?></strong>
                                            <?php if (!empty($row['keterangan'])): ?>
                                                <small class="desc-text"><?= htmlspecialchars($row['keterangan']); ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td><span class="cat-badge"><?= htmlspecialchars($row['kategori']); ?></span></td>
                                        <td>
                                            <?php
                                            $badge_class = 'badge-good';
                                            if ($row['kondisi'] == 'Cukup/Layak') $badge_class = 'badge-fair';
                                            elseif ($row['kondisi'] == 'Perlu Perbaikan') $badge_class = 'badge-warn';
                                            elseif ($row['kondisi'] == 'Rusak') $badge_class = 'badge-bad';
                                            ?>
                                            <span class="badge <?= $badge_class; ?>">
                                                <?= htmlspecialchars($row['kondisi']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="price-text">Rp <?= number_format($row['tarif_sewa'], 0, ',', '.'); ?></span>
                                            <small class="price-sub">/ <?= htmlspecialchars($row['satuan_tarif']); ?></small>
                                        </td>
                                        <td><strong><?= $row['stok']; ?></strong></td>
                                        <td class="text-center">
                                            <div class="action-wrap">
                                                <a href="index.php?edit=<?= $row['id']; ?>" class="btn-action btn-edit" title="Edit Baris Ini">Edit</a>
                                                <a href="index.php?hapus=<?= $row['id']; ?>" class="btn-action btn-del" onclick="return confirm('Hapus perlengkapan <?= htmlspecialchars(addslashes($row['nama_alat'])); ?>?');" title="Hapus Data">Hapus</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center empty-cell">
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>
    <footer class="footer">
        <div class="container text-center">
            &bull; &copy; <?= date('Y'); ?>
        </div>
    </footer>

</body>
</html>