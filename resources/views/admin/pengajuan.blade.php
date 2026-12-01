@extends('layouts.admin')
@section('title', 'Verifikasi Pengajuan PKL')

@section('content')
<div class="bg-white border rounded-4 p-4 shadow-sm">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Verifikasi Pengajuan PKL Mahasiswa</h4>
            <p class="text-muted small mb-0">Periksa kelengkapan surat penerimaan, berikan catatan revisi, atau tetapkan dosen pembimbing.</p>
        </div>

        <form method="GET" action="{{ route('admin.pengajuan') }}" class="d-flex gap-2">
            <select name="status" class="form-select form-select-sm rounded-3" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="revisi" {{ request('status') == 'revisi' ? 'selected' : '' }}>Perlu Revisi</option>
                <option value="disetujui_admin" {{ request('status') == 'disetujui_admin' ? 'selected' : '' }}>Disetujui Admin</option>
                <option value="aktif_pkl" {{ request('status') == 'aktif_pkl' ? 'selected' : '' }}>Aktif PKL</option>
                <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Mahasiswa</th>
                    <th>Instansi / Perusahaan</th>
                    <th>Usulan & Dosbing Tetap</th>
                    <th>Surat Keterimaan</th>
                    <th>Status</th>
                    <th class="text-end">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengajuanList as $p)
                <tr>
                    <td>
                        <div class="fw-bold">{{ $p->nama_mahasiswa }}</div>
                        <span class="text-muted">{{ $p->nim }} • {{ $p->prodi }} ({{ $p->kelas }})</span>
                    </td>
                    <td>
                        <div class="fw-semibold">{{ $p->nama_perusahaan ?? '-' }}</div>
                        <small class="text-muted">
                            {{ \Carbon\Carbon::parse($p->tanggal_mulai)->format('d M Y') }} –
                            {{ \Carbon\Carbon::parse($p->tanggal_selesai)->format('d M Y') }}
                        </small>
                    </td>
                    <td>
                        <div class="text-muted" style="font-size: 0.75rem;">Usulan 1: {{ $p->nama_dosbing_1 ?? '-' }}</div>
                        @if($p->nama_dosbing_terpilih)
                            <span class="badge bg-primary-subtle text-primary mt-1">
                                <i class="bi bi-person-check-fill me-1"></i>{{ $p->nama_dosbing_terpilih }}
                            </span>
                        @else
                            <span class="badge bg-light text-muted border mt-1">Belum ditetapkan</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.pengajuan.berkas', $p->id) }}" target="_blank" class="btn btn-sm btn-light border rounded-3">
                            <i class="bi bi-file-pdf text-danger me-1"></i> Lihat Berkas
                        </a>
                    </td>
                    <td>
                        @php
                            $badgeStyle = match($p->status_verifikasi) {
                                'aktif_pkl', 'disetujui_admin' => 'background: #E5F4EA; color: #278052;',
                                'revisi', 'ditolak' => 'background: #FCE9E8; color: #B94141;',
                                default => 'background: #FFF2D7; color: #A86D12;',
                            };
                        @endphp
                        <span class="badge rounded-pill px-3 py-2 text-capitalize" style="{{ $badgeStyle }}">
                            {{ str_replace('_', ' ', $p->status_verifikasi) }}
                        </span>
                    </td>
                    <td class="text-end">
                        <button type="button"
                                class="btn btn-sm text-white fw-semibold px-3 rounded-3"
                                style="background: var(--navy);"
                                data-bs-toggle="modal"
                                data-bs-target="#modalVerifikasi{{ $p->id }}">
                            Periksa & Verifikasi
                        </button>
                    </td>
                </tr>

                <div class="modal fade" id="modalVerifikasi{{ $p->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content border-0 rounded-4 shadow">
                            <div class="modal-header border-bottom px-4 py-3" style="background: var(--bg-main);">
                                <div>
                                    <h5 class="modal-title fw-bold mb-0" style="color: var(--navy);">Detail & Verifikasi Pengajuan PKL</h5>
                                    <small class="text-muted">{{ $p->nama_mahasiswa }} ({{ $p->nim }}) — {{ $p->nama_perusahaan }}</small>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <form action="{{ route('admin.pengajuan.verifikasi', $p->id) }}" method="POST">
                                @csrf
                                <div class="modal-body p-4">
                                    <div class="p-3 rounded-3 border mb-3 d-flex justify-content-between align-items-center" style="background: #F8FAFC;">
                                        <div>
                                            <div class="fw-bold small text-dark">Dokumen Surat Bukti Keterimaan Perusahaan</div>
                                            <small class="text-muted">Pastikan kop surat, tanda tangan instansi, dan tanggal pelaksanaan sesuai.</small>
                                        </div>
                                        <a href="{{ route('admin.pengajuan.berkas', $p->id) }}" target="_blank" class="btn btn-sm btn-outline-danger rounded-3 fw-semibold">
                                            <i class="bi bi-box-arrow-up-right me-1"></i> Buka PDF
                                        </a>
                                    </div>

                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small">Keputusan Verifikasi<span class="text-danger">*</span></label>
                                            <select name="status_verifikasi" class="form-select rounded-3" required>
                                                <option value="pending" {{ $p->status_verifikasi == 'pending' ? 'selected' : '' }}>Pending (Menunggu)</option>
                                                <option value="disetujui_admin" {{ $p->status_verifikasi == 'disetujui_admin' ? 'selected' : '' }}>Setujui Pengajuan</option>
                                                <option value="aktif_pkl" {{ $p->status_verifikasi == 'aktif_pkl' ? 'selected' : '' }}>Sahkan & Aktifkan PKL</option>
                                                <option value="revisi" {{ $p->status_verifikasi == 'revisi' ? 'selected' : '' }}>Kembalikan untuk Revisi</option>
                                                <option value="ditolak" {{ $p->status_verifikasi == 'ditolak' ? 'selected' : '' }}>Tolak Pengajuan</option>
                                            </select>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small">Tetapkan Dosen Pembimbing</label>
                                            <select name="dosbing_terpilih" class="form-select rounded-3">
                                                <option value="">-- Pilih Dosen Pembimbing --</option>
                                                @foreach($dosenList as $dsn)
                                                    <option value="{{ $dsn->nip }}"
                                                        {{ ($p->dosbing_terpilih ?? $p->opsi_dosbing_1) == $dsn->nip ? 'selected' : '' }}>
                                                        {{ $dsn->nama_lengkap }} (Kuota: {{ $dsn->kuota_terpakai }}/{{ $dsn->kuota_maksimal }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label fw-bold small">Catatan Admin / Alasan Revisi atau Penolakan</label>
                                            <textarea name="catatan_admin" rows="3" class="form-control rounded-3"
                                                      placeholder="Tulis catatan perbaikan berkas jika status dikembalikan untuk revisi/ditolak...">{{ $p->catatan_admin }}</textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal-footer border-top px-4 py-3">
                                    <button type="button" class="btn btn-light border rounded-3 px-4" data-bs-dismiss="modal">Tutup</button>
                                    <button type="submit" class="btn text-white fw-semibold rounded-3 px-4" style="background: #278052;">
                                        Simpan Keputusan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">Belum ada data pengajuan PKL mahasiswa.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection