@extends('layouts.dosen')
@section('title', 'Penilaian Dosen Pembimbing (F6)')

@section('content')
<div class="bg-white border rounded-4 p-4 shadow-sm">
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Form Penilaian Magang — Dosen Pembimbing (F6)</h4>
        <p class="text-muted small mb-0">Bobot penilaian dosen pembimbing kampus sebesar <strong>40%</strong> dari nilai akhir PKL (30% Bimbingan, 40% Laporan, 30% Presentasi).</p>
    </div>

    <div class="table-responsive">
        <table class="table align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Mahasiswa</th>
                    <th>Bimbingan (30%)</th>
                    <th>Laporan (40%)</th>
                    <th>Presentasi (30%)</th>
                    <th>Rata-rata F6</th>
                    <th>Nilai Akhir (60% F5 + 40% F6)</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mahasiswaList as $m)
                <tr>
                    <td>
                        <div class="fw-bold">{{ $m->nama_lengkap }}</div>
                        <span class="text-muted">{{ $m->nim }} • {{ $m->prodi }}</span>
                        <div class="mt-1">
                            <span class="badge {{ $m->bisa_dinilai ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning-emphasis' }}">
                                Sesi Bimbingan: {{ $m->sesi_terpenuhi ?? 0 }}/4
                            </span>
                        </div>
                    </td>
                    <td>{{ $m->skor_bimbingan ?? '-' }}</td>
                    <td>{{ $m->skor_laporan ?? '-' }}</td>
                    <td>{{ $m->skor_presentasi ?? '-' }}</td>
                    <td class="fw-bold" style="color: var(--navy);">{{ $m->rata_rata_kampus ?? '-' }}</td>
                    <td>
                        @if($m->nilai_akhir_angka)
                            <span class="badge rounded-pill px-3 py-2" style="background: #E5F4EA; color: #278052;">
                                {{ number_format($m->nilai_akhir_angka, 1) }} ({{ $m->nilai_akhir_huruf }})
                            </span>
                        @else
                            <span class="text-muted">Menunggu F5/F6</span>
                        @endif
                    </td>
                    <td class="text-end">
                        @if($m->bisa_dinilai)
                            <button type="button"
                                    class="btn btn-sm text-white fw-semibold px-3 rounded-3"
                                    style="background: var(--navy);"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalNilaiKampus{{ $m->pengajuan_id }}">
                                {{ $m->rata_rata_kampus ? 'Edit Rincian Nilai' : 'Input Nilai F6' }}
                            </button>
                        @else
                            <button type="button"
                                    class="btn btn-sm btn-secondary fw-semibold px-3 rounded-3"
                                    disabled
                                    title="Minimal 4 sesi bimbingan kampus harus disetujui terlebih dahulu">
                                <i class="bi bi-lock-fill me-1"></i> Terkunci ({{ $m->sesi_terpenuhi ?? 0 }}/4 Sesi)
                            </button>
                        @endif
                    </td>
                </tr>

                <div class="modal fade" id="modalNilaiKampus{{ $m->pengajuan_id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content border-0 rounded-4 shadow">
                            <div class="modal-header border-bottom px-4 py-3" style="background: var(--bg-main);">
                                <div>
                                    <h5 class="modal-title fw-bold mb-0" style="color: var(--navy);">Komponen Penilaian Dosen Pembimbing (Form F6)</h5>
                                    <small class="text-muted">{{ $m->nama_lengkap }} ({{ $m->nim }}) • Skala 0–100</small>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <form action="{{ route('dosen.penilaian.simpan', $m->pengajuan_id) }}" method="POST">
                                @csrf
                                <div class="modal-body p-4">
                                    <div class="p-3 rounded-3 border mb-3" style="background: #F8FAFC;">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="fw-bold small" style="color: var(--navy);">A. Proses Bimbingan & Kedisiplinan (Bobot 30%)</span>
                                            <span class="badge bg-primary-subtle text-primary" id="badgeBim{{ $m->pengajuan_id }}">Skor: {{ $m->skor_bimbingan ?? 0 }}</span>
                                        </div>
                                        <div class="row g-2">
                                            <div class="col-md-6">
                                                <label class="form-label small mb-1">1. Keaktifan & Frekuensi Konsultasi</label>
                                                <input type="number" step="0.01" min="0" max="100" value="{{ $m->skor_bimbingan }}"
                                                       class="form-control form-control-sm rounded-3 bim-input-{{ $m->pengajuan_id }}"
                                                       oninput="hitungF6({{ $m->pengajuan_id }})" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label small mb-1">2. Ketepatan Tindak Lanjut Revisi</label>
                                                <input type="number" step="0.01" min="0" max="100" value="{{ $m->skor_bimbingan }}"
                                                       class="form-control form-control-sm rounded-3 bim-input-{{ $m->pengajuan_id }}"
                                                       oninput="hitungF6({{ $m->pengajuan_id }})" required>
                                            </div>
                                        </div>
                                        <input type="hidden" name="skor_bimbingan" id="inputBim{{ $m->pengajuan_id }}" value="{{ $m->skor_bimbingan ?? 0 }}">
                                    </div>

                                    <div class="p-3 rounded-3 border mb-3" style="background: #F8FAFC;">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="fw-bold small" style="color: var(--navy);">B. Kualitas Laporan Akhir PKL (Bobot 40%)</span>
                                            <span class="badge bg-primary-subtle text-primary" id="badgeLap{{ $m->pengajuan_id }}">Skor: {{ $m->skor_laporan ?? 0 }}</span>
                                        </div>
                                        <div class="row g-2">
                                            <div class="col-md-6">
                                                <label class="form-label small mb-1">1. Sistematika & Tata Tulis Pedoman PNJ</label>
                                                <input type="number" step="0.01" min="0" max="100" value="{{ $m->skor_laporan }}"
                                                       class="form-control form-control-sm rounded-3 lap-input-{{ $m->pengajuan_id }}"
                                                       oninput="hitungF6({{ $m->pengajuan_id }})" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label small mb-1">2. Kedalaman Analisis & Pembahasan Teknis</label>
                                                <input type="number" step="0.01" min="0" max="100" value="{{ $m->skor_laporan }}"
                                                       class="form-control form-control-sm rounded-3 lap-input-{{ $m->pengajuan_id }}"
                                                       oninput="hitungF6({{ $m->pengajuan_id }})" required>
                                            </div>
                                        </div>
                                        <input type="hidden" name="skor_laporan" id="inputLap{{ $m->pengajuan_id }}" value="{{ $m->skor_laporan ?? 0 }}">
                                    </div>

                                    <div class="p-3 rounded-3 border mb-3" style="background: #F8FAFC;">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="fw-bold small" style="color: var(--navy);">C. Presentasi & Demo Produk PKL (Bobot 30%)</span>
                                            <span class="badge bg-primary-subtle text-primary" id="badgePres{{ $m->pengajuan_id }}">Skor: {{ $m->skor_presentasi ?? 0 }}</span>
                                        </div>
                                        <div class="row g-2">
                                            <div class="col-md-6">
                                                <label class="form-label small mb-1">1. Penyampaian Materi & Demo Aplikasi</label>
                                                <input type="number" step="0.01" min="0" max="100" value="{{ $m->skor_presentasi }}"
                                                       class="form-control form-control-sm rounded-3 pres-input-{{ $m->pengajuan_id }}"
                                                       oninput="hitungF6({{ $m->pengajuan_id }})" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label small mb-1">2. Penguasaan Materi & Tanya Jawab</label>
                                                <input type="number" step="0.01" min="0" max="100" value="{{ $m->skor_presentasi }}"
                                                       class="form-control form-control-sm rounded-3 pres-input-{{ $m->pengajuan_id }}"
                                                       oninput="hitungF6({{ $m->pengajuan_id }})" required>
                                            </div>
                                        </div>
                                        <input type="hidden" name="skor_presentasi" id="inputPres{{ $m->pengajuan_id }}" value="{{ $m->skor_presentasi ?? 0 }}">
                                    </div>

                                    <div class="p-3 rounded-3 d-flex justify-content-between align-items-center" style="background: #E8F1FA;">
                                        <span class="small fw-bold" style="color: var(--navy);">Total Nilai Dosen Pembimbing (F6):</span>
                                        <span class="fw-bold fs-5" style="color: var(--navy);" id="totalF6{{ $m->pengajuan_id }}">{{ $m->rata_rata_kampus ?? '0.00' }}</span>
                                    </div>
                                </div>

                                <div class="modal-footer border-top px-4 py-3">
                                    <button type="button" class="btn btn-light border rounded-3 px-4" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn text-white fw-semibold rounded-3 px-4" style="background: #278052;">
                                        Simpan Nilai F6
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">Belum ada mahasiswa bimbingan untuk dinilai.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function hitungF6(id) {
        const bim = document.querySelectorAll('.bim-input-' + id);
        const lap = document.querySelectorAll('.lap-input-' + id);
        const pres = document.querySelectorAll('.pres-input-' + id);

        let sBim = 0, sLap = 0, sPres = 0;
        bim.forEach(el => sBim += parseFloat(el.value) || 0);
        lap.forEach(el => sLap += parseFloat(el.value) || 0);
        pres.forEach(el => sPres += parseFloat(el.value) || 0);

        const avgBim = (sBim / bim.length).toFixed(2);
        const avgLap = (sLap / lap.length).toFixed(2);
        const avgPres = (sPres / pres.length).toFixed(2);
        const totalF6 = ((avgBim * 0.30) + (avgLap * 0.40) + (avgPres * 0.30)).toFixed(2);

        document.getElementById('inputBim' + id).value = avgBim;
        document.getElementById('inputLap' + id).value = avgLap;
        document.getElementById('inputPres' + id).value = avgPres;

        document.getElementById('badgeBim' + id).innerText = 'Skor: ' + avgBim;
        document.getElementById('badgeLap' + id).innerText = 'Skor: ' + avgLap;
        document.getElementById('badgePres' + id).innerText = 'Skor: ' + avgPres;
        document.getElementById('totalF6' + id).innerText = totalF6;
    }
</script>
@endpush