@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4" style="max-width: 400px; margin: 0 auto;">
        <a href="{{ route('kasir.pesanan.index') }}" class="btn btn-secondary btn-sm">&larr; Back</a>
    </div>
    
    <div class="card shadow-sm p-4 mx-auto bg-white" style="max-width: 400px; font-family: 'Courier New', Courier, monospace; border: 2px dashed #333;">
        <div class="text-center mb-3">
            <h4 class="fw-bold mb-1">KEDAI KOPI SENJA</h4>
            <p class="text-muted small mb-0">Jl. In Aja Dulu No. 1</p>
        </div>

        <div class="small mb-3 border-bottom pb-2">
            <div><strong>No. Pesanan :</strong> ORD{{ str_pad($pesanan->id, 3, '0', STR_PAD_LEFT) }}</div>
            <div><strong>Tanggal :</strong> {{ $pesanan->created_at->format('d-m-Y H:i') }}</div>
            <div><strong>Meja :</strong> {{ $pesanan->nomor_meja }}</div>
            <div><strong>Kasir :</strong> {{ Auth::user()->name ?? 'Kasir' }}</div>
        </div>

        <div class="table-responsive mb-2">
            <table class="table table-sm table-borderless small mb-0">
                <thead>
                    <tr class="border-bottom">
                        <th>MENU</th>
                        <th class="text-center">QTY</th>
                        <th class="text-end">TOTAL</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pesanan->detailPesanans as $detail)
                    <tr>
                        <td>{{ $detail->menu->nama_menu ?? 'Menu' }}</td>
                        <td class="text-center">{{ $detail->jumlah }}</td>
                        <td class="text-end">Rp {{ number_format($detail->jumlah * $detail->harga_saat_pesan, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="border-top pt-2 small">
            <div class="d-flex justify-content-between">
                <span>Subtotal</span>
                <span>Rp {{ number_format($pesanan->subtotal, 0, ',', '.') }}</span>
            </div>
            <div class="d-flex justify-content-between">
                <span>Service (5%)</span>
                <span>Rp {{ number_format($pesanan->service, 0, ',', '.') }}</span>
            </div>
            <div class="d-flex justify-content-between border-bottom pb-2">
                <span>Pajak (10%)</span>
                <span>Rp {{ number_format($pesanan->pajak, 0, ',', '.') }}</span>
            </div>
            <div class="d-flex justify-content-between fw-bold fs-6 mt-2">
                <span>TOTAL</span>
                <span>Rp {{ number_format($pesanan->total, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="mt-4 small border-top pt-2">
            <div><strong>Pembayaran:</strong> {{ $pesanan->metode_bayar }}</div>
        </div>

        <div class="text-center mt-4 small text-muted">
            <p class="mb-0">*** TERIMA KASIH ***</p>
            <p>Silahkan Datang Kembali</p>
        </div>
    </div>
</div>

<style>
@media print {
    body * {
        visibility: hidden;
    }
    .card, .card * {
        visibility: visible;
    }
    .card {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        border: none !important;
        box-shadow: none !important;
    }
    .btn {
        display: none !important;
    }
}
</style>
@endsection