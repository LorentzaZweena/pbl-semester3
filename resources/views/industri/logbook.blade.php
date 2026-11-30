@extends('layouts.industri')
@section('title', 'Validasi Logbook Harian (F3)')

@section('content')
<div class="bg-white border rounded-4 p-4 shadow-sm">
    <h4 class="fw-bold mb-1">Validasi Logbook Harian Mahasiswa (Form F3)</h4>
    <p class="text-muted small mb-4">Setujui aktivitas harian mahasiswa selama magang di perusahaan.</p>

    <div class="table-responsive">
        <table class="table table-hover align-middle small">
            <thead class="table-light">
                <tr>
                    <th>Tanggal & Minggu</th>
                    <th>Mahasiswa</th>
                    <th>Uraian Kegiatan</th>
                    <th>Status</th>
                    <th class="text-end" width="220">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logbooks as $log)
                <tr>
                    <td>
                        <div class="fw-bold">{{ \Carbon\Carbon::parse($log->tanggal)->translatedFormat('d M Y') }}</div>
                        <span class="badge bg-light text-dark border">Minggu ke-{{ $log->minggu_ke }}</span>
                    </td>
                    <td>
                        <div class="fw-bold">{{ $log->nama_lengkap }}</div>
                        <span class="text-muted">{{ $log->nim }}</span>
                    </td>
                    <td>
                        <div>{{ $log->uraian_kegiatan }}</div>
                        @if($log->catatan_pembimbing)
                            <small class="text-muted fst-italic">Catatan: {{ $log->catatan_pembimbing }}</small>
                        @endif
                    </td>
                    <td>
                        @if($log->status_validasi === 'disetujui')
                            <span class="badge rounded-pill" style="background: #E5F4EA; color: #278052;">Disetujui</span>
                        @elseif($log->status_validasi === 'ditolak')
                            <span class="badge rounded-pill" style="background: #FCE9E8; color: #B94141;">Ditolak</span>
                        @else
                            <span class="badge rounded-pill" style="background: #FFF2D7; color: #A86D12;">Menunggu</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <form action="{{ route('industri.logbook.validasi', $log->id) }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="status_validasi" value="disetujui">
                            <button type="submit" class="btn btn-sm text-white rounded-3" style="background: #278052;">
                                <i class="bi bi-check-circle me-1"></i> Setujui
                            </button>
                        </form>
                        <form action="{{ route('industri.logbook.validasi', $log->id) }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="status_validasi" value="ditolak">
                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">Tolak</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">Belum ada catatan logbook harian dari mahasiswa.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection