@extends('layouts.mahasiswa')
@section('title', 'Pengajuan Surat Pengantar & PKL')

@section('content')
@php
    $tahapPengantarSelesai = isset($pengajuan) && in_array($pengajuan->status_surat_pengantar, ['menunggu_terbit', 'terbit']);
    $tahapLoASelesai = isset($pengajuan) && !empty($pengajuan->file_bukti_keterimaan);
    $cachedLoA = session('cached_loa'); 
@endphp

<div class="bg-white border rounded-4 p-4 shadow-sm mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h4 class="fw-bold mb-1" style="color: #0F172A;">Alur Administrasi Pengajuan PKL</h4>
            <p class="text-muted small mb-0">Selesaikan permohonan Surat Pengantar terlebih dahulu sebelum mengunggah Bukti Penerimaan (LoA).</p>
        </div>
        <span class="badge px-3 py-2 rounded-pill" style="background: #E8F1FA; color: #17365D;">
            Prodi: {{ $mahasiswa->prodi ?? 'TI' }} • {{ $mahasiswa->nim ?? '' }}
        </span>
    </div>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="p-3 rounded-3 border d-flex align-items-center gap-3 h-100"
                 style="background: {{ !$tahapPengantarSelesai ? '#F0F7FF' : '#E5F4EA' }}; border-color: {{ !$tahapPengantarSelesai ? '#93B4D8' : '#A7F3D0' }} !important;">
                <div class="rounded-circle fw-bold d-flex align-items-center justify-content-center text-white flex-shrink-0"
                     style="width: 34px; height: 34px; background: {{ !$tahapPengantarSelesai ? '#17365D' : '#278052' }};">
                    1
                </div>
                <div>
                    <div class="fw-bold small">Surat Pengantar</div>
                    <small class="text-muted">Permohonan surat resmi jurusan.</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-3 rounded-3 border d-flex align-items-center gap-3 h-100"
                 style="background: {{ $tahapLoASelesai ? '#E5F4EA' : ($tahapPengantarSelesai ? '#F0F7FF' : '#F8FAFC') }};">
                <div class="rounded-circle fw-bold d-flex align-items-center justify-content-center {{ $tahapPengantarSelesai ? 'text-white' : 'text-muted bg-light border' }} flex-shrink-0"
                     style="width: 34px; height: 34px; background: {{ $tahapLoASelesai ? '#278052' : ($tahapPengantarSelesai ? '#17365D' : '') }};">
                    2
                </div>
                <div>
                    <div class="fw-bold small">Bukti Penerimaan (LoA)</div>
                    <small class="text-muted">Unggah LoA & pilih 3 opsi dosbing.</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-3 rounded-3 border d-flex align-items-center gap-3 h-100"
                 style="background: {{ $tahapLoASelesai ? '#F0F7FF' : '#F8FAFC' }};">
                <div class="rounded-circle fw-bold d-flex align-items-center justify-content-center {{ $tahapLoASelesai ? 'text-white' : 'text-muted bg-light border' }} flex-shrink-0"
                     style="width: 34px; height: 34px; {{ $tahapLoASelesai ? 'background: #17365D;' : '' }}">
                    3
                </div>
                <div>
                    <div class="fw-bold small">Verifikasi Admin Prodi</div>
                    <small class="text-muted">Penetapan dosen & pengesahan PKL.</small>
                </div>
            </div>
        </div>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-danger border-0 rounded-4 p-3 mb-4 small">
        <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Terjadi kesalahan input (data & file kamu tetap tersimpan, silakan perbaiki bagian bertanda merah):</div>
        <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if(!$pengajuan || $pengajuan->status_surat_pengantar === 'belum_ajukan')
<div class="bg-white border rounded-4 p-4 shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-1" style="color: #17365D;">Tahap 1 — Permohonan Surat Pengantar PKL</h5>
            <p class="text-muted small mb-0">Validasi berjalan otomatis saat kamu mengisi formulir.</p>
        </div>
        <span class="badge bg-light text-dark border px-3 py-2">Langkah 1 dari 2</span>
    </div>

    <form action="{{ route('mahasiswa.surat_pengantar.store') }}" method="POST" id="formSuratPengantar" novalidate>
        @csrf
        <div class="row g-4">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label fw-bold small">Nama Perusahaan / Instansi Tujuan<span class="text-danger">*</span></label>
                    <input type="text" name="nama_perusahaan" id="namaPerusahaan"
                           value="{{ old('nama_perusahaan') }}"
                           class="form-control rounded-3 draft-field @error('nama_perusahaan') is-invalid @enderror"
                           placeholder="Contoh: PT Telkom Indonesia" required minlength="3">
                    <div class="invalid-feedback" id="errNamaPerusahaan">Nama perusahaan wajib diisi minimal 3 karakter.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small">Bidang / Posisi Magang<span class="text-danger">*</span></label>
                    <input type="text" name="bidang_industri" id="bidangIndustri"
                           value="{{ old('bidang_industri') }}"
                           class="form-control rounded-3 draft-field @error('bidang_industri') is-invalid @enderror"
                           placeholder="Contoh: Software Development / Network Engineer" required minlength="3">
                    <div class="invalid-feedback" id="errBidangIndustri">Bidang magang wajib diisi minimal 3 karakter.</div>
                </div>

                <div class="mb-0">
                    <label class="form-label fw-bold small">Alamat Lengkap Perusahaan<span class="text-danger">*</span></label>
                    <textarea name="alamat_perusahaan" id="alamatPerusahaan" rows="2"
                              class="form-control rounded-3 draft-field @error('alamat_perusahaan') is-invalid @enderror"
                              placeholder="Contoh: Jl. Sudirman Kav. 10, Jakarta Selatan" required minlength="10">{{ old('alamat_perusahaan') }}</textarea>
                    <div class="invalid-feedback" id="errAlamatPerusahaan">Alamat lengkap perusahaan wajib diisi minimal 10 karakter.</div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label fw-bold small">Ditujukan Kepada (HRD / Pimpinan)<span class="text-danger">*</span></label>
                    <input type="text" name="kontak_hrd" id="kontakHrd"
                           value="{{ old('kontak_hrd') }}"
                           class="form-control rounded-3 draft-field @error('kontak_hrd') is-invalid @enderror"
                           placeholder="Contoh: Manajer HRD PT Telkom Indonesia" required minlength="3">
                    <div class="invalid-feedback" id="errKontakHrd">Tujuan surat (HRD/Pimpinan) wajib diisi.</div>
                </div>

                <div class="p-3 rounded-3 border" style="background: #F8FAFC;">
                    <label class="form-label fw-bold small mb-2">Rencana Periode Magang<span class="text-danger">*</span></label>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="small text-muted mb-1">Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai" id="tglMulai"
                                   value="{{ old('tanggal_mulai') }}"
                                   min="{{ date('Y-m-d') }}"
                                   class="form-control rounded-3 draft-field @error('tanggal_mulai') is-invalid @enderror" required>
                        </div>
                        <div class="col-6">
                            <label class="small text-muted mb-1">Tanggal Selesai</label>
                            <input type="date" name="tanggal_selesai" id="tglSelesai"
                                   value="{{ old('tanggal_selesai') }}"
                                   min="{{ date('Y-m-d', strtotime('+28 days')) }}"
                                   class="form-control rounded-3 draft-field @error('tanggal_selesai') is-invalid @enderror" required>
                        </div>
                    </div>

                    <div id="infoDurasi" class="mt-2 small fw-semibold text-muted">
                        <i class="bi bi-info-circle me-1"></i> Pilih tanggal mulai & selesai (minimal 28 hari kalender, bukan hari Minggu).
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
            <small class="text-muted"><i class="bi bi-shield-check text-success me-1"></i> Isian otomatis tersimpan sementara jika terjadi error.</small>
            <button type="submit" id="btnSubmitPengantar" class="btn text-white fw-semibold px-4 py-2 rounded-3" style="background: #17365D;">
                <i class="bi bi-send-check me-1"></i> Ajukan Surat Pengantar
            </button>
        </div>
    </form>
</div>

