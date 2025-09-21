<footer class="container-fluid bg-black text-light py-3">
    <div class="text-center">
        <p class="footer-text">&copy; 2025 Sanggar Rias & Dekorasi Eval</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<style>
    /* Animasi fade-in dan efek transisi */
    .footer-text {
        font-size: 1.1rem;
        font-weight: bold;
        letter-spacing: 2px;
        animation: fadeIn 2s ease-in-out;
        position: relative;
    }

    .footer-text:hover {
        color: #f8d210;  /* Warna emas saat dihover */
        text-shadow: 0 0 10px rgba(248, 210, 16, 0.7);
        transition: all 0.5s ease-in-out;
    }

    /* Animasi keyframe */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
