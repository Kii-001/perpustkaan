<?php
include 'config/koneksi.php';
redirectIfNotLoggedIn();

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $penulis = mysqli_real_escape_string($conn, $_POST['penulis']);
    $penerbit = mysqli_real_escape_string($conn, $_POST['penerbit']);
    $tahun = mysqli_real_escape_string($conn, $_POST['tahun']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    
    // Validasi
    if (empty($judul)) $errors[] = "Judul buku harus diisi";
    if (empty($penulis)) $errors[] = "Penulis harus diisi";
    
    // Upload gambar
    $gambar_name = '';
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png'];
        $max_size = 2 * 1024 * 1024; // 2MB
        
        if (in_array($_FILES['gambar']['type'], $allowed_types)) {
            if ($_FILES['gambar']['size'] <= $max_size) {
                $gambar_ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
                $gambar_name = uniqid() . '.' . $gambar_ext;
                move_uploaded_file($_FILES['gambar']['tmp_name'], 'uploads/images/' . $gambar_name);
            } else {
                $errors[] = "Ukuran gambar terlalu besar (maksimal 2MB)";
            }
        } else {
            $errors[] = "Format gambar tidak didukung (hanya JPG, JPEG, PNG)";
        }
    }
    
    // Upload PDF
    $pdf_name = '';
    if (isset($_FILES['file_pdf']) && $_FILES['file_pdf']['error'] == 0) {
        if ($_FILES['file_pdf']['type'] == 'application/pdf') {
            $max_size = 10 * 1024 * 1024; // 10MB
            
            if ($_FILES['file_pdf']['size'] <= $max_size) {
                $pdf_ext = pathinfo($_FILES['file_pdf']['name'], PATHINFO_EXTENSION);
                $pdf_name = uniqid() . '.' . $pdf_ext;
                move_uploaded_file($_FILES['file_pdf']['tmp_name'], 'uploads/pdf/' . $pdf_name);
            } else {
                $errors[] = "Ukuran file PDF terlalu besar (maksimal 10MB)";
            }
        } else {
            $errors[] = "File harus berformat PDF";
        }
    }
    
    // Jika tidak ada error, simpan ke database
    if (empty($errors)) {
        $query = "INSERT INTO buku (judul, penulis, penerbit, tahun, kategori, gambar, file_pdf) 
                  VALUES ('$judul', '$penulis', '$penerbit', '$tahun', '$kategori', '$gambar_name', '$pdf_name')";
        
        if (mysqli_query($conn, $query)) {
            $success = "Buku berhasil ditambahkan!";
            // Reset form
            $_POST = array();
        } else {
            $errors[] = "Gagal menambahkan buku: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku - Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .sidebar {
            background: #2c3e50;
            min-height: 100vh;
            color: white;
        }
        .sidebar .nav-link {
            color: white;
            padding: 0.8rem 1rem;
            margin: 0.2rem 0;
        }
        .sidebar .nav-link:hover {
            background: #34495e;
        }
        .sidebar .nav-link.active {
            background: #3498db;
        }
        .main-content {
            background: #f8f9fa;
            min-height: 100vh;
        }
        .preview-image {
            max-width: 200px;
            max-height: 250px;
            object-fit: cover;
            border-radius: 5px;
            display: none;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar p-0">
                <div class="p-3">
                    <h4><i class="bi bi-book-half"></i> Perpustakaan</h4>
                    <hr class="bg-light">
                </div>
                <nav class="nav flex-column">
                    <a class="nav-link" href="dashboard.php">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                    <a class="nav-link" href="buku.php">
                        <i class="bi bi-book"></i> Kelola Buku
                    </a>
                    <a class="nav-link active" href="tambah_buku.php">
                        <i class="bi bi-plus-circle"></i> Tambah Buku
                    </a>
                    <a class="nav-link" href="logout.php">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 main-content">
                <nav class="navbar navbar-light bg-light">
                    <div class="container-fluid">
                        <span class="navbar-brand">Tambah Buku Baru</span>
                        <span class="navbar-text">
                            <i class="bi bi-person-circle"></i> <?php echo $_SESSION['admin_username']; ?>
                        </span>
                    </div>
                </nav>

                <div class="container-fluid mt-4">
                    <div class="row justify-content-center">
                        <div class="col-lg-8">
                            <div class="card">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="card-title mb-0"><i class="bi bi-plus-circle"></i> Form Tambah Buku</h5>
                                </div>
                                <div class="card-body">
                                    <?php if (!empty($errors)): ?>
                                        <div class="alert alert-danger">
                                            <ul class="mb-0">
                                                <?php foreach ($errors as $error): ?>
                                                    <li><?php echo $error; ?></li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($success): ?>
                                        <div class="alert alert-success">
                                            <?php echo $success; ?>
                                            <a href="buku.php" class="btn btn-sm btn-success ms-2">Lihat Daftar Buku</a>
                                        </div>
                                    <?php endif; ?>

                                    <form method="POST" enctype="multipart/form-data">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="judul" class="form-label">Judul Buku <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control" id="judul" name="judul" value="<?php echo isset($_POST['judul']) ? htmlspecialchars($_POST['judul']) : ''; ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="penulis" class="form-label">Penulis <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control" id="penulis" name="penulis" value="<?php echo isset($_POST['penulis']) ? htmlspecialchars($_POST['penulis']) : ''; ?>" required>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="penerbit" class="form-label">Penerbit</label>
                                                    <input type="text" class="form-control" id="penerbit" name="penerbit" value="<?php echo isset($_POST['penerbit']) ? htmlspecialchars($_POST['penerbit']) : ''; ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label for="tahun" class="form-label">Tahun Terbit</label>
                                                    <input type="number" class="form-control" id="tahun" name="tahun" min="1900" max="<?php echo date('Y'); ?>" value="<?php echo isset($_POST['tahun']) ? $_POST['tahun'] : date('Y'); ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label for="kategori" class="form-label">Kategori</label>
                                                    <input type="text" class="form-control" id="kategori" name="kategori" value="<?php echo isset($_POST['kategori']) ? htmlspecialchars($_POST['kategori']) : ''; ?>">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="gambar" class="form-label">Gambar Sampul</label>
                                                    <input type="file" class="form-control" id="gambar" name="gambar" accept="image/jpeg,image/jpg,image/png">
                                                    <div class="form-text">Format: JPG, JPEG, PNG (maksimal 2MB)</div>
                                                    <img id="preview" class="preview-image mt-2" src="#" alt="Preview">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="file_pdf" class="form-label">File Buku (PDF)</label>
                                                    <input type="file" class="form-control" id="file_pdf" name="file_pdf" accept=".pdf">
                                                    <div class="form-text">Format: PDF (maksimal 10MB)</div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                            <a href="buku.php" class="btn btn-secondary me-md-2">
                                                <i class="bi bi-arrow-left"></i> Kembali
                                            </a>
                                            <button type="submit" class="btn btn-primary">
                                                <i class="bi bi-save"></i> Simpan Buku
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Preview image
        document.getElementById('gambar').addEventListener('change', function(e) {
            const preview = document.getElementById('preview');
            const file = e.target.files[0];
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            } else {
                preview.style.display = 'none';
            }
        });
    </script>
</body>
</html>