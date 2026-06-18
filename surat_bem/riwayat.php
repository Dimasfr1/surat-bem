<?php
session_start();
require 'config/koneksi.php';

// Pastikan user sudah login
if(!isset($_SESSION['role'])) { 
    header("Location: index.php"); 
    exit; 
}

$role = $_SESSION['role'];
$user_id = $_SESSION['id'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Pengajuan - BEM FASILKOM</title>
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
        <!-- Sidebar -->
        <div class="sidebar">
            <h3>SiSurat BEM</h3>
            <a href="dashboard.php">Dashboard</a>
            <?php if($role == 'Staff' || $role == 'Admin'): ?>
                <a href="pengajuan.php">Ajukan Surat</a>
            <?php endif; ?>
            <a href="riwayat.php" class="active">Riwayat Pengajuan</a>
            <?php if($role == 'Admin'): ?>
                <a href="#">Kelola Akun</a>
                <a href="#">Maintenance</a>
            <?php endif; ?>
            <a href="logout.php" style="margin-top: 50px; color: #ff6b6b;">Keluar</a>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="topbar">
                <div>
                    <h2>Riwayat Pengajuan Surat</h2>
                    <p style="color: var(--text-muted); font-size: 14px;">Melihat semua rekam jejak surat kamu</p>
                </div>
                <!-- Theme Toggle Button -->
                <button id="theme-toggle" class="theme-toggle-btn" aria-label="Toggle Theme">
                    <svg class="sun-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>
                    <svg class="moon-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>
                </button>
            </div>

            <div class="table-container">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul Surat</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Status Akhir</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Staff cuma bisa lihat riwayat suratnya sendiri. Atasan/Admin bisa lihat semua.
                        if($role == 'Staff') {
                            $sql = "SELECT * FROM surat WHERE id_pengaju = $user_id ORDER BY id DESC";
                        } else {
                            $sql = "SELECT * FROM surat ORDER BY id DESC";
                        }
                        
                        $result = mysqli_query($conn, $sql);
                        $no = 1;
                        
                        if(mysqli_num_rows($result) > 0):
                            while($row = mysqli_fetch_assoc($result)):
                                // Konversi angka status menjadi teks dan warna badge
                                $status_text = ""; $badge_class = "";
                                if($row['status_approval'] == -1) { $status_text = "Revisi"; $badge_class = "revisi"; }
                                else if($row['status_approval'] == 1) { $status_text = "Menunggu Bidang"; $badge_class = "pending"; }
                                else if($row['status_approval'] == 2) { $status_text = "Menunggu Departemen"; $badge_class = "pending"; }
                                else if($row['status_approval'] == 3) { $status_text = "Menunggu BPH"; $badge_class = "pending"; }
                                else if($row['status_approval'] == 4) { $status_text = "Menunggu TU"; $badge_class = "pending"; }
                                else if($row['status_approval'] == 5) { $status_text = "Selesai (Accepted)"; $badge_class = "accepted"; }
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($row['judul_surat']); ?></td>
                            <td><?php echo date('d M Y', strtotime($row['tanggal_pengajuan'])); ?></td>
                            <td><span class="badge <?php echo $badge_class; ?>"><?php echo $status_text; ?></span></td>
                            <td>
                                <a href="lihat.php?id=<?php echo $row['id']; ?>" class="badge badge-action">Lihat File</a>
                            </td>
                        </tr>
                        <?php 
                            endwhile; 
                        else:
                        ?>
                        <tr>
                            <td colspan="5" style="text-align: center; color: var(--text-muted);">Belum ada riwayat surat.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>