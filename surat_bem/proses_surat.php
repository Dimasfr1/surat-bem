<?php
session_start();
require 'config/koneksi.php';

if(isset($_GET['id']) && isset($_GET['action'])) {
    $id_surat = $_GET['id'];
    $action = $_GET['action'];
    $role = $_SESSION['role'];

    // Ambil status surat sekarang
    $query = mysqli_query($conn, "SELECT status_approval FROM surat WHERE id = $id_surat");
    $data = mysqli_fetch_assoc($query);
    $current_status = $data['status_approval'];

    if($action == 'acc') {
        // Naikkan status ke level berikutnya
        $new_status = $current_status + 1;
        mysqli_query($conn, "UPDATE surat SET status_approval = $new_status WHERE id = $id_surat");
    } else if($action == 'reject') {
        // Jika ditolak, kembalikan status ke Revisi (-1) agar staff bisa memperbaiki
        mysqli_query($conn, "UPDATE surat SET status_approval = -1 WHERE id = $id_surat");
    }

    header("Location: dashboard.php");
}
?>