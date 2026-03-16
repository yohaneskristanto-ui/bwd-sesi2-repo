<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Streaming Musik Anak Bangsa - Platform Musik Indonesia Terbaik">
    <title>IndoMusic - Player Mode</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #0f0f0f; 
            color: #ffffff;
            padding-bottom: 100px; /* Ruang agar konten tidak tertutup Player Bar */
        }

        /* Hero Section */
        .hero-music {
            background: linear-gradient(rgba(0,0,0,0.7), #0f0f0f), url('https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?q=80&w=2070');
            background-size: cover;
            background-position: center;
            padding: 80px 0;
        }

        /* Album Card */
        .album-card {
            background: #181818;
            border: none;
            border-radius: 12px;
            transition: 0.3s;
            cursor: pointer;
        }
        .album-card:hover {
            background: #282828;
            transform: translateY(-8px);
        }
        .album-img {
            width: 100%;
            aspect-ratio: 1/1;
            object-fit: cover;
            border-radius: 8px;
        }

        /* Floating Player Bar */
        .music-player-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 90px;
            background: rgba(18, 18, 18, 0.95);
            backdrop-filter: blur(10px);
            border-top: 1px solid #333;
            z-index: 1050;
            display: flex;
            align-items: center;
            padding: 0 20px;
        }

        .progress-container {
            width: 100%;
            height: 4px;
            background: #4f4f4f;
            border-radius: 2px;
            position: absolute;
            top: 0;
            left: 0;
            cursor: pointer;
        }
        .progress-bar-fill {
            width: 35%; /* Simulasi progres lagu */
            height: 100%;
            background: #0d6efd;
        }

        .song-item:hover {
            background: rgba(255,255,255,0.05);
            cursor: pointer;
        }

        /* Animasi Spin untuk Logo */
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .fa-compact-disc {
            animation: spin 3s linear infinite;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-black sticky-top border-bottom border-dark">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="#"><i class="fa-solid fa-compact-disc me-2"></i>INDO.MUSIC</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="#">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Eksplorasi</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Koleksi</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="hero-music text-center">
        <div class="container">
            <h1 class="display-4 fw-bold">Dengarkan Tanpa Batas</h1>
            <p class="text-secondary">Nikmati kualitas audio Hi-Fi dari musisi kebanggaan Indonesia.</p>
            <button class="btn btn-primary rounded-pill px-4 mt-2 fw-bold">PUTAR SEKARANG</button>
        </div>
    </header>

    <main class="container my-5">
        
        <section class="mb-5">
            <h3 class="fw-bold mb-4">Album Untukmu</h3>
            <div class="row g-4">
                <div class="col-6 col-md-3">
                    <div class="card album-card p-3">
                        <img src="https://picsum.photos/300/300?random=11" class="album-img mb-3">
                        <h6 class="mb-1 text-truncate">Lathi Era</h6>
                        <p class="text-muted small mb-0">Weird Genius</p>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card album-card p-3">
                        <img src="https://picsum.photos/300/300?random=12" class="album-img mb-3">
                        <h6 class="mb-1 text-truncate">Manusia</h6>
                        <p class="text-muted small mb-0">Tulus</p>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card album-card p-3">
                        <img src="https://picsum.photos/300/300?random=13" class="album-img mb-3">
                        <h6 class="mb-1 text-truncate">Tutur Batin</h6>
                        <p class="text-muted small mb-0">Yura Yunita</p>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card album-card p-3">
                        <img src="https://picsum.photos/300/300?random=14" class="album-img mb-3">
                        <h6 class="mb-1 text-truncate">Fabula</h6>
                        <p class="text-muted small mb-0">Mahalini</p>
                    </div>
                </div>
            </div>
        </section>

        <section>
            <h3 class="fw-bold mb-4">Lagu Sedang Tren</h3>
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle">
                    <thead>
                        <tr class="text-muted border-secondary">
                            <th scope="col">#</th>
                            <th scope="col">Judul</th>
                            <th scope="col">Album</th>
                            <th scope="col"><i class="fa-regular fa-clock"></i></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="song-item">
                            <td>1</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="https://picsum.photos/40/40?random=1" class="rounded me-3">
                                    <div>
                                        <div class="fw-bold text-white">Sial</div>
                                        <div class="small text-muted">Mahalini</div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-muted">Fabula</td>
                            <td class="text-muted">04:03</td>
                        </tr>
                        <tr class="song-item text-primary"> <td><i class="fa-solid fa-volume-high"></i></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="https://picsum.photos/40/40?random=2" class="rounded me-3 border border-primary">
                                    <div>
                                        <div class="fw-bold">Komang</div>
                                        <div class="small opacity-75">Raim Laode</div>
                                    </div>
                                </div>
                            </td>
                            <td class="opacity-75">Single</td>
                            <td class="opacity-75">03:42</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <div class="music-player-bar">
        <div class="progress-container">
            <div class="progress-bar-fill"></div>
        </div>

        <div class="container-fluid d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center d-none d-md-flex" style="width: 30%;">
                <img src="https://picsum.photos/40/40?random=2" class="rounded me-3 shadow">
                <div>
                    <h6 class="mb-0 text-white small fw-bold">Komang</h6>
                    <p class="mb-0 text-muted" style="font-size: 11px;">Raim Laode</p>
                </div>
                <i class="fa-regular fa-heart ms-3 text-muted"></i>
            </div>

            <div class="text-center" style="width: 40%;">
                <div class="d-flex align-items-center justify-content-center gap-4">
                    <button class="btn btn-link text-muted p-0"><i class="fa-solid fa-shuffle"></i></button>
                    <button class="btn btn-link text-white p-0"><i class="fa-solid fa-backward-step fa-lg"></i></button>
                    <button class="btn btn-primary rounded-circle d-flex align-items-center justify-content-center shadow" style="width: 45px; height: 45px;">
                        <i class="fa-solid fa-pause fa-lg"></i>
                    </button>
                    <button class="btn btn-link text-white p-0"><i class="fa-solid fa-forward-step fa-lg"></i></button>
                    <button class="btn btn-link text-muted p-0"><i class="fa-solid fa-repeat"></i></button>
                </div>
            </div>

            <div class="d-flex align-items-center justify-content-end d-none d-md-flex" style="width: 30%;">
                <i class="fa-solid fa-list-ul me-3 text-muted"></i>
                <i class="fa-solid fa-volume-high me-2 text-muted"></i>
                <input type="range" class="form-range" style="width: 100px;">
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>