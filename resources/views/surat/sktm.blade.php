<!DOCTYPE html>
<html>
<head>
    <title>Surat Keterangan Tidak Mampu (SKTM)</title>
    <style>
        body { 
            font-family: 'Times New Roman', Times, serif; 
            font-size: 12pt; 
            line-height: 1.5; 
            margin: 0; 
            padding: 0; 
        }
        .container { 
            width: 80%; 
            margin: auto; 
            padding-top: 50px; 
        }
        .header { 
            text-align: center; 
            margin-bottom: 20px; 
            position: relative;
        }
        /* Hapus atau komentari bagian ini jika tidak ingin ada logo */
        /* .header img { 
            position: absolute; 
            left: 0; 
            top: 0; 
            max-width: 80px; 
            height: auto;
        } */
        .header p, .header h3, .header h4 { 
            margin: 0; 
            line-height: 1.2;
        }
        .header h3 { font-size: 16pt; }
        .header h4 { font-size: 14pt; }
        .header .address { 
            font-style: italic; 
            font-size: 10pt; 
            margin-top: 5px; 
        }
        .line { 
            border-bottom: 2px solid black; 
            margin-top: 5px; 
            margin-bottom: 20px; 
        }
        .title-section {
            text-align: center;
            margin-bottom: 20px;
        }
        .title-section h3 {
            text-decoration: underline;
            font-size: 14pt;
            margin-bottom: 5px;
        }
        .content { 
            margin-top: 20px; 
            text-align: justify;
        }
        .content p { 
            text-indent: 40px; /* Indentasi paragraf */
            margin-bottom: 10px; 
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 10px; 
            margin-bottom: 15px;
        }
        td { 
            padding: 2px 0; 
            vertical-align: top; 
            line-height: 1.4;
        }
        td.label { 
            width: 180px; /* Lebar tetap untuk label */
            padding-left: 40px; /* Indentasi untuk label */
        }
        .signature { 
            margin-top: 50px; 
            text-align: right; 
        }
        .signature p {
            margin: 0;
        }
        .signature .name {
            font-weight: bold;
            text-decoration: underline;
            margin-top: 40px; /* Spasi untuk tanda tangan */
        }
        .signature .position {
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            {{-- Logo dikomentari sesuai permintaan --}}
            {{-- <img src="{{ public_path('images/logo_desa.png') }}" alt="Logo Desa"> --}}
            <h3>PEMERINTAH KABUPATEN PURUK CAHU</h3>
            <h4>KECAMATAN KONOHA</h4>
            <h4>DESA UZUMAKI</h4>
            <p class="address">MQH3+34M, Jl. Trans Kalimantan Km 15 20371</p>
        </div>
        <div class="line"></div>

        <div class="title-section">
            <h3>SURAT KETERANGAN TIDAK MAMPU</h3> {{-- Judul surat diubah --}}
            <p>Nomor: {{ $surat->nomor_surat ?? '[Nomor Surat Belum Ada]' }}</p>
        </div>

        <div class="content">
            <p>Yang bertanda tangan di bawah ini Kepala Desa UZUMAKI Puruk cahu Kalimantan Tengah, Menerangkan bahwa:</p>
            <table>
                <tr>
                    <td class="label">Nama</td>
                    <td>: {{ $userData->name ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Tempat, tanggal lahir</td>
                    <td>: {{ $userData->tempat_lahir ?? '-' }}, {{ \Carbon\Carbon::parse($userData->tanggal_lahir)->translatedFormat('d F Y') ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Jenis Kelamin</td>
                    <td>: {{ $userData->jenis_kelamin ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Agama</td>
                    <td>: {{ $userData->agama ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Status Warga</td>
                    <td>: {{ $userData->status_warga ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">No. NIK</td>
                    <td>: {{ $userData->nik ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Alamat</td>
                    <td>: {{ $userData->alamat ?? '-' }}</td>
                </tr>
                {{-- Baris Usaha dihapus --}}
                {{-- <tr>
                    <td class="label">Usaha</td>
                    <td>: {{ $surat->jenis_usaha ?? '-' }}</td>
                </tr> --}}
                <tr>
                    <td class="label">Keperluan</td>
                    <td>: {{ $surat->keperluan ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Keterangan</td>
                    <td>: Benar-benar tergolong keluarga tidak mampu</td> {{-- Keterangan disesuaikan --}}
                </tr>
            </table>
            <p>Demikian surat keterangan ini dibuat dengan sebenarnya untuk dapat dipergunakan untuk sebagaimana mestinya.</p>
        </div>

        <div class="signature">
            <p>Puruk Cahu, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
            <p>Kepala Desa</p>
            <br><br><br>
            <p class="name">(Uzumaki Naruto)</p> {{-- Ganti dengan nama kepala desa Anda --}}
        </div>
    </div>
</body>
</html>