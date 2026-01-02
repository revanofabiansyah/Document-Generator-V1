<style>
        body {
            font-family: "Times New Roman", serif;
            font-size: 12pt;
            line-height: 1.3;
        }
        .kop-table {
            width: 100%;
            border-bottom: 2px solid #000;
            margin-bottom: 10px;
            border-collapse: collapse;
        }
        .kop-logo-left, .kop-logo-right {
            width: 15%;
            vertical-align: middle;
        }
        .kop-logo-left img, .kop-logo-right img {
            width: 80px;
            height: auto;
        }
        .kop-text {
            width: 70%;
            text-align: center;
            vertical-align: middle;
        }
        .kop-instansi { font-size: 14pt; text-transform: uppercase; }
        .kop-nama { font-weight: bold; font-size: 16pt; text-transform: uppercase; }
        .kop-detail { font-size: 12pt; }

        .header-table { width: 100%; margin-top: 10px; }
        .header-table td { vertical-align: top; }

        .tujuan { margin: 10px 0; }
        .isi-surat { text-align: justify; }
        .paragraf { text-indent: 25pt; margin-top: 6pt; }
        .paragraf-utama { text-indent: 25pt; margin-top: 0; }

        .acara-table { margin: 6pt 0 6pt 40pt; border-collapse: collapse; }
        .acara-table td { padding: 1px 4px; }
        .ttd-table { width: 100%; margin-top: 20pt; }
    </style>
    <table class="kop-table">
        <tr>
            <td class="kop-logo-left">
                <!-- Logo kiri dihilangkan di versi Word untuk mencegah ukuran gambar terlalu besar -->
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
            <td class="kop-logo-right" style="text-align:right;">
                <!-- Logo kanan dihilangkan di versi Word untuk mencegah ukuran gambar terlalu besar -->
            </td>
        </tr>
    </table>

    <table class="header-table">
        <tr>
            <td width="10%">No</td>
            <td width="2%">:</td>
            <td width="48%">{{ $headerNomor->content ?? '-' }}</td>
            <td width="40%" style="text-align:right;">{{ $headerTT->content ?? '-' }}</td>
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
        <div style="margin-top: 10pt;">@if($bodyKet) {{ $bodyKet->content }} @endif</div>
    </div>

    <table class="ttd-table">
        <tr>
            <td width="45%" style="text-align:center;">
                <div>{{ $footerJabatanKiri->content ?? '' }}</div>
                @php
                    $sigLeftPath = isset($footerSignatureKiri) && $footerSignatureKiri
                        ? public_path('storage/'.$footerSignatureKiri->content)
                        : null;
                @endphp
                @if($sigLeftPath && file_exists($sigLeftPath))
                    <div style="margin: 10pt 0;">
                        <img src="{{ $sigLeftPath }}" style="max-height: 80px; width: auto;" />
                    </div>
                @else
                    <div style="height: 60px;"></div>
                @endif
                <div style="text-decoration: underline; font-weight: bold;">{{ $footerNamaKiri->content ?? '' }}</div>
            </td>
            <td width="45%" style="text-align:center;">
                <div>{{ $footerJabatanKanan->content ?? '' }}</div>
                @php
                    if (isset($footerSignatureKanan) && $footerSignatureKanan) {
                        $sigPath = public_path('storage/'.$footerSignatureKanan->content);
                    } elseif ($document && $document->signature_image) {
                        $sigPath = public_path('storage/'.$document->signature_image);
                    } else {
                        $sigPath = null;
                    }
                @endphp
                @if($sigPath && file_exists($sigPath))
                    <div style="margin: 10pt 0;">
                        <img src="{{ $sigPath }}" style="max-height: 80px; width: auto;" />
                    </div>
                @else
                    <div style="height: 60px;"></div>
                @endif
                <div style="text-decoration: underline; font-weight: bold;">{{ $footerNamaKanan->content ?? '' }}</div>
            </td>
        </tr>
    </table>

