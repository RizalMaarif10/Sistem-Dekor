<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/x-icon" href="{{ asset('asset/letsgo.png') }}" />
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Eval Sanggar</title>
  <meta name="theme-color" content="#000000" />

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>

  <style>
    :root{
      --brand:#ffc107;
      --ink:#0b1320;
      --ink-2:#111827;
      --muted:#6b7280;
      --bg:#0b0b0b;
      --card-bg:#0f0f10;
      --ring:rgba(255,193,7,.35);
      /* FONT STANDAR SISTEM (tanpa webfont) */
      --font-sans: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue",
                   Arial, "Noto Sans", sans-serif, "Apple Color Emoji",
                   "Segoe UI Emoji", "Segoe UI Symbol";
    }

    /* Pakai font standar untuk SEMUA elemen teks */
    html, body, button, input, select, textarea,
    .btn, .navbar, .dropdown-menu, .card, .modal,
    h1, h2, h3, h4, h5, h6, p, a, small, span, label {
      font-family: var(--font-sans);
    }
    html, body{
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }

    /* --- Global polish --- */
    .section-title{ font-weight:800; letter-spacing:.3px; }
    .lead-muted{ color:var(--muted); }
    .text-ink{ color:var(--ink-2); }

    /* Navbar hover/active */
    .navbar-dark .nav-link{
      transition: color .2s ease, background-color .2s ease;
      border-radius:.45rem;
    }
    .navbar-dark .nav-link:hover,
    .dropdown-item:hover{
      color:var(--brand) !important;
      background-color:#000 !important;
    }

    /* Hero */
    .hero{
      position:relative; min-height:72vh; display:grid; place-items:center; overflow:hidden;
      background:linear-gradient(rgba(0,0,0,.7), rgba(0,0,0,.75)), url('asset/background.jpeg') center/cover no-repeat;
    }
    .hero::before,.hero::after{
      content:""; position:absolute; width:420px; height:420px; border-radius:50%;
      filter:blur(60px); opacity:.35; pointer-events:none;
    }
    .hero::before{ background:radial-gradient(circle at center, rgba(255,193,7,.35), transparent 65%); top:-120px; left:-120px; }
    .hero::after{ background:radial-gradient(circle at center, rgba(255,255,255,.18), transparent 65%); bottom:-140px; right:-140px; }
    .hero h1{ text-shadow:0 6px 30px rgba(0,0,0,.65); }
    .hero-sub{ color:#fef3c7; }

    /* Cards */
    .card-dark{
      background:linear-gradient(180deg,#0f0f10,#0b0b0b);
      border:2px solid rgba(255,193,7,.35);
      border-radius:1rem; overflow:hidden;
      transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
    }
    .card-dark:hover{
      transform:translateY(-6px);
      box-shadow:0 14px 40px rgba(0,0,0,.45);
      border-color:rgba(255,193,7,.55);
    }

    .btn-brand{
      --bs-btn-color: var(--brand);
      --bs-btn-border-color: var(--brand);
      --bs-btn-hover-bg: var(--brand);
      --bs-btn-hover-border-color: var(--brand);
      --bs-btn-hover-color: #000;
      font-weight:700;
    }
    .btn-outline-brand{
      --bs-btn-color: var(--brand);
      --bs-btn-border-color: var(--brand);
      --bs-btn-hover-bg: var(--brand);
      --bs-btn-hover-border-color: var(--brand);
      --bs-btn-hover-color: #000;
      font-weight:700;
    }

    /* Image ratios */
    .ratio-cover img{ object-fit:cover; }

    /* Light section background */
    .bg-ornate{
      background: linear-gradient(to right, rgba(255,223,186,.65), rgba(255,255,255,.92)), url('asset/back1.jpg');
      background-size:cover; background-position:center;
    }

    /* Utilities */
    .max-w-2{ max-width:720px; }

    /* Reveal on scroll */
    .reveal{ opacity:0; transform:translateY(14px); transition:opacity .5s ease, transform .6s ease; }
    .reveal.show{ opacity:1; transform:none; }

    /* Back to top */
    #toTop{ position:fixed; right:18px; bottom:18px; display:none; z-index:1040; }
  </style>
</head>

<body class="bg-black text-light">
  @include('layout.navbar')

  <!-- HERO -->
  <section class="hero text-center">
    <div class="container py-5">
      <div class="row justify-content-center">
        <div class="col-xl-8 col-lg-9">
          <span class="badge rounded-pill text-bg-warning mb-3 fw-semibold">Sanggar Rias & Dekorasi</span>
          <h1 class="display-5 fw-bold text-warning">Selamat Datang di Eval Sanggar & Dekorasi</h1>
          <p class="hero-sub lead mt-3">Paket pernikahan & rias pengantin dengan harga bersahabat, kualitas terbaik, dan layanan profesional.</p>
          <div class="d-flex gap-3 justify-content-center mt-4">
            <a class="btn btn-brand px-4 py-2" href="{{ route('produk.dekorasi') }}">Lihat Produk</a>
            <a class="btn btn-outline-brand px-4 py-2" href="{{ route('produk.rias') }}">Rias Pengantin</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- PRODUK KAMI -->
  <section class="py-5" style="background:#0a0a0a;">
    <div class="container">
      <div class="text-center">
        <h2 class="section-title display-6 fw-bold text-warning">Produk Kami</h2>
        <p class="lead max-w-2 mx-auto">Beragam paket dekorasi dan rias pengantin untuk setiap kebutuhan acara spesial Anda.</p>
      </div>

      <div class="row g-4 mt-1 justify-content-center">
        <!-- Kartu Dekorasi -->
        <div class="col-12 col-md-6 col-lg-5">
          <div class="card card-dark h-100">
            <div class="ratio ratio-16x9 ratio-cover">
              <img src="asset/dekor.jpg" class="w-100 h-100" alt="Contoh Dekorasi Pernikahan" loading="lazy">
            </div>
            <div class="card-body d-grid gap-2">
              <h3 class="h5 mb-1 text-warning text-center fw-bold">Dekorasi</h3>
              <p class="text-white mb-2 text-center">Konsep modern, elegan, hingga tradisional kami wujudkan sesuai impian.</p>
              <a href="{{ route('produk.dekorasi') }}" class="btn btn-outline-brand w-100 py-2">Lihat Paket Dekorasi</a>
            </div>
          </div>
        </div>

        <!-- Kartu Rias -->
        <div class="col-12 col-md-6 col-lg-5">
          <div class="card card-dark h-100">
            <div class="ratio ratio-16x9 ratio-cover">
              <img src="asset/rias.jpg" class="w-100 h-100" alt="Contoh Rias Pengantin" loading="lazy">
            </div>
            <div class="card-body d-grid gap-2">
              <h3 class="h5 mb-1 text-warning text-center fw-bold">Rias Pengantin</h3>
              <p class="text-white mb-2 text-center">Tim MUA berpengalaman untuk berbagai adat dan tema, hasil rapi &amp; tahan lama.</p>
              <a href="{{ route('produk.rias') }}" class="btn btn-outline-brand w-100 py-2">Lihat Paket Rias</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- LOKASI -->
  <section class="bg-ornate py-5 text-ink">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-lg-6 order-lg-1 order-2">
          <h2 class="display-6 fw-bold text-center text-warning py-2 px-3 border border-2 border-dark rounded shadow-sm bg-dark">Lokasi</h2>
          <div class="p-3 p-md-4 rounded-4 bg-white mt-3 shadow reveal">
            <p class="mb-2">Sanggar Rias &amp; Dekorasi Eval berlokasi di <strong>Dusun VIII, Cangkrepkidul, Kabupaten Purworejo, Jawa Tengah</strong>. Akses mudah dan siap melayani kebutuhan dekorasi serta rias untuk momen spesial Anda.</p>
            <p class="mb-0">Hubungi kami untuk konsultasi paket terbaik. Kami siap bantu wujudkan pernikahan impian Anda. 😊✨</p>
            <div class="d-flex gap-2 mt-3">
              <a class="btn btn-outline-dark btn-sm" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&query=Sanggar+Rias+Eval+Purworejo">Lihat di Google Maps</a>
              <a class="btn btn-outline-dark btn-sm" href="{{ route('produk.dekorasi') }}">Jelajahi Produk</a>
            </div>
          </div>
        </div>
        <div class="col-lg-6 order-lg-2 order-1 text-center">
          <div class="rounded-4 border border-2 border-dark shadow overflow-hidden reveal">
            <img src="asset/dekor.jpg" class="img-fluid" alt="Dekorasi Eval Sanggar" loading="lazy">
          </div>
        </div>
      </div>
    </div>
  </section>

  @include('layout.footer')

  <!-- Bootstrap JS (untuk navbar dropdown/toggler) -->


  <script>
    // Tiny reveal on scroll
    const io = new IntersectionObserver((entries) => {
      entries.forEach(e => e.target.classList.toggle('show', e.isIntersecting));
    }, { threshold: .12 });
    document.querySelectorAll('.reveal').forEach(el => io.observe(el));

    // Back to top
    const toTop = document.getElementById('toTop');
    if (toTop){
      window.addEventListener('scroll', () => {
        toTop.style.display = window.scrollY > 600 ? 'inline-flex' : 'none';
      });
      toTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    }
  </script>
</body>
</html>
