<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/x-icon" href="{{ asset('asset/letsgo.png') }}" />
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Eval Sanggar</title>

  <!-- Bootstrap + Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet"/>

  <style>
    :root{
      --gold:#ffc107; --ink:#111; --dark:#0b0b0b;
      --stroke:rgba(255,193,7,.35);
    }

    /* navbar/dropdown hover (punyamu) */
    .nav-link:hover{color:var(--gold)!important;background:#000!important}
    .dropdown-item:hover{color:var(--gold)!important;background:#000!important}

    /* ===== Hero ===== */
    .contact-hero{
      background:
        linear-gradient(rgba(0,0,0,.55), rgba(0,0,0,.55)),
        url('{{ asset('asset/back1.jpg') }}') center/cover no-repeat;
    }

    /* ===== Card form ===== */
    .card-edge{
      border:1px solid var(--stroke);
      border-radius:16px;
      overflow:hidden;
      box-shadow:0 .75rem 1.5rem rgba(0,0,0,.12);
    }
    .card-edge .card-header{
      background:#000; color:var(--gold);
      border-bottom:1px solid var(--stroke);
    }

    /* ===== Image panel ===== */
    .illustration{
      position:relative; height:100%; min-height:320px; border-radius:16px; overflow:hidden;
      border:1px solid var(--stroke); box-shadow:0 .75rem 1.5rem rgba(0,0,0,.12);
    }
    .illustration img{
      position:absolute; inset:0; width:100%; height:100%; object-fit:cover;
      transform:scale(1.01);
    }
    .illustration::after{
      content:""; position:absolute; inset:auto 0 0 0; height:40%;
      background:linear-gradient(180deg, transparent, rgba(0,0,0,.55));
    }

    /* ===== Form fields ===== */
    .input-group-text{
      background:var(--gold); color:#000; border:0;
      border-top-left-radius:12px; border-bottom-left-radius:12px;
      font-size:1.1rem;
    }
    .form-control, .form-select, textarea{
      border-radius:12px; border:1px solid #e5e7eb;
      transition:border-color .2s, box-shadow .2s;
    }
    .form-control:focus, .form-select:focus, textarea:focus{
      border-color:var(--gold);
      box-shadow:0 0 0 .2rem rgba(255,193,7,.25);
    }
    .btn-send{
      background:var(--gold); color:#111; font-weight:700; border:0;
      border-radius:12px; padding:.75rem 1rem;
      box-shadow:0 .75rem 1.25rem rgba(255,193,7,.25);
      transition:transform .15s, box-shadow .15s, filter .15s;
    }
    .btn-send:hover{ filter:brightness(.96); transform:translateY(-1px); box-shadow:0 1rem 1.5rem rgba(255,193,7,.33); }

    /* spacing fix */
    .form-note{ font-size:.875rem; color:#6b7280; }

    /* ===== Responsive layout ===== */
    @media (max-width: 991.98px){
      /* di mobile: form dulu baru foto */
      .col-form{ order:1 }
      .col-illustration{ order:2; margin-top:1rem }
    }
    @media (min-width: 992px){
      .h-lg-100{ height:100% }
    }
    /* Sembunyikan gambar di layar < 992px */
@media (max-width: 991.98px){
  .col-illustration{ display:none !important; }
}

  </style>
</head>
<body>

  @include('layout.navbar')

  <section class="container-fluid contact-hero py-5">
    <div class="container">
      <div class="row g-4 align-items-stretch">

        <!-- ILUSTRASI -->
        <!-- ILUSTRASI: disembunyikan < 992px -->
<div class="col-12 col-lg-5 col-illustration d-none d-lg-block">
  <div class="illustration h-lg-100">
    <img src="{{ asset('asset/foto1.jpeg') }}" alt="Ilustrasi dekorasi & rias Eval Sanggar">
  </div>
</div>


        <!-- FORM -->
        <div class="col-12 col-lg-7 col-form">
          <div class="card card-edge h-lg-100">
            <div class="card-header text-center">
              <h2 class="h4 mb-0"><i class="bi bi-chat-dots-fill me-2"></i>Hubungi Kami</h2>
            </div>

            <div class="card-body p-4 p-md-5">
              {{-- Alert validasi / sukses --}}
              @if ($errors->any())
                <div class="alert alert-danger">
                  <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                      <li>{{ $error }}</li>
                    @endforeach
                  </ul>
                </div>
              @endif

              @if (session('success'))
                <div class="alert alert-success">
                  {{ session('success') }}
                </div>
              @endif

              <form action="{{ route('contact.store') }}" method="POST" novalidate>
                @csrf

                <div class="mb-3">
                  <label for="nama" class="form-label">Nama</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                    <input type="text" id="nama" name="nama"
                           class="form-control @error('nama') is-invalid @enderror"
                           placeholder="Masukkan nama Anda"
                           value="{{ old('nama') }}" required>
                  </div>
                  @error('nama')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                  <label for="email" class="form-label">Email</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                    <input type="email" id="email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="Masukkan email Anda"
                           value="{{ old('email') }}" required>
                  </div>
                  @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                  <label for="pesan" class="form-label">Pesan</label>
                  <textarea id="pesan" name="pesan" rows="6"
                            class="form-control @error('pesan') is-invalid @enderror"
                            placeholder="Tulis pesan Anda..." required>{{ old('pesan') }}</textarea>
                  @error('pesan')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                  <div class="form-note mt-2"><i class="bi bi-shield-check me-1"></i>Kami akan membalas secepatnya via email Anda.</div>
                </div>

                <button type="submit" class="btn btn-send w-100">
                  <i class="bi bi-send-fill me-2"></i>Kirim Pesan
                </button>
              </form>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  @include('layout.footer')

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
