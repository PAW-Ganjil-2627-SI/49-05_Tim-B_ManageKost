@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan Sistem Manajemen Kos & Properti')

@section('content')
    <section class="mb-4">
        <div class="row g-3">
            <div class="col-sm-6 col-xl-3">
                <a href="{{ route('kamar.index') }}" class="text-decoration-none text-dark d-block h-100">
                    <div class="stat-card d-flex align-items-center justify-content-between gap-3">
                        <div>
                            <div class="text-muted small fw-semibold">Master Kamar</div>
                            <div class="h3 fw-bold mb-0 mt-1 tabular-nums">{{ $totalKamar }}</div>
                        </div>
                        <span class="stat-icon">
                            <i class="bi bi-door-open"></i>
                        </span>
                    </div>
                </a>
            </div>
            <div class="col-sm-6 col-xl-3">
                <a href="{{ route('penghuni.index') }}" class="text-decoration-none text-dark d-block h-100">
                    <div class="stat-card d-flex align-items-center justify-content-between gap-3">
                        <div>
                            <div class="text-muted small fw-semibold">Data Penghuni</div>
                            <div class="h3 fw-bold mb-0 mt-1 tabular-nums">{{ $totalPenghuni }}</div>
                        </div>
                        <span class="stat-icon" style="background-color: #DCFCE7;">
                            <i class="bi bi-people"></i>
                        </span>
                    </div>
                </a>
            </div>
            <div class="col-sm-6 col-xl-3">
                <a href="{{ route('housekeeper.index') }}" class="text-decoration-none text-dark d-block h-100">
                    <div class="stat-card d-flex align-items-center justify-content-between gap-3">
                        <div>
                            <div class="text-muted small fw-semibold">Housekeeper / Staff</div>
                            <div class="h3 fw-bold mb-0 mt-1 tabular-nums">{{ $totalHousekeeper }}</div>
                        </div>
                        <span class="stat-icon" style="background-color: #E0F2FE;">
                            <i class="bi bi-person-badge"></i>
                        </span>
                    </div>
                </a>
            </div>
            <div class="col-sm-6 col-xl-3">
                <a href="{{ route('inventaris.index') }}" class="text-decoration-none text-dark d-block h-100">
                    <div class="stat-card d-flex align-items-center justify-content-between gap-3">
                        <div>
                            <div class="text-muted small fw-semibold">Inventaris Aset</div>
                            <div class="h3 fw-bold mb-0 mt-1 tabular-nums">{{ $totalInventaris }}</div>
                        </div>
                        <span class="stat-icon" style="background-color: #FEF3C7;">
                            <i class="bi bi-box-seam"></i>
                        </span>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <div class="card">
        <div class="card-header d-flex align-items-center gap-2">
            <i class="bi bi-grid-1x2"></i>
            <span>Akses Cepat Modul</span>
        </div>
        <div class="card-body d-flex flex-wrap gap-2">
            <a href="{{ route('kamar.index') }}" class="btn btn-secondary">
                <i class="bi bi-door-open"></i>
                <span>Kelola Kamar</span>
            </a>
            <a href="{{ route('penghuni.index') }}" class="btn btn-primary">
                <i class="bi bi-people"></i>
                <span>Kelola Penghuni</span>
            </a>
            <a href="{{ route('housekeeper.index') }}" class="btn btn-secondary">
                <i class="bi bi-person-badge"></i>
                <span>Kelola Housekeeper</span>
            </a>
            <a href="{{ route('inventaris.index') }}" class="btn btn-secondary">
                <i class="bi bi-box-seam"></i>
                <span>Kelola Inventaris</span>
            </a>
        </div>
    </div>
@endsection
