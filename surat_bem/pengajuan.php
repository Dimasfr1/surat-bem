<?php
session_start();
require 'config/koneksi.php';

// Hanya Staff dan Admin yang boleh akses halaman ini
if(!isset($_SESSION['role']) || ($_SESSION['role'] != 'Staff' && $_SESSION['role'] != 'Admin')) { 
    header("Location: dashboard.php"); 
    exit; 
}

if(isset($_POST['submit'])) {
    $judul_surat = mysqli_real_escape_string($conn, $_POST['judul_surat']);
    $id_pengaju = $_SESSION['id'];
    
    // Proses Upload File
    $nama_file = $_FILES['file_surat']['name'];
    $tmp_file = $_FILES['file_surat']['tmp_name'];
    $ukuran_file = $_FILES['file_surat']['size'];
    
    // Set path folder uploads (pastikan folder assets/uploads/ sudah dibuat)
    $path = "assets/uploads/" . basename($nama_file);
    
    // Validasi sederhana (misal maksimal 5MB)
    if($ukuran_file <= 5000000) {
        if(move_uploaded_file($tmp_file, $path)) {
            // Insert ke database, status awal = 1 (Menunggu Bidang)
            $query = "INSERT INTO surat (id_pengaju, judul_surat, file_surat, status_approval) 
                      VALUES ('$id_pengaju', '$judul_surat', '$nama_file', 1)";
            
            if(mysqli_query($conn, $query)) {
                echo "<script>alert('Surat berhasil diajukan!'); window.location='dashboard.php';</script>";
            } else {
                $error = "Gagal menyimpan ke database!";
            }
        } else {
            $error = "Gagal mengunggah file surat!";
        }
    } else {
        $error = "Ukuran file terlalu besar! Maksimal 5MB.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ajukan Surat - BEM FASILKOM</title>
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
            <a href="pengajuan.php" class="active">Ajukan Surat</a>
            <a href="riwayat.php">Riwayat Pengajuan</a>
            <a href="logout.php" style="margin-top: 50px; color: #ff6b6b;">Keluar</a>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="topbar">
                <div>
                    <h2>Ajukan Surat Baru</h2>
                </div>
                <!-- Theme Toggle Button -->
                <button id="theme-toggle" class="theme-toggle-btn" aria-label="Toggle Theme">
                    <svg class="sun-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>
                    <svg class="moon-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>
                </button>
            </div>

            <div class="form-container">
                <?php if(isset($error)) echo "<p style='color:red; margin-bottom:15px;'>$error</p>"; ?>
                
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Judul / Perihal Surat</label>
                        <input type="text" name="judul_surat" class="form-control" placeholder="Contoh: Proposal Kegiatan Dies Natalis" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Upload File Surat (PDF/Word)</label>
                        <input type="file" name="file_surat" class="form-control" required style="padding: 10px 0;">
                    </div>
                    
                    <button type="submit" name="submit" class="btn-primary" style="margin-top: 15px;">Kirim Pengajuan</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>