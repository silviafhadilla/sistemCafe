@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="mb-3">
        <a href="{{ route('manajer.bahan') }}" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold">
            &larr; Back
        </a>
    </div>

    <h2 class="fw-bold text-center mb-4">Edit</h2>

    <div class="card border-0 shadow-sm rounded-4 p-4 mx-auto" style="max-width: 600px;">
        <form action="{{ route('manajer.bahan.update', $bahan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Bahan</label>
                <input type="text" name="nama_bahan" class="form-control rounded-pill px-3" value="{{ $bahan->nama_bahan }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Stok</label>
                <input type="number" name="stok" class="form-control rounded-pill px-3" value="{{ $bahan->stok }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Satuan</label>
                <input type="text" name="satuan" class="form-control rounded-pill px-3" value="{{ $bahan->satuan }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Batas Minimum</label>
                <input type="number" name="batas_minimum" class="form-control rounded-pill px-3" value="{{ $bahan->batas_minimum }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Harga Satuan</label>
                <input type="number" name="harga" class="form-control rounded-pill px-3" value="{{ $bahan->harga }}" required>
            </div>

            <div class="text-end mt-4">
                <a href="{{ route('manajer.bahan') }}" class="btn btn-secondary rounded-pill px-4 me-2">Batal</a>
                <button type="submit" class="btn btn-dark rounded-pill px-4">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection