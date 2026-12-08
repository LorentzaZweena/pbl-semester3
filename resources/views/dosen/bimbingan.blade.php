@extends('layouts.dosen')
@section('title', 'Validasi Logbook & Bimbingan')

@section('content')
<div class="bg-white border rounded-4 p-4 shadow-sm">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: #0F172A;">Validasi Logbook Sesi Bimbingan Kampus</h4>
            <p class="text-muted small mb-0">Tinjau dan setujui catatan sesi pertemuan bimbingan PKL dari mahasiswa bimbingan Anda.</p>
        </div>
        <span class="badge px-3 py-2 rounded-pill" style="background: #E8F1FA; color: #17365D;">
            Total Sesi Masuk: {{ $logbookKampus->count() }}
        </span>
    </div>

    <div class="table-responsive">
        <table class="table align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Sesi & Tanggal</th>
                    <th>Mahasiswa</th>
                    <th>Topik / Materi Bimbingan</th>
                    <th>Status</th>
                    <th class="text-end">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logbookKampus as $item)
                <tr>
                    <td class="text-nowrap">
                        <span class="badge bg-dark-subtle text-dark mb-1">Sesi {{ $item->minggu_ke }}</span>
                        <div class="text-muted">{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</div>
                    </td>
                    <td>
                        <div class="fw-bold text-dark">{{ $item->nama_mahasiswa }}</div>
                        <div class="text-muted">{{ $item->nim }} • {{ $item->nama_perusahaan ?? '-' }}</div>
                    </td>
                    <td style="max-width: 340px;">
                        <div class="text-dark" style="white-space: pre-line;">{{ $item->uraian_kegiatan }}</div>
                        @if($item->catatan_pembimbing)
                            <small class="text-primary d-block mt-1">Catatan Anda: {{ $item->catatan_pembimbing }}</small>
                        @endif
                    </td>
                    <td>
                        @php
                            $badge = match($item->status_persetujuan_dosen) {
                                'disetujui' => 'background: #E5F4EA; color: #278052;',
                                'revisi'    => 'background: #FCE9E8; color: #B94141;',
                                default     => 'background: #FFF2D7; color: #A86D12;',
                            };
                        @endphp
                        <span class="badge rounded-pill px-3 py-1 text-capitalize" style="{{ $badge }}">
                            {{ $item->status_persetujuan_dosen }}
                        </span>
                    </td>
                    <td class="text-end text-nowrap">
                        <form action="{{ route('dosen.logbook.validasi', $item->id) }}" method="POST" class="d-inline-flex gap-1 align-items-center">
                            @csrf
                            <input type="text" name="catatan" value="{{ $item->catatan_pembimbing }}"
                                   class="form-control form-control-sm rounded-3" placeholder="Catatan dosen..." style="width: 150px;">
                            <button type="submit" name="status" value="disetujui" class="btn btn-sm text-white fw-semibold rounded-3" style="background: #278052;">
                                Setujui
                            </button>
                            <button type="submit" name="status" value="revisi" class="btn btn-sm btn-outline-danger fw-semibold rounded-3">
                                Revisi
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">
                        Belum ada sesi bimbingan kampus yang masuk untuk mahasiswa bimbingan Anda.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection