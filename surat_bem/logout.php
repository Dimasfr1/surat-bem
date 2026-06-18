<?php
session_start(); // Mulai session

// Hapus semua data session
session_unset(); 
session_destroy();

// Arahkan kembali ke halaman login
header("Location: index.php");
exit;
?>