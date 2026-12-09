@extends('layouts.kps')
@section('title', 'Monitoring Pelaksanaan PKL')

@section('content')
<div class="bg-white border rounded-4 p-4 shadow-sm">
    <div class="mb-4">
        <h4 class="fw-bold mb-1" style="color: #0F172A;">Monitoring Pelaksanaan & Logbook PKL Mahasiswa</h4>
        <p class="text-muted small mb-0">Pantau ketercapaian sesi bimbingan industri (minimal 10 sesi) dan bimbingan dosen kampus (minimal 4 sesi).</p>
    </div>

    <div class="table-responsive">
        <table class="table align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Mahasiswa</th>
                    <th>Instansi & Periode</th>
                    <th>Dosen Pembimbing</th>
                    <th class="text-center">Sesi Industri</th>
                    <th class="text-center">Sesi Kampus</th>
                    <th class="text-center">Status PKL</th>
                </tr>
            </thead>
            <tbody>
                @forelse($monitoringList as $m)
                <tr>
                    <td>
                        <div class="fw-bold text-dark">{{ $m->nama_lengkap }}</div>
                        <span class="text-muted">{{ $m->nim }} • {{ $m->kelas }} (Smt {{ $m->semester }})</span>
                    </td>
                    <td>
                        <div class="fw-semibold">{{ $m->nama_perusahaan ?? '-' }}</div>
                        <small class="text-muted">{{ \Carbon\Carbon::parse($m->tanggal_mulai)->format('d M Y') }} – {{ \Carbon\Carbon::parse($m->tanggal_selesai)->format('d M Y') }}</small>
                    </td>
                    <td>{{ $m->nama_dosbing ?? 'Belum ditetapkan' }}</td>
                    <td class="text-center">
                        <span class="badge {{ $m->sesi_industri >= 10 ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning-emphasis' }} px-3 py-1">
                            {{ $m->sesi_industri }} / 10 Sesi
                        </span>
                    </td>
                    <td class="text-center">
                        <span class="badge {{ $m->sesi_kampus >= 4 ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning-emphasis' }} px-3 py-1">
                            {{ $m->sesi_kampus }} / 4 Sesi
                        </span>
                    </td>
                    <td class="text-center">
                        <span class="badge rounded-pill px-3 py-1 text-capitalize" style="background: #E8F1FA; color: #17365D;">
                            {{ str_replace('_', ' ', $m->status_verifikasi) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada mahasiswa yang melaksanakan PKL.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection