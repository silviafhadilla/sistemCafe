@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="{{ route('kasir.pesanan.index') }}" class="btn btn-secondary btn-sm me-2">Back</a>
            <a href="{{ route('kasir.pesanan.create') }}" class="btn btn-success btn-sm">Menu Baru</a>
        </div>
        <h2>Detail Pesanan</h2>
        <div></div>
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

    <div class="card shadow-sm p-4 mb-4">
        <div class="row mb-3">
            <div class="col-md-6">
                <table class="table table-borderless mb-0">
                    <tr>
                        <td style="width: 150px;" class="fw-bold">Nomor Pesanan</td>
                        <td>: ORD{{ str_pad($pesanan->id, 3, '0', STR_PAD_LEFT) }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Nomor Meja</td>
                        <td>: Meja {{ $pesanan->nomor_meja }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Tanggal</td>
                        <td>: {{ $pesanan->created_at->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Pembayaran</td>
                        <td>: {{ $pesanan->metode_bayar }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Status</td>
                        <td>: 
                            <span class="badge bg-{{ $pesanan->status == 'Baru' ? 'warning' : ($pesanan->status == 'Diproses' ? 'info' : 'success') }}">
                                {{ $pesanan->status }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <h5 class="fw-bold mt-4 mb-3">Daftar Menu</h5>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Menu</th>
                        <th>Jumlah x Harga</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pesanan->detailPesanans as $detail)
                    <tr>
                        <td>{{ $detail->menu->nama_menu ?? 'Menu' }}</td>
                        <td>{{ $detail->jumlah }} x Rp {{ number_format($detail->harga_saat_pesan, 0, ',', '.') }}</td>
                        <td class="text-end">Rp {{ number_format($detail->jumlah * $detail->harga_saat_pesan, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <hr>

        <div class="row justify-content-end">
            <div class="col-md-5">
                <table class="table table-sm table-borderless">
                    <tr>
                        <td>Subtotal</td>
                        <td class="text-end">Rp {{ number_format($pesanan->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td>Service (5%)</td>
                        <td class="text-end">Rp {{ number_format($pesanan->service, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td>Pajak (10%)</td>
                        <td class="text-end">Rp {{ number_format($pesanan->pajak, 0, ',', '.') }}</td>
                    </tr>
                    <tr class="fw-bold fs-5 border-top">
                        <td>TOTAL</td>
                        <td class="text-end text-primary">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="d-flex justify-content-center gap-3 mt-4">
            @if($pesanan->status == 'Baru')
                <form action="{{ route('kasir.pesanan.updateStatus', $pesanan->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-success px-4 fw-bold">DIPROSES</button>
                </form>
                <form action="{{ route('kasir.pesanan.cancel', $pesanan->id) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini? Stok akan dikembalikan.')">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-danger px-4 fw-bold">BATALKAN PESANAN</button>
                </form>
            @elseif($pesanan->status == 'Diproses')
                <form action="{{ route('kasir.pesanan.updateStatus', $pesanan->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-success px-4 fw-bold">SELESAI</button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection