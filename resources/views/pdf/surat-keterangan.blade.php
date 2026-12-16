<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Keterangan - {{ $letter['nomor_surat'] }}</title>
    <style>
        @page { margin: 18mm 22mm 18mm 22mm; }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11pt;
            color: #000;
            line-height: 1.45;
        }
        .kop-wrap {
            text-align: left;
            margin-bottom: 16px;
        }
        .kop-box {
            display: inline-block;
            text-align: center;
            line-height: 1.3;
            border-bottom: 1.5px solid #000;
            padding: 0 12px 3px 12px;
        }
        .logo-wrap {
            text-align: center;
            margin: 14px 0 14px 0;
        }
        .logo-img {
            height: 56px;
            width: auto;
        }
        .judul-wrap {
            text-align: center;
            margin-bottom: 24px;
        }
        .judul {
            display: inline-block;
            font-weight: bold;
            font-size: 12pt;
            border-bottom: 1.5px solid #000;
            padding: 0 28px 2px 28px;
        }
        .nomor {
            font-weight: bold;
            font-size: 11pt;
            margin-top: 3px;
        }
        .pembuka {
            text-indent: 42px;
            margin-bottom: 14px;
        }
        table.identitas {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        table.identitas td {
            padding: 4px 4px;
            vertical-align: top;
        }
        table.identitas td.no { width: 28px; }
        table.identitas td.label { width: 130px; }
        table.identitas td.sep { width: 18px; }
        .pernyataan {
            text-align: justify;
            margin-bottom: 14px;
        }
        .pernyataan-emphasis {
            font-weight: bold;
            font-style: italic;
        }
        .penutup {
            text-align: justify;
            margin-bottom: 30px;
        }
        .footer-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        .footer-table td {
            vertical-align: bottom;
        }
        .qr-cell {
            width: 38%;
            text-align: left;
        }
        .ttd-cell {
            width: 62%;
            text-align: right;
            vertical-align: top;
        }
        .ttd-box {
            display: inline-block;
            min-width: 240px;
            max-width: 280px;
            text-align: center;
        }
        .ttd-date {
            margin-bottom: 14px;
        }
        .ttd-jabatan {
            position: relative;
            z-index: 2;
            font-weight: bold;
            line-height: 1.3;
        }
        .sig-wrap {
            position: relative;
            width: 210px;
            height: 72px;
            margin: 4px auto 2px auto;
            text-align: center;
            overflow: visible;
        }
        .stamp-img {
            position: absolute;
            top: -24px;
            left: 4px;
            height: 118px;
            width: 118px;
            z-index: 1;
            opacity: 0.85;
        }
        .sig-img {
            position: relative;
            z-index: 2;
            height: 66px;
            width: auto;
            max-width: 210px;
            max-height: 66px;
            margin: 0 auto;
            display: block;
        }
        .signer-name {
            position: relative;
            z-index: 2;
            font-weight: bold;
            text-decoration: underline;
            margin-top: 2px;
        }
        .signer-rank {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="kop-wrap">
        <div class="kop-box">
            <div>KEPOLISIAN DAERAH JAWA BARAT</div>
            <div>RESOR BOGOR</div>
            <div>SATUAN LALU LINTAS</div>
        </div>
    </div>

    @if(!empty($logoDataUri))
        <div class="logo-wrap">
            <img src="{{ $logoDataUri }}" alt="Logo Polri" class="logo-img">
        </div>
    @endif

    <div class="judul-wrap">
        <div class="judul">SURAT KETERANGAN</div>
        <div class="nomor">Nomor : {{ $letter['nomor_surat'] }}</div>
    </div>

    <p class="pembuka">Yang bertanda tangan dibawah ini menerangkan Kendaraan dengan identitas :</p>

    <table class="identitas">
        <tr>
            <td class="no">1.</td>
            <td class="label">No.Pol</td>
            <td class="sep">:</td>
            <td>{{ $letter['no_pol'] }}</td>
        </tr>
        <tr>
            <td class="no">2.</td>
            <td class="label">Jenis Merk</td>
            <td class="sep">:</td>
            <td>{{ $letter['jenis'] }} / {{ $letter['merk'] }} {{ $letter['tipe'] }}</td>
        </tr>
        <tr>
            <td class="no">3.</td>
            <td class="label">Tahun</td>
            <td class="sep">:</td>
            <td>{{ $letter['tahun'] }}</td>
        </tr>
        <tr>
            <td class="no">4.</td>
            <td class="label">Warna</td>
            <td class="sep">:</td>
            <td>{{ $letter['warna'] }}</td>
        </tr>
        <tr>
            <td class="no">5.</td>
            <td class="label">Atas nama</td>
            <td class="sep">:</td>
            <td>{{ $letter['nama_pemilik'] }}</td>
        </tr>
        <tr>
            <td class="no">6.</td>
            <td class="label">Alamat</td>
            <td class="sep">:</td>
            <td>{{ $letter['alamat'] }}</td>
        </tr>
    </table>

    <p class="pernyataan">
        Bahwa Kendaraan dan Surat-suratnya tersebut <span class="pernyataan-emphasis">TIDAK TERDAFTAR DALAM REGISTER KENDARAAN YANG TERLIBAT KECELAKAAN LALU LINTAS.</span>
    </p>

    <p class="penutup">
        Demikian Surat Keterangan ini dibuat untuk dipergunakan sebagaimana mestinya.
    </p>

    @php
        $tanggalObj = \Carbon\Carbon::parse($letter['tanggal_surat'])->locale('id');
        $tanggalFormatted = $tanggalObj->translatedFormat('d F Y');
        $signer = $letter['signer'];
        $jabatanLines = preg_split('/\r\n|\r|\n/', (string) ($signer['jabatan_blok'] ?? \App\Models\Penandatangan::DEFAULT_JABATAN_BLOK));
    @endphp

    <table class="footer-table">
        <tr>
            <td class="qr-cell">
                @if(!empty($qrDataUri))
                    <img src="{{ $qrDataUri }}" alt="QR Verifikasi" style="width: 76px; height: 76px;">
                @endif
            </td>
            <td class="ttd-cell">
                <div class="ttd-box">
                    <div class="ttd-date">Bogor, {{ $tanggalFormatted }}</div>
                    <div class="ttd-jabatan">
                        @foreach($jabatanLines as $line)
                            <div>{{ $line }}</div>
                        @endforeach
                    </div>
                    <div class="sig-wrap">
                        @if(!empty($stampDataUri))
                            <img src="{{ $stampDataUri }}" alt="Stempel Resmi" class="stamp-img">
                        @endif
                        @if(!empty($signatureDataUri))
                            <img src="{{ $signatureDataUri }}" alt="Tanda Tangan" class="sig-img">
                        @endif
                    </div>
                    <div class="signer-name">{{ $signer['nama'] }}</div>
                    <div class="signer-rank">{{ $signer['pangkat'] }} NRP {{ $signer['nrp'] }}</div>
                </div>
            </td>
        </tr>
    </table>
</body>
</html>
