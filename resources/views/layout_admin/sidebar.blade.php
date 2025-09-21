<style>
    /* Sidebar Styling */
    .sidebar {
        width: 260px;
        background: linear-gradient(135deg, #1e1e1e, #333);
        height: 100vh;
        position: fixed;
        top: 0;
        left: 0;
        color: white;
        padding-top: 20px;
        overflow-y: auto;
        transition: width 0.3s, background 0.3s;
    }

    .sidebar a, .sidebar .dropdown-btn {
        color: white;
        text-decoration: none;
        padding: 12px 20px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 16px;
        transition: all 0.3s ease-in-out;
        border: none;
        background: none;
        width: 100%;
        text-align: left;
        cursor: pointer;
        outline: none;
    }

    .sidebar a:hover, .sidebar .dropdown-btn:hover {
        background: #ffd700;
        color: black;
        border-radius: 8px;
        transform: translateX(5px);
    }

    .sidebar .logo {
        text-align: center;
        font-size: 24px;
        font-weight: bold;
        padding-bottom: 20px;
        color: #ffd700;
    }

    .sidebar i {
        font-size: 18px;
    }

    /* Dropdown Styling */
    .dropdown-container {
        display: none;
        background: rgba(109, 109, 109, 0.8);
        padding-left: 20px;
        border-left: 2px solid #ffd700;
        overflow: hidden;
        transition: max-height 0.4s ease-in-out;
    }

    .sidebar .dropdown-btn.active + .dropdown-container {
        display: block;
        max-height: 200px;
    }

    .dropdown-container a {
        padding: 10px 15px;
        font-size: 14px;
        transition: padding-left 0.3s ease-in-out;
    }

    .dropdown-container a:hover {
        background: #ffd700;
        padding-left: 25px;
    }

    /* Sidebar animation effect when hovered */
    .sidebar:hover {
        width: 280px;
    }
</style>

<div class="sidebar">
    <div class="logo">
        <i class="fa-solid fa-gem"></i> Dashboard Admin
    </div>
    <a href="{{ route('dashboard') }}"><i class="fa-solid fa-tachometer-alt"></i> Dashboard</a>

    <!-- Tambah Produk dengan Dropdown -->
    <button class="dropdown-btn"><i class="fa-solid fa-box"></i> Tambah Produk <i class="fa-solid fa-chevron-down" style="margin-left:auto;"></i></button>
    <div class="dropdown-container">
        <a href="{{ route('tambahdekor') }}"><i class="fa-solid fa-paint-brush"></i> Tambah Dekorasi</a>
        <a href="{{ route('tambahrias') }}"><i class="fa-solid fa-female"></i> Tambah Rias Pengantin</a>
    </div>

    <a href="{{ route('tambahgaleri') }}"><i class="fa-solid fa-star"></i> Tambah Galeri</a>
    <a href="{{ route('daftarbooking') }}"><i class="fa-solid fa-calendar"></i> Booking</a>
    <a href="{{ route('hubungikami') }}"><i class="fa-solid fa-comment-alt"></i>Pesan</a>
    <a href="{{ route('admin.logout') }}"><i class="fa-solid fa-sign-out-alt"></i> Logout</a>
</div>

<script>
    // Script untuk dropdown menu
    document.querySelectorAll(".dropdown-btn").forEach(button => {
        button.addEventListener("click", function() {
            this.classList.toggle("active");
            let dropdownContent = this.nextElementSibling;
            if (dropdownContent.style.display === "block") {
                dropdownContent.style.display = "none";
            } else {
                dropdownContent.style.display = "block";
            }
        });
    });
</script>
