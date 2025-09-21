<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/x-icon" href="{{ asset('asset/letsgo.png') }}" />
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Eval Sanggar</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Bootstrap Icons (untuk ikon bi bi-...) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet"/>

  <style>
    :root{
      --brand:#ffc107;
      --brand-soft:#ffe07a;
      --ink:#111;
    }

    /* Hover navbar */
    .nav-link:hover{ color: var(--brand) !important; background-color:#000 !important; }
    .dropdown-item:hover{ color: var(--brand) !important; background-color:#000 !important; }

    /* Tombol */
    .btn-warning{ background-color: var(--brand); border: none; font-weight: 800; }
    .btn-warning:hover{ background-color:#e0a800; }
    .btn-dark{ background:#000 !important; color: var(--brand) !important; }

    /* ====== Kartu Booking ====== */
    .card-booking{
      background: linear-gradient(180deg,#121416,#0b0c0e);
      color:#e8e8e8;
      border:1px solid rgba(255,193,7,.25);
      border-radius:16px;
      overflow:hidden;
      box-shadow:0 6px 18px rgba(0,0,0,.35);
      transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
      height:100%;
    }
    .card-booking:hover{
      transform: translateY(-6px);
      box-shadow:0 16px 36px rgba(0,0,0,.45);
      border-color: rgba(255,193,7,.45);
    }

    .booking-header{
      background: linear-gradient(90deg, var(--brand), var(--brand-soft));
      color:#111;
      font-weight:800;
      letter-spacing:.3px;
      display:flex; align-items:center; justify-content:space-between;
      padding:.75rem 1rem;
    }
    .badge-date{
      background:#111; color:var(--brand);
      border:1px solid rgba(255,193,7,.45);
      border-radius:999px; font-weight:800;
      padding:.3rem .6rem;
    }

    .card-booking .card-body{ padding:1rem 1rem 0.25rem; }
    .card-booking .card-title{
      font-weight:800; letter-spacing:.3px;
      margin-bottom:.6rem; color:var(--brand);
    }

    /* Baris detail dengan ikon */
    .booking-li{
      display:flex; align-items:flex-start; gap:.65rem;
      padding:.35rem 0;
    }
    .booking-li .icon{
      width:34px; height:34px; flex:0 0 34px;
      display:inline-flex; align-items:center; justify-content:center;
      border-radius:10px;
      background: rgba(255,193,7,.12);
      color: var(--brand);
      border:1px solid rgba(255,193,7,.28);
      font-size:1rem;
    }
    .card-booking .card-footer{
      background:#0a0a0a; color:#bbb; border-top:1px solid rgba(255,193,7,.18);
      padding:.6rem 1rem;
    }

    /* Empty state cantik */
    .empty-state{
      background: linear-gradient(180deg,#121416,#0b0c0e);
      color:#e8e8e8;
      border:1px solid rgba(255,193,7,.25);
      border-radius:16px;
      box-shadow:0 6px 18px rgba(0,0,0,.35);
      padding:2rem;
    }
  </style>
</head>

<body class="bg-black text-light">
  @include('layout.navbar')

  <section class="container-fluid py-5"
           style="background:
             linear-gradient(rgba(0,0,0,.45),rgba(0,0,0,.45)),
             url('{{ asset('asset/back1.jpg') }}') center/cover no-repeat; min-height: 78vh;">
    <div class="text-center mb-4">
      <h2 class="fw-bold text-warning d-inline-block px-4 py-2 rounded"
          style="background-color:#000; border-bottom:4px solid var(--brand);">
        Daftar Booking
      </h2>
    </div>

    @if ($bookings->isEmpty())
      <div class="container">
        <div class="empty-state text-center mx-auto">
          <div class="display-6 mb-2"><i class="bi bi-calendar2-x text-warning"></i></div>
          <h5 class="fw-bold text-warning mb-1">Belum ada booking</h5>
          <p class="mb-0">Saat ini belum ada data untuk ditampilkan.</p>
        </div>
      </div>
    @else
      <div class="row g-4 justify-content-center px-2 px-md-3">
        @foreach ($bookings as $booking)
          <div class="col-md-6 col-lg-4 d-flex">
            <div class="card-booking w-100">
              <!-- Header -->
              <div class="booking-header">
                <span>Booking #{{ $booking->id }}</span>
                <span class="badge-date">
                  <i class="bi bi-calendar2-week me-1"></i>
                  {{ \Carbon\Carbon::parse($booking->tanggal_acara)->format('d M Y') }}
                </span>
              </div>

              <!-- Body -->
              <div class="card-body">
                <h5 class="card-title">
                  <i class="bi bi-person-circle me-2"></i>{{ $booking->nama }}
                </h5>
                <ul class="list-unstyled mb-0">
                  <li class="booking-li">
                    <span class="icon"><i class="bi bi-geo-alt"></i></span>
                    <div><strong>Alamat:</strong> {{ $booking->alamat }}</div>
                  </li>
                  <li class="booking-li">
                    <span class="icon"><i class="bi bi-flower1"></i></span>
                    <div><strong>Paket Dekorasi:</strong> {{ $booking->produkdekor ? $booking->produkdekor->judul_produk : '-' }}</div>
                  </li>
                  <li class="booking-li">
                    <span class="icon"><i class="bi bi-brush"></i></span>
                    <div><strong>Paket Rias:</strong> {{ $booking->produkrias ? $booking->produkrias->judul_produk : '-' }}</div>
                  </li>
                </ul>
              </div>

              <!-- Footer -->
              <div class="card-footer text-end small">
                <span class="text-warning fw-semibold">Eval Sanggar</span>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </section>

  @include('layout.footer')

  <!-- Bootstrap JS (dropdown/toggler) -->

</body>
</html>
