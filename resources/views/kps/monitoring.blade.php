@extends('layouts.kps')
@section('title', 'Monitoring & Laporan PKL KPS')

@section('content')
<style>
    @media print {
        .no-print, .sidebar, header { display: none !important; }
        .print-ttd { display: block !important; }
    }
    .print-ttd { display: none; }
</style>

<div class="bg-white border rounded-4 p-4 shadow-sm mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: #0F172A;">Monitoring & Rekapitulasi Nilai PKL (KPS)</h4>
            <p class="text-muted small mb-0">Rekapitulasi plot penempatan, pembimbing, nilai industri (60%), kampus (40%), dan status kelulusan mahasiswa.</p>
        </div>
        <button onclick="window.print()" class="btn text-white fw-semibold rounded-3 px-4 no-print" style="background: #17365D;">
            <i class="bi bi-printer-fill me-1"></i> Cetak Rekap Prodi
        </button>
    </div>

    <form method="GET" class="p-3 rounded-3 border bg-light no-print">
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label fw-bold small mb-1">Per Kelas</label>
                <select name="kelas" class="form-select rounded-3">
                    <option value="">-- Semua Kelas --</option>
                    @foreach($daftarKelas as $kls)
                        <option value="{{ $kls }}" {{ request('kelas') == $kls ? 'selected' : '' }}>{{ $kls }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold small mb-1">Per Semester</label>
                <select name="semester" class="form-select rounded-3">
                    <option value="">-- Semua Semester --</option>
                    @foreach($daftarSemester as $smt)
                        <option value="{{ $smt }}" {{ request('semester') == $smt ? 'selected' : '' }}>Semester {{ $smt }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold small mb-1">Per Individu (Nama / NIM)</label>
                <input type="text" name="individu" value="{{ request('individu') }}" class="form-control rounded-3" placeholder="Cari Nama atau NIM...">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn text-white fw-semibold rounded-3 w-100" style="background: #17365D;">Filter</button>
                <a href="{{ url()->current() }}" class="btn btn-outline-secondary rounded-3">Reset</a>
            </div>
        </div>
    </form>
</div>

<div class="bg-white border rounded-4 p-4 shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>NIM</th>
                    <th>Nama Mahasiswa</th>
                    <th>Kelas / Smt</th>
                    <th>Instansi & Dosbing</th>
                    <th class="text-center">Industri (60%)</th>
                    <th class="text-center">Kampus (40%)</th>
                    <th class="text-center">Nilai Akhir</th>
                    <th class="text-center">Grade</th>
                    <th class="text-center">Status Kelulusan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($monitoringList as $m)
                <tr>
                    <td class="fw-semibold">{{ $m->nim }}</td>
                    <td class="fw-bold text-dark">{{ $m->nama_lengkap }}</td>
                    <td>{{ $m->kelas }} (Smt {{ $m->semester }})</td>
                    <td>
                        <div class="fw-semibold">{{ $m->nama_perusahaan ?? '-' }}</div>
                        <small class="text-muted">Dosbing: {{ $m->nama_dosbing ?? 'Belum ditetapkan' }}</small>
                    </td>
                    <td class="text-center">{{ $m->rata_rata_industri ? number_format($m->rata_rata_industri, 2) : '-' }}</td>
                    <td class="text-center">{{ $m->rata_rata_kampus ? number_format($m->rata_rata_kampus, 2) : '-' }}</td>
                    <td class="text-center fw-bold">{{ $m->nilai_akhir_angka ? number_format($m->nilai_akhir_angka, 2) : '-' }}</td>
                    <td class="text-center">
                        @if($m->nilai_akhir_huruf)
                            <span class="badge bg-dark px-2 py-1">{{ $m->nilai_akhir_huruf }}</span>
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-center">
                        @if($m->status_kelulusan === 'lulus')
                            <span class="badge rounded-pill px-3 py-1" style="background: #E5F4EA; color: #278052;">Lulus</span>
                        @elseif($m->status_kelulusan === 'tidak_lulus')
                            <span class="badge rounded-pill px-3 py-1" style="background: #FCE9E8; color: #B94141;">Tidak Lulus</span>
                        @else
                            <span class="text-muted">Belum Lengkap</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center py-4 text-muted">Belum ada data mahasiswa.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="print-ttd mt-5 pt-3">
        <div class="d-flex justify-content-end">
            <div class="text-center" style="width: 260px;">
                <div>Depok, {{ now()->translatedFormat('d F Y') }}</div>
                <div class="mb-5">Koordinator Program Studi,</div>
                <div class="fw-bold text-decoration-underline">{{ $kps->nama_lengkap ?? 'Koordinator Program Studi' }}</div>
                <div>NIP. {{ $kps->nip ?? '-' }}</div>
            </div>
        </div>
    </div>
</div>
@endsection