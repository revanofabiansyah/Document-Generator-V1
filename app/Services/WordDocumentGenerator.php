<?php

namespace App\Services;

use App\Models\Document;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\Shared\Converter;

class WordDocumentGenerator
{
    private $phpWord;
    private $section;
    private $document;

    public function __construct(Document $document)
    {
        $this->document = $document;
        $this->phpWord = new PhpWord();
        $this->phpWord->setDefaultFontName('Times New Roman');
        $this->phpWord->setDefaultFontSize(12);
        $this->phpWord->setDefaultParagraphStyle([
            'spaceAfter' => 0,
            'spaceBefore' => 0,
            'spacing' => 0,
            'lineHeight' => 1.15, // 1.15 line spacing
        ]);
        
        // Setup A4 dengan margin lebih tipis supaya konten muat 1 halaman
        $this->section = $this->phpWord->addSection([
            'pageSizeW' => Converter::inchToTwip(8.27),   // A4 width
            'pageSizeH' => Converter::inchToTwip(11.69),  // A4 height
            'marginTop' => Converter::inchToTwip(0.35),
            'marginBottom' => Converter::inchToTwip(0.35),
            'marginLeft' => Converter::inchToTwip(0.65),
            'marginRight' => Converter::inchToTwip(0.65),
        ]);
    }

    public function generate()
    {
        $this->document->load('parts');
        $parts = $this->document->parts;
        $document = $this->document;

        $paragraphTight = [
            'spaceAfter' => 0,
            'spaceBefore' => 0,
            'spacing' => 0,
            'lineHeight' => 1.15,
        ];

        // Ambil semua bagian yang diperlukan
        $kopInstansi = $parts->firstWhere('part_name', 'kop_instansi');
        $kopNama = $parts->firstWhere('part_name', 'kop_nama');
        $kopAlamat = $parts->firstWhere('part_name', 'kop_alamat');
        $kopTelp = $parts->firstWhere('part_name', 'kop_telp');
        $kopEmail = $parts->firstWhere('part_name', 'kop_email');

        $headerTT = $parts->firstWhere('part_name', 'header_tempat_tanggal');
        $headerNomor = $parts->firstWhere('part_name', 'header_nomor');
        $headerLampiran = $parts->firstWhere('part_name', 'header_lampiran');
        $headerPerihal = $parts->firstWhere('part_name', 'header_perihal');
        $headerBody = $parts->firstWhere('part_name', 'header_body');

        $bodyP1 = $parts->firstWhere('part_name', 'body_paragraph1');
        $bodyP2 = $parts->firstWhere('part_name', 'body_paragraph2');
        $bodyKet = $parts->firstWhere('part_name', 'body_keterangan');

        $footerJabatanKiri = $parts->firstWhere('part_name', 'footer_jabatan_kiri');
        $footerNamaKiri = $parts->firstWhere('part_name', 'footer_nama_kiri');
        $footerJabatanKanan = $parts->firstWhere('part_name', 'footer_jabatan_kanan');
        $footerNamaKanan = $parts->firstWhere('part_name', 'footer_nama_kanan');
        $footerSignatureKiri = $parts->firstWhere('part_name', 'footer_signature_kiri_path');
        $footerSignatureKanan = $parts->firstWhere('part_name', 'footer_signature_kanan_path');

        // --- KOP SURAT ---
        $headerTable = $this->section->addTable(['unit' => 'pct', 'width' => 100 * 50]);
        $headerTable->addRow();
        $kopBottomBorder = [
            'borderBottomSize' => 12,
            'borderBottomColor' => '000000',
        ];

        // Logo kiri
        $logoLeftCell = $headerTable->addCell(Converter::pixelToTwip(100), $kopBottomBorder);
        if ($document->kop_left_image) {
            $leftPath = public_path('storage/' . $document->kop_left_image);
            if (file_exists($leftPath)) {
                $logoLeftCell->addImage($leftPath, ['width' => 80]);
            }
        }

        // Teks tengah
        $textCell = $headerTable->addCell(Converter::pixelToTwip(400), $kopBottomBorder);
        $centerParagraph = array_merge($paragraphTight, ['alignment' => Jc::CENTER]);
        $textCell->addText(strtoupper($kopInstansi->content ?? ''), ['size' => 14], $centerParagraph);
        $textCell->addText(strtoupper($kopNama->content ?? ''), ['bold' => true, 'size' => 16], $centerParagraph);
        $textCell->addText($kopAlamat->content ?? '', ['size' => 12], $centerParagraph);
        $textCell->addText(
            trim('Telp. ' . ($kopTelp->content ?? '') . '  Email: ' . ($kopEmail->content ?? '')),
            ['size' => 12],
            $centerParagraph
        );

        // Logo kanan
        $logoRightCell = $headerTable->addCell(Converter::pixelToTwip(100), $kopBottomBorder);
        if ($document->kop_right_image) {
            $rightPath = public_path('storage/' . $document->kop_right_image);
            if (file_exists($rightPath)) {
                $logoRightCell->addImage($rightPath, ['width' => 80, 'alignment' => Jc::RIGHT]);
            }
        }

        // Setelah kop beri sedikit jarak sebelum blok nomor/tanggal
        $this->section->addTextBreak(1);

        // --- NOMOR & TANGGAL ---
        $infoTable = $this->section->addTable(['width' => 100 * 50, 'unit' => 'pct']);
        $infoTable->addRow();

        // Biarkan Word mengatur lebar kolom otomatis agar teks kanan (Kabupaten Bandung, ...) muat 1 baris
        $leftInfo = $infoTable->addCell();
        $infoParagraphLeft = $paragraphTight;
        $leftInfo->addText('No : ' . ($headerNomor->content ?? '-'), [], $infoParagraphLeft);
        $leftInfo->addText('Lamp : ' . ($headerLampiran->content ?? '-'), [], $infoParagraphLeft);
        $leftInfo->addText('Hal : ' . ($headerPerihal->content ?? '-'), ['bold' => true], $infoParagraphLeft);

        $rightInfo = $infoTable->addCell();
        $infoParagraphRight = array_merge($paragraphTight, ['alignment' => Jc::RIGHT]);
        $rightInfo->addText($headerTT->content ?? '', [], $infoParagraphRight);

        // --- TUJUAN (Body Header) ---
        // Beri jarak sedikit setelah blok Hal sebelum "Kepada"
        $this->section->addTextBreak(1);
        $kepadaText = $headerBody->content ?? '';
        $kepadaLines = preg_split("/(\r\n|\n|\r)/", trim($kepadaText));
        foreach ($kepadaLines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $this->section->addText($line, [], array_merge($paragraphTight, ['alignment' => Jc::LEFT]));
        }

        // --- ISI SURAT ---
        // Spasi setelah baris terakhir header ("Tempat") sebelum Bismillahirrahmanirrahim
        $this->section->addTextBreak(1);

        // Paragraf 1: Bismillah, salam, lalu paragraf utama dengan indent
        if ($bodyP1 && $bodyP1->content) {
            $bodyP1Lines = preg_split("/(\r\n|\n|\r)/", trim($bodyP1->content));
            $line1 = $bodyP1Lines[0] ?? '';
            $line2 = $bodyP1Lines[1] ?? '';
            $rest = count($bodyP1Lines) > 2 ? implode(' ', array_slice($bodyP1Lines, 2)) : '';

            if ($line1 !== '') {
                $this->section->addText($line1, [], $paragraphTight);
            }
            if ($line2 !== '') {
                $this->section->addText($line2, [], $paragraphTight);
            }
            if ($rest !== '') {
                $this->section->addText($rest, [], array_merge($paragraphTight, [
                    'alignment' => Jc::BOTH,
                    'indentation' => ['firstLine' => Converter::cmToTwip(0.75)],
                ]));
            }
        }

        // --- TABEL ACARA ---
        $bodyHari = $parts->firstWhere('part_name', 'body_hari');
        $bodyTanggal = $parts->firstWhere('part_name', 'body_tanggal');
        $bodyWaktu = $parts->firstWhere('part_name', 'body_waktu');
        $bodyTempat = $parts->firstWhere('part_name', 'body_tempat');

        if (($bodyHari && $bodyHari->content) || ($bodyTanggal && $bodyTanggal->content)
            || ($bodyWaktu && $bodyWaktu->content) || ($bodyTempat && $bodyTempat->content)) {

            // Jarak setelah paragraf utama sebelum tabel acara
            $this->section->addTextBreak(1);
            $acaraTable = $this->section->addTable(['marginLeft' => Converter::cmToTwip(1)]);

            $rows = [
                ['Hari', $bodyHari->content ?? ''],
                ['Tanggal', $bodyTanggal->content ?? ''],
                ['Waktu', $bodyWaktu->content ?? ''],
                ['Tempat', $bodyTempat->content ?? ''],
            ];

            foreach ($rows as [$label, $value]) {
                if (trim($value) === '') {
                    continue;
                }
                $r = $acaraTable->addRow();
                $r->addCell(Converter::cmToTwip(2.5))->addText($label);
                $r->addCell(Converter::cmToTwip(0.5))->addText(':');
                $r->addCell(Converter::cmToTwip(8))->addText($value);
            }
        }

        // --- Paragraf 2 & Keterangan ---
        if ($bodyP2 && trim($bodyP2->content) !== '') {
            // Spasi setelah baris "Tempat" (tabel acara) sebelum paragraf "Terkait dengan hal tersebut"
            $this->section->addTextBreak(1);
            $bodyP2Lines = preg_split("/(\r\n|\n|\r)/", trim($bodyP2->content));
            foreach ($bodyP2Lines as $idx => $line) {
                $line = trim($line);
                if ($line === '') {
                    continue;
                }
                $style = array_merge($paragraphTight, [
                    'alignment' => Jc::BOTH,
                ]);
                if ($idx === 0) {
                    $style['indentation'] = ['firstLine' => Converter::cmToTwip(0.75)];
                }
                $this->section->addText($line, [], $style);
            }
        }

        if ($bodyKet && $bodyKet->content) {
            $this->section->addTextBreak(0);
            $this->section->addText($bodyKet->content, [], $paragraphTight);
        }

        // --- TANDA TANGAN ---
        $this->section->addTextBreak(1);
        // Tabel tanda tangan dibuat sedikit lebih sempit dan dipusatkan
        $footerTable = $this->section->addTable([
            'width' => 80 * 50,
            'unit' => 'pct',
            'alignment' => Jc::CENTER,
        ]);
        $footerTable->addRow();

        // Kiri
        $cellLeft = $footerTable->addCell();
        $footerCenter = array_merge($paragraphTight, ['alignment' => Jc::CENTER]);
        $cellLeft->addText($footerJabatanKiri->content ?? '', [], $footerCenter);

        // Gambar tanda tangan kiri (jika ada)
        if ($footerSignatureKiri && trim($footerSignatureKiri->content) !== '') {
            $leftSignPath = public_path('storage/' . $footerSignatureKiri->content);
            if (file_exists($leftSignPath)) {
                // Sedikit jarak antara jabatan dan gambar
                $cellLeft->addTextBreak(1);
                $cellLeft->addImage($leftSignPath, [
                    'height' => 60,
                    'alignment' => Jc::CENTER,
                ]);
                // Jarak kecil antara gambar dan nama
                $cellLeft->addTextBreak(1);
            }
        } else {
            // Jika tidak ada gambar, beri ruang kosong kira-kira setara tinggi tanda tangan
            $cellLeft->addTextBreak(4);
        }

        $cellLeft->addText($footerNamaKiri->content ?? '', [
            'bold' => true,
            'underline' => 'single',
        ], $footerCenter);

        // Kanan
        $cellRight = $footerTable->addCell();
        $cellRight->addText($footerJabatanKanan->content ?? '', [], $footerCenter);

        // Gambar tanda tangan kanan (jika ada)
        $rightSignPath = null;
        if ($footerSignatureKanan && trim($footerSignatureKanan->content) !== '') {
            $rightSignPath = public_path('storage/' . $footerSignatureKanan->content);
        } elseif ($document && $document->signature_image) {
            $rightSignPath = public_path('storage/' . $document->signature_image);
        }

        if ($rightSignPath && file_exists($rightSignPath)) {
            $cellRight->addTextBreak(1);
            $cellRight->addImage($rightSignPath, [
                'height' => 60,
                'alignment' => Jc::CENTER,
            ]);
            $cellRight->addTextBreak(1);
        } else {
            $cellRight->addTextBreak(4);
        }

        $cellRight->addText($footerNamaKanan->content ?? '', [
            'bold' => true,
            'underline' => 'single',
        ], $footerCenter);

        return $this->phpWord;
    }

    public function download($filename = null)
    {
        if (!$filename) {
            $filename = str_replace([' ', '/', '\\'], '_', $this->document->title) . '_' . date('d-m-Y') . '.docx';
        }

        $tempPath = tempnam(sys_get_temp_dir(), 'word_');
        $this->phpWord->save($tempPath);

        return response()->download($tempPath, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(true);
    }
}
