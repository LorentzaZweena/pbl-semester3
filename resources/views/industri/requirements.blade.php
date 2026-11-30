@extends('layouts.industri')
@section('title', 'Validasi User Requirement (F2)')

@section('content')
<div class="bg-white border rounded-4 p-4 shadow-sm">
    <h4 class="fw-bold mb-1">Validasi User Requirement (Form F2)</h4>
    <p class="text-muted small mb-4">Periksa modul/unit pekerjaan dan spesifikasi proyek yang dikerjakan mahasiswa selama PKL.</p>

    <div class="table-responsive">
        <table class="table table-hover align-middle small">
            <thead class="table-light">
                <tr>
                    <th>Mahasiswa</th>
                    <th>Modul / Unit Pekerjaan</th>
                    <th>Deskripsi Spesifikasi</th>
                    <th>Status</th>
                    <th class="text-end" width="210">Validasi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requirements as $req)
                <tr>
                    <td>
                        <div class="fw-bold">{{ $req->nama_lengkap }}</div>
                        <span class="text-muted">{{ $req->nim }}</span>
                    </td>
                    <td class="fw-semibold">{{ $req->nama_modul_pekerjaan }}</td>
                    <td>{{ $req->deskripsi_spesifikasi }}</td>
                    <td>
                        @if($req->status_validasi_industri === 'valid')
                            <span class="badge rounded-pill" style="background: #E5F4EA; color: #278052;">Valid</span>
                        @elseif($req->status_validasi_industri === 'revisi')
                            <span class="badge rounded-pill" style="background: #FCE9E8; color: #B94141;">Revisi</span>
                        @else
                            <span class="badge rounded-pill" style="background: #FFF2D7; color: #A86D12;">Pending</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <form action="{{ route('industri.requirements.validasi', $req->id) }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="status_validasi_industri" value="valid">
                            <button type="submit" class="btn btn-sm text-white rounded-3" style="background: #278052;">
                                <i class="bi bi-check-lg"></i> Valid
                            </button>
                        </form>
                        <form action="{{ route('industri.requirements.validasi', $req->id) }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="status_validasi_industri" value="revisi">
                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">Revisi</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">Belum ada data User Requirement yang diinput mahasiswa.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection