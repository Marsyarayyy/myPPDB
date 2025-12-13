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
            margin-top: 20px;
        }

        td {
            padding: 6px;
            vertical-align: top;
        }

        hr {
            margin-top: 10px;
        }
    </style>    
</head>
<body>

<!-- HEADER -->
<table class="header-table">
    <tr>
        <!-- LOGO -->
        <td width="15%" align="left">
            <img src="{{ public_path('img/logo-misbah2.png') }}" class="logo">
        </td>

        <!-- JUDUL -->
        <td width="85%" align="center">
            <div class="title">BUKTI PENDAFTARAN PPDB</div>
            <div class="subtitle">SDIT MISBAHUSSUDUR</div>
        </td>
    </tr>
</table>

<hr>

<table>
    <tr><td width="40%">No Pendaftaran</td><td>: {{ $pendaftaran->unique_code }}</td></tr>
    <tr><td>Nama Peserta</td><td>: {{ $pendaftaran->nama_lengkap }}</td></tr>
    <tr><td>Tempat, Tanggal Lahir</td>
        <td>: {{ $pendaftaran->tempat_lahir }}, {{ \Carbon\Carbon::parse($pendaftaran->tanggal_lahir)->format('d-m-Y') }}</td>
    </tr>
    <tr><td>Jenis Kelamin</td><td>: {{ $pendaftaran->jenis_kelamin }}</td></tr>
    <tr><td>Alamat</td><td>: {{ $pendaftaran->alamat }}</td></tr>
    <tr><td>Nama Ayah</td><td>: {{ $pendaftaran->nama_ayah }}</td></tr>
    <tr><td>Nama Ibu</td><td>: {{ $pendaftaran->nama_ibu }}</td></tr>
</table>

<br><br>
<p>Dengan ini dinyatakan bahwa peserta didik tersebut <b>DITERIMA</b>.</p>

<br><br>
<p style="text-align:right">
    Bogor, {{ now()->format('d F Y') }} <br><br><br>
    Panitia PPDB
</p>

</body>
</html>
