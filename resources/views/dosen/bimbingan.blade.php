@extends('layouts.dosen')
@section('title', 'Logbook & Bimbingan Kampus')

@section('content')
<div class="bg-white border rounded-4 p-4 shadow-sm mb-4">
    <h4 class="fw-bold mb-1">Validasi Catatan Bimbingan Kampus</h4>
    <p class="text-muted small mb-3">Setujui sesi konsultasi penyusunan laporan PKL dengan mahasiswa.</p>

    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Tanggal</th>
                    <th>Mahasiswa</th>
                    <th>Topik Bahasan</th>
                    <th>Status</th>
                    <th class="text-end" width="160">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bimbinganList as $b)
                <tr>
                    <td class="fw-semibold">{{ \Carbon\Carbon::parse($b->tanggal_bimbingan)->translatedFormat('d M Y') }}</td>
                    <td>
                        <div class="fw-bold">{{ $b->nama_lengkap }}</div>
                        <span class="text-muted">{{ $b->nim }}</span>
                    </td>
                    <td>{{ $b->topik_bahasan }}</td>
                    <td>
                        @if($b->status_validasi === 'disetujui')
                            <span class="badge rounded-pill" style="background: #E5F4EA; color: #278052;">Disetujui</span>
                        @else
                            <span class="badge rounded-pill" style="background: #FFF2D7; color: #A86D12;">Menunggu</span>
                        @endif
                    </td>
                    <td class="text-end">
                        @if($b->status_validasi !== 'disetujui')
                        <form action="{{ route('dosen.bimbingan.validasi', $b->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm text-white rounded-3" style="background: #278052;">
                                <i class="bi bi-check-lg me-1"></i> Setujui
                            </button>
                        </form>
                        @else
                            <span class="text-muted small"><i class="bi bi-check2-all text-success"></i> Tervalidasi</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">Belum ada catatan bimbingan kampus dari mahasiswa.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="bg-white border rounded-4 p-4 shadow-sm">
    <h5 class="fw-bold mb-1">Monitoring & Persetujuan Logbook Harian</h5>
    <p class="text-muted small mb-3">Tinjau aktivitas harian mahasiswa bimbingan Anda.</p>

    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Tanggal & Minggu</th>
                    <th>Mahasiswa</th>
                    <th>Uraian Kegiatan</th>
                    <th>Validasi Industri</th>
                    <th>Persetujuan Dosen</th>
                    <th class="text-end" width="210">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logbookList as $log)
                <tr>
                    <td>
                        <div class="fw-bold">{{ \Carbon\Carbon::parse($log->tanggal)->translatedFormat('d M Y') }}</div>
                        <span class="badge bg-light text-dark border">Minggu ke-{{ $log->minggu_ke }}</span>
                    </td>
                    <td>
                        <div class="fw-bold">{{ $log->nama_lengkap }}</div>
                        <span class="text-muted">{{ $log->nim }}</span>
                    </td>
                    <td>{{ $log->uraian_kegiatan }}</td>
                    <td>
                        <span class="badge bg-light text-dark border text-capitalize">{{ $log->status_validasi }}</span>
                    </td>
                    <td>
                        @if($log->status_persetujuan_dosen === 'disetujui')
                            <span class="badge rounded-pill" style="background: #E5F4EA; color: #278052;">Disetujui</span>
                        @elseif($log->status_persetujuan_dosen === 'revisi')
                            <span class="badge rounded-pill" style="background: #FCE9E8; color: #B94141;">Revisi</span>
                        @else
                            <span class="badge rounded-pill" style="background: #FFF2D7; color: #A86D12;">Menunggu</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <form action="{{ route('dosen.logbook.validasi', $log->id) }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="status_persetujuan_dosen" value="disetujui">
                            <button type="submit" class="btn btn-sm text-white rounded-3" style="background: #278052;">Setujui</button>
                        </form>
                        <form action="{{ route('dosen.logbook.validasi', $log->id) }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="status_persetujuan_dosen" value="revisi">
                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">Revisi</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">Belum ada logbook harian yang masuk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection