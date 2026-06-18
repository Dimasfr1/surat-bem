<?php
session_start();
require 'config/koneksi.php';
require 'core.php'; // Memanggil rancangan OOP kita

if(!isset($_SESSION['role'])) { header("Location: index.php"); exit; }

$session_id = $_SESSION['id'];
$session_nama = $_SESSION['nama'];
$session_role = $_SESSION['role'];

// Instansiasi Object berdasarkan Role (Menerapkan Polymorphism / fleksibilitas objek)
$userObj = null;

if ($session_role == 'Staff') {
    $userObj = new Staff($session_id, $session_nama, $session_role);
} else if ($session_role == 'Admin') {
    $userObj = new User($session_id, $session_nama, $session_role); // Admin pakai base class
} else {
    // Menentukan target status untuk Atasan/TU
    $target_status = 0;
    if($session_role == 'Bidang') $target_status = 1;
    if($session_role == 'Departemen') $target_status = 2;
    if($session_role == 'BPH') $target_status = 3;
    if($session_role == 'TU') $target_status = 4;
    
    $userObj = new Atasan($session_id, $session_nama, $session_role, $target_status);
}

// Instansiasi Manager Surat
$suratManager = new SuratManager($conn);

// Mengambil query menggunakan fungsi yang sudah di-Override di class masing-masing
$queryTabel = $userObj->getQuerySurat();
$dataSurat = $suratManager->ambilSurat($queryTabel);

// Hitung statistik menggunakan Object Manager
$total_surat = $suratManager->hitungTotal($userObj->getQuerySurat());
// (Untuk jumlah "Menunggu", kita skip di contoh ini agar tidak terlalu panjang, tapi logikanya sama)
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - <?php echo $userObj->getRoleName(); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script>
        (function() {
            const theme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', theme);
        })();
    </script>
    <script src="assets/js/theme.js" defer></script>
</head>
<body>
    <div class="wrapper">
        <div class="sidebar">
            <h3>SiSurat BEM</h3>
            <a href="dashboard.php" class="active">Dashboard</a>
            <?php if($userObj->getRoleName() == 'Staff' || $userObj->getRoleName() == 'Admin'): ?>
                <a href="pengajuan.php">Ajukan Surat</a>
            <?php endif; ?>
            <a href="riwayat.php">Riwayat Pengajuan</a>
            <a href="logout.php" style="margin-top: 50px; color: #ff6b6b;">Keluar</a>
        </div>

        <div class="main-content">
            <div class="topbar">
                <div>
                    <h2>Halo, <?php echo $userObj->getNama(); ?>!</h2>
                    <p style="color: var(--text-muted); font-size: 14px;">Role Aktif: <?php echo $userObj->getRoleName(); ?></p>
                </div>
                <!-- Theme Toggle Button -->
                <button id="theme-toggle" class="theme-toggle-btn" aria-label="Toggle Theme">
                    <svg class="sun-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>
                    <svg class="moon-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>
                </button>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <h4>Total Data Tampil</h4>
                    <h2><?php echo $total_surat; ?></h2>
                </div>
            </div>

            <div class="table-container">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul Surat</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        if(mysqli_num_rows($dataSurat) > 0):
                            while($row = mysqli_fetch_assoc($dataSurat)):
                                $status_text = "Proses"; // Disederhanakan untuk contoh
                                if($row['status_approval'] == 5) $status_text = "Accepted";
                                if($row['status_approval'] == -1) $status_text = "Revisi";
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($row['judul_surat']); ?></td>
                            <td><?php echo $status_text; ?></td>
                            <td>
                                <a href="lihat.php?id=<?php echo $row['id']; ?>" class="badge badge-action">Cek File</a>
                            </td>
                        </tr>
                        <?php 
                            endwhile; 
                        else: 
                        ?>
                        <tr>
                            <td colspan="4" style="text-align: center;">Tidak ada data surat.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>