@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Kelola Pesanan - Status: <span class="text-primary">{{ $status }}</span></h2>
        <a href="{{ route('kasir.dashboard') }}" class="btn btn-secondary btn-sm">Kembali ke Dashboard</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <ul class="nav nav-tabs mb-4">
        <li class="nav-item">
            <a class="nav-link {{ $status == 'Baru' ? 'active' : '' }}" href="{{ route('kasir.pesanan.index', ['status' => 'Baru']) }}">Baru</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $status == 'Diproses' ? 'active' : '' }}" href="{{ route('kasir.pesanan.index', ['status' => 'Diproses']) }}">Diproses</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $status == 'Selesai' ? 'active' : '' }}" href="{{ route('kasir.pesanan.index', ['status' => 'Selesai']) }}">Selesai</a>
        </li>
    </ul>

    <div class="card shadow-sm p-3">
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>ID Pesanan</th>
                        <th>Nomor Meja</th>
                        <th>Menu yang Dipesan</th>
                        <th>Metode Bayar</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th class="text-center">Struk</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pesanans as $pesanan)
                    <tr>
                        <td>#ORD{{ str_pad($pesanan->id, 3, '0', STR_PAD_LEFT) }}</td>
                        <td>Meja {{ $pesanan->nomor_meja }}</td>
                        <td>
                            <ul class="mb-0 ps-3">
                                @foreach($pesanan->detailPesanans as $detail)
                                    <li>{{ $detail->menu->nama_menu ?? 'Menu' }} ({{ $detail->jumlah }}x)</li>
                                @endforeach
                            </ul>
                        </td>
                        <td>{{ $pesanan->metode_bayar }}</td>
                        <td>Rp {{ number_format($pesanan->total, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge bg-{{ $pesanan->status == 'Baru' ? 'warning' : ($pesanan->status == 'Diproses' ? 'info' : 'success') }}">
                                {{ $pesanan->status }}
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('kasir.pesanan.struk', $pesanan->id) }}" class="btn btn-sm btn-outline-dark" target="_blank">Lihat Struk</a>
                        </td>
                        <td class="text-center">
                            @if($pesanan->status == 'Baru')
                                <form action="{{ route('kasir.pesanan.updateStatus', $pesanan->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-info text-white">Proses</button>
                                </form>
                                <form action="{{ route('kasir.pesanan.cancel', $pesanan->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini? Stok akan dikembalikan.')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-danger">Batal</button>
                                </form>
                            @elseif($pesanan->status == 'Diproses')
                                <form action="{{ route('kasir.pesanan.updateStatus', $pesanan->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-success">Selesai</button>
                                </form>
                            @else
                                <span class="text-muted small">Selesai / Ditutup</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">Tidak ada pesanan dengan status "{{ $status }}".</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection