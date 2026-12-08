@extends('layouts.mahasiswa')
@section('title', 'Logbook Sesi Pertemuan')

@section('content')
@php
    $activeTab = session('active_tab', 'industri');
@endphp

<div class="bg-white border rounded-4 p-4 shadow-sm mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
        <div>
            <h4 class="fw-bold mb-1" style="color: #17365D;">Logbook Sesi Pertemuan PKL</h4>
            <p class="text-muted small mb-0">Catat sesi pertemuan secara terpisah untuk <strong>Pembimbing Industri</strong> dan <strong>Dosen Pembimbing Kampus</strong>.</p>
        </div>
        @if($pengajuan && $pengajuan->nama_dosbing)
            <span class="badge px-3 py-2 rounded-pill" style="background: #E8F1FA; color: #17365D;">
                <i class="bi bi-person-check-fill me-1"></i> Dosbing: {{ $pengajuan->nama_dosbing }}
            </span>
        @endif
    </div>

    <ul class="nav nav-pills gap-2" id="logbookTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-3 fw-semibold {{ $activeTab === 'industri' ? 'active' : '' }}"
                    id="tab-industri" data-bs-toggle="pill" data-bs-target="#pane-industri" type="button">
                <i class="bi bi-building-check me-1"></i> 1. Logbook Pembimbing Industri ({{ $logbookIndustri->count() }})
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-3 fw-semibold {{ $activeTab === 'kampus' ? 'active' : '' }}"
                    id="tab-kampus" data-bs-toggle="pill" data-bs-target="#pane-kampus" type="button">
                <i class="bi bi-mortarboard-fill me-1"></i> 2. Logbook Dosen Pembimbing ({{ $logbookKampus->count() }})
            </button>
        </li>
    </ul>
</div>

@if(!$pengajuan || !in_array($pengajuan->status_verifikasi, ['disetujui_admin', 'aktif_pkl']))
    <div class="alert alert-warning border-0 rounded-4 p-4 small">
        <i class="bi bi-info-circle-fill me-1"></i> Pengajuan PKL Anda belum disahkan oleh Admin Prodi. Silakan tunggu verifikasi sebelum mengisi logbook.
    </div>
