<?php
include '../config/koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: buku.php");
    exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$query = "SELECT * FROM buku WHERE id = '$id'";
$result = mysqli_query($conn, $query);
$buku = mysqli_fetch_assoc($result);

if (!$buku) {
    header("Location: buku.php");
    exit();
}

// Ambil buku terkait (dengan kategori yang sama)
$query_related = "SELECT * FROM buku WHERE kategori = '" . mysqli_real_escape_string($conn, $buku['kategori']) . "' AND id != '$id' LIMIT 3";
$result_related = mysqli_query($conn, $query_related);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($buku['judul']); ?> - Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .book-cover-large {
            max-width: 300px;
            width: 100%;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .book-info {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 2rem;
        }
        .related-book {
            transition: transform 0.3s;
        }
        .related-book:hover {
            transform: translateY(-3px);
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-book-half"></i> Perpustakaan Digital
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="buku.php">Koleksi Buku</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-4">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
                <li class="breadcrumb-item"><a href="buku.php">Koleksi Buku</a></li>
                <li class="breadcrumb-item active"><?php echo htmlspecialchars($buku['judul']); ?></li>
            </ol>
        </nav>

        <div class="row">
            <!-- Book Cover -->
            <div class="col-md-4 text-center mb-4">
                <?php if ($buku['gambar']): ?>
                    <img src="../uploads/images/<?php echo $buku['gambar']; ?>" class="book-cover-large" alt="<?php echo htmlspecialchars($buku['judul']); ?>">
                <?php else: ?>
                    <img src="https://via.placeholder.com/300x400/ccc/999?text=No+Cover" class="book-cover-large" alt="No Cover">
                <?php endif; ?>
                
                <?php if ($buku['file_pdf']): ?>
                    <div class="mt-4">
                        <a href="../uploads/pdf/<?php echo $buku['file_pdf']; ?>" target="_blank" class="btn btn-primary btn-lg w-100">
                            <i class="bi bi-book"></i> Baca Buku Sekarang
                        </a>
                        <small class="text-muted d-block mt-2">Klik untuk membuka buku dalam tab baru</small>
                    </div>
                <?php else: ?>
                    <div class="mt-4">
                        <button class="btn btn-secondary btn-lg w-100" disabled>
                            <i class="bi bi-x-circle"></i> File Tidak Tersedia
                        </button>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Book Details -->
            <div class="col-md-8">
                <div class="book-info">
                    <h1 class="display-6"><?php echo htmlspecialchars($buku['judul']); ?></h1>
                    
                    <div class="row mt-4">
                        <div class="col-sm-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="120"><i class="bi bi-person"></i> Penulis</th>
                                    <td><?php echo htmlspecialchars($buku['penulis']); ?></td>
                                </tr>
                                <tr>
                                    <th><i class="bi bi-building"></i> Penerbit</th>
                                    <td><?php echo htmlspecialchars($buku['penerbit']); ?></td>
                                </tr>
                                <tr>
                                    <th><i class="bi bi-calendar"></i> Tahun</th>
                                    <td><?php echo $buku['tahun']; ?></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-sm-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="120"><i class="bi bi-tags"></i> Kategori</th>
                                    <td>
                                        <span class="badge bg-primary fs-6"><?php echo htmlspecialchars($buku['kategori']); ?></span>
                                    </td>
                                </tr>
                                <tr>
                                    <th><i class="bi bi-clock"></i> Ditambahkan</th>
                                    <td><?php echo date('d F Y', strtotime($buku['created_at'])); ?></td>
                                </tr>
                                <tr>
                                    <th><i class="bi bi-file-pdf"></i> Format</th>
                                    <td>
                                        <?php if ($buku['file_pdf']): ?>
                                            <span class="badge bg-success">PDF Tersedia</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">PDF Tidak Tersedia</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-grid gap-2 d-md-flex">
                                <?php if ($buku['file_pdf']): ?>
                                    <a href="../uploads/pdf/<?php echo $buku['file_pdf']; ?>" target="_blank" class="btn btn-primary me-md-2">
                                        <i class="bi bi-book"></i> Baca Buku
                                    </a>
                                    <a href="../uploads/pdf/<?php echo $buku['file_pdf']; ?>" download class="btn btn-outline-primary">
                                        <i class="bi bi-download"></i> Download PDF
                                    </a>
                                <?php endif; ?>
                                <a href="buku.php" class="btn btn-outline-secondary ms-md-2">
                                    <i class="bi bi-arrow-left"></i> Kembali ke Koleksi
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Books -->
        <?php if (mysqli_num_rows($result_related) > 0): ?>
        <div class="row mt-5">
            <div class="col-12">
                <h3 class="mb-4">Buku Terkait</h3>
                <div class="row">
                    <?php while ($related = mysqli_fetch_assoc($result_related)): ?>
                    <div class="col-lg-4 col-md-6 mb-3">
                        <div class="card related-book h-100">
                            <div class="card-body">
                                <h6 class="card-title"><?php echo htmlspecialchars($related['judul']); ?></h6>
                                <p class="card-text small">
                                    <strong>Penulis:</strong> <?php echo htmlspecialchars($related['penulis']); ?><br>
                                    <span class="badge bg-primary"><?php echo htmlspecialchars($related['kategori']); ?></span>
                                </p>
                                <a href="detail_buku.php?id=<?php echo $related['id']; ?>" class="btn btn-sm btn-outline-primary">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="bi bi-book-half"></i> Perpustakaan Digital</h5>
                    <p>Menyediakan akses mudah untuk membaca buku digital kapan saja dan di mana saja.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>