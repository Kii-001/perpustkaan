<?php
include '../config/koneksi.php';

// Pencarian dan filter
$search = '';
$kategori_filter = '';

if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
}

if (isset($_GET['kategori']) && !empty($_GET['kategori'])) {
    $kategori_filter = mysqli_real_escape_string($conn, $_GET['kategori']);
}

// Query dengan pencarian dan filter
$query = "SELECT * FROM buku WHERE 1=1";
if (!empty($search)) {
    $query .= " AND (judul LIKE '%$search%' OR penulis LIKE '%$search%' OR kategori LIKE '%$search%')";
}
if (!empty($kategori_filter)) {
    $query .= " AND kategori = '$kategori_filter'";
}
$query .= " ORDER BY judul ASC";

$result = mysqli_query($conn, $query);

// Ambil semua kategori untuk filter
$query_kategori = "SELECT DISTINCT kategori FROM buku WHERE kategori IS NOT NULL AND kategori != '' ORDER BY kategori";
$result_kategori = mysqli_query($conn, $query_kategori);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi Buku - Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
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
        .filter-section {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 1.5rem;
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
                        <a class="nav-link active" href="buku.php">Koleksi Buku</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <h1 class="text-center mb-4">Koleksi Buku Digital</h1>
                <p class="text-center text-muted mb-5">Temukan buku yang Anda cari dari koleksi kami</p>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="filter-section">
                    <form method="GET" class="row g-3">
                        <div class="col-md-6">
                            <label for="search" class="form-label">Cari Buku</label>
                            <input type="text" class="form-control" id="search" name="search" 
                                   placeholder="Cari berdasarkan judul, penulis, atau kategori..." 
                                   value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="kategori" class="form-label">Filter Kategori</label>
                            <select class="form-select" id="kategori" name="kategori">
                                <option value="">Semua Kategori</option>
                                <?php while ($kategori = mysqli_fetch_assoc($result_kategori)): ?>
                                    <option value="<?php echo htmlspecialchars($kategori['kategori']); ?>" 
                                        <?php echo ($kategori_filter == $kategori['kategori']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($kategori['kategori']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100 mb-3">
                                <i class="bi bi-search"></i> Cari
                            </button>
                        </div>
                    </form>
                    <?php if (!empty($search) || !empty($kategori_filter)): ?>
                        <div class="mt-2">
                            <a href="buku.php" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-arrow-clockwise"></i> Reset Filter
                            </a>
                            <?php if (!empty($search)): ?>
                                <span class="badge bg-info">Pencarian: "<?php echo htmlspecialchars($search); ?>"</span>
                            <?php endif; ?>
                            <?php if (!empty($kategori_filter)): ?>
                                <span class="badge bg-success">Kategori: <?php echo htmlspecialchars($kategori_filter); ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Books Grid -->
        <div class="row">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($buku = mysqli_fetch_assoc($result)): ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card book-card h-100">
                        <?php if ($buku['gambar']): ?>
                            <img src="../uploads/images/<?php echo $buku['gambar']; ?>" class="card-img-top book-cover" alt="<?php echo htmlspecialchars($buku['judul']); ?>">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/300x400/ccc/999?text=No+Cover" class="card-img-top book-cover" alt="No Cover">
                        <?php endif; ?>
                        
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo htmlspecialchars($buku['judul']); ?></h5>
                            <p class="card-text flex-grow-1">
                                <strong>Penulis:</strong> <?php echo htmlspecialchars($buku['penulis']); ?><br>
                                <strong>Penerbit:</strong> <?php echo htmlspecialchars($buku['penerbit']); ?><br>
                                <strong>Tahun:</strong> <?php echo $buku['tahun']; ?>
                            </p>
                            <div class="mt-auto">
                                <span class="badge bg-primary mb-2"><?php echo htmlspecialchars($buku['kategori']); ?></span>
                                <div class="d-grid gap-2">
                                    <?php if ($buku['file_pdf']): ?>
                                        <a href="../uploads/pdf/<?php echo $buku['file_pdf']; ?>" target="_blank" class="btn btn-primary">
                                            <i class="bi bi-book"></i> Baca Buku
                                        </a>
                                    <?php else: ?>
                                        <button class="btn btn-secondary" disabled>
                                            <i class="bi bi-x-circle"></i> File Tidak Tersedia
                                        </button>
                                    <?php endif; ?>
                                    <a href="detail_buku.php?id=<?php echo $buku['id']; ?>" class="btn btn-outline-secondary">
                                        <i class="bi bi-info-circle"></i> Detail Buku
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <div class="alert alert-warning">
                        <i class="bi bi-search display-4 d-block mb-3"></i>
                        <h4>Buku tidak ditemukan</h4>
                        <p class="mb-0">Tidak ada buku yang sesuai dengan kriteria pencarian Anda.</p>
                        <a href="buku.php" class="btn btn-primary mt-3">Lihat Semua Buku</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Book Count -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i> 
                    Menampilkan <strong><?php echo mysqli_num_rows($result); ?></strong> buku dari total koleksi
                </div>
            </div>
        </div>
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