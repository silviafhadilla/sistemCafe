@extends('layouts.app')

@section('content')
<div class="container py-4">
     <div class="mb-3">
        <a href="{{ route('dashboard.manajer') }}" class="btn btn-dark rounded-pill px-4 btn-sm">← Menu</a>
    </div>
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-3">Catat Stok Masuk</h5>
                
                <form action="{{ route('manajer.stok-masuk.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal</label>
                        <input type="date" class="form-control rounded-pill px-3" name="tanggal" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Bahan</label>
                        <select class="form-select rounded-pill px-3" name="bahan_id" required>
                            <option value="" disabled selected>-- Pilih Bahan --</option>
                            @foreach($bahans as $bahan)
                                <option value="{{ $bahan->id }}">{{ $bahan->nama_bahan }} (Stok: {{ $bahan->stok }} {{ $bahan->satuan }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jumlah Masuk</label>
                        <input type="number" step="0.01" class="form-control rounded-pill px-3" name="jumlah" placeholder="Contoh: 500" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 rounded-pill shadow-sm">Simpan Stok Masuk</button>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Riwayat Detail Stok Masuk</h5>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Nama Bahan</th>
                                <th>Jumlah Masuk</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($stokMasuks as $item)
                                <tr>
                                    <td>{{ $item->tanggal }}</td>
                                    <td class="fw-semibold">{{ $item->bahan->nama_bahan ?? 'Bahan Dihapus' }}</td>
                                    <td>+{{ $item->jumlah }} {{ $item->bahan->satuan ?? '' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">Belum ada riwayat stok masuk.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection