@extends('layouts.admin')
@section('title', 'Monitoring Dokumen & Nilai')

@push('styles')
<style>
    @media print {
        aside, nav, .sidebar, .topbar, header, .no-print {
            display: none !important;
        }
        body, main, .content-wrapper, .container-fluid {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
            background: #fff !important;
        }
        .print-card {
            border: none !important;
            box-shadow: none !important;
            padding: 0 !important;
        }
        .print-only {
            display: block !important;
        }
        table {
            font-size: 11px !important;
            border-collapse: collapse !important;
            width: 100% !important;
        }
        table th, table td {
            border: 1px solid #000 !important;
            padding: 6px 8px !important;
            color: #000 !important;
        }
        @page {
            size: A4 landscape;
            margin: 1.5cm;
        }
    }
    .print-only {
        display: none;
    }
</style>
@endpush

@section('content')
<div class="bg-white border rounded-4 p-4 shadow-sm print-card">
    <div class="print-only mb-4">
        <div class="text-center border-bottom border-2 border-dark pb-2 mb-3">
            <div class="fw-bold text-uppercase" style="font-size: 14px;">Kementerian Pendidikan Tinggi, Sains, dan Teknologi</div>
            <div class="fw-bold text-uppercase" style="font-size: 16px;">Politeknik Negeri Jakarta</div>
            <div class="fw-bold text-uppercase" style="font-size: 14px;">Jurusan Teknik Informatika dan Komputer</div>
            <div style="font-size: 11px;">Jl. Prof. DR. G.A. Siwabessy, Kampus UI Depok 16425 • Laman: www.pnj.ac.id</div>
        </div>
        <div class="text-center mb-3">
            <h5 class="fw-bold text-uppercase mb-1" style="font-size: 14px;">Rekapitulasi Nilai & Kelulusan Praktik Kerja Lapangan (PKL)</h5>
            <div style="font-size: 12px;">
                Kelas: <strong>{{ request('kelas') ?: 'Semua Kelas' }}</strong> &nbsp;|&nbsp;
                Semester: <strong>{{ request('semester') ?: 'Semua Semester' }}</strong>
                @if(request('individu'))
                    &nbsp;|&nbsp; Filter: <strong>{{ request('individu') }}</strong>
                @endif
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <div>
            <h4 class="fw-bold mb-1">Monitoring Nilai & Kelulusan PKL</h4>
            <p class="text-muted small mb-0">Rekapitulasi nilai pembimbing industri (F5), kampus (F6), dan status kelulusan mahasiswa.</p>
        </div>
        <button type="button" onclick="window.print()" class="btn btn-sm text-white fw-semibold px-3 py-2 rounded-3" style="background: var(--navy);">
            <i class="bi bi-printer me-1"></i> Cetak Rekap Prodi
        </button>
    </div>

    <form method="GET" action="{{ url()->current() }}" class="row g-2 mb-4 p-3 rounded-3 border bg-light no-print">
        <div class="col-md-3">
            <label class="form-label small fw-semibold mb-1">Filter Kelas</label>
            <select name="kelas" class="form-select form-select-sm rounded-3">
                <option value="">Semua Kelas</option>
                @foreach($daftarKelas as $kls)
                    <option value="{{ $kls }}" {{ request('kelas') == $kls ? 'selected' : '' }}>{{ $kls }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold mb-1">Filter Semester</label>
            <select name="semester" class="form-select form-select-sm rounded-3">
                <option value="">Semua Semester</option>
                @foreach($daftarSemester as $smt)
                    <option value="{{ $smt }}" {{ request('semester') == $smt ? 'selected' : '' }}>Semester {{ $smt }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold mb-1">Cari Mahasiswa (Nama / NIM)</label>
            <input type="text" name="individu" value="{{ request('individu') }}"
                   placeholder="Ketik nama atau NIM..."
                   class="form-control form-control-sm rounded-3">
        </div>
        <div class="col-md-2 d-flex align-items-end gap-2">
            <button type="submit" class="btn btn-sm text-white fw-semibold w-100 rounded-3" style="background: var(--navy);">
                Filter
            </button>
            @if(request()->hasAny(['kelas', 'semester', 'individu']))
                <a href="{{ url()->current() }}" class="btn btn-sm btn-outline-secondary rounded-3">Reset</a>
            @endif
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered align-middle small mb-0">
            <thead class="table-light text-center">
                <tr>
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama Mahasiswa</th>
                    <th>Kelas / Smt</th>
                    <th>Instansi Mitra</th>
                    <th>Industri (60%)</th>
                    <th>Kampus (40%)</th>
                    <th>Nilai Akhir</th>
                    <th>Grade</th>
                    <th>Status Kelulusan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dataMonitoring as $idx => $m)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td class="text-center">{{ $m->nim }}</td>
                    <td class="fw-bold">{{ $m->nama_lengkap }}</td>
                    <td class="text-center">{{ $m->kelas ?? '-' }} / {{ $m->semester ?? '-' }}</td>
                    <td>{{ $m->nama_perusahaan ?? '-' }}</td>
                    <td class="text-center">{{ $m->rata_rata_industri ?? '-' }}</td>
                    <td class="text-center">{{ $m->rata_rata_kampus ?? '-' }}</td>
                    <td class="text-center fw-bold">{{ $m->nilai_akhir_angka ?? '-' }}</td>
                    <td class="text-center fw-bold">{{ $m->nilai_akhir_huruf ?? '-' }}</td>
                    <td class="text-center text-capitalize">{{ str_replace('_', ' ', $m->status_kelulusan ?? 'belum_lengkap') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="text-center py-4 text-muted">Data mahasiswa tidak ditemukan sesuai filter yang dipilih.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="print-only mt-4">
        <div class="d-flex justify-content-end">
            <div class="text-center" style="width: 260px; font-size: 12px;">
                <div>Depok, {{ now()->translatedFormat('d F Y') }}</div>
                <div>Admin Program Studi / Koordinator PKL,</div>
                <div style="height: 65px;"></div>
                <div class="fw-bold text-decoration-underline">{{ Auth::user()->name ?? 'Admin Prodi TIK' }}</div>
                <div>Jurusan Teknik Informatika dan Komputer PNJ</div>
            </div>
        </div>
    </div>
</div>
@endsection