@extends('layouts.industri')
@section('title', 'Penilaian Pembimbing Industri (F5)')

@section('content')
<div class="bg-white border rounded-4 p-4 shadow-sm">
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Form Penilaian Magang — Pembimbing Industri (F5)</h4>
        <p class="text-muted small mb-0">Bobot penilaian industri sebesar <strong>60%</strong> dari nilai akhir PKL (50% Softskill & 50% Hardskill).</p>
    </div>

    <div class="table-responsive">
        <table class="table align-middle small">
            <thead class="table-light">
                <tr>
                    <th>Mahasiswa</th>
                    <th>Rata-rata Softskill (50%)</th>
                    <th>Rata-rata Hardskill (50%)</th>
                    <th>Nilai Akhir F5</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mahasiswaList as $m)
                <tr>
                    <td>
                        <div class="fw-bold">{{ $m->nama_lengkap }}</div>
                        <span class="text-muted">{{ $m->nim }} • {{ $m->prodi }}</span>
                    </td>
                    <td>{{ $m->skor_softskill ?? '-' }}</td>
                    <td>{{ $m->skor_hardskill ?? '-' }}</td>
                    <td class="fw-bold fs-6" style="color: var(--navy);">{{ $m->rata_rata_industri ?? '-' }}</td>
                    <td class="text-end">
                        <button type="button"
                                class="btn btn-sm text-white fw-semibold px-3 rounded-3"
                                style="background: var(--navy);"
                                data-bs-toggle="modal"
                                data-bs-target="#modalNilai{{ $m->pengajuan_id }}">
                            {{ $m->rata_rata_industri ? 'Edit Rincian Nilai' : 'Input Nilai F5' }}
                        </button>
                    </td>
                </tr>

                <div class="modal fade" id="modalNilai{{ $m->pengajuan_id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content border-0 rounded-4 shadow">
                            <div class="modal-header border-bottom px-4 py-3" style="background: var(--bg-main);">
                                <div>
                                    <h5 class="modal-title fw-bold mb-0" style="color: var(--navy);">Komponen Penilaian Pembimbing Industri (Form F5)</h5>
                                    <small class="text-muted">{{ $m->nama_lengkap }} ({{ $m->nim }}) • Skala 0–100</small>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <form action="{{ route('industri.penilaian.simpan', $m->pengajuan_id) }}" method="POST">
                                @csrf
                                <div class="modal-body p-4">
                                    <div class="row g-4">
                                        <div class="col-md-6">
                                            <div class="p-3 rounded-3 border h-100" style="background: #F8FAFC;">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <span class="fw-bold small" style="color: var(--navy);">A. Kompetensi Softskill (50%)</span>
                                                    <span class="badge bg-primary-subtle text-primary" id="badgeSoft{{ $m->pengajuan_id }}">Rata-rata: {{ $m->skor_softskill ?? 0 }}</span>
                                                </div>

                                                @php
                                                    $softItems = [
                                                        'Komunikasi & Etika Kerja',
                                                        'Kemampuan Berpikir Kritis & Problem Solving',
                                                        'Kerja Sama Tim (Teamwork)',
                                                        'Inisiatif, Kemandirian & Disiplin',
                                                        'Literasi Teknologi & Adaptasi',
                                                    ];
                                                @endphp

                                                @foreach($softItems as $idx => $label)
                                                <div class="mb-2">
                                                    <label class="form-label small mb-1 text-dark">{{ $idx + 1 }}. {{ $label }}</label>
                                                    <input type="number" step="0.01" min="0" max="100"
                                                           value="{{ $m->skor_softskill }}"
                                                           class="form-control form-control-sm rounded-3 soft-input-{{ $m->pengajuan_id }}"
                                                           oninput="hitungF5({{ $m->pengajuan_id }})" required>
                                                </div>
                                                @endforeach

                                                <input type="hidden" name="skor_softskill" id="inputSoft{{ $m->pengajuan_id }}" value="{{ $m->skor_softskill ?? 0 }}">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="p-3 rounded-3 border h-100" style="background: #F8FAFC;">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <span class="fw-bold small" style="color: var(--navy);">B. Kompetensi Hardskill (50%)</span>
                                                    <span class="badge bg-success-subtle text-success" id="badgeHard{{ $m->pengajuan_id }}">Rata-rata: {{ $m->skor_hardskill ?? 0 }}</span>
                                                </div>

                                                @php
                                                    $hardItems = [
                                                        'Analisis Kebutuhan & Deskripsi Produk',
                                                        'Perancangan & Spesifikasi Teknis',
                                                        'Implementasi & Kualitas Kode/Sistem',
                                                        'Pengujian & Validasi Hasil Kerja',
                                                        'Dokumentasi Teknis & Ketepatan Target',
                                                    ];
                                                @endphp

                                                @foreach($hardItems as $idx => $label)
                                                <div class="mb-2">
                                                    <label class="form-label small mb-1 text-dark">{{ $idx + 1 }}. {{ $label }}</label>
                                                    <input type="number" step="0.01" min="0" max="100"
                                                           value="{{ $m->skor_hardskill }}"
                                                           class="form-control form-control-sm rounded-3 hard-input-{{ $m->pengajuan_id }}"
                                                           oninput="hitungF5({{ $m->pengajuan_id }})" required>
                                                </div>
                                                @endforeach

                                                <input type="hidden" name="skor_hardskill" id="inputHard{{ $m->pengajuan_id }}" value="{{ $m->skor_hardskill ?? 0 }}">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-3 p-3 rounded-3 d-flex justify-content-between align-items-center" style="background: #E8F1FA;">
                                        <span class="small fw-bold" style="color: var(--navy);">Total Nilai Pembimbing Industri (F5):</span>
                                        <span class="fw-bold fs-5" style="color: var(--navy);" id="totalF5{{ $m->pengajuan_id }}">{{ $m->rata_rata_industri ?? '0.00' }}</span>
                                    </div>
                                </div>

                                <div class="modal-footer border-top px-4 py-3">
                                    <button type="button" class="btn btn-light border rounded-3 px-4" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn text-white fw-semibold rounded-3 px-4" style="background: #278052;">
                                        Simpan Nilai F5
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">Belum ada mahasiswa magang untuk dinilai.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function hitungF5(id) {
        const softInputs = document.querySelectorAll('.soft-input-' + id);
        const hardInputs = document.querySelectorAll('.hard-input-' + id);

        let sumSoft = 0, sumHard = 0;
        softInputs.forEach(el => sumSoft += parseFloat(el.value) || 0);
        hardInputs.forEach(el => sumHard += parseFloat(el.value) || 0);

        const avgSoft = (sumSoft / softInputs.length).toFixed(2);
        const avgHard = (sumHard / hardInputs.length).toFixed(2);
        const totalF5 = ((parseFloat(avgSoft) + parseFloat(avgHard)) / 2).toFixed(2);

        document.getElementById('inputSoft' + id).value = avgSoft;
        document.getElementById('inputHard' + id).value = avgHard;
        document.getElementById('badgeSoft' + id).innerText = 'Rata-rata: ' + avgSoft;
        document.getElementById('badgeHard' + id).innerText = 'Rata-rata: ' + avgHard;
        document.getElementById('totalF5' + id).innerText = totalF5;
    }
</script>
@endpush