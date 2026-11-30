@extends('layouts.dosen')
@section('title', 'Laporan & Dokumen Akhir (F7)')

@section('content')
<div class="bg-white border rounded-4 p-4 shadow-sm">
    <h4 class="fw-bold mb-1">Laporan Akhir & Kelengkapan Dokumen PKL</h4>
    <p class="text-muted small mb-4">Periksa draf laporan akhir PDF, tautan video demo produk, dan status sinkronisasi repositori mahasiswa bimbingan.</p>

    <div class="table-responsive">
        <table class="table align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Mahasiswa</th>
                    <th>Laporan Akhir (PDF)</th>
                    <th>Video Demo</th>
                    <th>Sinkronisasi Repo</th>
                    <th>Waktu Unggah</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dokumenList as $dok)
                <tr>
                    <td>
                        <div class="fw-bold">{{ $dok->nama_lengkap }}</div>
                        <span class="text-muted">{{ $dok->nim }} • {{ $dok->prodi }}</span>
                    </td>
                    <td>
                        @if($dok->file_laporan_akhir_pdf)
                            <a href="{{ route('dosen.dokumen.unduh', $dok->id) }}" target="_blank" class="btn btn-sm btn-light border rounded-3">
                                <i class="bi bi-file-pdf text-danger me-1"></i> Buka Laporan PDF
                            </a>
                        @else
                            <span class="text-muted">Belum diunggah</span>
                        @endif
                    </td>
                    <td>
                        @if($dok->link_video_demo)
                            <a href="{{ $dok->link_video_demo }}" target="_blank" class="text-decoration-none fw-semibold">
                                <i class="bi bi-play-circle me-1"></i> Tonton Demo
                            </a>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        @if($dok->status_sinkronisasi_repo)
                            <span class="badge rounded-pill" style="background: #E5F4EA; color: #278052;">Tersinkronisasi</span>
                        @else
                            <span class="badge rounded-pill" style="background: #FFF2D7; color: #A86D12;">Belum</span>
                        @endif
                    </td>
                    <td class="text-muted">{{ $dok->uploaded_at ? \Carbon\Carbon::parse($dok->uploaded_at)->format('d/m/Y H:i') : '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">Belum ada mahasiswa bimbingan yang mengunggah dokumen akhir.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection