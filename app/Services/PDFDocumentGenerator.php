<?php

namespace App\Services;

use App\Models\Document;
use Barryvdh\DomPDF\Facade\Pdf;

class PDFDocumentGenerator
{
    private $document;

    public function __construct(Document $document)
    {
        $this->document = $document;
    }

    public function generate()
    {
        $this->document->load('parts');
        $parts = $this->document->parts;

        // Prepare data for view
        $data = [
            'document' => $this->document,
            'parts' => $parts,
            'kopInstansi' => $parts->firstWhere('part_name', 'kop_instansi'),
            'kopNama' => $parts->firstWhere('part_name', 'kop_nama'),
            'kopAlamat' => $parts->firstWhere('part_name', 'kop_alamat'),
            'kopTelp' => $parts->firstWhere('part_name', 'kop_telp'),
            'kopEmail' => $parts->firstWhere('part_name', 'kop_email'),
            
            'headerTT' => $parts->firstWhere('part_name', 'header_tempat_tanggal'),
            'headerNomor' => $parts->firstWhere('part_name', 'header_nomor'),
            'headerLampiran' => $parts->firstWhere('part_name', 'header_lampiran'),
            'headerPerihal' => $parts->firstWhere('part_name', 'header_perihal'),
            'headerBody' => $parts->firstWhere('part_name', 'header_body'),
            
            'bodyP1' => $parts->firstWhere('part_name', 'body_paragraph1'),
            'bodyP2' => $parts->firstWhere('part_name', 'body_paragraph2'),
            
            'footerJabatanKiri' => $parts->firstWhere('part_name', 'footer_jabatan_kiri'),
            'footerNamaKiri' => $parts->firstWhere('part_name', 'footer_nama_kiri'),
            'footerJabatanKanan' => $parts->firstWhere('part_name', 'footer_jabatan_kanan'),
            'footerNamaKanan' => $parts->firstWhere('part_name', 'footer_nama_kanan'),
            'footerSignatureKiri' => $parts->firstWhere('part_name', 'footer_signature_kiri_path'),
            'footerSignatureKanan' => $parts->firstWhere('part_name', 'footer_signature_kanan_path'),
        ];

        // Generate PDF from view
        $pdf = PDF::loadView('pdf.document', $data);
        
        // Set paper size to true A4, margins handled via CSS @page/.page
        $pdf->setPaper('A4', 'portrait');
        
        // Configure DomPDF options for HTML/CSS and images
        $pdf->setOption('isHtml5ParserEnabled', true);
        $pdf->setOption('isRemoteEnabled', true);
        $pdf->setOption('dpi', 300);
        $pdf->setOption('defaultFont', 'Arial');

        return $pdf;
    }

    public function download($filename = null)
    {
        if (!$filename) {
            $filename = str_replace([' ', '/', '\\'], '_', $this->document->title) . '_' . date('d-m-Y') . '.pdf';
        }

        return $this->generate()->download($filename);
    }
}
