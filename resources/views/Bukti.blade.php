<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: DejaVu Sans;
            font-size: 12px;
        }

        .header-table {
            width: 100%;
            margin-bottom: 10px;
        }

        .logo {
            width: 80px;
        }

        .title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
        }

        .subtitle {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
        }

        table {
            width: 100%;
            margin-top: 18px;
            border-collapse: collapse;
        }

        td {
            padding: 7px;
            vertical-align: top;
        }

        hr {
            margin-top: 10px;
        }

        .info-table td {
            border: 1px solid #888;
        }

        .info-title {
            background-color: #f2f2f2;
            text-align: center;
            font-weight: bold;
        }

        .text-right {
            text-align: right;
        }
    </style>    
</head>
<body>

<!-- HEADER -->
<table class="header-table">
    <tr>
        <td width="15%" align="left">
            <img src="{{ public_path('img/logo-misbah2.png') }}" class="logo">
        </td>
        <td width="85%" align="center">
            <div class="title">BUKTI PENDAFTARAN PPDB</div>
            <div class="subtitle">SDIT MISBAHUSSUDUR</div>
        </td>
    </tr>
</table>

<hr>

<!-- DATA PESERTA -->
<table>
    <tr><td width="40%">Nomor Pendaftaran</td><td>: {{ $pendaftaran->unique_code }}</td></tr>
    <tr><td>Nama Peserta Didik</td><td>: {{ $pendaftaran->nama_lengkap }}</td></tr>
    <tr>
        <td>Tempat, Tanggal Lahir</td>
        <td>: {{ $pendaftaran->tempat_lahir }}, {{ \Carbon\Carbon::parse($pendaftaran->tanggal_lahir)->format('d-m-Y') }}</td>
    </tr>
    <tr><td>Jenis Kelamin</td><td>: {{ $pendaftaran->jenis_kelamin }}</td></tr>
    <tr><td>Alamat</td><td>: {{ $pendaftaran->alamat }}</td></tr>
    <tr><td>Nama Ayah</td><td>: {{ $pendaftaran->nama_ayah }}</td></tr>
    <tr><td>Nama Ibu</td><td>: {{ $pendaftaran->nama_ibu }}</td></tr>
</table>

<br>

<p>
    Dengan ini dinyatakan bahwa peserta didik tersebut dinyatakan
    <b>DITERIMA</b> secara Administrasi di SDIT Misbahussudur.
</p>

<br>

<!-- INFORMASI JADWAL -->
<table class="info-table">
    <tr>
        <td colspan="2" class="info-title">
            INFORMASI JADWAL TAHAPAN SELANJUTNYA
        </td>
    </tr>
    <tr>
        <td width="40%">Pelaksanaan Wawancara</td>
        <td>10 Januari 2026</td>
    </tr>
    <tr>
        <td>Pengukuran Seragam Sekolah</td>
        <td>10 Januari 2026</td>
    </tr>
</table>

<br><br>

<p class="text-right">
    Bogor, {{ now()->format('d F Y') }} <br><br><br>
    Panitia PPDB
</p>

</body>
</html>
