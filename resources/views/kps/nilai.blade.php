@extends('layouts.kps')
@section('title', 'Data & Pengesahan Nilai')

@section('content')
<div class="bg-white border rounded-4 p-4 shadow-sm">
    <div class="mb-4">
        <h4 class="fw-bold mb-1" style="color: #0F172A;">Data & Pengesahan Nilai Akhir PKL</h4>
        <p class="text-muted small mb-0">Verifikasi gabungan nilai Pembimbing Industri (60% F5) dan Dosen Pembimbing Kampus (40% F6) sebelum disahkan.</p>
    </div>

    <div class="table-responsive">
        <table class="table align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Mahasiswa</th>
                    <th>Instansi</th>
                    <th class="text-center">F5 Industri (60%)</th>
                    <th class="text-center">F6 Kampus (40%)</th>
                    <th class="text-center">Nilai Akhir</th>
                    <th class="text-center">Status</th>
                    <th class="text-end">Pengesahan KPS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($nilaiList as $n)
                <tr>
                    <td><div class="fw-bold">{{ $n->nama_lengkap }}</div><small class="text-muted">{{ $n->nim }} • {{ $n->kelas }}</small></td>
                    <td>{{ $n->nama_perusahaan ?? '-' }}</td>
                    <td class="text-center">{{ $n->rata_rata_industri ? number_format($n->rata_rata_industri, 2) : '-' }}</td>
                    <td class="text-center">{{ $n->rata_rata_kampus ? number_format($n->rata_rata_kampus, 2) : '-' }}</td>
                    <td class="text-center fw-bold">
                        @if($n->nilai_akhir_angka)
                            {{ number_format($n->nilai_akhir_angka, 2) }} ({{ $n->nilai_akhir_huruf }})
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-center">
                        @if($n->status_kelulusan === 'lulus')
                            <span class="badge rounded-pill px-3 py-1" style="background: #E5F4EA; color: #278052;">Lulus</span>
                        @elseif($n->status_kelulusan === 'tidak_lulus')
                            <span class="badge rounded-pill px-3 py-1" style="background: #FCE9E8; color: #B94141;">Tidak Lulus</span>
                        @else
                            <span class="text-muted">Belum Lengkap</span>
                        @endif
                    </td>
                    <td class="text-end">
                        @if($n->nilai_akhir_angka)
                            <form action="{{ route('kps.nilai.sahkan', $n->pengajuan_id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm text-white fw-semibold rounded-3 px-3" style="background: #278052;">
                                    <i class="bi bi-patch-check-fill me-1"></i> Sahkan Nilai
                                </button>
                            </form>
                        @else
                            <button class="btn btn-sm btn-secondary rounded-3 px-3" disabled>Menunggu F5/F6</button>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada data penilaian mahasiswa.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection