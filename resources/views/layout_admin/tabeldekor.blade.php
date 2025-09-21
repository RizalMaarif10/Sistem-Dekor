<div class="container-fluid mt-5 mb-5">
    <!-- Card untuk Menampilkan Daftar Produk -->
    <div class="card shadow p-4 border-0 rounded-4">
        <h2 class="text-dark fw-bold text-center mb-1">Daftar Produk</h2>
        <h5 class="text-muted text-center fw-light mb-4">Kategori: Dekorasi</h5>

        <!-- Menampilkan alert sukses jika ada pesan session "success" -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Tombol Tambah Produk -->
        <div class="d-flex justify-content-end mb-3">
            <button class="btn btn-warning fw-bold rounded-pill" data-bs-toggle="modal" data-bs-target="#addProductModal">
                <i class="bi bi-plus-circle"></i> Tambah Produk
            </button>
        </div>

        <!-- Tabel Produk -->
        <div class="table-responsive">
            <table class="table table-hover align-middle text-center shadow-sm">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Judul Produk</th>

                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($produkdekors as $key => $produkdekor)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td><img src="{{ asset('storage/' . $produkdekor->gambar) }}" alt="Gambar Produk" class="rounded shadow-sm" width="80"></td>
                            <td class="fw-semibold text-start">{{ $produkdekor->judul_produk }}</td>
                            
                            <td>
                                <button class="btn btn-sm btn-primary rounded-pill me-1" data-bs-toggle="modal" data-bs-target="#editProductModal" data-id="{{ $produkdekor->id }}" data-judul_produk="{{ $produkdekor->judul_produk }}" data-deskripsi="{{ $produkdekor->deskripsi }}" data-gambar="{{ $produkdekor->gambar }}">
                                    <i class="bi bi-pencil"></i> Edit
                                </button>

                                <form action="{{ route('produkdekor.destroy', $produkdekor->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger rounded-pill" onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Produk -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-white text-black">
                <h5 class="modal-title" id="addProductModalLabel">Tambah Produk Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('produkdekor.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="productImage" class="form-label fw-bold">Upload Gambar</label>
                        <input type="file" class="form-control" id="productImage" name="gambar" accept="image/*" required>
                    </div>
                    <div class="mb-3">
                        <label for="productTitle" class="form-label fw-bold">Judul Produk</label>
                        <input type="text" class="form-control" id="productTitle" name="judul_produk" placeholder="Masukkan judul produk" required>
                    </div>
                    <div class="mb-3">
                        <label for="productDescription" class="form-label fw-bold">Deskripsi</label>
                        <textarea class="form-control" id="productDescription" name="deskripsi" rows="3" placeholder="Masukkan deskripsi produk" required></textarea>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-warning fw-bold rounded-pill">Simpan Produk</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Produk -->
<div class="modal fade" id="editProductModal" tabindex="-1" aria-labelledby="editProductModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-white text-black">
                <h5 class="modal-title" id="editProductModalLabel">Edit Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="" method="POST" id="editProductForm" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <input type="hidden" id="editProductId" name="id">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Gambar Produk (Saat Ini)</label><br>
                        <img id="currentProductImage" src="" alt="Gambar Produk" class="rounded shadow-sm mb-2" width="100">
                    </div>
                    <div class="mb-3">
                        <label for="editProductImage" class="form-label fw-bold">Ganti Gambar</label>
                        <input type="file" class="form-control" id="editProductImage" name="gambar" accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label for="editProductTitle" class="form-label fw-bold">Judul Produk</label>
                        <input type="text" class="form-control" id="editProductTitle" name="judul_produk" required>
                    </div>
                    <div class="mb-3">
                        <label for="editProductDescription" class="form-label fw-bold">Deskripsi</label>
                        <textarea class="form-control" id="editProductDescription" name="deskripsi" rows="3" required></textarea>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-warning fw-bold rounded-pill">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var editProductModal = document.getElementById('editProductModal');

        editProductModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var id = button.getAttribute('data-id');
            var judul_produk = button.getAttribute('data-judul_produk');
            var deskripsi = button.getAttribute('data-deskripsi');
            var gambar = button.getAttribute('data-gambar');

            var form = document.getElementById('editProductForm');
            form.action = `/produkdekor/${id}`;

            document.getElementById('editProductTitle').value = judul_produk;
            document.getElementById('editProductDescription').value = deskripsi;
            document.getElementById('currentProductImage').src = `/storage/${gambar}`;
        });
    });
</script>
