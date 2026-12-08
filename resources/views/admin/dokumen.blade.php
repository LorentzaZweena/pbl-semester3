@extends('layouts.admin')
@section('title', 'Rekap Nilai & Plot Mahasiswa PKL')

@section('content')
<style>
    @media print {
        .no-print, .sidebar, header { display: none !important; }
        .bg-white { border: none !important; box-shadow: none !important; }
        body { background: #fff !important; }
    }
</style>

<div class="bg-white border rounded-4 p-4 shadow-sm mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: #0F172A;">Laporan Rekapitulasi Plot & Nilai PKL Mahasiswa</h4>
            <p class="text-muted small mb-0">Pantau penempatan perusahaan, pembimbing industri & kampus, serta akumulasi nilai akhir (60% F5 + 40% F6).</p>
        </div>
        <button onclick="window.print()" class="btn text-white fw-semibold rounded-3 px-4 no-print" style="background: #17365D;">
            <i class="bi bi-printer-fill me-1"></i> Cetak Rekap Laporan
        </button>
    </div>

    <form method="GET" action="{{ route('admin.dokumen') }}" class="p-3 rounded-3 border bg-light no-print">
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label fw-bold small mb-1">1. Filter Per Kelas</label>
                <select name="kelas" class="form-select rounded-3">
                    <option value="">-- Semua Kelas --</option>
                    @foreach($daftarKelas as $kls)
                        <option value="{{ $kls }}" {{ request('kelas') == $kls ? 'selected' : '' }}>{{ $kls }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold small mb-1">2. Filter Per Semester</label>
                <select name="semester" class="form-select rounded-3">
                    <option value="">-- Semua Semester --</option>
                    @foreach($daftarSemester as $smt)
                        <option value="{{ $smt }}" {{ request('semester') == $smt ? 'selected' : '' }}>Semester {{ $smt }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold small mb-1">3. Filter Per Individu (Nama / NIM)</label>
                <input type="text" name="individu" value="{{ request('individu') }}"
                       class="form-control rounded-3" placeholder="Ketik Nama Mahasiswa atau NIM...">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn text-white fw-semibold rounded-3 w-100" style="background: #17365D;">
                    <i class="bi bi-funnel-fill me-1"></i> Filter
                </button>
                <a href="{{ route('admin.dokumen') }}" class="btn btn-outline-secondary rounded-3" title="Reset Filter">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>
        </div>
    </form>
</div>

<div class="bg-white border rounded-4 p-4 shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Mahasiswa</th>
                    <th>Kelas & Semester</th>
                    <th>Plot Perusahaan (PT)</th>
                    <th>Plot Pembimbing</th>
                    <th class="text-center">F5 Industri (60%)</th>
                    <th class="text-center">F6 Kampus (40%)</th>
                    <th class="text-center">Nilai Akhir</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rekapList as $row)
                <tr>
                    <td>
                        <div class="fw-bold text-dark">{{ $row->nama_lengkap }}</div>
                        <span class="text-muted">{{ $row->nim }} • {{ $row->prodi }}</span>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border">{{ $row->kelas }}</span>
                        <div class="text-muted mt-1">Semester {{ $row->semester }}</div>
                    </td>
                    <td class="fw-semibold">{{ $row->nama_perusahaan ?? '-' }}</td>
                    <td>
                        <div><small class="text-muted">Kampus:</small> <strong>{{ $row->nama_dosbing ?? 'Belum ditetapkan' }}</strong></div>
                        <div><small class="text-muted">Industri:</small> {{ $row->nama_mentor ?? '-' }}</div>
                    </td>
                    <td class="text-center fw-semibold">{{ $row->rata_rata_industri ? number_format($row->rata_rata_industri, 1) : '-' }}</td>
                    <td class="text-center fw-semibold">{{ $row->rata_rata_kampus ? number_format($row->rata_rata_kampus, 1) : '-' }}</td>
                    <td class="text-center">
                        @if($row->nilai_akhir_angka)
                            <span class="fw-bold fs-6" style="color: #17365D;">{{ number_format($row->nilai_akhir_angka, 1) }}</span>
                            <span class="badge bg-dark ms-1">{{ $row->nilai_akhir_huruf }}</span>
                        @else
                            <span class="text-muted">Belum Lengkap</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($row->status_kelulusan === 'lulus')
                            <span class="badge rounded-pill px-3 py-1" style="background: #E5F4EA; color: #278052;">Lulus</span>
                        @elseif($row->status_kelulusan === 'tidak_lulus')
                            <span class="badge rounded-pill px-3 py-1" style="background: #FCE9E8; color: #B94141;">Tidak Lulus</span>
                        @else
                            <span class="badge rounded-pill px-3 py-1" style="background: #FFF2D7; color: #A86D12;">Proses</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-4 text-muted">Tidak ada data mahasiswa yang sesuai dengan filter.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection