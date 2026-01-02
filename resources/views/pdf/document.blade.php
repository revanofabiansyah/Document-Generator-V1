<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $document->title }}</title>
    <style>
        @page {
            size: A4;
            margin: 0;
        }
        html, body {
            margin: 0;
            padding: 0;
            width: 210mm;
            height: 297mm;
            font-family: "Times New Roman", serif;
            font-size: 12pt;
            line-height: 1.3;
        }
        .page {
            padding: 10mm 15mm; /* Margin luar diperkecil sedikit agar area kerja lebih luas */
            box-sizing: border-box;
        }

        /* KOP SURAT - LOGO DIGESER KE POJOK */
        .kop-table {
            width: 100%;
            border-bottom: 4px double #000;
            margin-bottom: 5mm;
            table-layout: fixed; /* Mengunci lebar kolom */
            border-collapse: collapse;
        }
        .kop-logo-left { 
            width: 15%; /* Kecilkan kolom logo agar teks tengah punya banyak ruang */
            text-align: left; 
            vertical-align: middle;
        }
        .kop-logo-right { 
            width: 15%; 
            text-align: right; 
            vertical-align: middle;
        }
        .kop-logo-left img, .kop-logo-right img { 
            width: 28mm; /* Ukuran tetap besar tapi berada di pojok */
            height: auto;
        }
        .kop-text { 
            width: 70%; /* Berikan ruang maksimal untuk teks */
            text-align: center; 
            vertical-align: middle;
        }
        
        .kop-instansi { font-size: 14pt; text-transform: uppercase; margin: 0; }
        .kop-nama { font-weight: bold; font-size: 16pt; text-transform: uppercase; margin: 2px 0; }
        .kop-detail { font-size: 12pt; margin: 0; }

        /* HEADER INFO & TANGGAL */
        .header-table {
            width: 100%;
            margin-bottom: 5mm;
            table-layout: fixed;
        }
        .header-table td { vertical-align: top; }

        /* ISI SURAT */
        .tujuan { margin: 5mm 0; }
        .isi-surat { text-align: justify; line-height: 1.4; }
        .paragraf { text-indent: 45px; margin-top: 3mm; }
        .paragraf-utama { text-indent: 45px; margin-top: 0; }

        /* DATA ACARA */
        .acara-table { margin: 3mm 0 3mm 55px; border-collapse: collapse; }
        .acara-table td { padding: 1px 5px; vertical-align: top; }

        /* TANDA TANGAN */
        .ttd-table {
            width: 100%;
            margin-top: 15mm;
            table-layout: fixed;
        }
    </style>
</head>
<body>
    <div class="page">
        <table class="kop-table">
            <tr>
                <td class="kop-logo-left">
                    @php $lPath = $document && $document->kop_left_image ? public_path('storage/'.$document->kop_left_image) : null; @endphp
                    @if($lPath && file_exists($lPath)) <img src="{{ $lPath }}"> @endif
                </td>
                <td class="kop-text">
                    <div class="kop-instansi">{{ $kopInstansi->content ?? '' }}</div>
                    <div class="kop-nama">{{ $kopNama->content ?? '' }}</div>
                    <div class="kop-detail">{{ $kopAlamat->content ?? '' }}</div>
                    <div class="kop-detail">
                        @if($kopTelp) Telp. {{ $kopTelp->content }} @endif 
                        @if($kopEmail) | Email: {{ $kopEmail->content }} @endif
                    </div>
                </td>
                <td class="kop-logo-right">
                    @php $rPath = $document && $document->kop_right_image ? public_path('storage/'.$document->kop_right_image) : null; @endphp
                    @if($rPath && file_exists($rPath)) <img src="{{ $rPath }}"> @endif
                </td>
            </tr>
        </table>

        <table class="header-table">
            <tr>
                <td width="10%">No</td>
                <td width="2%">:</td>
                <td width="48%">{{ $headerNomor->content ?? '-' }}</td>
                <td width="40%" align="right">{{ $headerTT->content ?? '-' }}</td>
            </tr>
            <tr>
                <td>Lamp</td>
                <td>:</td>
                <td>{{ $headerLampiran->content ?? '-' }}</td>
                <td></td>
            </tr>
            <tr>
                <td>Hal</td>
                <td>:</td>
                <td>{{ $headerPerihal->content ?? '-' }}</td>
                <td></td>
            </tr>
        </table>

        @php
            $kepadaText = $headerBody->content ?? '';
            $kepadaLines = preg_split("/(\r\n|\n|\r)/", trim($kepadaText));
        @endphp

        <div class="tujuan">
            <br>
            @foreach($kepadaLines as $line)
                @php $line = trim($line); @endphp
                @if($line === '')
                    @continue
                @endif
                <div>{{ $line }}</div>
            @endforeach
        </div>

        <div class="isi-surat">
            @php
                $bodyP1Text = $bodyP1->content ?? '';
                $bodyP1Lines = preg_split("/(\r\n|\n|\r)/", trim($bodyP1Text));
                $bodyP1Line1 = $bodyP1Lines[0] ?? '';
                $bodyP1Line2 = $bodyP1Lines[1] ?? '';
                $bodyP1Rest = count($bodyP1Lines) > 2 ? implode(' ', array_slice($bodyP1Lines, 2)) : '';
            @endphp

            @if(!empty($bodyP1Line1))
                <div>{{ $bodyP1Line1 }}</div>
            @endif
            @if(!empty($bodyP1Line2))
                <div>{{ $bodyP1Line2 }}</div>
            @endif
            @if(!empty($bodyP1Rest))
                <div class="paragraf-utama">{{ $bodyP1Rest }}</div>
            @endif

            @php
                $bodyHari = isset($parts) ? $parts->firstWhere('part_name', 'body_hari') : null;
                $bodyTanggal = isset($parts) ? $parts->firstWhere('part_name', 'body_tanggal') : null;
                $bodyWaktu = isset($parts) ? $parts->firstWhere('part_name', 'body_waktu') : null;
                $bodyTempat = isset($parts) ? $parts->firstWhere('part_name', 'body_tempat') : null;
            @endphp

            <table class="acara-table">
                @if($bodyHari) <tr><td width="85">Hari</td><td>:</td><td>{{ $bodyHari->content }}</td></tr> @endif
                @if($bodyTanggal) <tr><td>Tanggal</td><td>:</td><td>{{ $bodyTanggal->content }}</td></tr> @endif
                @if($bodyWaktu) <tr><td>Waktu</td><td>:</td><td>{{ $bodyWaktu->content }}</td></tr> @endif
                @if($bodyTempat) <tr><td>Tempat</td><td>:</td><td>{{ $bodyTempat->content }}</td></tr> @endif
            </table>

            @if($bodyP2 && trim($bodyP2->content) !== '')
                @php
                    $bodyP2Text = $bodyP2->content ?? '';
                    $bodyP2Lines = preg_split("/(\r\n|\n|\r)/", trim($bodyP2Text));
                @endphp

                @foreach($bodyP2Lines as $index => $line)
                    @php $line = trim($line); @endphp
                    @if($line === '')
                        @continue
                    @endif
                    @if($index === 0)
                        <div class="paragraf">{{ $line }}</div>
                    @else
                        <div>{{ $line }}</div>
                    @endif
                @endforeach
            @endif

            @php $bodyKet = isset($parts) ? $parts->firstWhere('part_name', 'body_keterangan') : null; @endphp
            <div style="margin-top: 5mm;">@if($bodyKet) {{ $bodyKet->content }} @endif</div>
        </div>

        <table class="ttd-table">
            <tr>
                <td width="45%" align="center">
                    <div>{{ $footerJabatanKiri->content ?? '' }}</div>
                    @php
                        $sigLeftPath = isset($footerSignatureKiri) && $footerSignatureKiri
                            ? public_path('storage/'.$footerSignatureKiri->content)
                            : null;
                    @endphp
                    @if($sigLeftPath && file_exists($sigLeftPath))
                        <div style="margin: 5mm 0;">
                            <img src="{{ $sigLeftPath }}" style="max-height: 20mm; width: auto;">
                        </div>
                    @else
                        <div style="height: 25mm;"></div>
                    @endif
                    <div style="text-decoration: underline; font-weight: bold;">{{ $footerNamaKiri->content ?? '' }}</div>
                </td>
                <td width="45%" align="center">
                    <div>{{ $footerJabatanKanan->content ?? '' }}</div>
                    @php
                        // Prioritaskan path dari part footer_signature_kanan_path jika ada
                        if (isset($footerSignatureKanan) && $footerSignatureKanan) {
                            $sigPath = public_path('storage/'.$footerSignatureKanan->content);
                        } elseif ($document && $document->signature_image) {
                            $sigPath = public_path('storage/'.$document->signature_image);
                        } else {
                            $sigPath = null;
                        }
                    @endphp
                    @if($sigPath && file_exists($sigPath))
                        <div style="margin: 5mm 0;">
                            <img src="{{ $sigPath }}" style="max-height: 20mm; width: auto;">
                        </div>
                    @else
                        <div style="height: 25mm;"></div>
                    @endif
                    <div style="text-decoration: underline; font-weight: bold;">{{ $footerNamaKanan->content ?? '' }}</div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>