<div class="container-fluid mt-4 mb-4">
    <div class="card shadow-lg p-4">
        <h2 class="text-black fw-bold text-center">Tambah Produk</h2>
        <h4 class="text-secondary text-center fw-semibold mb-4">Kategori: Dekorasi</h4>
        <form>
            <div class="mb-3 ">
                <label for="productImage" class="form-label fw-bold">Upload Gambar</label>
                <input type="file" class="form-control" id="productImage" accept="image/*">
            </div>
            <div class="mb-3">
                <label for="productTitle" class="form-label fw-bold">Judul Produk</label>
                <input type="text" class="form-control" id="productTitle" placeholder="Masukkan judul produk">
            </div>
            <div class="mb-3">
                <label for="productDescription" class="form-label fw-bold">Deskripsi</label>
                <textarea class="form-control" id="productDescription" rows="3" placeholder="Masukkan deskripsi produk"></textarea>
            </div>
            <div class="d-grid">
                <button type="submit" class="btn btn-warning fw-bold">Tambah Produk</button>
            </div>
        </form>
    </div>
</div>
