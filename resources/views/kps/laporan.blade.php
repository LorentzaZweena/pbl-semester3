@extends('layouts.kps')
@section('title', 'Laporan Evaluasi & Nilai PKL KPS')

@section('content')
<style>
    @media print {
        .no-print, .sidebar, header { display: none !important; }
        .print-footer { display: block !important; }
    }
    .print-footer { display: none; }
</style>

<div class="bg-white border rounded-4 p-4 shadow-sm mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: #0F172A;">Laporan Evaluasi Pelaksanaan & Nilai PKL — Prodi {{ $prodi }}</h4>
            <p class="text-muted small mb-0">Rekapitulasi resmi untuk evaluasi Koordinator Program Studi (KPS) Jurusan TIK PNJ.</p>
        </div>
        <button onclick="window.print()" class="btn text-white fw-semibold rounded-3 px-4 no-print" style="background: #17365D;">
            <i class="bi bi-file-earmark-pdf-fill me-1"></i> Cetak Laporan KPS
        </button>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-3 border bg-light">
                <div class="text-muted small">Total Peserta PKL</div>
                <div class="fs-4 fw-bold" style="color: #17365D;">{{ $ringkasan['total_mhs'] }} Mhs</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-3 border bg-light">
                <div class="text-muted small">Sudah Terplot Dosbing</div>
                <div class="fs-4 fw-bold text-primary">{{ $ringkasan['sudah_plot'] }} Mhs</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-3 border bg-light">
                <div class="text-muted small">Dinyatakan Lulus</div>
                <div class="fs-4 fw-bold text-success">{{ $ringkasan['lulus'] }} Mhs</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-3 border bg-light">
                <div class="text-muted small">Rata-rata Nilai Prodi</div>
                <div class="fs-4 fw-bold text-dark">{{ $ringkasan['rata_prodi'] }}</div>
            </div>
        </div>
    </div>

    <form method="GET" action="{{ route('kps.laporan') }}" class="row g-2 align-items-end no-print">
        <div class="col-md-3">
            <label class="form-label fw-bold small mb-1">Kelas</label>
            <select name="kelas" class="form-select rounded-3">
                <option value="">Semua Kelas</option>
                @foreach($daftarKelas as $k)
                    <option value="{{ $k }}" {{ request('kelas') == $k ? 'selected' : '' }}>{{ $k }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label fw-bold small mb-1">Semester</label>
            <select name="semester" class="form-select rounded-3">
                <option value="">Semua Semester</option>
                @foreach($daftarSemester as $s)
                    <option value="{{ $s }}" {{ request('semester') == $s ? 'selected' : '' }}>Semester {{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-bold small mb-1">Nama / NIM Mahasiswa</label>
            <input type="text" name="individu" value="{{ request('individu') }}" class="form-control rounded-3" placeholder="Cari mahasiswa...">
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn text-white fw-semibold rounded-3 w-100" style="background: #17365D;">Terapkan</button>
            <a href="{{ route('kps.laporan') }}" class="btn btn-outline-secondary rounded-3">Reset</a>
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
                    <th>Instansi Mitra</th>
                    <th>Dosen Pembimbing</th>
                    <th class="text-center">Nilai Industri</th>
                    <th class="text-center">Nilai Kampus</th>
                    <th class="text-center">Nilai Akhir</th>
                    <th class="text-center">Predikat</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporanList as $item)
                <tr>
                    <td>
                        <div class="fw-bold">{{ $item->nama_lengkap }}</div>
                        <small class="text-muted">{{ $item->nim }}</small>
                    </td>
                    <td>{{ $item->kelas }} (Smt {{ $item->semester }})</td>
                    <td>{{ $item->nama_perusahaan ?? '-' }}</td>
                    <td>{{ $item->nama_dosbing ?? 'Belum ditetapkan' }}</td>
                    <td class="text-center">{{ $item->rata_rata_industri ?? '-' }}</td>
                    <td class="text-center">{{ $item->rata_rata_kampus ?? '-' }}</td>
                    <td class="text-center fw-bold">{{ $item->nilai_akhir_angka ? number_format($item->nilai_akhir_angka, 1) : '-' }}</td>
                    <td class="text-center">
                        @if($item->nilai_akhir_huruf)
                            <span class="badge bg-success-subtle text-success px-3 py-1">{{ $item->nilai_akhir_huruf }}</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center py-4 text-muted">Belum ada data laporan untuk prodi ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="print-footer mt-5 pt-3">
        <div class="d-flex justify-content-end">
            <div class="text-center" style="width: 260px;">
                <div>Depok, {{ now()->translatedFormat('d F Y') }}</div>
                <div class="mb-5">Koordinator Program Studi {{ $prodi }},</div>
                <div class="fw-bold text-decoration-underline">{{ $kps->nama_lengkap ?? 'Koordinator Program Studi' }}</div>
                <div>NIP. {{ $kps->nip ?? '-' }}</div>
            </div>
        </div>
    </div>
</div>
@endsection