<!-- Main Content -->
<div class="container-fluid p-4">
<div class="welcome-section text-center py-2 bg-black position-relative rounded-4 shadow-sm mb-2">
    <div class="position-absolute w-100 h-100 bg-pattern rounded-4 "></div>
    <div class="position-relative z-2">
        <h2 class="fw-bold text-warning display-4 animate-scale-in">Halo, Admin!</h2>
        <p class="text-white fs-5 mt-2">Selamat datang di halaman dashboard. Kelola data dan layanan dengan mudah.</p>
        <a href="{{ route('tambahrias') }}" class="btn btn-warning  btn-lg mt-3 animate-hover">
            <i class="fas fa-tachometer-alt"></i> Mulai Kelola
        </a>
    </div>
</div>

    <div class="row">
        <!-- Card untuk Total Pesan -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card shadow-lg p-3 bg-gradient-warning text-white text-center h-100 rounded-4 d-flex flex-column justify-content-between">
                <div class="d-flex flex-column align-items-center">
                    <h5 class="fw-bold mb-2">Total Pesan</h5>
                    <h2 class="fw-bold display-4">{{ $totalPesan }}</h2>
                </div>
                <a href="{{ route('hubungikami') }}" class="btn btn-dark btn-card mt-3 align-self-center">
                    <i class="fas fa-envelope fa-lg"></i> Lihat Pesan
                </a>
            </div>
        </div>

        <!-- Card untuk Total Produk Rias -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card shadow-lg p-3 bg-gradient-primary text-white text-center h-100 rounded-4 d-flex flex-column justify-content-between">
                <div class="d-flex flex-column align-items-center">
                    <h5 class="fw-bold mb-2">Total Produk Rias</h5>
                    <h2 class="fw-bold display-4">{{ $totalProdukRias }}</h2>
                </div>
                <a href="{{ route('tambahrias') }}" class="btn btn-dark btn-card mt-3 align-self-center">
                    <i class="fas fa-paint-brush fa-lg"></i> Kelola Rias
                </a>
            </div>
        </div>

        <!-- Card untuk Total Produk Dekorasi -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card shadow-lg p-3 bg-gradient-success text-white text-center h-100 rounded-4 d-flex flex-column justify-content-between">
                <div class="d-flex flex-column align-items-center">
                    <h5 class="fw-bold mb-2">Total Produk Dekorasi</h5>
                    <h2 class="fw-bold display-4">{{ $totalProdukDekorasi }}</h2>
                </div>
                <a href="{{ route('tambahdekor') }}" class="btn btn-dark btn-card mt-3 align-self-center">
                    <i class="fas fa-couch fa-lg"></i> Kelola Dekorasi
                </a>
            </div>
        </div>

        <!-- Card untuk Galeri -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card shadow-lg p-3 bg-gradient-info text-white text-center h-100 rounded-4 d-flex flex-column justify-content-between">
                <div class="d-flex flex-column align-items-center">
                    <h5 class="fw-bold mb-2">Total Galeri</h5>
                    <h2 class="fw-bold display-4">{{ $totalGaleri }}</h2>
                </div>
                <a href="{{ route('tambahgaleri') }}" class="btn btn-dark btn-card mt-3 align-self-center">
                    <i class="fas fa-images fa-lg"></i> Kelola Galeri
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-card:hover {
        transform: translateY(-5px);
        transition: all 0.3s ease-in-out;
    }

    .btn-card {
        font-size: 1rem;
        padding: 10px 20px;
    }

    .bg-gradient-warning {
        background: linear-gradient(135deg, #f6c343, #e89e00);
    }

    .bg-gradient-primary {
        background: linear-gradient(135deg, #007bff, #0056b3);
    }

    .bg-gradient-success {
        background: linear-gradient(135deg, #28a745, #1c7430);
    }

    .bg-gradient-info {
        background: linear-gradient(135deg, #17a2b8, #0f6674);
    }

    .card {
        min-height: 220px; /* Agar semua card memiliki tinggi seragam */
    }

    h2.display-4 {
        font-size: 2.5rem; /* Agar angka tampil lebih besar */
    }
    .welcome-section {
        overflow: hidden;
    }

    .bg-pattern {
        background: url('https://www.toptal.com/designers/subtlepatterns/patterns/geometry2.png');
        opacity: 0.2;
        z-index: 1;
    }

    .animate-scale-in {
        animation: scale-in 1.2s ease-in-out forwards;
        opacity: 0;
    }

    .animate-hover {
        animation: hover-animation 2s infinite alternate ease-in-out;
    }

    @keyframes scale-in {
        0% {
            transform: scale(0.8);
            opacity: 0;
        }
        100% {
            transform: scale(1);
            opacity: 1;
        }
    }

    @keyframes hover-animation {
        from {
            transform: translateY(0);
        }
        to {
            transform: translateY(-5px);
        }
    }

    .btn-primary {
        padding: 12px 30px;
        font-size: 1.1rem;
    }

    .rounded-4 {
        border-radius: 1.5rem;
    }

    .shadow-sm {
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
</style>
