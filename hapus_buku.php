<?php
include 'config/koneksi.php';
redirectIfNotLoggedIn();

if (!isset($_GET['id'])) {
    header("Location: buku.php");
    exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

// Ambil data buku untuk menghapus file
$query = "SELECT * FROM buku WHERE id = '$id'";
$result = mysqli_query($conn, $query);
$buku = mysqli_fetch_assoc($result);

if ($buku) {
    // Hapus gambar jika ada
    if ($buku['gambar'] && file_exists('uploads/images/' . $buku['gambar'])) {
        unlink('uploads/images/' . $buku['gambar']);
    }
    
    // Hapus PDF jika ada
    if ($buku['file_pdf'] && file_exists('uploads/pdf/' . $buku['file_pdf'])) {
        unlink('uploads/pdf/' . $buku['file_pdf']);
    }
    
    // Hapus dari database
    $delete_query = "DELETE FROM buku WHERE id = '$id'";
    if (mysqli_query($conn, $delete_query)) {
        $_SESSION['success'] = "Buku berhasil dihapus!";
    } else {
        $_SESSION['error'] = "Gagal menghapus buku: " . mysqli_error($conn);
    }
} else {
    $_SESSION['error'] = "Buku tidak ditemukan!";
}

header("Location: buku.php");
exit();
?>