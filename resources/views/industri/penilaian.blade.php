@extends('layouts.industri')
@section('title', 'Penilaian Pembimbing Industri (F5)')

@section('content')
<div class="bg-white border rounded-4 p-4 shadow-sm">
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Form Penilaian Magang — Pembimbing Industri (F5)</h4>
        <p class="text-muted small mb-0">Bobot penilaian industri sebesar <strong>60%</strong> dari nilai akhir PKL (komposisi 50% Softskill & 50% Hardskill).</p>
    </div>

    <div class="table-responsive">
        <table class="table align-middle small">
            <thead class="table-light">
                <tr>
                    <th>Mahasiswa</th>
                    <th>Skor Softskill (0–100)</th>
                    <th>Skor Hardskill (0–100)</th>
                    <th>Rata-rata F5</th>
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
                            {{ $m->rata_rata_industri ? 'Edit Nilai' : 'Input Nilai F5' }}
                        </button>
                    </td>
                </tr>

                <div class="modal fade" id="modalNilai{{ $m->pengajuan_id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 rounded-4 shadow">
                            <div class="modal-header border-bottom px-4 py-3" style="background: var(--bg-main);">
                                <div>
                                    <h5 class="modal-title fw-bold mb-0" style="color: var(--navy);">Input Nilai Industri (Form F5)</h5>
                                    <small class="text-muted">{{ $m->nama_lengkap }} ({{ $m->nim }})</small>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <form action="{{ route('industri.penilaian.simpan', $m->pengajuan_id) }}" method="POST">
                                @csrf
                                <div class="modal-body p-4">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold small">1. Nilai Kompetensi Softskill (50%)<span class="text-danger">*</span></label>
                                        <input type="number" step="0.01" min="0" max="100" name="skor_softskill"
                                               value="{{ $m->skor_softskill }}" class="form-control rounded-3"
                                               placeholder="Contoh: 88" required>
                                        <small class="text-muted" style="font-size: 0.74rem;">Mencakup komunikasi, berpikir kritis, kerja tim, inisiatif, dan literasi TIK.</small>
                                    </div>

                                    <div class="mb-0">
                                        <label class="form-label fw-bold small">2. Nilai Kompetensi Hardskill (50%)<span class="text-danger">*</span></label>
                                        <input type="number" step="0.01" min="0" max="100" name="skor_hardskill"
                                               value="{{ $m->skor_hardskill }}" class="form-control rounded-3"
                                               placeholder="Contoh: 90" required>
                                        <small class="text-muted" style="font-size: 0.74rem;">Mencakup deskripsi produk, spesifikasi, desain, implementasi, dan pengujian.</small>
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