@else
<div class="tab-content">
    <div class="tab-pane fade {{ $activeTab === 'industri' ? 'show active' : '' }}" id="pane-industri">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="bg-white border rounded-4 p-4 shadow-sm">
                    <h6 class="fw-bold mb-3" style="color: #17365D;">Input Sesi — Pembimbing Industri</h6>
                    <form action="{{ route('mahasiswa.logbook.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="pengajuan_id" value="{{ $pengajuan->id }}">
                        <input type="hidden" name="tujuan_pembimbing" value="industri">

                        <div class="row g-2 mb-3">
                            <div class="col-5">
                                <label class="form-label fw-bold small">Sesi Ke-<span class="text-danger">*</span></label>
                                <input type="number" name="sesi_ke" value="{{ $nextSesiIndustri }}" min="1" class="form-control rounded-3" required>
                            </div>
                            <div class="col-7">
                                <label class="form-label fw-bold small">Tanggal<span class="text-danger">*</span></label>
                                <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" class="form-control rounded-3" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small">Aktivitas / Progres di Industri<span class="text-danger">*</span></label>
                            <textarea name="deskripsi_aktivitas" rows="4" class="form-control rounded-3"
                                      placeholder="Jelaskan tugas teknis, modul yang dikerjakan, atau evaluasi mentor industri..." required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small">Kendala & Solusi</label>
                            <textarea name="kendala_solusi" rows="2" class="form-control rounded-3" placeholder="Opsional..."></textarea>
                        </div>

                        <button type="submit" class="btn text-white fw-semibold w-100 rounded-3 py-2" style="background: #17365D;">
                            <i class="bi bi-send me-1"></i> Kirim ke Pembimbing Industri
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="bg-white border rounded-4 p-4 shadow-sm">
                    <h6 class="fw-bold mb-3" style="color: #17365D;">Riwayat Sesi Pertemuan — Pembimbing Industri</h6>
                    <div class="table-responsive">
                        <table class="table align-middle small mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Sesi</th>
                                    <th>Materi / Aktivitas</th>
                                    <th>Validasi Industri</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($logbookIndustri as $item)
                                <tr>
                                    <td class="text-nowrap">
                                        <span class="badge bg-dark-subtle text-dark mb-1">Sesi {{ $item->minggu_ke }}</span>
                                        <div class="text-muted">{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark" style="white-space: pre-line;">{{ $item->uraian_kegiatan }}</div>
                                        @if($item->catatan_pembimbing)
                                            <small class="text-primary d-block mt-1">Catatan Mentor: {{ $item->catatan_pembimbing }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $stInd = match($item->status_validasi) {
                                                'disetujui' => 'background: #E5F4EA; color: #278052;',
                                                'ditolak'   => 'background: #FCE9E8; color: #B94141;',
                                                default     => 'background: #FFF2D7; color: #A86D12;',
                                            };
                                        @endphp
                                        <span class="badge rounded-pill px-3 py-1 text-capitalize" style="{{ $stInd }}">
                                            {{ $item->status_validasi }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">Belum ada sesi pertemuan dengan Pembimbing Industri.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="tab-pane fade {{ $activeTab === 'kampus' ? 'show active' : '' }}" id="pane-kampus">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="bg-white border rounded-4 p-4 shadow-sm">
                    <h6 class="fw-bold mb-3" style="color: #17365D;">Input Sesi — Dosen Pembimbing Kampus</h6>
                    <form action="{{ route('mahasiswa.logbook.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="pengajuan_id" value="{{ $pengajuan->id }}">
                        <input type="hidden" name="tujuan_pembimbing" value="kampus">

                        <div class="row g-2 mb-3">
                            <div class="col-5">
                                <label class="form-label fw-bold small">Sesi Ke-<span class="text-danger">*</span></label>
                                <input type="number" name="sesi_ke" value="{{ $nextSesiKampus }}" min="1" class="form-control rounded-3" required>
                            </div>
                            <div class="col-7">
                                <label class="form-label fw-bold small">Tanggal<span class="text-danger">*</span></label>
                                <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" class="form-control rounded-3" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small">Topik Bimbingan Kampus<span class="text-danger">*</span></label>
                            <textarea name="deskripsi_aktivitas" rows="4" class="form-control rounded-3"
                                      placeholder="Jelaskan pembahasan bab laporan PKL, revisi sistematika, atau arahan dosen..." required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small">Arahan / Revisi Dosen</label>
                            <textarea name="kendala_solusi" rows="2" class="form-control rounded-3" placeholder="Opsional..."></textarea>
                        </div>

                        <button type="submit" class="btn text-white fw-semibold w-100 rounded-3 py-2" style="background: #278052;">
                            <i class="bi bi-send me-1"></i> Kirim ke Dosen Pembimbing
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="bg-white border rounded-4 p-4 shadow-sm">
                    <h6 class="fw-bold mb-3" style="color: #17365D;">Riwayat Sesi Bimbingan — Dosen Pembimbing</h6>
                    <div class="table-responsive">
                        <table class="table align-middle small mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Sesi</th>
                                    <th>Topik Bimbingan</th>
                                    <th>Validasi Dosen</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($logbookKampus as $item)
                                <tr>
                                    <td class="text-nowrap">
                                        <span class="badge bg-dark-subtle text-dark mb-1">Sesi {{ $item->minggu_ke }}</span>
                                        <div class="text-muted">{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark" style="white-space: pre-line;">{{ $item->uraian_kegiatan }}</div>
                                        @if($item->catatan_pembimbing)
                                            <small class="text-primary d-block mt-1">Catatan Dosen: {{ $item->catatan_pembimbing }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $stKmp = match($item->status_persetujuan_dosen) {
                                                'disetujui' => 'background: #E5F4EA; color: #278052;',
                                                'revisi'    => 'background: #FCE9E8; color: #B94141;',
                                                default     => 'background: #FFF2D7; color: #A86D12;',
                                            };
                                        @endphp
                                        <span class="badge rounded-pill px-3 py-1 text-capitalize" style="{{ $stKmp }}">
                                            {{ $item->status_persetujuan_dosen }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">Belum ada sesi bimbingan dengan Dosen Pembimbing.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection