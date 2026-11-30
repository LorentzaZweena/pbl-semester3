@extends('layouts.dosen')
@section('title', 'Dashboard Dosen Pembimbing')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Dashboard Dosen Pembimbing</h4>
    <p class="text-muted small mb-0">Kelola mahasiswa bimbingan PKL, validasi logbook & sesi bimbingan, serta input penilaian kampus.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="bg-white border rounded-4 p-3 shadow-sm h-100">
            <div class="small text-muted fw-semibold mb-1">Mahasiswa Bimbingan</div>
            <h3 class="fw-bold mb-0" style="color: var(--navy);">{{ $stats['bimbingan'] }}</h3>
            <small class="text-muted" style="font-size: 0.75rem;">Kuota: {{ $dosen->kuota_terpakai ?? 0 }} / {{ $dosen->kuota_maksimal ?? 10 }}</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="bg-white border rounded-4 p-3 shadow-sm h-100">
            <div class="small text-muted fw-semibold mb-1">Logbook Menunggu</div>
            <h3 class="fw-bold mb-0" style="color: #A86D12;">{{ $stats['log_pending'] }}</h3>
            <small class="text-muted" style="font-size: 0.75rem;">Perlu persetujuan dosen</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="bg-white border rounded-4 p-3 shadow-sm h-100">
            <div class="small text-muted fw-semibold mb-1">Bimbingan Menunggu</div>
            <h3 class="fw-bold mb-0" style="color: #B94141;">{{ $stats['bim_pending'] }}</h3>
            <small class="text-muted" style="font-size: 0.75rem;">Konsultasi laporan kampus</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="bg-white border rounded-4 p-3 shadow-sm h-100">
            <div class="small text-muted fw-semibold mb-1">Sudah Dinilai (F6)</div>
            <h3 class="fw-bold mb-0" style="color: #278052;">{{ $stats['sudah_dinilai'] }}</h3>
            <small class="text-muted" style="font-size: 0.75rem;">Dari {{ $stats['bimbingan'] }} mahasiswa</small>
        </div>
    </div>
</div>

<div class="bg-white border rounded-4 p-4 shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Daftar Mahasiswa Bimbingan PKL</h5>
        <span class="badge bg-light text-dark border">Homebase: {{ $dosen->prodi_homebase ?? 'TI' }}</span>
    </div>

    <div class="table-responsive">
        <table class="table align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Mahasiswa</th>
                    <th>Instansi Mitra</th>
                    <th>Periode PKL</th>
                    <th>Nilai Kampus (40%)</th>
                    <th>Nilai Akhir</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mahasiswaList as $m)
                <tr>
                    <td>
                        <div class="fw-bold">{{ $m->nama_lengkap }}</div>
                        <span class="text-muted">{{ $m->nim }} • {{ $m->prodi }} ({{ $m->kelas }})</span>
                    </td>
                    <td>{{ $m->nama_perusahaan ?? '-' }}</td>
                    <td>
                        {{ \Carbon\Carbon::parse($m->tanggal_mulai)->format('d/m/Y') }} –
                        {{ \Carbon\Carbon::parse($m->tanggal_selesai)->format('d/m/Y') }}
                    </td>
                    <td>
                        @if($m->rata_rata_kampus)
                            <span class="fw-bold" style="color: var(--navy);">{{ number_format($m->rata_rata_kampus, 1) }}</span>
                        @else
                            <span class="badge rounded-pill" style="background: #FFF2D7; color: #A86D12;">Belum Dinilai</span>
                        @endif
                    </td>
                    <td>
                        @if($m->nilai_akhir_angka)
                            <span class="badge rounded-pill px-3 py-2" style="background: #E5F4EA; color: #278052;">
                                {{ number_format($m->nilai_akhir_angka, 1) }} ({{ $m->nilai_akhir_huruf }})
                            </span>
                        @else
                            <span class="text-muted">Menunggu F5/F6</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="{{ route('dosen.bimbingan') }}" class="btn btn-sm btn-outline-primary rounded-3">Bimbingan</a>
                        <a href="{{ route('dosen.penilaian') }}" class="btn btn-sm text-white rounded-3" style="background: var(--navy);">Input Nilai</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">Belum ada mahasiswa bimbingan yang ditetapkan untuk Anda.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection