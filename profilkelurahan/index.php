<?php
include 'koneksi.php';
// Pastikan session sudah dimulai di bagian atas file
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Cek apakah user sudah login
$is_logged_in = isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === TRUE;

// ambil data profil
$query = $koneksi->query("SELECT * FROM profil_kelurahan WHERE id = 1");
$data = $query->fetch_assoc();

if ($query && $query->num_rows > 0) {
    $data = $query->fetch_assoc();
} else {
    // Antisipasi jika data belum ada
    $data = [
        'deskripsi' => 'Belum ada data deskripsi.',
        'visi' => 'Belum ada data visi.',
        'misi' => 'Belum ada data misi.'
    ];
}

$q = $koneksi->query("SELECT * FROM profil_kelurahan WHERE id = 1");

if (!$q) {
    die("Query error: " . $koneksi->error);
}

$data = $q->fetch_assoc();

if (!$data) {
    die("Tidak ada baris dengan id=1 di tabel profil_kelurahan");
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Kelurahan Sarijaya - Beranda</title>

    <link rel="stylesheet" href="css/style.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

    <!-- AOS CSS -->
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet" />

    <!-- Custom CSS untuk styling tab dan map -->
    <style>
        .map-title {
            color: #007bff;
            margin-bottom: 1rem;
        }

        .map-description {
            color: #6c757d;
            font-size: 1.1rem;
            margin-bottom: 2rem;
        }

        .map-container {
            position: relative;
            margin-bottom: 2rem;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .map-frame {
            width: 100%;
            height: 500px;
            border: none;
        }

        .legend-box {
            position: absolute;
            top: 20px;
            left: 20px;
            background: rgba(255, 255, 255, 0.95);
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(10px);
        }

        .legend-item {
            display: flex;
            align-items: center;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .legend-color {
            width: 20px;
            height: 20px;
            margin-right: 10px;
            border-radius: 3px;
        }

        .tab-content-container {
            margin-top: 3rem;
            min-height: 400px;
        }

        .loading-spinner {
            text-align: center;
            padding: 3rem 0;
        }

        .loading-spinner i {
            font-size: 2rem;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        .error-message {
            text-align: center;
            padding: 3rem 0;
            color: #dc3545;
        }

        #customTab .nav-link {
            color: #212529 !important;
            /* warna gelap untuk tab tidak aktif */
            font-weight: 600;
        }

        #customTab .nav-link.active {
            color: #fff !important;
            /* warna putih untuk tab aktif */
            background-color: #007bff !important;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="fas fa-landmark me-2"></i>Kelurahan Sarijaya</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link active" href="#home">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#profil">Profil</a></li>
                    <li class="nav-item"><a class="nav-link" href="#galeri">Galeri</a></li>
                    <li class="nav-item"><a class="nav-link" href="#lembaga">Lembaga</a></li>
                    <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>

                    <?php if ($is_logged_in): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="pages/logout.php" onclick="return confirm('Apakah Anda yakin ingin keluar?');">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="pages/admin_login.php">
                                <i class="fas fa-user"></i>
                                Admin
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>

        </div>
    </nav>

    <!-- Hero -->
    <section id="home" class="hero-section">
        <div class="container" data-aos="fade-up">
            <h1 class="display-4 fw-bold mb-3">Selamat Datang di Kelurahan Sarijaya</h1>
            <p class="lead mb-4">Membangun masyarakat yang maju, sejahtera, dan mandiri.</p>
            <a href="#profil" class="btn btn-light btn-lg rounded-pill shadow">Pelajari Lebih Lanjut <i class="fas fa-arrow-down ms-2"></i></a>
        </div>
    </section>

    <!-- Profil -->
    <section id="profil" class="py-5">
        <div class="container">
            <h2 class="section-title" data-aos="fade-up">Profil Kelurahan Sarijaya</h2>
            <div class="row align-items-center mb-4">
                <div class="col-md-6 mb-4 mb-md-0 position-relative" data-aos="fade-right">
                    <?php if ($is_logged_in): ?>
                        <button class="btn btn-sm btn-outline-secondary position-absolute top-0 end-0 mt-2 me-2 shadow-sm"
                            style="z-index: 10;"
                            data-bs-toggle="modal" data-bs-target="#editContentModal"
                            title="Edit Deskripsi dan Visi Misi">
                            <i class="fas fa-edit me-1"></i> Edit Teks
                        </button>
                    <?php endif; ?>

                    <br><br>
                    <p class="lead" id="kelurahan-description"><?= nl2br($data['deskripsi']); ?></p>
                    <p id="kelurahan-vision"><strong>Visi:</strong> <?= nl2br($data['visi']); ?></p>
                    <p id="kelurahan-mission"><strong>Misi:</strong> <?= nl2br($data['misi']); ?></p>
                </div>
            </div>

            <!-- Modal Edit -->
            <div class="modal fade" id="editContentModal" tabindex="-1" aria-labelledby="editContentModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="fas fa-pencil-alt me-2"></i>Edit Konten Kelurahan Sarijaya</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <form id="editForm">
                                <div class="mb-3">
                                    <label for="editDescription" class="form-label fw-bold">Deskripsi Kelurahan</label>
                                    <textarea class="form-control" id="editDescription" rows="4"><?= $data['deskripsi']; ?></textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="editVision" class="form-label fw-bold">Visi</label>
                                    <textarea class="form-control" id="editVision" rows="2"><?= $data['visi']; ?></textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="editMission" class="form-label fw-bold">Misi</label>
                                    <textarea class="form-control" id="editMission" rows="3"><?= $data['misi']; ?></textarea>
                                </div>
                            </form>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="button" class="btn btn-primary" id="saveBtn">Simpan Perubahan</button>
                        </div>
                    </div>
                </div>
            </div>
            

            <div class="col-md-6" data-aos="fade-left">
                <div class="card border-0 shadow-lg bg-gradient" style="background: linear-gradient(135deg, #007bff 70%, #28a745 100%);">
                    <div class="card-body p-4 text-center">
                        <div class="position-relative mb-3">
                            <img src="https://placehold.co/600x400/007bff/ffffff?text=Struktur+Organisasi" class="img-fluid rounded-4 border border-3 border-white shadow" alt="Struktur Organisasi" style="max-height:320px; object-fit:cover;" id="organizational-structure-image">

                            <button class="btn btn-light btn-sm rounded-circle position-absolute bottom-0 end-0 translate-middle shadow-lg"
                                style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; z-index: 10;"
                                data-bs-toggle="tooltip" data-bs-placement="top" title="Ubah Gambar"
                                onclick="document.getElementById('image-upload-input').click();">
                                <i class="fas fa-camera text-primary"></i> </button>
                            <input type="file" id="image-upload-input" style="display: none;" accept="image/*">
                            <span class="position-absolute top-0 start-50 translate-middle badge rounded-pill bg-light text-primary shadow" style="font-size:1.1rem; letter-spacing:1px;">
                                <i class="fas fa-sitemap me-2"></i>Struktur Organisasi
                            </span>
                        </div>
                        <p class="fw-semibold text-white mb-0">Struktur Organisasi Kelurahan Sarijaya</p>
                    </div>
                </div>
            </div>
        </div>
        

        <h3 class="section-title mt-5 text-center" data-aos="zoom-in">
            <i class="fas fa-map-marked-alt me-2 text-primary"></i>Peta Wilayah Kelurahan Sarijaya
        </h3>
        <div class="d-flex justify-content-center align-items-center my-4">
            <div class="card shadow-lg border-0" style="max-width: 800px; width: 100%; background: linear-gradient(135deg, #f8fafc 80%, #e0f7fa 100%);">
                <div class="card-body p-0">
                    <div class="ratio ratio-16x9 rounded-4 overflow-hidden">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15932.231057623476!2d117.0793836!3d-0.4693394!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2df67b3fa697ed01%3A0x46bd8e1e44a2ef3d!2sSarijaya%2C%20Kec.%20Sanga-Sanga%2C%20Kabupaten%20Kutai%20Kartanegara%2C%20Kalimantan%20Timur!5e0!3m2!1sid!2sid!4v1720402557581!5m2!1sid!2sid"
                            style="border:0;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                    <div class="text-center py-3">
                        <span class="color-primary badge bg-gradient rounded-pill px-4 py-2 shadow-sm" style="background: linear-gradient(90deg, #007bff 60%, #28a745 100%); font-size: 1.1rem; color: black;">
                            <i class="fas fa-map-pin me-2" style="color:#dc3545;"></i>Peta Administrasi Kelurahan Sarijaya
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab Navigation -->
        <ul class="nav nav-pills nav-justified my-4 bg-white shadow-sm rounded-4" id="customTab" role="tablist" style="max-width: 600px; margin: 0 auto;">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="sda-tab" data-file="sda.html" type="button" role="tab">
                    <i class="fas fa-seedling me-2" style="color:#29DC52FF;"></i>Peta Sumber Daya Alam
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="sapras-tab" data-file="sapras.html" type="button" role="tab">
                    <i class="fas fa-building me-2"></i>Peta Sarana Prasarana
                </button>
            </li>
        </ul>

        <!-- Tab Content Container -->
        <div class="tab-content-container">
            <div id="tab-content-dinamis" class="tab-pane fade show active">
                <div class="loading-spinner">
                    <i class="fas fa-spinner text-primary"></i>
                    <p class="text-muted mt-2">Memuat konten...</p>
                </div>
            </div>
        </div>
        </div>
    </section>

    <section id="galeri" class="py-5 bg-light">
        <div class="container container-box">
            <h2 class="section-title text-center mb-5" data-aos="fade-up">Galeri Foto Kegiatan</h2>

            <div class="row mb-4 align-items-center">
                <div class="col-md-6 mb-3 mb-md-0" data-aos="fade-up" data-aos-delay="50">
                    <div class="input-group">
                        <!-- Tombol Buat Album Baru -->
                        <button class="btn btn-success rounded-pill me-2 shadow-sm"
                            type="button"
                            data-bs-toggle="modal"
                            data-bs-target="#createAlbumModal"
                            title="Buat Album Baru">
                            <i class="fas fa-plus me-1"></i> Album
                        </button>
                        <!-- Akhir Tombol Buat Album Baru -->

                        <input type="text" class="form-control rounded-pill" placeholder="Cari Album (misal: Gotong Royong)" id="gallery-search">
                        <button class="btn btn-primary rounded-pill ms-2" type="button" style="width: 50px;">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>

                <div class="col-md-6 text-md-end" data-aos="fade-up" data-aos-delay="150">
                    <span class="fw-bold me-2 d-none d-sm-inline">Filter:</span>
                    <div class="btn-group" role="group" aria-label="Filter Galeri">
                        <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill me-1" data-tag="semua">Semua</button>
                        <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill me-1" data-tag="rutin">Rutin</button>
                        <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill me-1" data-tag="edukasi">Edukasi</button>
                        <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill" data-tag="nasional">Nasional</button>
                    </div>
                </div>
            </div>
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4" id="gallery-albums">
                <div class="col album-item" data-aos="fade-up" data-tags="gotong-royong, rutin, kebersihan">
                    <div class="card h-100 shadow-sm border-0 position-relative">
                        <!-- Tombol Aksi di Sudut Kanan Atas Album -->
                        <div class="position-absolute top-0 end-0 m-2 z-3 d-flex gap-1">
                            <button class="btn btn-sm btn-light text-primary rounded-circle shadow-sm" title="Edit Album">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-light text-danger rounded-circle shadow-sm" title="Hapus Album">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                        <!-- End Tombol Aksi -->

                        <img src="https://placehold.co/400x250/FFD700/000000?text=Gotong+Royong" class="card-img-top" alt="Gotong Royong">
                        <div class="card-body text-center">
                            <h5 class="card-title">Gotong Royong</h5>
                            <p class="card-text">Warga rutin membersihkan lingkungan setiap bulan.</p>
                            <a href="galeri/gotong-royong.html" class="btn btn-outline-primary btn-sm rounded-pill">Lihat Album</a>
                        </div>
                    </div>
                </div>

                <div class="col album-item" data-aos="fade-up" data-aos-delay="100" data-tags="upacara, nasional, peringatan">
                    <div class="card h-100 shadow-sm border-0 position-relative">
                        <!-- Tombol Aksi di Sudut Kanan Atas Album -->
                        <div class="position-absolute top-0 end-0 m-2 z-3 d-flex gap-1">
                            <button class="btn btn-sm btn-light text-primary rounded-circle shadow-sm" title="Edit Album">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-light text-danger rounded-circle shadow-sm" title="Hapus Album">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                        <!-- End Tombol Aksi -->
                        <img src="https://placehold.co/400x250/8A2BE2/ffffff?text=Upacara+HUT+RI" class="card-img-top" alt="Upacara">
                        <div class="card-body text-center">
                            <h5 class="card-title">Upacara HUT RI</h5>
                            <p class="card-text">Warga antusias dalam peringatan kemerdekaan.</p>
                            <a href="galeri/upacara-hut-ri.html" class="btn btn-outline-primary btn-sm rounded-pill">Lihat Album</a>
                        </div>
                    </div>
                </div>

                <div class="col album-item" data-aos="fade-up" data-aos-delay="200" data-tags="penyuluhan, kesehatan, edukasi">
                    <div class="card h-100 shadow-sm border-0 position-relative">
                        <!-- Tombol Aksi di Sudut Kanan Atas Album -->
                        <div class="position-absolute top-0 end-0 m-2 z-3 d-flex gap-1">
                            <button class="btn btn-sm btn-light text-primary rounded-circle shadow-sm" title="Edit Album">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-light text-danger rounded-circle shadow-sm" title="Hapus Album">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                        <!-- End Tombol Aksi -->
                        <img src="https://placehold.co/400x250/20B2AA/ffffff?text=Penyuluhan+Kesehatan" class="card-img-top" alt="Penyuluhan">
                        <div class="card-body text-center">
                            <h5 class="card-title">Penyuluhan Kesehatan</h5>
                            <p class="card-text">Edukasi hidup sehat oleh petugas kesehatan.</p>
                            <a href="galeri/penyuluhan-kesehatan.html" class="btn btn-outline-primary btn-sm rounded-pill">Lihat Album</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5" data-aos="fade-up" data-aos-delay="300">
                <a href="galeri/index.html" class="btn btn-primary btn-lg rounded-pill shadow-sm px-5">
                    <i class="fas fa-images me-2"></i> Lihat Semua Galeri
                </a>
            </div>
        </div>
    </section>

    <!-- Modal Buat Album Baru -->
    <div class="modal fade" id="createAlbumModal" tabindex="-1" aria-labelledby="createAlbumModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="createAlbumModalLabel"><i class="fas fa-folder-plus me-2"></i>Buat Album Galeri Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="createAlbumForm" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="albumTitle" class="form-label">Nama Album / Judul Kegiatan</label>
                            <input type="text" class="form-control" id="albumTitle" name="title" placeholder="Contoh: Gotong Royong Bulanan" required>
                        </div>
                        <div class="mb-3">
                            <label for="albumDescription" class="form-label">Deskripsi Singkat</label>
                            <textarea class="form-control" id="albumDescription" name="description" rows="3" placeholder="Jelaskan secara singkat isi album ini..." required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="albumTags" class="form-label">Tags (Pisahkan dengan koma)</label>
                            <input type="text" class="form-control" id="albumTags" name="tags" placeholder="Contoh: rutin, kebersihan, lingkungan">
                            <div class="form-text">Gunakan tags untuk mempermudah pencarian dan filter.</div>
                        </div>
                        <div class="mb-3">
                            <label for="albumCoverImage" class="form-label">Gambar Sampul Album</label>
                            <input type="file" class="form-control" id="albumCoverImage" name="cover_image" accept="image/*" required>
                            <div class="form-text">Pilih file gambar yang akan digunakan sebagai sampul album.</div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success" form="createAlbumForm">Buat Album</button>
                </div>
            </div>
        </div>
    </div>
    <!-- End Modal Buat Album Baru -->

    <!-- Lembaga-lembaga -->
    <section id="lembaga" class="py-5">
        <div class="container container-box">
            <h2 class="section-title" data-aos="fade-up">Lembaga-lembaga di Kelurahan Sarijaya</h2>
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 justify-content-center">

                <!-- Posyandu -->
                <div class="col" data-aos="zoom-in">
                    <div class="card h-100 text-center">
                        <div class="card-body">
                            <i class="fas fa-child fa-3x text-info mb-3"></i>
                            <h5 class="card-title">Posyandu</h5>
                            <p class="card-text">Pusat pelayanan kesehatan ibu dan anak, imunisasi, serta penyuluhan gizi.</p>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="#" class="btn btn-info rounded-pill">Preview</a>
                                <a href="#" class="btn opacity-50 rounded-pill disabled" tabindex="-1" aria-disabled="true">Detail</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Keamanan -->
                <div class="col" data-aos="zoom-in" data-aos-delay="100">
                    <div class="card h-100 text-center">
                        <div class="card-body">
                            <i class="fas fa-shield-alt fa-3x text-warning mb-3"></i>
                            <h5 class="card-title">Keamanan</h5>
                            <p class="card-text">Menjaga ketertiban dan keamanan lingkungan kelurahan.</p>
                            <a href="#" class="btn btn-outline-warning rounded-pill">Detail</a>
                        </div>
                    </div>
                </div>


                <!-- Politik -->
                <!-- <div class="col" data-aos="zoom-in" data-aos-delay="200">
                    <div class="card h-100 text-center">
                        <div class="card-body">
                            <i class="fas fa-vote-yea fa-3x text-primary mb-3"></i>
                            <h5 class="card-title">Politik</h5>
                            <p class="card-text">Membantu partisipasi warga dalam demokrasi lokal & pemerintahan.</p>
                            <a href="#" class="btn btn-outline-primary rounded-pill">Detail</a>
                        </div>
                    </div>
                </div> -->

                <!-- Warga -->
                <!-- <div class="col" data-aos="zoom-in" data-aos-delay="300">
                    <div class="card h-100 text-center">
                        <div class="card-body">
                            <i class="fas fa-users fa-3x text-success mb-3"></i>
                            <h5 class="card-title">Warga</h5>
                            <p class="card-text">Wadah aspirasi & partisipasi masyarakat dalam pembangunan kelurahan.</p>
                            <a href="#" class="btn btn-outline-success rounded-pill">Detail</a>
                        </div>
                    </div>
                </div> -->

                <!-- Pendidikan -->
                <!-- <div class="col" data-aos="zoom-in" data-aos-delay="400">
                    <div class="card h-100 text-center">
                        <div class="card-body">
                            <i class="fas fa-book-open fa-3x text-danger mb-3"></i>
                            <h5 class="card-title">Pendidikan</h5>
                            <p class="card-text">Mendukung peningkatan kualitas pendidikan & literasi warga.</p>
                            <a href="#" class="btn btn-outline-danger rounded-pill">Detail</a>
                        </div>
                    </div>
                </div> -->

                <!-- Ekonomi -->
                <!-- <div class="col" data-aos="zoom-in" data-aos-delay="500">
                    <div class="card h-100 text-center">
                        <div class="card-body">
                            <i class="fas fa-hand-holding-usd fa-3x text-secondary mb-3"></i>
                            <h5 class="card-title">Ekonomi</h5>
                            <p class="card-text">Mendorong UMKM dan program ekonomi kreatif untuk kesejahteraan warga.</p>
                            <a href="#" class="btn btn-outline-secondary rounded-pill">Detail</a>
                        </div>
                    </div>
                </div> -->

            </div>
        </div>
    </section>

    <!-- Kontak -->
    <section id="kontak" class="py-5 bg-dark text-white text-center">
        <div class="container position-relative" data-aos="fade-up">

            <button class="btn btn-sm btn-outline-light position-absolute top-0 end-0 mt-2 me-2 shadow-sm"
                style="z-index: 10;"
                data-bs-toggle="modal"
                data-bs-target="#editContactModal"
                title="Edit Informasi Kontak">
                <i class="fas fa-edit me-1"></i> Edit
            </button>
            <h2 class="section-title text-white">Hubungi Kami</h2>
            <p class="lead text-white">Untuk informasi lebih lanjut, silakan hubungi:</p>

            <p class="text-white" id="contact-address"><i class="fas fa-map-marker-alt me-2"></i> Jl. Kelurahan Sarijaya No. 123</p>
            <p class="text-white" id="contact-phone"><i class="fas fa-phone me-2"></i> (021) 12345678</p>
            <p class="text-white" id="contact-email"><i class="fas fa-envelope me-2"></i> info@sarijaya.go.id</p>
        </div>

        <div class="modal fade" id="editContactModal" tabindex="-1" aria-labelledby="editContactModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title" id="editContactModalLabel"><i class="fas fa-edit me-2"></i>Edit Informasi Kontak</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="contactForm">
                            <div class="mb-3">
                                <label for="inputAddress" class="form-label">Alamat</label>
                                <input type="text" class="form-control" id="inputAddress" value="Jl. Kelurahan Sarijaya No. 123" required>
                            </div>
                            <div class="mb-3">
                                <label for="inputPhone" class="form-label">Nomor Telepon</label>
                                <input type="tel" class="form-control" id="inputPhone" value="(021) 12345678" required>
                            </div>
                            <div class="mb-3">
                                <label for="inputEmail" class="form-label">Alamat Email</label>
                                <input type="email" class="form-control" id="inputEmail" value="info@sarijaya.go.id" required>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-primary" onclick="saveContactChanges()">Simpan Perubahan</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kotak Saran -->
        <div class="container mt-5" data-aos="fade-up" data-aos-delay="100">
            <div class="card bg-gradient bg-opacity-75 border-0 shadow-lg mx-auto" style="max-width: 700px; background: linear-gradient(135deg, #007bff 60%, #28a745 100%);">
                <div class="card-body p-4">
                    <h4 class="text-white mb-4 text-center"><i class="fas fa-comment-dots me-2"></i>Kotak Saran</h4>
                    <form class="row g-3 justify-content-center text-start">
                        <div class="col-md-6">
                            <label for="nama" class="form-label text-white fw-semibold">Nama</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-0"><i class="fas fa-user text-primary"></i></span>
                                <input type="text" class="form-control rounded-end" id="nama" placeholder="Nama Anda">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label text-white fw-semibold">Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-0"><i class="fas fa-envelope text-success"></i></span>
                                <input type="email" class="form-control rounded-end" id="email" placeholder="email@contoh.com">
                            </div>
                        </div>
                        <div class="col-12">
                            <label for="pesan" class="form-label text-white fw-semibold">Pesan / Saran</label>
                            <textarea class="form-control rounded-3" id="pesan" rows="4" placeholder="Tulis saran Anda di sini..." style="resize:none"></textarea>
                        </div>
                        <div class="col-12 text-center">
                            <button type="submit" class="btn btn-light px-5 rounded-pill mt-3 shadow-sm">
                                <i class="fas fa-paper-plane me-2 text-primary"></i>Kirim
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>


    <!-- Back to Top -->
    <button id="backToTop" class="btn btn-primary rounded-circle shadow"
        style="position: fixed; bottom: 160px; right: 20px; width: 50px; height: 50px; display: none; z-index: 1049;">
        <i class="fas fa-arrow-up"></i>
    </button>
    <!-- Kotak Saran -->
    <div id="saranBtn" class="btn btn-success rounded-circle shadow-lg"
        style="position: fixed; bottom: 20px; right: 20px; width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; z-index: 1050;"
        data-bs-toggle="modal" data-bs-target="#saranModal">
        <i class="fas fa-comment-dots fs-4"></i>
    </div>
    <!-- Modal Kotak Saran -->
    <div class="modal fade" id="saranModal" tabindex="-1" aria-labelledby="saranModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="saranModalLabel"><i class="fas fa-inbox me-2"></i> Pesan Saran Pengunjung</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <!-- Daftar Pesan -->
                    <div class="list-group">
                        <!-- Contoh data statis, nanti diganti dengan loop PHP -->
                        <div class="list-group-item">
                            <h6 class="mb-1">Arif <small class="text-muted">20 Sept 2025</small></h6>
                            <p class="mb-1">Website ini sangat membantu warga. Terima kasih!</p>
                        </div>
                        <div class="list-group-item">
                            <h6 class="mb-1">Siti <small class="text-muted">21 Sept 2025</small></h6>
                            <p class="mb-1">Mungkin bisa ditambahkan fitur informasi beasiswa.</p>
                        </div>
                        <!-- dst... -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 Kelurahan Sarijaya. Hak Cipta Dilindungi.</p>
            <p>Dibuat dengan <i class="fas fa-heart text-danger"></i> oleh warga Sarijaya.</p>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        document.getElementById('saveBtn').addEventListener('click', function() {
            const deskripsi = document.getElementById('editDescription').value;
            const visi = document.getElementById('editVision').value;
            const misi = document.getElementById('editMission').value;

            fetch('pages/update_profil.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: `deskripsi=${encodeURIComponent(deskripsi)}&visi=${encodeURIComponent(visi)}&misi=${encodeURIComponent(misi)}`
                })
                .then(response => response.json())
                .then(result => {
                    if (result.status === 'success') {
                        // ✅ Tutup modal dengan cara resmi Bootstrap 5
                        const modalEl = document.getElementById('editContentModal');
                        const modalInstance = bootstrap.Modal.getInstance(modalEl);
                        if (modalInstance) {
                            modalInstance.hide();
                        }

                        // ✅ Hapus backdrop modal kalau masih tertinggal
                        const backdrop = document.querySelector('.modal-backdrop');
                        if (backdrop) backdrop.remove();
                        document.body.classList.remove('modal-open');
                        document.body.style.removeProperty('padding-right');

                        // ✅ Update konten halaman secara langsung
                        document.getElementById('kelurahan-description').innerHTML = deskripsi.replace(/\n/g, '<br>');
                        document.getElementById('kelurahan-vision').innerHTML = "<strong>Visi:</strong> " + visi.replace(/\n/g, '<br>');
                        document.getElementById('kelurahan-mission').innerHTML = "<strong>Misi:</strong> " + misi.replace(/\n/g, '<br>');

                        // ✅ Tampilkan notifikasi
                        const alertBox = document.createElement('div');
                        alertBox.className = 'alert alert-success alert-dismissible fade show position-fixed top-0 end-0 m-3 shadow';
                        alertBox.style.zIndex = "9999";
                        alertBox.innerHTML = `
                <strong>✅ Berhasil!</strong> Konten berhasil diperbarui.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
                        document.body.appendChild(alertBox);
                        setTimeout(() => alertBox.remove(), 3000);
                    } else {
                        alert('❌ Gagal menyimpan: ' + result.message);
                    }
                })
                .catch(err => {
                    alert('Terjadi kesalahan: ' + err);
                });
        });
    </script>




    <!-- Bootstrap Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- AOS JS -->
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>

    <!-- Script back to top -->
    <script>
        // Tombol back to top
        const backToTop = document.getElementById("backToTop");

        // Tampilkan tombol saat scroll > 200px
        window.addEventListener("scroll", () => {
            if (document.body.scrollTop > 200 || document.documentElement.scrollTop > 200) {
                backToTop.style.display = "flex";
                backToTop.style.alignItems = "center";
                backToTop.style.justifyContent = "center";
            } else {
                backToTop.style.display = "none";
            }
        });

        // Klik tombol → scroll ke atas
        backToTop.addEventListener("click", () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    </script>

    <!-- Script Modal Kotak Saran -->
    <script>

    </script>
    <!-- AOS Initialization -->
    <script>
        AOS.init({
            duration: 1000,
            once: true
        });
    </script>

    <!-- Tab Loading Script -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const tabButtons = document.querySelectorAll("#customTab .nav-link");
            const tabContent = document.getElementById("tab-content-dinamis");
            const sdaContent = `
        <div class="container py-5 text-center">
            <h1 class="map-title" style="color: #FF0000;">Peta Sumber Daya Alam Kelurahan Sarijaya</h1>
            <p class="map-description">
                Berikut adalah peta wilayah yang menunjukkan potensi sumber daya alam
                yang dimiliki oleh Kelurahan Sarijaya.
            </p>

            <!-- Peta -->
            <div class="map-container">
                <!-- Iframe Map -->
                <iframe
                    src="FixSelasa/index.html"
                    class="map-frame"
                    allowfullscreen
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                ></iframe>

                <!-- Legend -->
                <div class="legend-box">
                    <h5 class="fw-bold">Legenda Peta:</h5>
                    <div class="legend-item">
                        <div class="legend-color" style="background-color: #28a745"></div>
                        Hutan dan Lahan Hijau
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background-color: #ffc107"></div>
                        Perkebunan dan Pertanian
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background-color: #007bff"></div>
                        Perairan / Sungai
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background-color: #6f42c1"></div>
                        Tambang atau Potensi Mineral
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background-color: #dc3545"></div>
                        Daerah Terlindungi / Konservasi
                    </div>
                </div>
            </div>

            <!-- Deskripsi SDA -->
            <div class="mt-5">
                <h4 class="fw-bold">Deskripsi Sumber Daya Alam</h4>
                <p class="text-muted">
                    Kelurahan Sarijaya memiliki kekayaan sumber daya alam berupa lahan
                    pertanian subur, perairan sungai untuk perikanan rakyat, serta area
                    hutan lindung yang menjadi bagian konservasi lingkungan. Potensi ini
                    mendukung ketahanan pangan dan ekonomi warga.
                </p>
            </div>

            <!-- Statistik SDA -->
            <div class="row text-center mt-4">
                <div class="col-md-4">
                    <h5><i class="fas fa-tractor text-success"></i> 140 ha</h5>
                    <p class="text-muted">Lahan Pertanian</p>
                </div>
                <div class="col-md-4">
                    <h5><i class="fas fa-fish text-primary"></i> 20 ha</h5>
                    <p class="text-muted">Perairan & Tambak</p>
                </div>
                <div class="col-md-4">
                    <h5><i class="fas fa-tree text-success"></i> 60 ha</h5>
                    <p class="text-muted">Hutan Lindung</p>
                </div>
            </div>

            <!-- Download dan Maps -->
            <div class="mt-4">
                <a
                    href="assets/peta_sda_sarijaya.pdf"
                    class="btn btn-outline-secondary me-2"
                    download
                >
                    <i class="fas fa-download me-2"></i>Unduh Peta SDA (PDF)
                </a>
                <a
                    href="https://www.google.com/maps/place/Sarijaya"
                    target="_blank"
                    class="btn btn-primary"
                >
                    <i class="fas fa-location-arrow me-2"></i>Buka di Google Maps
                </a>
            </div>
        </div>
    `;

            const saprasContent = `
        <div class="container py-5 text-center">
            <h1 class="map-title" style="color: #FF0000;">Peta Sarana Prasarana Kelurahan Sarijaya</h1>
            <p class="map-description">
                Peta ini menampilkan lokasi fasilitas umum dan infrastruktur penting
                di wilayah Kelurahan Sarijaya.
            </p>

            <!-- Peta -->
            <div class="map-container">
                <!-- Iframe Map -->
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15932.231057623476!2d117.0793836!3d-0.4693394!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2df67b3fa697ed01%3A0x46bd8e1e44a2ef3d!2sSarijaya%2C%20Kec.%20Sanga-Sanga%2C%20Kabupaten%20Kutai%20Kartanegara%2C%20Kalimantan%20Timur!5e0!3m2!1sid!2sid!4v1720402557581!5m2!1sid!2sid"
                    class="map-frame"
                    allowfullscreen
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                ></iframe>

                <!-- Legend -->
                <div class="legend-box">
                    <h5 class="fw-bold">Legenda Peta:</h5>
                    <div class="legend-item">
                        <div class="legend-color" style="background-color: #dc3545"></div>
                        Kantor Kelurahan
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background-color: #28a745"></div>
                        Sekolah & Pendidikan
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background-color: #007bff"></div>
                        Fasilitas Kesehatan
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background-color: #ffc107"></div>
                        Tempat Ibadah
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background-color: #6f42c1"></div>
                        Fasilitas Olahraga
                    </div>
                </div>
            </div>

            <!-- Deskripsi Sapras -->
            <div class="mt-5">
                <h4 class="fw-bold">Deskripsi Sarana Prasarana</h4>
                <p class="text-muted">
                    Kelurahan Sarijaya dilengkapi dengan berbagai fasilitas pendukung
                    kehidupan masyarakat seperti sekolah, puskesmas, tempat ibadah,
                    dan fasilitas olahraga yang tersebar merata di seluruh wilayah.
                </p>
            </div>

            <!-- Statistik Sapras -->
            <div class="row text-center mt-4">
                <div class="col-md-3">
                    <h5><i class="fas fa-school text-success"></i> 5 unit</h5>
                    <p class="text-muted">Sekolah</p>
                </div>
                <div class="col-md-3">
                    <h5><i class="fas fa-hospital text-danger"></i> 2 unit</h5>
                    <p class="text-muted">Puskesmas</p>
                </div>
                <div class="col-md-3">
                    <h5><i class="fas fa-mosque text-primary"></i> 8 unit</h5>
                    <p class="text-muted">Tempat Ibadah</p>
                </div>
                <div class="col-md-3">
                    <h5><i class="fas fa-running text-warning"></i> 3 unit</h5>
                    <p class="text-muted">Lap. Olahraga</p>
                </div>
            </div>

            <!-- Download dan Maps -->
            <div class="mt-4">
                <a
                    href="assets/peta_sapras_sarijaya.pdf"
                    class="btn btn-outline-secondary me-2"
                    download
                >
                    <i class="fas fa-download me-2"></i>Unduh Peta Sapras (PDF)
                </a>
                <a
                    href="https://www.google.com/maps/place/Sarijaya"
                    target="_blank"
                    class="btn btn-primary"
                >
                    <i class="fas fa-location-arrow me-2"></i>Buka di Google Maps
                </a>
            </div>
        </div>
    `;

            function showLoading() {
                tabContent.innerHTML = `
            <div class="loading-spinner">
                <i class="fas fa-spinner text-primary"></i>
                <p class="text-muted mt-2">Memuat konten...</p>
            </div>
        `;
            }

            function loadContentFromVariable(contentType, button) {
                showLoading();

                // Simulasi delay loading
                setTimeout(() => {
                    let content = '';

                    if (contentType === 'sda') {
                        content = sdaContent;
                    } else if (contentType === 'sapras') {
                        content = saprasContent;
                    }

                    tabContent.innerHTML = content;
                    button.dataset.loaded = "true";

                    // Smooth animation
                    tabContent.style.opacity = "0";
                    setTimeout(() => {
                        tabContent.style.transition = "opacity 0.3s ease-in-out";
                        tabContent.style.opacity = "1";
                    }, 100);
                }, 500);
            }

            function tryLoadFromFile(file, button, fallbackType) {
                showLoading();

                fetch(file)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }
                        return response.text();
                    })
                    .then(data => {
                        tabContent.innerHTML = data;
                        button.dataset.loaded = "true";

                        tabContent.style.opacity = "0";
                        setTimeout(() => {
                            tabContent.style.transition = "opacity 0.3s ease-in-out";
                            tabContent.style.opacity = "1";
                        }, 100);
                    })
                    .catch(err => {
                        console.log('File tidak ditemukan, menggunakan konten internal:', err);
                        loadContentFromVariable(fallbackType, button);
                    });
            }

            // Event click untuk setiap tab
            tabButtons.forEach((btn) => {
                btn.addEventListener("click", function(e) {
                    e.preventDefault();

                    // Update active states
                    tabButtons.forEach((b) => b.classList.remove("active"));
                    this.classList.add("active");

                    // Tentukan jenis konten berdasarkan ID
                    const tabId = this.id;
                    const file = this.getAttribute("data-file");

                    if (tabId === 'sda-tab') {
                        tryLoadFromFile(file, this, 'sda');
                    } else if (tabId === 'sapras-tab') {
                        tryLoadFromFile(file, this, 'sapras');
                    }
                });
            });

            // Load default tab content (SDA) on page load
            if (tabButtons.length > 0) {
                const firstBtn = tabButtons[0];
                loadContentFromVariable('sda', firstBtn);
            }
        });
    </script>

    <!-- Lightbox JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>