@extends('layouts.kps')
@section('title', 'Data Mahasiswa Peserta PKL')

@section('content')
<div class="bg-white border rounded-4 p-4 shadow-sm">
    <div class="mb-4">
        <h4 class="fw-bold mb-1" style="color: #0F172A;">Daftar Mahasiswa Peserta PKL</h4>
        <p class="text-muted small mb-0">Data seluruh mahasiswa beserta plot instansi magang dan dosen pembimbing kampus.</p>
    </div>

    <div class="table-responsive">
        <table class="table align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>NIM</th>
                    <th>Nama Mahasiswa</th>
                    <th>Prodi & Kelas</th>
                    <th>Semester</th>
                    <th>Instansi Mitra</th>
                    <th>Dosen Pembimbing</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mahasiswaList as $mhs)
                <tr>
                    <td class="fw-semibold">{{ $mhs->nim }}</td>
                    <td class="fw-bold">{{ $mhs->nama_lengkap }}</td>
                    <td>{{ $mhs->prodi }} ({{ $mhs->kelas }})</td>
                    <td>Semester {{ $mhs->semester }}</td>
                    <td>{{ $mhs->nama_perusahaan ?? 'Belum mengajukan' }}</td>
                    <td>{{ $mhs->nama_dosbing ?? 'Belum ditetapkan' }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada data mahasiswa.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection 