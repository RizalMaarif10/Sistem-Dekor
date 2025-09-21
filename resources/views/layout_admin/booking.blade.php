<!-- Pastikan Bootstrap & FontAwesome sudah dimuat di layout utama -->

<div class="container mt-5">
    <div class="text-center mb-4">
        <h3 class="fw-bold text-uppercase">Manajemen Bookingg</h3>
        <p class="text-muted">Kelola data pemesanan pelanggan dengan mudah</p>
    </div>

    {{-- Alert sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Berhasil!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Tombol Tambah Booking --}}
    <div class="text-end mb-3">
        <button class="btn btn-warning fw-bold rounded-pill" data-bs-toggle="modal" data-bs-target="#tambahBookingModal">
            <i class="bi bi-plus-circle"></i> Tambah Booking
        </button>
    </div>

    {{-- Tabel Booking --}}
    <div class="card shadow border-0">
        <div class="card-header bg-dark text-white fw-bold">Data Booking</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Tanggal</th>
                        <th>Dekorasi</th>
                        <th>Rias</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $booking)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $booking->nama }}</td>
                            <td>{{ \Carbon\Carbon::parse($booking->tanggal_acara)->format('d M Y') }}</td>
                            <td>{{ optional($booking->produkdekor)->judul_produk ?? '-' }}</td>
                            <td>{{ optional($booking->produkrias)->judul_produk ?? '-' }}</td>
                            <td>
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $booking->id }}">
                                    Edit
                                </button>
                                <form action="{{ route('booking.destroy', $booking->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">Belum ada data booking.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Edit Booking --}}
@foreach($bookings as $booking)
<div class="modal fade" id="editModal{{ $booking->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $booking->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-white text-black">
                <h5 class="modal-title" id="editModalLabel{{ $booking->id }}">Edit Booking</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                @if ($errors->any() && session('from_modal') === 'edit' && old('id') == $booking->id)
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Periksa kembali isian Anda:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form action="{{ route('booking.update', $booking->id) }}" method="POST">
                    @csrf @method('PUT')
                    <input type="hidden" name="id" value="{{ $booking->id }}">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Nama</label>
                            <input type="text" name="nama" class="form-control" value="{{ old('nama', $booking->nama) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Tanggal Acara</label>
                            <input type="date" name="tanggal_acara" class="form-control" value="{{ old('tanggal_acara', $booking->tanggal_acara) }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="2" required>{{ old('alamat', $booking->alamat) }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Paket Dekorasi</label>
                            <select name="paket_dekorasi_id" class="form-select">
                                <option value="">-- Tidak Memilih Dekorasi --</option>
                                @foreach($produkdekors as $dekor)
                                    <option value="{{ $dekor->id }}" {{ old('paket_dekorasi_id', $booking->paket_dekorasi_id) == $dekor->id ? 'selected' : '' }}>
                                        {{ $dekor->judul_produk }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Paket Rias</label>
                            <select name="paket_rias_id" class="form-select">
                                <option value="">-- Tidak Memilih Rias --</option>
                                @foreach($produkrias as $rias)
                                    <option value="{{ $rias->id }}" {{ old('paket_rias_id', $booking->paket_rias_id) == $rias->id ? 'selected' : '' }}>
                                        {{ $rias->judul_produk }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Catatan</label>
                            <textarea name="catatan" class="form-control" rows="2">{{ old('catatan', $booking->catatan) }}</textarea>
                        </div>
                    </div>
                    <div class="mt-4 d-grid">
                        <button type="submit" class="btn btn-warning fw-bold rounded-pill">Update Booking</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach

{{-- Modal Tambah Booking --}}
<div class="modal fade" id="tambahBookingModal" tabindex="-1" aria-labelledby="tambahBookingModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-white text-black">
                <h5 class="modal-title" id="tambahBookingModalLabel">Tambah Booking Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                @if ($errors->any() && session('from_modal') === 'tambah')
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Periksa kembali isian Anda:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form action="{{ route('booking.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Nama</label>
                            <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required placeholder="Masukan Nama">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Tanggal Acara</label>
                            <input type="date" name="tanggal_acara" class="form-control" value="{{ old('tanggal_acara') }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="2" required placeholder="Masukan Alamat">{{ old('alamat') }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Paket Dekorasi</label>
                            <select name="paket_dekorasi_id" class="form-select">
                                <option value="">-- Tidak Memilih Dekorasi --</option>
                                @foreach($produkdekors as $dekor)
                                    <option value="{{ $dekor->id }}" {{ old('paket_dekorasi_id') == $dekor->id ? 'selected' : '' }}>
                                        {{ $dekor->judul_produk }}
                                    </option>
                                @endforeach
                            </select>
                            @error('paket_dekorasi_id')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Paket Rias</label>
                            <select name="paket_rias_id" class="form-select">
                                <option value="">-- Tidak Memilih Rias --</option>
                                @foreach($produkrias as $rias)
                                    <option value="{{ $rias->id }}" {{ old('paket_rias_id') == $rias->id ? 'selected' : '' }}>
                                        {{ $rias->judul_produk }}
                                    </option>
                                @endforeach
                            </select>
                            @error('paket_rias_id')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Catatan</label>
                            <textarea name="catatan" class="form-control" rows="2" placeholder="Masukan Catatan">{{ old('catatan') }}</textarea>
                        </div>
                    </div>
                    <div class="mt-4 d-grid">
                        <button type="submit" class="btn btn-warning fw-bold rounded-pill">Simpan Booking</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Tambahkan Bootstrap JS jika belum -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        let fromModal = @json(session('from_modal'));
        let hasErrors = {{ $errors->any() ? 'true' : 'false' }};
        let oldId = @json(old('id'));

        if (hasErrors) {
            if (fromModal === 'tambah') {
                var tambahModal = new bootstrap.Modal(document.getElementById('tambahBookingModal'));
                tambahModal.show();
            } else if (fromModal === 'edit' && oldId) {
                var editModal = new bootstrap.Modal(document.getElementById('editModal' + oldId));
                editModal.show();
            }
        }
    });
</script>

