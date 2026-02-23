@extends('layouts.app')

@section('title', 'Rekapitulasi Pegawai')

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-users me-2"></i>
                        Data Rekapitulasi Kehadiran Pegawai
                    </h3>
                    <div class="card-tools">
                        <a href="{{ url('/admin/laporan/export-rekap-pegawai?format=excel&bulan=' . ($bulan ?? now()->month) . '&tahun=' . ($tahun ?? now()->year)) }}" 
                           class="btn btn-success btn-sm">
                            <i class="fas fa-file-excel"></i> Export Excel
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Filter Bulan & Tahun -->
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <form method="GET" action="{{ url('/admin/laporan/rekap-pegawai') }}" class="form-inline">
                                <div class="form-group me-3">
                                    <label for="bulan" class="me-2"><strong>Filter Periode:</strong></label>
                                    <select name="bulan" id="bulan" class="form-control form-control-sm">
                                        @php
                                            $bulanIndo = [
                                                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 
                                                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 
                                                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                                            ];
                                            $bulanValue = $bulan ?? now()->month;
                                            $tahunValue = $tahun ?? now()->year;
                                        @endphp
                                        @foreach($bulanIndo as $key => $namaBulan)
                                            <option value="{{ $key }}" {{ $bulanValue == $key ? 'selected' : '' }}>
                                                {{ $namaBulan }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group me-3">
                                    <select name="tahun" id="tahun" class="form-control form-control-sm">
                                        @for($i = now()->year; $i >= now()->year - 5; $i--)
                                            <option value="{{ $i }}" {{ $tahunValue == $i ? 'selected' : '' }}>
                                                {{ $i }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary btn-sm me-2">
                                    <i class="fas fa-filter"></i> Filter
                                </button>
                                <a href="{{ url('/admin/laporan/rekap-pegawai') }}" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-sync"></i> Reset
                                </a>
                            </form>
                        </div>
                    </div>

                    <!-- Statistics Cards -->
                    <div class="row mb-4">
                        <div class="col-md-3 col-sm-6">
                            <div class="info-box bg-info">
                                <span class="info-box-icon"><i class="fas fa-user-check"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Total Pegawai</span>
                                    <span class="info-box-number">{{ number_format($totalPegawai ?? 0) }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <div class="info-box bg-success">
                                <span class="info-box-icon"><i class="fas fa-calendar-check"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Total Kehadiran</span>
                                    <span class="info-box-number">{{ number_format($totalHadir ?? 0) }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <div class="info-box bg-warning">
                                <span class="info-box-icon"><i class="fas fa-clock"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Total Terlambat</span>
                                    <span class="info-box-number">{{ number_format($totalTerlambat ?? 0) }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <div class="info-box bg-danger">
                                <span class="info-box-icon"><i class="fas fa-percentage"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Persentase Hadir</span>
                                    <span class="info-box-number">{{ $persentaseHadir ?? 0 }}%</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                            <thead class="thead-dark">
                                <tr>
                                    <th width="5%" class="text-center">No</th>
                                    <th width="30%">Nama Pegawai</th>
                                    <th width="15%" class="text-center">
                                        <i class="fas fa-calendar-alt"></i> Total Absen
                                    </th>
                                    <th width="15%" class="text-center">
                                        <i class="fas fa-check-circle text-success"></i> Hadir
                                    </th>
                                    <th width="15%" class="text-center">
                                        <i class="fas fa-clock text-warning"></i> Terlambat
                                    </th>
                                    <th width="20%" class="text-center">
                                        <i class="fas fa-percentage"></i> % Kehadiran
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pegawais ?? [] as $index => $pegawai)
                                <tr>
                                    <td class="text-center">{{ ($pegawais->firstItem() ?? 1) + $index }}</td>
                                    <td>
                                        <strong>{{ $pegawai->name }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $pegawai->email }}</small>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-secondary">
                                            {{ number_format($pegawai->total_absen ?? 0) }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-success">
                                            {{ number_format($pegawai->hadir ?? 0) }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-warning text-dark">
                                            {{ number_format($pegawai->terlambat ?? 0) }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        @php
                                            $persen = ($pegawai->total_absen ?? 0) > 0 
                                                ? round((($pegawai->hadir ?? 0) / ($pegawai->total_absen ?? 1)) * 100, 2) 
                                                : 0;
                                            $badgeClass = $persen >= 90 ? 'success' : ($persen >= 75 ? 'warning text-dark' : 'danger');
                                        @endphp
                                        <span class="badge bg-{{ $badgeClass }}">
                                            {{ $persen }}%
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <div class="mb-3">
                                            <i class="fas fa-inbox fa-3x text-muted"></i>
                                        </div>
                                        <p class="text-muted h5">
                                            <strong>Tidak ada data pegawai</strong>
                                        </p>
                                        <p class="text-muted">
                                            Silakan cek filter periode atau tambahkan data pegawai terlebih dahulu
                                        </p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if(isset($pegawais) && $pegawais->hasPages())
                    <div class="mt-4">
                        {{ $pegawais->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .info-box {
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        margin-bottom: 1rem;
        border-radius: 0.5rem;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        min-height: 80px;
    }
    
    .info-box:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }
    
    .info-box-icon {
        padding: 1.25rem;
        font-size: 1.875rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 80px;
        height: 80px;
        border-radius: 0.25rem;
    }
    
    .info-box-content {
        padding: 1.25rem 0;
        flex: 1;
    }
    
    .info-box-text {
        display: block;
        font-size: 0.9rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: rgba(255,255,255,0.9);
    }
    
    .info-box-number {
        display: block;
        font-weight: 700;
        font-size: 1.8rem;
        color: white;
        margin-top: 5px;
    }
    
    .table thead th {
        vertical-align: middle;
        font-weight: 600;
        background-color: #f8f9fa;
    }
    
    .badge {
        font-size: 0.85rem;
        padding: 0.5em 0.9em;
        font-weight: 600;
        border-radius: 0.25rem;
    }
    
    .table td {
        vertical-align: middle;
    }
    
    .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .card-title {
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    @media (max-width: 768px) {
        .info-box {
            margin-bottom: 0.75rem;
        }
        
        .table-responsive {
            font-size: 0.85rem;
        }

        .form-inline .form-group {
            margin-bottom: 0.5rem;
        }
    }
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Filter form submission with loading indicator
    $('form').on('submit', function() {
        const submitBtn = $(this).find('button[type="submit"]');
        submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Memproses...');
        submitBtn.prop('disabled', true);
    });
});
</script>
@endpush