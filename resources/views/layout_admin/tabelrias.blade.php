<div class="container-fluid mt-4 mb-4">
    <div class="card shadow-lg p-4 rounded-4 bg-light">
        <!-- Judul Halaman -->
        <h2 class="text-black fw-bold text-center mb-2">Daftar Produk</h2>
        <h4 class="text-secondary text-center fw-semibold mb-4">Kategori: Rias</h4>

        <!-- Menampilkan pesan sukses setelah produk berhasil ditambahkan, diubah, atau dihapus -->
        @if(session('success'))
            <div class="alert alert-success shadow-sm rounded-3">{{ session('success') }}</div>
        @endif

        <!-- Tombol Tambah Produk (Menggunakan Modal) -->
        <div class="d-flex justify-content-end mb-3">
            <button class="btn btn-warning fw-bold rounded-pill px-4 py-2" data-bs-toggle="modal" data-bs-target="#addProductModal">
                Tambah Produk
            </button>
        </div>

        <!-- Tabel Daftar Produk -->
        <div class="table-responsive">
            <table class="table table-striped table-hover text-center shadow-sm rounded-3">
                <thead class="bg-dark text-white">
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Judul Produk</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($produkrias as $key => $produkria)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td><img src="{{ asset('storage/' . $produkria->gambar) }}" alt="Gambar Produk" width="100" class="rounded-3 shadow-sm"></td>
                            <td>{{ $produkria->judul_produk }}</td>
                            <td>{{ $produkria->deskripsi }}</td>
                            <td>
                                <button class="btn btn-primary btn-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#editProductModal"
                                    data-id="{{ $produkria->id }}" data-judul_produk="{{ $produkria->judul_produk }}"
                                    data-deskripsi="{{ $produkria->deskripsi }}" data-gambar="{{ $produkria->gambar }}">
                                    Edit
                                </button>

                                <form action="{{ route('produkrias.destroy', $produkria->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm rounded-pill" onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                        Hapus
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
        <div class="modal-content rounded-4">
            <div class="modal-header bg-white text-black rounded-top-4">
                <h5 class="modal-title" id="addProductModalLabel">Tambah Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body bg-light">
                <form action="{{ route('produkrias.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="productImage" class="form-label fw-bold">Upload Gambar</label>
                        <input type="file" class="form-control shadow-sm rounded-3" id="productImage" name="gambar" accept="image/*" required>
                    </div>
                    <div class="mb-3">
                        <label for="productTitle" class="form-label fw-bold">Judul Produk</label>
                        <input type="text" class="form-control shadow-sm rounded-3" id="productTitle" placeholder="Masukkan judul produk" name="judul_produk"  required>
                    </div>
                    <div class="mb-3">
                        <label for="productDescription" class="form-label fw-bold">Deskripsi</label>
                        <textarea class="form-control shadow-sm rounded-3" id="productDescription" name="deskripsi" placeholder="Masukkan deskripsi produk" rows="3" required></textarea>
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
        <div class="modal-content rounded-4">
            <div class="modal-header bg-white text-black rounded-top-4">
                <h5 class="modal-title" id="editProductModalLabel">Edit Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body bg-light">
                <form action="" method="POST" id="editProductForm" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <input type="hidden" id="editProductId" name="id">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Gambar Produk (Saat Ini)</label><br>
                        <img id="currentProductImage" src="" alt="Gambar Produk" class="mb-2 rounded-3 shadow-sm" width="100">
                    </div>
                    <div class="mb-3">
                        <label for="editProductImage" class="form-label fw-bold">Ganti Gambar</label>
                        <input type="file" class="form-control shadow-sm rounded-3" id="editProductImage" name="gambar" accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label for="editProductTitle" class="form-label fw-bold">Judul Produk</label>
                        <input type="text" class="form-control shadow-sm rounded-3" id="editProductTitle" name="judul_produk" required>
                    </div>
                    <div class="mb-3">
                        <label for="editProductDescription" class="form-label fw-bold">Deskripsi</label>
                        <textarea class="form-control shadow-sm rounded-3" id="editProductDescription" name="deskripsi" rows="3" required></textarea>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-warning fw-bold rounded-pill">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript untuk menangani data Edit Modal -->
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
            form.action = `/produkrias/${id}`;

            document.getElementById('editProductTitle').value = judul_produk;
            document.getElementById('editProductDescription').value = deskripsi;
            document.getElementById('currentProductImage').src = `/storage/${gambar}`;
        });
    });
</script>
