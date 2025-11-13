<?php
include '../config/koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 4rem 0;
        }

        .hero-section {
        background: linear-gradient(rgba(102, 126, 234, 0.8), rgba(118, 75, 162, 0.8)), 
                    url('../uploads/images/perpus.jpg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        color: white;
        padding: 6rem 0;
        position: relative;
        }


        .book-card {
            transition: transform 0.3s, box-shadow 0.3s;
            height: 100%;
        }
        .book-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .book-cover {
            height: 250px;
            object-fit: cover;
            border-radius: 5px 5px 0 0;
        }
        .book-preview {
            max-width: 150px;
            max-height: 200px;
            object-fit: cover;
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
                        <a class="nav-link active" href="index.php">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="buku.php">Koleksi Buku</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold">Selamat Datang di Perpustakaan Digital</h1>
                    <p class="lead">Jelajahi koleksi buku digital kami yang lengkap dan terupdate. Baca kapan saja, di mana saja.</p>
                    <a href="buku.php" class="btn btn-light btn-lg mt-3">
                        <i class="bi bi-search"></i> Jelajahi Koleksi
                    </a>
                </div>
                <div class="col-lg-6 text-center">
                    <i class="bi bi-book display-1"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Books -->
    <section class="py-5">
        <div class="container">
            <div class="row mb-4">
                <div class="col-12">
                    <h2 class="text-center">Buku Terbaru</h2>
                    <p class="text-center text-muted">Koleksi buku terbaru yang tersedia</p>
                </div>
            </div>

            <div class="row">
                <?php
                // Ambil 6 buku terbaru
                $query = "SELECT * FROM buku ORDER BY created_at DESC LIMIT 6";
                $result = mysqli_query($conn, $query);
                
                if (mysqli_num_rows($result) > 0) {
                    while ($buku = mysqli_fetch_assoc($result)) {
                ?>
                <div class="col-md-4 mb-4">
                    <div class="card book-card">
                        <?php if ($buku['gambar']): ?>
                            <img src="../uploads/images/<?php echo $buku['gambar']; ?>" class="card-img-top book-cover" alt="<?php echo htmlspecialchars($buku['judul']); ?>">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/300x400/ccc/999?text=No+Cover" class="card-img-top book-cover" alt="No Cover">
                        <?php endif; ?>
                        
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($buku['judul']); ?></h5>
                            <p class="card-text">
                                <strong>Penulis:</strong> <?php echo htmlspecialchars($buku['penulis']); ?><br>
                                <strong>Tahun:</strong> <?php echo $buku['tahun']; ?><br>
                                <span class="badge bg-primary"><?php echo htmlspecialchars($buku['kategori']); ?></span>
                            </p>
                            <div class="d-grid gap-2">
                                <?php if ($buku['file_pdf']): ?>
                                    <a href="../uploads/pdf/<?php echo $buku['file_pdf']; ?>" target="_blank" class="btn btn-primary">
                                        <i class="bi bi-book"></i> Baca Buku
                                    </a>
                                <?php endif; ?>
                                <a href="detail_buku.php?id=<?php echo $buku['id']; ?>" class="btn btn-outline-secondary">
                                    <i class="bi bi-info-circle"></i> Detail
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
                    }
                } else {
                ?>
                <div class="col-12 text-center">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle display-4 d-block mb-2"></i>
                        <h4>Belum ada buku tersedia</h4>
                        <p>Silakan hubungi administrator untuk informasi lebih lanjut.</p>
                    </div>
                </div>
                <?php } ?>
            </div>

            <div class="row mt-4">
                <div class="col-12 text-center">
                    <a href="buku.php" class="btn btn-outline-primary btn-lg">
                        <i class="bi bi-collection"></i> Lihat Semua Buku
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-4">
                    <i class="bi bi-book fs-1 text-primary"></i>
                    <h3 class="mt-2">
                        <?php
                        $query_total = "SELECT COUNT(*) as total FROM buku";
                        $result_total = mysqli_query($conn, $query_total);
                        $total_buku = mysqli_fetch_assoc($result_total)['total'];
                        echo $total_buku;
                        ?>
                    </h3>
                    <p class="text-muted">Total Buku</p>
                </div>
                <div class="col-md-4">
                    <i class="bi bi-folder fs-1 text-success"></i>
                    <h3 class="mt-2">
                        <?php
                        $query_kategori = "SELECT COUNT(DISTINCT kategori) as total FROM buku";
                        $result_kategori = mysqli_query($conn, $query_kategori);
                        $total_kategori = mysqli_fetch_assoc($result_kategori)['total'];
                        echo $total_kategori;
                        ?>
                    </h3>
                    <p class="text-muted">Kategori</p>
                </div>
                <div class="col-md-4">
                    <i class="bi bi-calendar fs-1 text-warning"></i>
                    <h3 class="mt-2"><?php echo date('Y'); ?></h3>
                    <p class="text-muted">Tahun Aktif</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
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