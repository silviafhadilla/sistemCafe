@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Manajemen Akun Pelanggan (Reset Password)</h2>
        <a href="{{ route('kasir.dashboard') }}" class="btn btn-secondary btn-sm">Kembali ke Dashboard</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{!! session('success') !!}</div>
    @endif

    <div class="card shadow-sm p-3 mb-4">
        <form action="{{ route('kasir.pelanggan.index') }}" method="GET" class="row g-3">
            <div class="col-md-10">
                <input type="text" name="search" class="form-control" placeholder="Cari nama, nomor HP, atau email pelanggan..." value="{{ $search ?? '' }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-dark w-100">Cari</button>
            </div>
        </form>
    </div>

    <div class="card shadow-sm p-3">
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pelanggan</th>
                    <th>Nomor HP</th>

                    <th>Status Password</th>
                    <th>Password Baru</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pelanggans as $index => $pelanggan)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $pelanggan->name }}</td>
                    <td>{{ $pelanggan->phone ?? '-' }}</td>
                    <td>
                        @if($pelanggan->forgot_password_requested)
                            <span class="badge bg-warning text-dark">Minta Reset Password</span>
                            @if($pelanggan->forgot_password_note)
                                <div class="small text-muted mt-1">{{ $pelanggan->forgot_password_note }}</div>
                            @endif
                        @elseif($pelanggan->must_change_password)
                            <span class="badge bg-danger">Wajib Ganti Saat Login</span>
                        @else
                            <span class="badge bg-success">Normal</span>
                        @endif
                    </td>
                    <td>
                        @if($pelanggan->temp_password)
                            <code>{{ $pelanggan->temp_password }}</code>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <form action="{{ route('kasir.pelanggan.resetPassword', $pelanggan->id) }}" method="POST" onsubmit="return confirm('Yakin ingin mereset password akun {{ $pelanggan->name }}?')">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-warning">Reset Password</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">Tidak ada data pelanggan ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
            </table>
        </div>
    </div>
</div>
@endsection