@extends('layouts.kps')
@section('title', 'Penetapan Dosen Pembimbing')

@section('content')
<div class="bg-white border rounded-4 p-4 shadow-sm">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: #0F172A;">Penetapan & Penyesuaian Dosen Pembimbing PKL</h4>
            <p class="text-muted small mb-0">Tinjau hasil auto-assign dosen pembimbing dari usulan mahasiswa atau sesuaikan distribusi kuota pembimbing.</p>
        </div>
        <span class="badge px-3 py-2 rounded-pill" style="background: #E8F1FA; color: #17365D;">
            Total Pengajuan: {{ $pengajuanList->count() }}
        </span>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 rounded-3 small mb-4">
            <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="table align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Mahasiswa</th>
                    <th>Instansi / Perusahaan</th>
                    <th>3 Usulan Mahasiswa</th>
                    <th>Dosbing Ditetapkan</th>
                    <th class="text-end">Ubah / Tetapkan Dosbing</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengajuanList as $item)
                <tr>
                    <td>
                        <div class="fw-bold text-dark">{{ $item->nama_mahasiswa }}</div>
                        <span class="text-muted">{{ $item->nim }} • {{ $item->prodi }} ({{ $item->kelas }})</span>
                    </td>
                    <td>
                        <div class="fw-semibold">{{ $item->nama_perusahaan ?? '-' }}</div>
                        <small class="text-muted">
                            {{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d M Y') }} –
                            {{ \Carbon\Carbon::parse($item->tanggal_selesai)->format('d M Y') }}
                        </small>
                    </td>
                    <td>
                        <div><small class="text-muted">1.</small> {{ $item->nama_dosbing_1 ?? '-' }}</div>
                        <div><small class="text-muted">2.</small> {{ $item->nama_dosbing_2 ?? '-' }}</div>
                        <div><small class="text-muted">3.</small> {{ $item->nama_dosbing_3 ?? '-' }}</div>
                    </td>
                    <td>
                        @if($item->nama_dosbing_terpilih)
                            <span class="badge rounded-pill px-3 py-2" style="background: #E5F4EA; color: #278052;">
                                <i class="bi bi-person-check-fill me-1"></i> {{ $item->nama_dosbing_terpilih }}
                            </span>
                        @else
                            <span class="badge rounded-pill px-3 py-2" style="background: #FFF2D7; color: #A86D12;">
                                Belum Ditetapkan
                            </span>
                        @endif
                    </td>
                    <td class="text-end">
                        <form action="{{ route('kps.penetapan.simpan', $item->id) }}" method="POST" class="d-inline-flex gap-2 align-items-center">
                            @csrf
                            <select name="dosbing_terpilih" class="form-select form-select-sm rounded-3" style="width: 220px;" required>
                                <option value="">-- Pilih Dosen --</option>
                                @foreach($dosenList as $d)
                                    <option value="{{ $d->nip }}" {{ ($item->dosbing_terpilih ?: $item->opsi_dosbing_1) == $d->nip ? 'selected' : '' }}>
                                        {{ $d->nama_lengkap }} ({{ $d->kuota_terpakai }}/{{ $d->kuota_maksimal }})
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-sm text-white fw-semibold rounded-3 px-3" style="background: #17365D;">
                                Simpan
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">Belum ada data pengajuan mahasiswa.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection