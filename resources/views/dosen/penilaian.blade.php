@extends('layouts.dosen')
@section('title', 'Penilaian Pembimbing Kampus (F6)')

@section('content')
<div class="bg-white border rounded-4 p-4 shadow-sm">
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Form Penilaian Magang — Pembimbing Kampus (F6)</h4>
        <p class="text-muted small mb-0">Bobot penilaian kampus sebesar <strong>40%</strong> dari nilai akhir PKL (30% Pelaporan, 40% Presentasi, 30% Bimbingan).</p>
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
                    <th>Sesi Bimbingan</th>
                    <th>Pelaporan (30)</th>
                    <th>Presentasi (40)</th>
                    <th>Bimbingan (30)</th>
                    <th>Total F6</th>
                    <th>Nilai Akhir (60/40)</th>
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
                    <td>
                        <span class="badge {{ $m->bisa_dinilai ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' }}">
                            {{ $m->sesi_terpenuhi }}/{{ $m->syarat_sesi }} Sesi
                        </span>
                    </td>
                    <td>{{ $m->skor_laporan ?? '-' }}</td>
                    <td>{{ $m->skor_presentasi ?? '-' }}</td>
                    <td>{{ $m->skor_bimbingan ?? '-' }}</td>
                    <td class="fw-bold" style="color: var(--navy);">{{ $m->rata_rata_kampus ?? '-' }}</td>
                    <td>
                        @if($m->nilai_akhir_angka)
                            <span class="fw-bold text-success">{{ $m->nilai_akhir_angka }} ({{ $m->nilai_akhir_huruf }})</span>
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
                                    data-bs-target="#modalF6{{ $m->pengajuan_id }}">
                                {{ $m->rata_rata_kampus ? 'Edit Nilai F6' : 'Input Nilai F6' }}
                            </button>
                        @else
                            <button type="button" class="btn btn-sm btn-secondary rounded-3 px-3" disabled>
                                Terkunci ({{ $m->sesi_terpenuhi }}/4)
                            </button>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-4 text-muted">Belum ada mahasiswa bimbingan untuk dinilai.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@foreach($mahasiswaList as $m)
@if($m->bisa_dinilai)
@php
    $defLap  = $m->skor_laporan ? round($m->skor_laporan / 3, 2) : '';
    $defPres = $m->skor_presentasi ? round($m->skor_presentasi / 4, 2) : '';
    $defBim  = $m->skor_bimbingan ? round($m->skor_bimbingan / 2, 2) : '';
@endphp
<div class="modal fade" id="modalF6{{ $m->pengajuan_id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <form action="{{ route('dosen.penilaian.simpan', $m->pengajuan_id) }}" method="POST" class="modal-content border-0 rounded-4 shadow">
            @csrf
            <div class="modal-header border-bottom px-4 py-3" style="background: var(--bg-main);">
                <div>
                    <h5 class="modal-title fw-bold mb-0" style="color: var(--navy);">Form Penilaian Magang — Pembimbing PNJ (Form F6)</h5>
                    <small class="text-muted">{{ $m->nama_lengkap }} ({{ $m->nim }}) • Sesuai Pedoman PKL 2026</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body p-4">
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="p-3 rounded-3 border h-100" style="background: #F8FAFC;">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="fw-bold small" style="color: var(--navy);">1. Pelaporan (30%)</span>
                                <span class="badge bg-primary-subtle text-primary" id="badgeLap{{ $m->pengajuan_id }}">Total: {{ $m->skor_laporan ?? 0 }} / 30</span>
                            </div>
                            @php
                                $lapItems = [
                                    'Kesesuaian judul Magang dengan produk yang dihasilkan',
                                    'Penggunaan Tata bahasa & Tata tulis dengan baik dan benar',
                                    'Penyusunan laporan magang sesuai format & kerangka standar',
                                ];
                            @endphp
                            @foreach($lapItems as $idx => $label)
                            <div class="mb-2">
                                <label class="form-label small mb-1 text-dark">1.{{ $idx + 1 }} {{ $label }}</label>
                                <input type="number" step="0.5" min="5" max="10" placeholder="5 - 10"
                                       value="{{ $defLap }}"
                                       class="form-control form-control-sm rounded-3 lap-input-{{ $m->pengajuan_id }}"
                                       oninput="hitungF6({{ $m->pengajuan_id }})" required>
                            </div>
                            @endforeach
                            <input type="hidden" name="skor_laporan" id="inputLap{{ $m->pengajuan_id }}" value="{{ $m->skor_laporan ?? 0 }}">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="p-3 rounded-3 border h-100" style="background: #F8FAFC;">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="fw-bold small" style="color: var(--navy);">2. Presentasi (40%)</span>
                                <span class="badge bg-info-subtle text-info" id="badgePres{{ $m->pengajuan_id }}">Total: {{ $m->skor_presentasi ?? 0 }} / 40</span>
                            </div>
                            @php
                                $presItems = [
                                    'Pengetahuan praktis sesuai dengan kegiatan magang',
                                    'Kemampuan menjawab pertanyaan dengan tepat dan jelas',
                                    'Etika / sikap yang baik selama presentasi',
                                    'Justifikasi kesesuaian kegiatan magang dengan profil lulusan PS',
                                ];
                            @endphp
                            @foreach($presItems as $idx => $label)
                            <div class="mb-2">
                                <label class="form-label small mb-1 text-dark">2.{{ $idx + 1 }} {{ $label }}</label>
                                <input type="number" step="0.5" min="5" max="10" placeholder="5 - 10"
                                       value="{{ $defPres }}"
                                       class="form-control form-control-sm rounded-3 pres-input-{{ $m->pengajuan_id }}"
                                       oninput="hitungF6({{ $m->pengajuan_id }})" required>
                            </div>
                            @endforeach
                            <input type="hidden" name="skor_presentasi" id="inputPres{{ $m->pengajuan_id }}" value="{{ $m->skor_presentasi ?? 0 }}">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="p-3 rounded-3 border h-100" style="background: #F8FAFC;">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="fw-bold small" style="color: var(--navy);">3. Bimbingan (30%)</span>
                                <span class="badge bg-success-subtle text-success" id="badgeBim{{ $m->pengajuan_id }}">Total: {{ $m->skor_bimbingan ?? 0 }} / 30</span>
                            </div>
                            @php
                                $bimItems = [
                                    'Melakukan bimbingan minimal 4 kali',
                                    'Menunjukkan bukti kemajuan bimbingan secara berkala',
                                ];
                            @endphp
                            @foreach($bimItems as $idx => $label)
                            <div class="mb-2">
                                <label class="form-label small mb-1 text-dark">3.{{ $idx + 1 }} {{ $label }}</label>
                                <input type="number" step="0.5" min="5" max="15" placeholder="5 - 15"
                                       value="{{ $defBim }}"
                                       class="form-control form-control-sm rounded-3 bim-input-{{ $m->pengajuan_id }}"
                                       oninput="hitungF6({{ $m->pengajuan_id }})" required>
                            </div>
                            @endforeach
                            <input type="hidden" name="skor_bimbingan" id="inputBim{{ $m->pengajuan_id }}" value="{{ $m->skor_bimbingan ?? 0 }}">
                        </div>
                    </div>
                </div>

                <div class="mt-3 p-3 rounded-3 d-flex justify-content-between align-items-center" style="background: #E8F1FA;">
                    <span class="small fw-bold" style="color: var(--navy);">Total Nilai Pembimbing PNJ (F6):</span>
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
@endif
@endforeach
@endsection

@push('scripts')
<script>
    function hitungF6(id) {
        let sumLap = 0, sumPres = 0, sumBim = 0;
        document.querySelectorAll('.lap-input-' + id).forEach(el => sumLap += parseFloat(el.value) || 0);
        document.querySelectorAll('.pres-input-' + id).forEach(el => sumPres += parseFloat(el.value) || 0);
        document.querySelectorAll('.bim-input-' + id).forEach(el => sumBim += parseFloat(el.value) || 0);

        const totalF6 = (sumLap + sumPres + sumBim).toFixed(2);

        document.getElementById('inputLap' + id).value = sumLap.toFixed(2);
        document.getElementById('inputPres' + id).value = sumPres.toFixed(2);
        document.getElementById('inputBim' + id).value = sumBim.toFixed(2);

        document.getElementById('badgeLap' + id).innerText  = 'Total: ' + sumLap.toFixed(2) + ' / 30';
        document.getElementById('badgePres' + id).innerText = 'Total: ' + sumPres.toFixed(2) + ' / 40';
        document.getElementById('badgeBim' + id).innerText  = 'Total: ' + sumBim.toFixed(2) + ' / 30';
        document.getElementById('totalF6' + id).innerText   = totalF6;
    }
</script>
@endpush