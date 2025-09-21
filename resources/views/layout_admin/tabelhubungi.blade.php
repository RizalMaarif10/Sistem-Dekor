<?php
// filepath: c:\Users\Rizal\Desktop\SISTEM\Eval Dekor\eval-dekor\routes\web.php
Route::delete('/hubungikami/{id}', [HubungiKamiController::class, 'destroy'])->name('hubungikami.destroy');
?>

<div class="container mt-5">
    <h2 class="text-center mb-4 fw-bold">📩 Pesan Masuk</h2>

    <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped shadow rounded">
            <thead class="bg-gradient bg-primary text-white text-center">
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 20%;">Nama</th>
                    <th style="width: 25%;">Email</th>
                    <th>Pesan</th>
                    <th style="width: 20%;">Tanggal Dikirim</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pesanHubungi as $key => $pesan)
                <tr class="align-middle">
                    <td class="text-center fw-bold">{{ $key + 1 }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="avatar me-2">
                                <i class="fas fa-user-circle fa-2x text-primary"></i>
                            </div>
                            <span>{{ $pesan->nama }}</span>
                        </div>
                    </td>
                    <td><a href="mailto:{{ $pesan->email }}" class="text-decoration-none text-dark">{{ $pesan->email }}</a></td>
                    <td>{{ $pesan->pesan }}</td>
                    <td class="text-center">{{ $pesan->created_at ? $pesan->created_at->format('d M Y, H:i') : '-' }}</td>
                    <td class="text-center">
    <form  action="{{ route('hubungikami.destroy', $pesan->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
        @csrf
        @method('DELETE')
        <button  type="submit" class="btn btn-danger btn-sm ">Hapus</button>
    </form>
</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pesan jika tidak ada data -->
    @if($pesanHubungi->isEmpty())
    <div class="card mt-5 border-0 shadow-lg p-4 text-center">
        <div class="card-body">
            <h4 class="mb-3 text-muted">Belum ada pesan yang masuk</h4>
            <i class="fas fa-envelope-open-text fa-4x text-primary mb-3"></i>
            <p class="text-secondary">Anda belum menerima pesan dari form Hubungi Kami. Cobalah cek kembali nanti.</p>
        </div>
    </div>
    @endif
</div>


