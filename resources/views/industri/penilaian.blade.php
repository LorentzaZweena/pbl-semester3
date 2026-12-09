@extends('layouts.industri')
@section('title', 'Penilaian Pembimbing Industri (F5)')

@section('content')
<div class="bg-white border rounded-4 p-4 shadow-sm">
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Form Penilaian Magang — Pembimbing Industri (F5)</h4>
        <p class="text-muted small mb-0">Bobot penilaian industri sebesar <strong>60%</strong> dari nilai akhir PKL (50% Softskill & 50% Hardskill • Skala 5–10 per kriteria)[cite: 24, 59].</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success rounded-3 small">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger rounded-3 small mb-3">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Mahasiswa</th>
                    <th>Total Softskill (Maks 50)</th>
                    <th>Total Hardskill (Maks 50)</th>
                    <th>Nilai Akhir F5 (Maks 100)</th>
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
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">Belum ada mahasiswa magang untuk dinilai.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@foreach($mahasiswaList as $m)
@php
    $defaultSoftItem = $m->skor_softskill ? round($m->skor_softskill / 5, 2) : '';
    $defaultHardItem = $m->skor_hardskill ? round($m->skor_hardskill / 5, 2) : '';
@endphp
<div class="modal fade" id="modalNilai{{ $m->pengajuan_id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <form action="{{ route('industri.penilaian.simpan', $m->pengajuan_id) }}" method="POST" class="modal-content border-0 rounded-4 shadow">
            @csrf
            <div class="modal-header border-bottom px-4 py-3" style="background: var(--bg-main);">
                <div>
                    <h5 class="modal-title fw-bold mb-0" style="color: var(--navy);">Komponen Penilaian Pembimbing Industri (Form F5)</h5>
                    <small class="text-muted">{{ $m->nama_lengkap }} ({{ $m->nim }}) • Angka Mutu 5–10 per KUK (Pedoman PKL 2026)[cite: 59]</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body p-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 border h-100" style="background: #F8FAFC;">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="fw-bold small" style="color: var(--navy);">A. Kompetensi Softskill (50%)</span>
                                <span class="badge bg-primary-subtle text-primary" id="badgeSoft{{ $m->pengajuan_id }}">Total: {{ $m->skor_softskill ?? 0 }} / 50</span>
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
                                <label class="form-label small mb-1 text-dark">1.{{ $idx + 1 }} {{ $label }}</label>
                                <input type="number" step="0.5" min="5" max="10"
                                       placeholder="5 - 10"
                                       value="{{ $defaultSoftItem }}"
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
                                <span class="badge bg-success-subtle text-success" id="badgeHard{{ $m->pengajuan_id }}">Total: {{ $m->skor_hardskill ?? 0 }} / 50</span>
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
                                <label class="form-label small mb-1 text-dark">2.{{ $idx + 1 }} {{ $label }}</label>
                                <input type="number" step="0.5" min="5" max="10"
                                       placeholder="5 - 10"
                                       value="{{ $defaultHardItem }}"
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
@endforeach
@endsection

@push('scripts')
<script>
    function hitungF5(id) {
        const softInputs = document.querySelectorAll('.soft-input-' + id);
        const hardInputs = document.querySelectorAll('.hard-input-' + id);

        let sumSoft = 0, sumHard = 0;
        softInputs.forEach(el => sumSoft += parseFloat(el.value) || 0);
        hardInputs.forEach(el => sumHard += parseFloat(el.value) || 0);

        const totalSoft = sumSoft.toFixed(2);
        const totalHard = sumHard.toFixed(2);
        const totalF5   = (sumSoft + sumHard).toFixed(2);

        document.getElementById('inputSoft' + id).value = totalSoft;
        document.getElementById('inputHard' + id).value = totalHard;
        document.getElementById('badgeSoft' + id).innerText = 'Total: ' + totalSoft + ' / 50';
        document.getElementById('badgeHard' + id).innerText = 'Total: ' + totalHard + ' / 50';
        document.getElementById('totalF5' + id).innerText = totalF5;
    }
</script>
@endpush