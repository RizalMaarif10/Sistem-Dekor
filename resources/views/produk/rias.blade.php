<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/x-icon" href="{{ asset('asset/letsgo.png') }}" />
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Eval Sanggar — Paket Rias</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

  <style>
    :root{
      --brand:#ffc107;
      --brand-soft:#ffe07a;
      --bg:#0b0c0e;
    }

    /* Hover menu */
    .nav-link:hover{ color: var(--brand) !important; background-color:#000 !important; }
    .dropdown-item:hover{ color: var(--brand) !important; background-color:#000 !important; }

    /* Card premium */
    .card-product{
      position:relative;
      background: linear-gradient(180deg,#13161a 0%, #0b0c0e 100%);
      border:1px solid rgba(255,193,7,.22) !important;
      border-radius:16px;
      overflow:hidden;
      transition:transform .22s ease, box-shadow .22s ease, border-color .22s ease, background .22s ease;
      display:flex; flex-direction:column; height:100%;
      box-shadow:0 4px 14px rgba(0,0,0,.25);
    }
    .card-product:hover{
      transform:translateY(-8px);
      box-shadow:0 16px 40px rgba(0,0,0,.45);
      border-color:rgba(255,193,7,.5) !important;
      background: linear-gradient(180deg,#171b20 0%, #0b0c0e 100%);
    }

    /* Rasio gambar potret 4:5 */
    .ratio-portrait-4x5{ --bs-aspect-ratio:125%; }
    .card-cover{ position:relative; }
    .card-cover.ratio > img{ object-fit:cover; width:100%; height:100%; transition:transform .35s ease; }
    .card-product:hover .card-cover.ratio > img{ transform:scale(1.035); }

    /* Judul – Opsi A: Eyebrow + underline */
    .card-title-wrap{ margin:.5rem 0 .25rem; }
    .title-clamp{
      display:-webkit-box; -webkit-box-orient:vertical; -webkit-line-clamp:2;
      overflow:hidden; line-height:1.2;
    }
    .eyebrow-badge{
      display:inline-block; padding:.15rem .5rem; font-size:.72rem; font-weight:800; letter-spacing:.3px;
      text-transform:uppercase; border-radius:999px;
      background:rgba(255,193,7,.12); color:var(--brand); border:1px solid rgba(255,193,7,.28);
      margin-bottom:.35rem;
    }
    .title-underline{
      font-weight:800; letter-spacing:.35px; color:var(--brand); font-size:1rem;
      position:relative; padding-bottom:.4rem; margin:0;
    }
    .title-underline::after{
      content:""; position:absolute; left:50%; transform:translateX(-50%); bottom:0;
      width:64px; height:3px; border-radius:999px;
      background:linear-gradient(90deg,#ffd34a,#ffc107,#ffe487); opacity:.9;
    }

    .card-body{ padding:.8rem 1rem .6rem; }
    .card-footer-product{ background:transparent; border-top:0; padding:.6rem 1rem 1.1rem; }
    .cta-stack{ display:grid; grid-template-columns:1fr; gap:.8rem; }

    /* Tombol */
    .btn-ghost, .btn-cta{
      width:100%; min-height:44px; padding:.55rem .9rem; border-radius:10px;
      font-size:.98rem; font-weight:900; letter-spacing:.25px;
      transition:transform .18s ease, box-shadow .18s ease, background-color .18s ease, border-color .18s ease, color .18s ease, filter .18s ease;
    }
    .btn-ghost{
      color:var(--brand); background:rgba(255,193,7,.10); border:1.5px solid rgba(255,193,7,.55);
    }
    .btn-ghost:hover{
      background:var(--brand); color:#111; border-color:var(--brand);
      transform:translateY(-1px); box-shadow:0 8px 20px rgba(255,193,7,.22);
    }
    .btn-ghost:active{ transform:none; box-shadow:0 6px 16px rgba(255,193,7,.16); }

    .btn-cta{
      color:#111; background:linear-gradient(180deg,var(--brand) 0%, var(--brand-soft) 100%);
      border:1.5px solid var(--brand); box-shadow:0 4px 14px rgba(255,193,7,.18);
    }
    .btn-cta:hover{
      background:linear-gradient(180deg,#ffd34a 0%, #ffe487 100%); border-color:#ffd34a;
      color:#111 !important; transform:translateY(-1px); box-shadow:0 10px 24px rgba(255,193,7,.26);
    }
    .btn-cta:active{ transform:none; box-shadow:0 6px 18px rgba(255,193,7,.22); }
    .btn-cta:focus-visible, .btn-ghost:focus-visible{
      outline:none; box-shadow:0 0 0 .18rem rgba(255,193,7,.35), 0 6px 18px rgba(255,193,7,.22);
    }

    /* Modal */
    .modal-content{ background:#0b0c0e; color:#e5e7eb; border:1px solid rgba(255,193,7,.25); border-radius:18px; }
    .modal-header{ border-bottom:1px solid rgba(255,193,7,.22); padding:.95rem 1.25rem; }
    .modal-title{ font-weight:900; text-transform:uppercase; letter-spacing:.5px; color:var(--brand); }
    .modal-body{ padding:1rem 1rem; max-height:72vh; overflow:auto; }
    @media (min-width:768px){ .modal-body{ padding:1.25rem 1.5rem; } }
    .modal-img.ratio > img{ object-fit:cover; width:100%; height:100%; border-radius:12px; }
    .desc-box{
      background:rgba(255,255,255,.04); border:1px solid rgba(255,255,255,.10);
      border-radius:12px; padding:1rem 1.1rem; line-height:1.7;
      overflow-wrap:anywhere; word-break:break-word; hyphens:auto;
    }
    .badge-soft{ background:rgba(255,193,7,.12); color:var(--brand); border:1px solid rgba(255,193,7,.28); }
    .modal .btn-ghost, .modal .btn-cta{ width:100%; min-height:44px; padding:.55rem .9rem; border-radius:10px; font-size:.98rem; }

    body{ background:#0a0a0a; }
  </style>
</head>
<body>
  @include('layout.navbar')

  <section class="container-fluid py-5"
           style="background:
             linear-gradient(rgba(0,0,0,.45),rgba(0,0,0,.45)),
             url('{{ asset('asset/back1.jpg') }}') center/cover no-repeat; min-height:78vh;">
    <div class="text-center mb-4">
      <h2 class="fw-bold text-warning d-inline-block px-4 py-2 rounded"
          style="background-color:#000; border-bottom:4px solid var(--brand);">
        Paket Rias
      </h2>
    </div>

    <div class="container">
      <div class="row g-4 row-cols-1 row-cols-md-2 row-cols-lg-3 justify-content-center">
        @foreach($produkrias as $produkria)
          @php
            $modalId = 'modalRias-' . ($produkria->id ?? $loop->index);
          @endphp

          <div class="col d-flex">
            <div class="card card-product text-center overflow-hidden h-100 w-100">
              <!-- Gambar 4:5 -->
              <div class="card-cover ratio ratio-portrait-4x5">
                <img src="{{ asset('storage/' . $produkria->gambar) }}" alt="{{ $produkria->judul_produk }}">
              </div>

              <!-- Judul (Opsi A) -->
              <div class="card-body bg-dark text-light">
                <div class="card-title-wrap text-center">

                  <h5 class="title-underline title-clamp mb-0">{{ $produkria->judul_produk }}</h5>
                </div>
              </div>

              <!-- CTA -->
              <div class="card-footer card-footer-product bg-dark">
                <div class="cta-stack">
                  <button type="button" class="btn btn-ghost"
                          data-bs-toggle="modal" data-bs-target="#{{ $modalId }}">
                    Detail Paket
                  </button>
                  <a class="btn btn-cta"
                     href="https://wa.me/6281214496915?text={{ rawurlencode('Halo, apakah paket ' . $produkria->judul_produk . ' masih tersedia?') }}"
                     target="_blank" rel="noopener" aria-label="Hubungi via WhatsApp - {{ $produkria->judul_produk }}">
                    Pesan Sekarang
                  </a>
                </div>
              </div>
            </div>
          </div>

          <!-- Modal Detail -->
          <div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title">{{ $produkria->judul_produk }}</h5>
                  <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                  <div class="row g-3">
                    <div class="col-lg-6">
                      <div class="modal-img ratio ratio-portrait-4x5">
                        <img src="{{ asset('storage/' . $produkria->gambar) }}" alt="{{ $produkria->judul_produk }}">
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <span class="badge badge-soft rounded-pill">Detail Paket</span>
                      <div class="desc-box mt-2">
                        {!! nl2br(e($produkria->deskripsi)) !!}
                      </div>
                      <div class="d-grid gap-2 mt-3">
                        <a class="btn btn-cta"
                           href="https://wa.me/6281214496915?text={{ rawurlencode('Halo, saya ingin tanya detail ' . $produkria->judul_produk) }}"
                           target="_blank" rel="noopener" aria-label="Hubungi via WhatsApp - {{ $produkria->judul_produk }}">
                          <i class="fa-brands fa-whatsapp me-2"></i>Hubungi via WhatsApp
                        </a>
                        <button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Tutup</button>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- <div class="modal-footer"></div> -->
              </div>
            </div>
          </div>
          <!-- /Modal Detail -->
        @endforeach
      </div>
    </div>
  </section>

  @include('layout.footer')


</body>
</html>
