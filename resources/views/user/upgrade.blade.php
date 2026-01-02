@extends('layouts.app')

@section('content')
<section class="py-5">
    <div class="container px-5">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h1 class="h2 fw-bolder mb-1">Upgrade ke Premium</h1>
                <p class="text-muted mb-0">Dapatkan akses unlimited dengan berlangganan premium</p>
            </div>
            <a href="{{ route('profile') }}" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
        </div>

        <div class="row">
            <!-- Left: Benefits -->
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-4">
                            <i class="bi bi-star-fill text-warning me-2"></i>Keuntungan Premium
                        </h5>
                        
                        <ul class="list-unstyled">
                            <li class="mb-3">
                                <i class="bi bi-check-circle text-success me-2"></i>
                                <span><strong>Unlimited Downloads</strong> - Download dokumen tanpa batasan</span>
                            </li>
                            <li class="mb-3">
                                <i class="bi bi-check-circle text-success me-2"></i>
                                <span><strong>AI Generation Unlimited</strong> - Generate konten berapa kali saja</span>
                            </li>
                            <li class="mb-3">
                                <i class="bi bi-check-circle text-success me-2"></i>
                                <span><strong>Akses Semua Template</strong> - Template premium eksklusif</span>
                            </li>
                            <li class="mb-3">
                                <i class="bi bi-check-circle text-success me-2"></i>
                                <span><strong>Priority Support</strong> - Bantuan cepat dari tim kami</span>
                            </li>
                            <li class="mb-3">
                                <i class="bi bi-check-circle text-success me-2"></i>
                                <span><strong>30 Hari Aktif</strong> - Masa aktif selama 30 hari sejak approval</span>
                            </li>
                            <li>
                                <i class="bi bi-check-circle text-success me-2"></i>
                                <span><strong>Watermark Free</strong> - Dokumen tanpa watermark DocGen</span>
                            </li>
                        </ul>

                    </div>
                </div>
            </div>

            <!-- Right: Payment Instructions -->
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-4">
                            <i class="bi bi-credit-card me-2"></i>Metode Pembayaran
                        </h5>

                        <!-- Bank Transfer Section -->
                        <div class="alert alert-primary mb-4">
                            <h6 class="alert-heading fw-bold">
                                <i class="bi bi-bank me-2"></i>Transfer Bank
                            </h6>
                            <p class="mb-2">Silakan transfer ke rekening berikut:</p>
                            
                            <div class="bg-white p-3 rounded mb-3">
                                <p class="mb-2">
                                    <small class="text-muted">Bank</small><br>
                                    <strong>BCA - PT. Document Generator</strong>
                                </p>
                                <p class="mb-2">
                                    <small class="text-muted">Nomor Rekening</small><br>
                                    <strong class="font-monospace">1234567890</strong>
                                </p>
                                <p class="mb-0">
                                    <small class="text-muted">Jumlah Transfer</small><br>
                                    <strong class="font-monospace">Rp 30.000</strong>
                                </p>
                            </div>

                            <small class="text-muted">
                                <i class="bi bi-exclamation-circle me-1"></i>
                                Pastikan nominal transfer sesuai dan gunakan nomor referensi sebagai catatan transfer
                            </small>
                        </div>

                        <hr class="my-4">

                        <!-- Upload Proof Section -->
                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-upload me-2"></i>Upload Bukti Transfer
                        </h6>

                        <form action="{{ route('subscription.upload-proof') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label for="payment_proof" class="form-label">
                                    <strong>Bukti Transfer</strong>
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="file" 
                                           class="form-control @error('payment_proof') is-invalid @enderror" 
                                           id="payment_proof" 
                                           name="payment_proof" 
                                           accept="image/*"
                                           required>
                                    <small class="d-block mt-2 text-muted">
                                        Format: JPG, PNG, GIF | Ukuran max: 5MB
                                    </small>
                                </div>
                                @error('payment_proof')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="alert alert-light border mb-3">
                                <small class="text-muted">
                                    <i class="bi bi-info-circle me-1"></i>
                                    <strong>Tips:</strong> Ambil screenshot atau foto bukti transfer dari mobile banking/ATM Anda, termasuk nominal dan tanggal transfer.
                                </small>
                            </div>

                            <button type="submit" class="btn btn-success w-100">
                                <i class="bi bi-check-circle me-2"></i>Submit Bukti Pembayaran
                            </button>

                            <small class="d-block text-center mt-3 text-muted">
                                Setelah submit, admin akan memverifikasi dalam waktu 1x24 jam
                            </small>
                        </form>
                    </div>
                </div>

                <!-- Status Info -->
                @if(auth()->user()->isSubscriptionPending())
                    <div class="alert alert-warning mt-3">
                        <i class="bi bi-hourglass-split me-2"></i>
                        <strong>Status: Menunggu Verifikasi</strong><br>
                        <small>Bukti pembayaran Anda sedang diverifikasi oleh admin. Anda akan menerima notifikasi saat proses selesai.</small>
                    </div>
                @endif
            </div>
        </div>

        <!-- FAQ Section -->
        <div class="card mt-5">
            <div class="card-body">
                <h5 class="card-title fw-bold mb-4">
                    <i class="bi bi-question-circle me-2"></i>Pertanyaan Umum
                </h5>

                <div class="accordion" id="faqAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                Berapa lama proses verifikasi pembayaran?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Proses verifikasi biasanya memakan waktu 1x24 jam kerja. Admin akan mengecek bukti transfer Anda dan mengaktifkan premium sesuai nominal.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                Apa yang harus saya lakukan jika pembayaran ditolak?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Jika pembayaran ditolak, admin akan memberikan alasan penolakan di profile Anda. Silakan perbaiki dan submit ulang bukti transfer yang benar.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                Berapa lama premium aktif?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Premium berlaku selama 30 hari sejak admin approve pembayaran Anda. Setelah 30 hari, akun akan otomatis kembali ke Free Member.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                Bagaimana jika ingin perpanjang setelah 30 hari?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Anda bisa submit bukti transfer baru untuk perpanjangan. Cukup masuk ke halaman upgrade ini lagi sebelum premium Anda expired.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
