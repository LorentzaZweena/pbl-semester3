@extends('layouts.kps')
@section('title', 'Dokumen & Laporan KPS')

@section('content')
<style>
    @media print { .no-print, .sidebar, header { display: none !important; } .print-ttd { display: block !important; } }
    .print-ttd { display: none; }
</style>

<div class="bg-white border rounded-4 p-4 shadow-sm mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: #0F172A;">Laporan Resmi Pelaksanaan & Nilai PKL (KPS)</h4>
            <p class="text-muted small mb-0">Filter rekapitulasi berdasarkan kelas, semester, atau individu mahasiswa untuk dicetak.</p>
        </div>
        <button onclick="window.print()" class="btn text-white fw-semibold rounded-3 px-4 no-print" style="background: #17365D;">
            <i class="bi bi-printer-fill me-1"></i> Cetak Laporan KPS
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
                <a href="{{ route('kps.laporan') }}" class="btn btn-outline-secondary rounded-3">Reset</a>
            </div>
        </div>
    </form>
</div>

<div class="bg-white border rounded-4 p-4 shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>NIM & Nama</th>
                    <th>Kelas / Smt</th>
                    <th>Perusahaan Mitra</th>
                    <th>Dosen Pembimbing</th>
                    <th class="text-center">Nilai Akhir</th>
                    <th class="text-center">Predikat</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporanList as $row)
                <tr>
                    <td><div class="fw-bold">{{ $row->nama_lengkap }}</div><small class="text-muted">{{ $row->nim }}</small></td>
                    <td>{{ $row->kelas }} (Smt {{ $row->semester }})</td>
                    <td>{{ $row->nama_perusahaan ?? '-' }}</td>
                    <td>{{ $row->nama_dosbing ?? 'Belum ditetapkan' }}</td>
                    <td class="text-center fw-bold">{{ $row->nilai_akhir_angka ? number_format($row->nilai_akhir_angka, 2) : '-' }}</td>
                    <td class="text-center">{{ $row->nilai_akhir_huruf ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">Tidak ada data laporan.</td></tr>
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