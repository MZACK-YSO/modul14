@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h4>{{ $pageTitle }}</h4>
        <hr>
        <div class="p-4 bg-light rounded-3 border col-md-6">
            <div class="d-flex align-items-center mb-3">
                <i class="bi-person-circle fs-1 me-3 text-primary"></i>
                <div>
                    <h5 class="mb-0">{{ Auth::user()->name }}</h5>
                    <small class="text-muted">Pengguna Aktif</small>
                </div>
            </div>
            <hr>
            <div class="mb-2">
                <label class="form-label text-muted mb-0">Nama Lengkap</label>
                <div class="fw-semibold">{{ Auth::user()->name }}</div>
            </div>
            <div>
                <label class="form-label text-muted mb-0">Alamat Email</label>
                <div class="fw-semibold">{{ Auth::user()->email }}</div>
            </div>
        </div>
    </div>
@endsection
