<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Pengantar PKL - {{ $mahasiswa->nama_lengkap }}</title>
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 12pt;
            line-height: 1.5;
            margin: 40px auto;
            max-width: 780px;
            color: #000;
        }
        .kop {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            margin-bottom: 24px;
        }
        .kop h3, .kop h4, .kop p { margin: 2px 0; }
        .kop p { font-size: 10pt; }
        .meta { width: 100%; margin-bottom: 20px; }
        .meta td { vertical-align: top; padding: 2px 0; }
        .tabel-mhs {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0 20px;
        }
        .tabel-mhs th, .tabel-mhs td {
            border: 1px solid #000;
            padding: 8px 10px;
            text-align: left;
        }
        .ttd {
            margin-top: 40px;
            width: 300px;
            margin-left: auto;
        }
        .no-print {
            text-align: right;
            margin-bottom: 20px;
        }
        .btn-print {
            background: #1B2A4A;
            color: #fff;
            border: none;
            padding: 8px 18px;
            border-radius: 6px;
            cursor: pointer;
            font-family: sans-serif;
            font-size: 14px;
        }
        @media print {
            .no-print { display: none; }
            body { margin: 0; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button class="btn-print" onclick="window.print()">Cetak / Simpan sebagai PDF</button>
    </div>

    <div class="kop">
        <h4>KEMENTERIAN PENDIDIKAN TINGGI, SAINS, DAN TEKNOLOGI</h4>
        <h3>POLITEKNIK NEGERI JAKARTA</h3>
        <h4>JURUSAN TEKNIK INFORMATIKA DAN KOMPUTER</h4>
        <p>Jl. Prof. Dr. G.A. Siwabessy, Kampus UI, Depok 16425</p>
        <p>Telp: (021) 7270036 | Laman: http://www.pnj.ac.id | Email: tik.pnj@gmail.com</p>
    </div>

    <table class="meta">
        <tr>
            <td width="15%">Nomor</td>
            <td width="2%">:</td>
            <td width="53%">PKL/TIK/{{ date('Y') }}/{{ str_pad($pengajuan->id, 3, '0', STR_PAD_LEFT) }}</td>
            <td width="30%" style="text-align:right;">Depok, {{ \Carbon\Carbon::parse($pengajuan->created_at)->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td>Lampiran</td>
            <td>:</td>
            <td colspan="2">1 (satu) berkas</td>
        </tr>
        <tr>
            <td>Perihal</td>
            <td>:</td>
            <td colspan="2"><strong>Permohonan Praktik Kerja Lapangan (PKL)</strong></td>
        </tr>
    </table>

    <p>
        Kepada Yth.<br>
        <strong>{{ $pengajuan->kontak_hrd ?? 'HRD / Pimpinan' }}</strong><br>
        {{ $pengajuan->nama_perusahaan }}<br>
        {{ $pengajuan->alamat }}
    </p>

    <p>Dengan hormat,</p>

    <p style="text-align: justify;">
        Sehubungan dengan kurikulum Jurusan Teknik Informatika dan Komputer Politeknik Negeri Jakarta yang mewajibkan mahasiswa melaksanakan Praktik Kerja Lapangan (PKL), dengan ini kami memohon kesediaan Bapak/Ibu untuk dapat menerima mahasiswa kami guna melaksanakan PKL di instansi/perusahaan yang Bapak/Ibu pimpin pada bidang <strong>{{ $pengajuan->bidang_industri }}</strong>.
    </p>

    <p>Adapun data mahasiswa yang dimaksud adalah sebagai berikut:</p>

    <table class="tabel-mhs">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Nama Mahasiswa</th>
                <th>NIM</th>
                <th>Program Studi</th>
                <th>Periode PKL</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>{{ $mahasiswa->nama_lengkap }}</td>
                <td>{{ $mahasiswa->nim }}</td>
                <td>{{ $mahasiswa->prodi }}</td>
                <td>
                    {{ \Carbon\Carbon::parse($pengajuan->tanggal_mulai)->translatedFormat('d M Y') }}
                    s.d.
                    {{ \Carbon\Carbon::parse($pengajuan->tanggal_selesai)->translatedFormat('d M Y') }}
                </td>
            </tr>
        </tbody>
    </table>

    <p style="text-align: justify;">
        Demikian surat permohonan ini kami sampaikan. Atas perhatian dan kerja sama Bapak/Ibu, kami ucapkan terima kasih.
    </p>

    <div class="ttd">
        <p>Ketua Program Studi / Koordinator PKL,</p>
        <br><br><br>
        <p><strong>(................................................)</strong><br>NIP. ........................................</p>
    </div>
</body>
</html>