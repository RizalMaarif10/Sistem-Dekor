<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/x-icon" href="{{ asset('asset/letsgo.png') }}" />
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Eval Sanggar</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>

  <style>
    .nav-link:hover{color:gold!important;background:#000!important}
    .dropdown-item:hover{color:gold!important;background:#000!important}

    /* Segmented control (tombol kategori) */
    .category-switch{
      display:inline-flex; gap:.25rem; padding:.25rem;
      border:1px solid #ffc107; border-radius:999px; background:#0b0b0b;
      box-shadow: inset 0 0 0 2px rgba(255,193,7,.1);
    }
    .seg-btn{
      appearance:none; border:0; background:transparent; color:#ffc107; font-weight:700;
      padding:.55rem 1.2rem; border-radius:999px; display:inline-flex; align-items:center; gap:.5rem;
      transition:all .2s ease; cursor:pointer; line-height:1;
    }
    .seg-btn:hover{transform:translateY(-1px);filter:brightness(1.05)}
    .seg-btn:focus-visible{outline:2px solid #ffc107; outline-offset:2px; border-radius:999px}
    .seg-btn .count{font-size:.75rem; padding:.15rem .5rem; border:1px solid currentColor; border-radius:999px; opacity:.85}
    .seg-btn.active{background:#ffc107; color:#111; box-shadow:0 .5rem 1rem rgba(255,193,7,.25)}
    .seg-btn.active .count{background:#111; color:#ffc107; border-color:#111; opacity:1}

    /* Kartu gambar */
    .doc-card{border:2px solid #ffc107}

    /* Rasio gambar */
    .ratio-cover img{object-fit:cover; width:100%; height:100%}
    .ratio-portrait-4x5{ --bs-aspect-ratio: 125%; }   /* 4:5 untuk Rias */
  </style>
</head>

<body>
  @include('layout.navbar')

  <section class="container-fluid py-5"
           style="background:
             linear-gradient(rgba(0,0,0,.45),rgba(0,0,0,.45)),
             url('{{ asset('asset/back1.jpg') }}') center/cover no-repeat; min-height: 78vh;">
    <div class="text-center mb-4">
      <h2 class="fw-bold text-warning d-inline-block px-4 py-2 rounded"
          style="background:#000;border-bottom:4px solid #ffc107;">
        Dokumentasi
      </h2>
    </div>

    <!-- Tombol kategori (segmented) -->
    <div class="text-center mb-4">
      <div class="category-switch" role="tablist" aria-label="Pilih kategori dokumentasi">
        <button type="button" class="seg-btn active"
                role="tab" aria-selected="true" aria-controls="dekorasi"
                onclick="showCategory('dekorasi', this)">
          <i class="fa-solid fa-archway"></i>
          Dekorasi
          <span class="count">{{ $dekorasi->count() }}</span>
        </button>

        <button type="button" class="seg-btn"
                role="tab" aria-selected="false" aria-controls="rias"
                onclick="showCategory('rias', this)">
          <i class="fa-solid fa-brush"></i>
          Rias
          <span class="count">{{ $rias->count() }}</span>
        </button>
      </div>
    </div>

    <div class="container">
      <!-- Grid Dekorasi (RASIO 16:9) -->
      <div id="dekorasi" class="row g-4 justify-content-center" role="tabpanel">
        @foreach ($dekorasi as $item)
          <div class="col-md-4">
            <div class="doc-card p-2 rounded shadow-lg bg-white">
              <div class="ratio ratio-16x9 ratio-cover">
                <img src="{{ asset('storage/' . $item->gambar) }}"
                     class="img-fluid rounded w-100"
                     loading="lazy" decoding="async"
                     alt="{{ $item->judul }}">
              </div>
            </div>
          </div>
        @endforeach
      </div>

      <!-- Grid Rias (RASIO 4:5) -->
      <div id="rias" class="row g-4 justify-content-center d-none" role="tabpanel">
        @foreach ($rias as $item)
          <div class="col-md-4">
            <div class="doc-card p-2 rounded shadow-lg bg-white">
              <div class="ratio ratio-portrait-4x5 ratio-cover">
                <img src="{{ asset('storage/' . $item->gambar) }}"
                     class="img-fluid rounded w-100"
                     loading="lazy" decoding="async"
                     alt="{{ $item->judul }}">
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  @include('layout.footer')

  <script>
    function showCategory(category, btn){
      document.getElementById('dekorasi').classList.add('d-none');
      document.getElementById('rias').classList.add('d-none');
      document.getElementById(category).classList.remove('d-none');

      document.querySelectorAll('.category-switch .seg-btn').forEach(b=>{
        b.classList.remove('active');
        b.setAttribute('aria-selected','false');
      });
      btn.classList.add('active');
      btn.setAttribute('aria-selected','true');
    }
  </script>
</body>
</html>
