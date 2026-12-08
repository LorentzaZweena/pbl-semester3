@extends('layouts.superadmin')
@section('title', 'Monitoring Global PKL')

@section('content')
<div class="bg-white border rounded-4 p-4 shadow-sm mb-4">
    <h4 class="fw-bold mb-1" style="color: #0F172A;">Monitoring Seluruh Pengajuan & Penempatan PKL</h4>
    <p class="text-muted small mb-0">Rekapitulasi menyeluruh status pengajuan mahasiswa, lokasi magang, dan dosen pembimbing tetap.</p>
</div>

<div class="bg-white border rounded-4 p-4 shadow-sm table-responsive">
    <table class="table align-middle small mb-0">
        <thead class="table-light">
            <tr>
                <th>Mahasiswa</th>
                <th>Perusahaan Mitra</th>
                <th>Periode PKL</th>
                <th>Dosen Pembimbing</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pengajuanList as $p)
            <tr>
                <td>
                    <div class="fw-bold">{{ $p->nama_mahasiswa }}</div>
                    <small class="text-muted">{{ $p->nim }} • {{ $p->prodi }} ({{ $p->kelas }})</small>
                </td>
                <td>{{ $p->nama_perusahaan ?? '-' }}</td>
                <td>{{ \Carbon\Carbon::parse($p->tanggal_mulai)->format('d M Y') }} – {{ \Carbon\Carbon::parse($p->tanggal_selesai)->format('d M Y') }}</td>
                <td>{{ $p->nama_dosbing ?? 'Belum ditetapkan' }}</td>
                <td>
                    <span class="badge rounded-pill px-3 py-1 text-capitalize" style="background: #E8F1FA; color: #17365D;">
                        {{ str_replace('_', ' ', $p->status_verifikasi) }}
                    </span>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada data pengajuan PKL.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection