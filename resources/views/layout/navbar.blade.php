<style>
    /* Warna link & transisi */
.navbar-dark .navbar-brand,
.navbar-dark .navbar-nav .nav-link{
  color:#ffc107;
}
.navbar-dark .navbar-nav .nav-link{
  opacity:.95;
  border-radius:.5rem;
  transition: color .2s ease, background-color .2s ease, box-shadow .2s ease;
}
.navbar-dark .navbar-nav .nav-link:hover,
.navbar-dark .navbar-nav .nav-link:focus{
  color:#ffcf33;
  background-color:#000; /* halus saat hover */
}

/* Active: underline gradien di desktop */
.navbar .nav-link.active{ color:#ffc107; position:relative; }
@media (min-width: 992px){
  .navbar .nav-link.active::after{
    content:"";
    position:absolute; left:0; right:0; bottom:-.35rem;
    height:3px; border-radius:999px;
    background:linear-gradient(90deg,#ffd34a,#ffc107,#ffe487);
  }
}

/* Dropdown gelap amber */
.dropdown-menu-dark{
  --bs-dropdown-bg:#0b0c0e;
  --bs-dropdown-color:#ffc107;
  --bs-dropdown-border-color: rgba(255,193,7,.35);
  --bs-dropdown-link-color:#ffc107;
  --bs-dropdown-link-hover-color:#ffcf33;
  --bs-dropdown-link-hover-bg:#000;
  --bs-dropdown-link-active-bg:#ffc107;
  --bs-dropdown-link-active-color:#111;
}
.navbar .dropdown-menu{ min-width:13rem; }
.navbar .dropdown-item{ font-weight:600; }

/* Toggler & fokus */
.navbar-toggler{ border-color: rgba(255,193,7,.55) !important; }
.navbar-toggler:focus{
  box-shadow: 0 0 0 .2rem rgba(255,193,7,.35);
}

/* Kurangi jarak bawah navbar (underline tidak ketarik konten) */
.navbar.border-bottom{ border-bottom-width:1px !important; }

</style>
<nav class="navbar navbar-expand-lg navbar-dark bg-black sticky-top border-bottom border-warning-subtle py-2">
  <div class="container-fluid">
    <!-- Brand -->
    <a class="navbar-brand d-flex align-items-center text-warning" href="{{ route('home') }}">
      <img src="/asset/letsgo.png" alt="Logo Eval" width="50" height="33" class="me-2" />
      <span class="fw-bold fs-6">Eval Sanggar & Dekorasi</span>
    </a>

    <!-- Toggler (ikon amber) -->
    <button class="navbar-toggler border border-warning-subtle"
            type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown"
            aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation"
            style="--bs-navbar-toggler-icon-bg: url('data:image/svg+xml,%3csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 30 30%22%3e%3cpath stroke=%22rgba(255,193,7,1)%22 stroke-linecap=%22round%22 stroke-miterlimit=%2210%22 stroke-width=%222%22 d=%22M4 7h22M4 15h22M4 23h22%22/%3e%3c/svg%3e');">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Menu -->
    <div class="collapse navbar-collapse justify-content-end" id="navbarNavDropdown">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
        <li class="nav-item">
          <a class="nav-link fw-semibold {{ request()->routeIs('home') ? 'active' : '' }}"
             href="{{ route('home') }}">Beranda</a>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle fw-semibold {{ request()->routeIs('produk.*') ? 'active' : '' }}"
             href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Produk
          </a>
          <ul class="dropdown-menu dropdown-menu-dark rounded-3 shadow border border-warning-subtle mt-2">
            <li><a class="dropdown-item" href="{{ route('produk.dekorasi') }}">Dekorasi</a></li>
            <li><a class="dropdown-item" href="{{ route('produk.rias') }}">Rias Pengantin</a></li>
          </ul>
        </li>

        <li class="nav-item">
          <a class="nav-link fw-semibold {{ request()->routeIs('dokumentasi.*') ? 'active' : '' }}"
             href="{{ route('dokumentasi.index') }}">Dokumentasi</a>
        </li>
        <li class="nav-item">
          <a class="nav-link fw-semibold {{ request()->routeIs('booking.*') ? 'active' : '' }}"
             href="{{ route('booking.user') }}">Daftar Booking</a>
        </li>
        <li class="nav-item">
          <a class="nav-link fw-semibold {{ request()->routeIs('contact.*') ? 'active' : '' }}"
             href="{{ route('contact.form') }}">Hubungi Kami</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
