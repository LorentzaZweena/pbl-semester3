@extends('layouts.dosen')
@section('title', 'Penilaian Dosen Pembimbing (F6)')

@section('content')
<div class="bg-white border rounded-4 p-4 shadow-sm">
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Form Penilaian Magang — Dosen Pembimbing (F6)</h4>
        <p class="text-muted small mb-0">Bobot penilaian dosen pembimbing kampus sebesar <strong>40%</strong> dari nilai akhir PKL (Bimbingan, Laporan, dan Presentasi).</p>
    </div>

    <div class="table-responsive">
        <table class="table align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Mahasiswa</th>
                    <th>Bimbingan</th>
                    <th>Laporan</th>
                    <th>Presentasi</th>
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
                        <button type="button"
                                class="btn btn-sm text-white fw-semibold px-3 rounded-3"
                                style="background: var(--navy);"
                                data-bs-toggle="modal"
                                data-bs-target="#modalNilaiKampus{{ $m->pengajuan_id }}">
                            {{ $m->rata_rata_kampus ? 'Edit Nilai' : 'Input Nilai F6' }}
                        </button>
                    </td>
                </tr>

                <div class="modal fade" id="modalNilaiKampus{{ $m->pengajuan_id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 rounded-4 shadow">
                            <div class="modal-header border-bottom px-4 py-3" style="background: var(--bg-main);">
                                <div>
                                    <h5 class="modal-title fw-bold mb-0" style="color: var(--navy);">Input Nilai Kampus (Form F6)</h5>
                                    <small class="text-muted">{{ $m->nama_lengkap }} ({{ $m->nim }})</small>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <form action="{{ route('dosen.penilaian.simpan', $m->pengajuan_id) }}" method="POST">
                                @csrf
                                <div class="modal-body p-4">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold small">1. Nilai Proses Bimbingan (0–100)<span class="text-danger">*</span></label>
                                        <input type="number" step="0.01" min="0" max="100" name="skor_bimbingan"
                                               value="{{ $m->skor_bimbingan }}" class="form-control rounded-3"
                                               placeholder="Contoh: 88" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold small">2. Nilai Laporan Akhir PKL (0–100)<span class="text-danger">*</span></label>
                                        <input type="number" step="0.01" min="0" max="100" name="skor_laporan"
                                               value="{{ $m->skor_laporan }}" class="form-control rounded-3"
                                               placeholder="Contoh: 86" required>
                                    </div>

                                    <div class="mb-0">
                                        <label class="form-label fw-bold small">3. Nilai Presentasi / Sidang PKL (0–100)<span class="text-danger">*</span></label>
                                        <input type="number" step="0.01" min="0" max="100" name="skor_presentasi"
                                               value="{{ $m->skor_presentasi }}" class="form-control rounded-3"
                                               placeholder="Contoh: 90" required>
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