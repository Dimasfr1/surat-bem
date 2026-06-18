<?php
session_start();
require 'config/koneksi.php';

// Pastikan user sudah login
if(!isset($_SESSION['role'])) { 
    header("Location: index.php"); 
    exit; 
}

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Ambil nama file dari database berdasarkan ID surat
    $query = mysqli_query($conn, "SELECT file_surat FROM surat WHERE id = $id");
    
    if(mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
        $nama_file = $data['file_surat'];
        
        // Path menuju folder tempat file disimpan
        $path_file = "assets/uploads/" . $nama_file;

        // Cek apakah file fisiknya beneran ada di folder
        if(file_exists($path_file) && $nama_file != "") {
            // Kalau ada, langsung buka filenya di browser
            header("Location: " . $path_file);
            exit;
        } else {
            echo "<script>alert('Waduh, filenya gak ketemu di folder assets/uploads/. Pastikan file benar-benar terupload ya!'); window.location='dashboard.php';</script>";
        }
    } else {
        echo "<script>alert('Data surat tidak ditemukan di database.'); window.location='dashboard.php';</script>";
    }
} else {
    // Kalau gak ada ID yang dikirim, balikin ke dashboard
    header("Location: dashboard.php");
    exit;
}
?>