<div class="container-fluid mt-5 mb-5">
    <div class="card shadow-lg border-0 rounded-4 p-4">
        <h2 class="text-black fw-bold text-center mb-2">Daftar Galeri Produk</h2>
        <h4 class="text-muted text-center fw-semibold mb-4">Eval Sanggar</h4>

        @if(session('success'))
            <div class="alert alert-success rounded-3 shadow-sm fade show" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="d-flex justify-content-end mb-4">
            <button class="btn btn-warning fw-bold rounded-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#addProductModal">
                <i class="bi bi-plus-circle"></i> Tambah Produk
            </button>
        </div>

        <div class="table-responsive rounded-3 shadow-sm">
            <table class="table table-striped table-hover text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Judul Produk</th>
                        <th>Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($galeris as $key => $galeri)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>
                                <img src="{{ asset('storage/' . $galeri->gambar) }}" alt="Gambar Produk" class="img-thumbnail rounded shadow-sm" width="100">
                            </td>
                            <td>{{ $galeri->judul }}</td>
                            <td>{{ $galeri->kategori }}</td>
                            <td>
                                <button 
                                    class="btn btn-primary btn-sm rounded-pill shadow-sm" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#editProductModal"
                                    data-id="{{ $galeri->id }}" 
                                    data-judul="{{ $galeri->judul }}" 
                                    data-kategori="{{ $galeri->kategori }}"
                                    data-gambar="{{ asset('storage/' . $galeri->gambar) }}">
                                    <i class="bi bi-pencil"></i> Edit
                                </button>

                                <form action="{{ route('galeri.destroy', $galeri->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm rounded-pill shadow-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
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
        <div class="modal-content rounded-4">
            <div class="modal-header">
                <h5 class="modal-title" id="addProductModalLabel">Tambah Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('galeri.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="productImage" class="form-label fw-bold">Upload Gambar</label>
                        <input type="file" class="form-control rounded-pill shadow-sm" id="productImage" name="gambar" accept="image/*" required>
                    </div>
                    <div class="mb-3">
                        <label for="productCategory" class="form-label fw-bold">Pilih Kategori</label>
                        <select class="form-select rounded-pill shadow-sm" id="productCategory" name="kategori" required>
                            <option selected disabled>Pilih Kategori</option>
                            <option value="Rias Pengantin">Rias Pengantin</option>
                            <option value="Dekorasi">Dekorasi</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="productTitle" class="form-label fw-bold">Judul Produk</label>
                        <input type="text" class="form-control rounded-pill shadow-sm" id="productTitle" name="judul" placeholder="Masukkan judul produk">
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-warning fw-bold rounded-pill shadow-sm">Simpan Produk</button>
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
            <div class="modal-header">
                <h5 class="modal-title" id="editProductModalLabel">Edit Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="" method="POST" id="editProductForm" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-bold">Gambar Produk (Saat Ini)</label><br>
                        <img id="currentProductImage" src="" alt="Gambar Produk" class="img-thumbnail rounded shadow-sm mb-3" width="100">
                    </div>
                    <div class="mb-3">
                        <label for="editProductImage" class="form-label fw-bold">Upload Gambar Baru</label>
                        <input type="file" class="form-control rounded-pill shadow-sm" id="editProductImage" name="gambar" accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label for="editProductCategory" class="form-label fw-bold">Pilih Kategori</label>
                        <select class="form-select rounded-pill shadow-sm" id="editProductCategory" name="kategori">
                            <option value="Rias Pengantin">Rias Pengantin</option>
                            <option value="Dekorasi">Dekorasi</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="editProductTitle" class="form-label fw-bold">Judul Produk</label>
                        <input type="text" class="form-control rounded-pill shadow-sm" id="editProductTitle" name="judul">
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-warning fw-bold rounded-pill shadow-sm">Simpan Perubahan</button>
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
            var judul = button.getAttribute('data-judul');
            var kategori = button.getAttribute('data-kategori');
            var gambar = button.getAttribute('data-gambar');

            var form = document.getElementById('editProductForm');
            form.action = `/galeri/${id}`;
            document.getElementById('editProductTitle').value = judul;
            document.getElementById('editProductCategory').value = kategori;
            document.getElementById('currentProductImage').src = gambar;
        });
    });
</script>