@elseif(!$tahapLoASelesai || $pengajuan->status_verifikasi === 'revisi')
<div class="bg-white border rounded-4 p-4 shadow-sm">
    <div class="p-3 rounded-3 border mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2"
         style="background: #E5F4EA; border-color: #A7F3D0 !important;">
        <div>
            <div class="fw-bold small" style="color: #278052;">
                <i class="bi bi-check-circle-fill me-1"></i> Permohonan Surat Pengantar Tercatat ({{ $pengajuan->nama_perusahaan }})
            </div>
            <small class="text-dark">
                Periode: <strong>{{ \Carbon\Carbon::parse($pengajuan->tanggal_mulai)->translatedFormat('d M Y') }}</strong> s.d.
                <strong>{{ \Carbon\Carbon::parse($pengajuan->tanggal_selesai)->translatedFormat('d M Y') }}</strong>
            </small>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <a href="{{ route('mahasiswa.pengajuan.cetakSurat', $pengajuan->id) }}" target="_blank"
               class="btn btn-sm text-white fw-semibold px-3 py-2 rounded-3" style="background: #17365D;">
                <i class="bi bi-printer me-1"></i> Lihat / Unduh Surat Pengantar PDF
            </a>
            <span class="badge bg-white text-success border px-3 py-2">Siap Lanjut Unggah LoA</span>
        </div>
    </div>

    @if($pengajuan->status_verifikasi === 'revisi' && $pengajuan->catatan_admin)
        <div class="alert alert-warning border-0 rounded-3 small mb-4">
            <strong>Catatan Revisi Admin Prodi:</strong> {{ $pengajuan->catatan_admin }}
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-1" style="color: #17365D;">Tahap 2 — Unggah Bukti Penerimaan (LoA) & Usulan Dosbing</h5>
            <p class="text-muted small mb-0">File PDF langsung divalidasi & di-cache begitu dipilih agar tidak hilang saat terjadi kesalahan.</p>
        </div>
        <span class="badge bg-light text-dark border px-3 py-2">Langkah 2 dari 2</span>
    </div>

    <form action="{{ route('mahasiswa.pengajuan.store') }}" method="POST" enctype="multipart/form-data" id="formPengajuanLoA" novalidate>
        @csrf
        <input type="hidden" name="pengajuan_id" value="{{ $pengajuan->id }}">

        <div class="row g-4">
            <div class="col-md-6">
                <label class="form-label fw-bold small">Bukti Penerimaan Perusahaan (LoA / Surat Balasan)<span class="text-danger">*</span></label>
                <div class="border border-2 border-dashed rounded-4 p-4 text-center position-relative" id="dropAreaLoA"
                     style="background: {{ $cachedLoA ? '#E5F4EA' : '#F8FAFC' }}; border-color: {{ $cachedLoA ? '#278052' : '#CBD5E1' }} !important;">
                    <i class="bi bi-file-earmark-pdf fs-1 {{ $cachedLoA ? 'text-success' : 'text-danger' }} mb-2 d-block" id="fileIconLoA"></i>

                    @if($cachedLoA)
                        <div class="fw-bold small text-success" id="fileLabelTitle">
                            <i class="bi bi-check-circle-fill me-1"></i> File Tersimpan di Cache: {{ $cachedLoA['original_name'] }}
                        </div>
                        <small class="text-muted d-block mb-2" id="fileLabelSub">Tidak perlu unggah ulang kecuali ingin mengganti file.</small>
                    @else
                        <div class="fw-bold small text-dark" id="fileLabelTitle">Pilih file Bukti Penerimaan (PDF)</div>
                        <small class="text-muted d-block mb-2" id="fileLabelSub">Wajib format PDF asli • Ukuran maksimal 2 MB</small>
                    @endif

                    <input type="file" name="file_bukti_keterimaan" id="fileLoA" accept="application/pdf,.pdf"
                           class="form-control form-control-sm mt-2" {{ $cachedLoA ? '' : 'required' }}>
                </div>
                <div id="fileErrorMsg" class="text-danger small fw-semibold mt-2 d-none"></div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label fw-bold small">Usulan Dosen Pembimbing 1 (Prioritas Utama)<span class="text-danger">*</span></label>
                    <select name="opsi_dosbing_1" id="dosbing1" class="form-select rounded-3 dosbing-select @error('opsi_dosbing_1') is-invalid @enderror" required>
                        <option value="">-- Pilih Dosen Pembimbing 1 --</option>
                        @foreach($dosenList as $d)
                            <option value="{{ $d->nip }}" {{ old('opsi_dosbing_1') == $d->nip ? 'selected' : '' }}>
                                {{ $d->nama_lengkap }} (Sisa Kuota: {{ $d->kuota_maksimal - $d->kuota_terpakai }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small">Usulan Dosen Pembimbing 2<span class="text-danger">*</span></label>
                    <select name="opsi_dosbing_2" id="dosbing2" class="form-select rounded-3 dosbing-select @error('opsi_dosbing_2') is-invalid @enderror" required>
                        <option value="">-- Pilih Dosen Pembimbing 2 --</option>
                        @foreach($dosenList as $d)
                            <option value="{{ $d->nip }}" {{ old('opsi_dosbing_2') == $d->nip ? 'selected' : '' }}>
                                {{ $d->nama_lengkap }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-0">
                    <label class="form-label fw-bold small">Usulan Dosen Pembimbing 3<span class="text-danger">*</span></label>
                    <select name="opsi_dosbing_3" id="dosbing3" class="form-select rounded-3 dosbing-select @error('opsi_dosbing_3') is-invalid @enderror" required>
                        <option value="">-- Pilih Dosen Pembimbing 3 --</option>
                        @foreach($dosenList as $d)
                            <option value="{{ $d->nip }}" {{ old('opsi_dosbing_3') == $d->nip ? 'selected' : '' }}>
                                {{ $d->nama_lengkap }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div id="dosbingErrorMsg" class="text-danger small fw-semibold mt-2 d-none"></div>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
            <small class="text-muted"><i class="bi bi-hdd-stack text-primary me-1"></i> File PDF di-cache otomatis saat dipilih.</small>
            <button type="submit" id="btnSubmitLoA" class="btn text-white fw-semibold px-4 py-2 rounded-3" style="background: #278052;">
                <i class="bi bi-check2-circle me-1"></i> Kirim Pengajuan PKL ke Admin Prodi
            </button>
        </div>
    </form>
</div>

@else
<div class="bg-white border rounded-4 p-4 shadow-sm">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 pb-3 border-bottom">
        <div>
            <h5 class="fw-bold mb-1" style="color: #17365D;">Status Pengajuan PKL Anda</h5>
            <p class="text-muted small mb-0">Berkas Bukti Penerimaan (LoA) dan pilihan dosen pembimbing sudah dikirim ke Admin Prodi.</p>
        </div>
        @php
            $badgeStatus = match($pengajuan->status_verifikasi) {
                'aktif_pkl', 'disetujui_admin' => 'background: #E5F4EA; color: #278052;',
                'ditolak' => 'background: #FCE9E8; color: #B94141;',
                default => 'background: #FFF2D7; color: #A86D12;',
            };
        @endphp
        <span class="badge rounded-pill px-3 py-2 text-capitalize" style="{{ $badgeStatus }}">
            Status: {{ str_replace('_', ' ', $pengajuan->status_verifikasi) }}
        </span>
    </div>

    <div class="row g-3 small">
        <div class="col-md-6">
            <div class="p-3 rounded-3 border bg-light h-100">
                <div class="text-muted mb-1">Instansi Mitra PKL</div>
                <div class="fw-bold fs-6 text-dark mb-2">{{ $pengajuan->nama_perusahaan }}</div>
                <div class="text-muted">Periode: <strong>{{ \Carbon\Carbon::parse($pengajuan->tanggal_mulai)->translatedFormat('d M Y') }}</strong> – <strong>{{ \Carbon\Carbon::parse($pengajuan->tanggal_selesai)->translatedFormat('d M Y') }}</strong></div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="p-3 rounded-3 border bg-light h-100">
                <div class="text-muted mb-1">Dosen Pembimbing Kampus</div>
                <div class="fw-bold fs-6 text-dark mb-2">{{ $pengajuan->dosbing_terpilih ?? 'Menunggu Penetapan Admin Prodi / KPS' }}</div>
                <a href="{{ asset('storage/' . $pengajuan->file_bukti_keterimaan) }}" target="_blank" class="btn btn-sm btn-outline-danger rounded-3">
                    <i class="bi bi-file-pdf me-1"></i> Lihat File LoA Terunggah
                </a>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
        <a href="{{ route('mahasiswa.dashboard') }}" class="btn btn-outline-secondary rounded-3 px-4">Kembali ke Dashboard</a>
        <a href="{{ route('mahasiswa.logbook') }}" class="btn text-white fw-semibold rounded-3 px-4" style="background: #17365D;">
            Lanjut ke Logbook Harian <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    const draftFields = document.querySelectorAll('.draft-field');
    draftFields.forEach(field => {
        const storageKey = 'simpkl_draft_' + field.name;
        if (!field.value && localStorage.getItem(storageKey)) {
            field.value = localStorage.getItem(storageKey);
        }

        const validateInput = () => {
            localStorage.setItem(storageKey, field.value);
            if (field.hasAttribute('required') && !field.value.trim()) {
                field.classList.add('is-invalid');
                field.classList.remove('is-valid');
            } else if (field.minLength > 0 && field.value.trim().length < field.minLength) {
                field.classList.add('is-invalid');
                field.classList.remove('is-valid');
            } else {
                field.classList.remove('is-invalid');
                field.classList.add('is-valid');
            }
        };

        field.addEventListener('input', validateInput);
        field.addEventListener('blur', validateInput);
    });

    const tglMulai = document.getElementById('tglMulai');
    const tglSelesai = document.getElementById('tglSelesai');
    const infoDurasi = document.getElementById('infoDurasi');
    const btnSubmitPengantar = document.getElementById('btnSubmitPengantar');

    function validasiTanggalPKL() {
        if (!tglMulai || !tglSelesai || !tglMulai.value) return;

        const start = new Date(tglMulai.value + 'T00:00:00');
        const today = new Date();
        today.setHours(0, 0, 0, 0);

        const minEnd = new Date(start);
        minEnd.setDate(minEnd.getDate() + 28);
        tglSelesai.min = minEnd.toISOString().split('T')[0];

        if (start.getDay() === 0) {
            tglMulai.classList.add('is-invalid');
            infoDurasi.className = 'mt-2 small fw-semibold text-danger';
            infoDurasi.innerHTML = '<i class="bi bi-x-circle-fill me-1"></i> Tanggal mulai tidak boleh jatuh pada hari Minggu.';
            btnSubmitPengantar.disabled = true;
            return;
        }

        if (start < today) {
            tglMulai.classList.add('is-invalid');
            infoDurasi.className = 'mt-2 small fw-semibold text-danger';
            infoDurasi.innerHTML = '<i class="bi bi-x-circle-fill me-1"></i> Tanggal mulai tidak boleh sebelum hari ini.';
            btnSubmitPengantar.disabled = true;
            return;
        }

        tglMulai.classList.remove('is-invalid');
        tglMulai.classList.add('is-valid');

        if (tglSelesai.value) {
            const end = new Date(tglSelesai.value + 'T00:00:00');
            const selisihHari = Math.round((end - start) / (1000 * 60 * 60 * 24));

            if (selisihHari < 28) {
                tglSelesai.classList.add('is-invalid');
                infoDurasi.className = 'mt-2 small fw-semibold text-danger';
                infoDurasi.innerHTML = `<i class="bi bi-x-circle-fill me-1"></i> Durasi terlalu singkat (${selisihHari} hari). Minimal 28 hari kalender.`;
                btnSubmitPengantar.disabled = true;
                return;
            }

            if (end.getDay() === 0) {
                tglSelesai.classList.add('is-invalid');
                infoDurasi.className = 'mt-2 small fw-semibold text-danger';
                infoDurasi.innerHTML = '<i class="bi bi-x-circle-fill me-1"></i> Tanggal selesai tidak boleh jatuh pada hari Minggu.';
                btnSubmitPengantar.disabled = true;
                return;
            }

            tglSelesai.classList.remove('is-invalid');
            tglSelesai.classList.add('is-valid');
            const minggu = Math.floor(selisihHari / 7);
            infoDurasi.className = 'mt-2 small fw-semibold text-success';
            infoDurasi.innerHTML = `<i class="bi bi-check-circle-fill me-1"></i> Tanggal valid! Total durasi: <strong>${selisihHari} hari</strong> (±${minggu} minggu).`;
            btnSubmitPengantar.disabled = false;
        }
    }

    if (tglMulai && tglSelesai) {
        tglMulai.addEventListener('change', validasiTanggalPKL);
        tglSelesai.addEventListener('change', validasiTanggalPKL);
        if (tglMulai.value) validasiTanggalPKL();
    }

    const dosbingSelects = document.querySelectorAll('.dosbing-select');
    const dosbingErrorMsg = document.getElementById('dosbingErrorMsg');
    const btnSubmitLoA = document.getElementById('btnSubmitLoA');

    function validasiDosbingRealTime() {
        if (!dosbingSelects.length) return;
        const selectedValues = Array.from(dosbingSelects).map(s => s.value).filter(v => v !== '');
        const uniqueValues = new Set(selectedValues);

        if (selectedValues.length !== uniqueValues.size) {
            dosbingErrorMsg.innerHTML = '<i class="bi bi-x-circle-fill me-1"></i> Usulan Dosen Pembimbing 1, 2, dan 3 tidak boleh sama!';
            dosbingErrorMsg.classList.remove('d-none');
            btnSubmitLoA.disabled = true;
        } else {
            dosbingErrorMsg.classList.add('d-none');
            btnSubmitLoA.disabled = false;
        }
    }

    dosbingSelects.forEach(sel => sel.addEventListener('change', validasiDosbingRealTime));

    const fileLoA = document.getElementById('fileLoA');
    const fileErrorMsg = document.getElementById('fileErrorMsg');

    if (fileLoA) {
        fileLoA.addEventListener('change', async function () {
            const file = this.files[0];
            fileErrorMsg.classList.add('d-none');
            if (!file) return;

            const maxBytes = 2 * 1024 * 1024;
            if (file.type !== 'application/pdf') {
                fileErrorMsg.innerHTML = '<i class="bi bi-x-circle-fill me-1"></i> Format ditolak! Berkas wajib berupa file PDF asli.';
                fileErrorMsg.classList.remove('d-none');
                this.value = '';
                btnSubmitLoA.disabled = true;
                return;
            }

            if (file.size > maxBytes) {
                fileErrorMsg.innerHTML = '<i class="bi bi-x-circle-fill me-1"></i> Ukuran file melebihi batas maksimal 2 MB.';
                fileErrorMsg.classList.remove('d-none');
                this.value = '';
                btnSubmitLoA.disabled = true;
                return;
            }

            const formData = new FormData();
            formData.append('file_bukti_keterimaan', file);
            formData.append('_token', '{{ csrf_token() }}');

            document.getElementById('fileLabelTitle').innerHTML = '<span class="text-primary">Menyimpan file ke cache sementara...</span>';

            try {
                const res = await fetch("{{ route('mahasiswa.pengajuan.cache_file') }}", {
                    method: 'POST',
                    body: formData
                });
                const data = await res.json();
                if (res.ok && data.success) {
                    const sizeKB = (file.size / 1024).toFixed(1);
                    document.getElementById('dropAreaLoA').style.background = '#E5F4EA';
                    document.getElementById('fileIconLoA').className = 'bi bi-file-earmark-check fs-1 text-success mb-2 d-block';
                    document.getElementById('fileLabelTitle').innerHTML = `<span class="text-success"><i class="bi bi-check-circle-fill me-1"></i> ${file.name} (Tersimpan di Cache)</span>`;
                    document.getElementById('fileLabelSub').innerText = `Valid PDF • ${sizeKB} KB • Aman jika terjadi error form lain`;
                    btnSubmitLoA.disabled = false;
                }
            } catch (e) {
                document.getElementById('fileLabelTitle').innerHTML = `<span class="text-success"><i class="bi bi-check-circle-fill me-1"></i> ${file.name}</span>`;
                btnSubmitLoA.disabled = false;
            }
        });
    }
</script>
@endpush