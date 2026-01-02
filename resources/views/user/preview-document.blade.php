@extends('layouts.app')

@section('content')
<section class="py-4">
    <div class="container px-5">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h1 class="h2 fw-bolder mb-1">Preview - {{ $document->title }}</h1>
                <p class="text-muted mb-0">Review dokumen Anda sebelum download</p>
            </div>
            <a href="{{ route('documents.user.list', ['user' => auth()->user()->name]) }}" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
        </div>

        <!-- Error Message (if exists) -->
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mb-4">
                <h6 class="alert-heading fw-bold">Error!</h6>
                @foreach($errors->all() as $error)
                    <p class="mb-0">{{ $error }}</p>
                @endforeach
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-warning alert-dismissible fade show mb-4">
                <h6 class="alert-heading fw-bold">
                    <i class="bi bi-exclamation-triangle me-2"></i>Batasan Free Member
                </h6>
                <p class="mb-0">{{ session('error') }}</p>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">
            <!-- Left: Preview (A4) -->
            <div class="col-lg-8 mb-4">
                <div id="livePreview" style="background: white; border: 1px solid #ddd; padding: 40px; margin-bottom: 20px; page-break-after: always; min-height: 1000px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
                    @php
                        $documentParts = [];
                        foreach ($document->parts as $part) {
                            $documentParts[$part->part_name] = $part->content;
                        }
                    @endphp

                    <!-- KOP SURAT -->
                    <div class="text-center mb-4 pb-3" style="border-bottom: 3px solid #000;">
                        @if(!empty($documentParts['kop_instansi'] ?? null))
                            <div style="font-size: {{ $documentParts['kop_instansi_font_size'] ?? '16px' }}; font-weight: {{ ($documentParts['kop_instansi_bold'] ?? '0') == '1' ? 'bold' : 'normal' }};">
                                {{ $documentParts['kop_instansi'] }}
                            </div>
                        @endif
                        @if(!empty($documentParts['kop_nama'] ?? null))
                            <div style="font-size: {{ $documentParts['kop_nama_font_size'] ?? '12px' }};">
                                {{ $documentParts['kop_nama'] }}
                            </div>
                        @endif
                    </div>

                    <!-- HEADER -->
                    <div class="mb-4" style="font-size: 11px; font-family: 'Times New Roman', serif;">
                        @if(!empty($documentParts['header_tempat_tanggal'] ?? null))
                            <div class="mb-2">{{ $documentParts['header_tempat_tanggal'] }}</div>
                        @endif
                        @if(!empty($documentParts['header_judul'] ?? null))
                            <div class="mb-2" style="font-weight: bold; text-decoration: underline;">
                                {{ $documentParts['header_judul'] }}
                            </div>
                        @endif
                        @if(!empty($documentParts['header_nomor'] ?? null))
                            <div class="mb-2">Nomor: {{ $documentParts['header_nomor'] }}</div>
                        @endif
                    </div>

                    <!-- BODY -->
                    <div style="font-size: 11px; font-family: 'Times New Roman', serif; line-height: 1.5; text-align: justify;">
                        <!-- Paragraph 1 -->
                        @if(!empty($documentParts['body_paragraph1'] ?? null))
                            <div class="mb-3" style="text-indent: 40px;">
                                {{ $documentParts['body_paragraph1'] }}
                            </div>
                        @endif

                        <!-- Keterangan -->
                        @if(!empty($documentParts['body_hari'] ?? null) || !empty($documentParts['body_tanggal'] ?? null))
                            <div class="mb-3">
                                <table style="width: 100%; font-size: 11px;">
                                    <tr>
                                        <td style="width: 30%; vertical-align: top;">Hari/Tanggal</td>
                                        <td style="width: 5%; vertical-align: top;">:</td>
                                        <td style="vertical-align: top;">
                                            {{ $documentParts['body_hari'] ?? '' }} 
                                            {{ !empty($documentParts['body_tanggal']) ? ', ' . $documentParts['body_tanggal'] : '' }}
                                        </td>
                                    </tr>
                                    @if(!empty($documentParts['body_waktu'] ?? null))
                                    <tr>
                                        <td style="width: 30%; vertical-align: top;">Waktu</td>
                                        <td style="width: 5%; vertical-align: top;">:</td>
                                        <td style="vertical-align: top;">{{ $documentParts['body_waktu'] }}</td>
                                    </tr>
                                    @endif
                                    @if(!empty($documentParts['body_tempat'] ?? null))
                                    <tr>
                                        <td style="width: 30%; vertical-align: top;">Tempat</td>
                                        <td style="width: 5%; vertical-align: top;">:</td>
                                        <td style="vertical-align: top;">{{ $documentParts['body_tempat'] }}</td>
                                    </tr>
                                    @endif
                                </table>
                            </div>
                        @endif

                        <!-- Paragraph 2 -->
                        @if(!empty($documentParts['body_paragraph2'] ?? null))
                            <div class="mb-3" style="text-indent: 40px;">
                                {{ $documentParts['body_paragraph2'] }}
                            </div>
                        @endif
                    </div>

                    <!-- FOOTER (Signatures) -->
                    @if(!empty($documentParts['footer_nama_kiri'] ?? null) || !empty($documentParts['footer_nama_kanan'] ?? null))
                        <div class="mt-5 pt-5">
                            <div class="row" style="font-size: 11px;">
                                <div class="col-6 text-center">
                                    @if(!empty($documentParts['footer_nama_kiri']))
                                        <div style="height: 40px;"></div>
                                        <div>{{ $documentParts['footer_nama_kiri'] }}</div>
                                    @endif
                                </div>
                                <div class="col-6 text-center">
                                    @if(!empty($documentParts['footer_nama_kanan']))
                                        <div style="height: 40px;"></div>
                                        <div>{{ $documentParts['footer_nama_kanan'] }}</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right: Download Options -->
            <div class="col-lg-4">
                <div class="card sticky-top" style="top: 20px;">
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-4">Download & Simpan</h5>

                        <!-- Free Member Warning -->
                        @if(auth()->user()->isFreeMember())
                            <div class="alert alert-secondary mb-3">
                                <small class="text-muted">
                                    <i class="bi bi-info-circle me-2"></i>
                                    Status: <strong>Free Member</strong><br>
                                    Downloads: <strong>{{ auth()->user()->download_count }}/1</strong>
                                </small>
                            </div>
                        @endif

                        <!-- Download Button PDF -->
                        <a href="{{ route('documents.user.download', ['user' => auth()->user()->name, 'document' => $document, 'format' => 'pdf']) }}" 
                           class="btn btn-primary w-100 mb-2 @if(!auth()->user()->canDownload()) disabled @endif"
                           @if(!auth()->user()->canDownload()) disabled title="Batas download telah tercapai" @endif>
                            <i class="bi bi-file-pdf me-2"></i>Download as PDF
                        </a>

                        <!-- Download Button Word -->
                        <a href="{{ route('documents.user.download', ['user' => auth()->user()->name, 'document' => $document, 'format' => 'word']) }}" 
                           class="btn btn-success w-100 mb-3 @if(!auth()->user()->canDownload()) disabled @endif"
                           @if(!auth()->user()->canDownload()) disabled title="Batas download telah tercapai" @endif>
                            <i class="bi bi-file-word me-2"></i>Download as Word
                        </a>

                        <!-- Restriction Message -->
                        @if(!auth()->user()->canDownload())
                            <div class="alert alert-warning mb-0">
                                <small>
                                    <i class="bi bi-exclamation-triangle me-2"></i>
                                    <strong>Download Limit Reached!</strong><br>
                                    Sebagai Free Member, Anda hanya bisa download 1 dokumen. 
                                    Upgrade ke Premium untuk unlimited downloads.
                                </small>
                            </div>
                        @endif

                        <!-- Info Section -->
                        <div class="mt-4 pt-3 border-top">
                            <h6 class="small fw-bold mb-2">Format tersedia:</h6>
                            <ul class="small mb-0 ps-3">
                                <li>PDF - Format terbuka (bisa dibuka semua device)</li>
                                <li>Word - Format .docx (bisa diedit lebih lanjut)</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
