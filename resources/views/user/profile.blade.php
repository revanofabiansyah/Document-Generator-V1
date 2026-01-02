@extends('layouts.app')

@section('content')
<section class="py-5">
    <div class="container px-5">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h1 class="h2 fw-bolder mb-1">Profile</h1>
                <p class="text-muted mb-0">Kelola informasi akun Anda</p>
            </div>
            <a href="{{ route('documents.user.list', ['user' => auth()->user()->name]) }}" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
        </div>

        <!-- Error Message (if exists) -->
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4">
                <h6 class="alert-heading fw-bold">
                    <i class="bi bi-exclamation-circle me-2"></i>Download Limit Reached
                </h6>
                <p class="mb-0">{{ session('error') }}</p>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">
            <!-- Profile Info Card -->
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-4">Informasi Akun</h5>
                        
                        <!-- Name -->
                        <div class="mb-4">
                            <label class="form-label text-muted small">Nama Pengguna</label>
                            <p class="h6 mb-0">{{ $user->name }}</p>
                        </div>

                        <!-- Email -->
                        <div class="mb-4">
                            <label class="form-label text-muted small">Email</label>
                            <p class="h6 mb-0">{{ $user->email }}</p>
                        </div>

                        <!-- Role -->
                        <div class="mb-4">
                            <label class="form-label text-muted small">Tipe Akun</label>
                            <p class="h6 mb-0">
                                @if($user->role === 'admin')
                                    <span class="badge bg-primary">Administrator</span>
                                @else
                                    <span class="badge bg-secondary">User Biasa</span>
                                @endif
                            </p>
                        </div>

                        <!-- Membership Status -->
                        <div class="mb-3">
                            <label class="form-label text-muted small">Status Keanggotaan</label>
                            <p class="h6 mb-0">
                                @if($user->isSubscriptionPending())
                                    <span class="badge" style="background-color: #ff69b4;">
                                        <i class="bi bi-hourglass-split me-1"></i>In Process
                                    </span>
                                    <small class="d-block text-muted mt-2">Bukti pembayaran sedang diverifikasi admin</small>
                                @elseif($user->isSubscribed())
                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle me-1"></i>Subscribed
                                    </span>
                                    <small class="d-block text-muted mt-2">
                                        Aktif sampai: <strong>{{ $user->subscription_expires_at->format('d M Y') }}</strong><br>
                                        Sisa: <strong>{{ $user->getSubscriptionDaysRemaining() }} hari</strong>
                                    </small>
                                @elseif($user->isFreeMember())
                                    <span class="badge bg-secondary" style="background-color: #999 !important;">
                                        <i class="bi bi-star me-1"></i>Free Member
                                    </span>
                                @elseif($user->membership === 'premium')
                                    <span class="badge bg-warning text-dark">
                                        <i class="bi bi-star-fill me-1"></i>Premium
                                    </span>
                                @else
                                    <span class="badge bg-success">
                                        <i class="bi bi-star-fill me-1"></i>Enterprise
                                    </span>
                                @endif
                            </p>
                        </div>

                        <!-- Decline Reason (if exists) -->
                        @if($user->subscription_decline_reason)
                            <div class="alert alert-danger mb-3">
                                <h6 class="alert-heading fw-bold mb-2">
                                    <i class="bi bi-x-circle me-2"></i>Pembayaran Ditolak
                                </h6>
                                <p class="mb-0 small">{{ $user->subscription_decline_reason }}</p>
                                <a href="{{ route('subscription.upgrade') }}" class="btn btn-sm btn-danger mt-2">
                                    Coba Lagi
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Membership Benefits Card -->
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-4">Fitur & Batasan</h5>
                        
                        <!-- Free Member Info -->
                        @if($user->isSubscribed())
                            <!-- Subscribed Member Info -->
                            <div class="alert alert-success mb-4">
                                <h6 class="alert-heading fw-bold">
                                    <i class="bi bi-check-circle me-2"></i>Premium Member (Subscribed)
                                </h6>
                                <p class="mb-0 small">Anda memiliki akses penuh ke semua fitur premium!</p>
                            </div>

                            <!-- Feature List for Subscribed -->
                            <div class="mb-3">
                                <label class="form-label text-muted small">Fitur yang Tersedia</label>
                                <ul class="small list-unstyled">
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle text-success me-2"></i>
                                        <span>Akses Unlimited Template Dokumen</span>
                                    </li>
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle text-success me-2"></i>
                                        <span>Generate dengan AI (Unlimited)</span>
                                    </li>
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle text-success me-2"></i>
                                        <span>Download Unlimited (PDF/Word)</span>
                                    </li>
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle text-success me-2"></i>
                                        <span>Priority Support</span>
                                    </li>
                                    <li>
                                        <i class="bi bi-check-circle text-success me-2"></i>
                                        <span>Custom Branding</span>
                                    </li>
                                </ul>
                            </div>

                            <!-- Subscription Status -->
                            <div class="alert alert-info mt-4">
                                <small class="text-muted">
                                    <i class="bi bi-info-circle me-1"></i>
                                    <strong>Masa Aktif:</strong> {{ $user->subscription_expires_at->format('d M Y') }}<br>
                                    <strong>Sisa Waktu:</strong> {{ $user->getSubscriptionDaysRemaining() }} hari
                                </small>
                            </div>
                        @elseif($user->isSubscriptionPending())
                            <!-- Subscription In Process Info -->
                            <div class="alert alert-primary mb-4">
                                <h6 class="alert-heading fw-bold">
                                    <i class="bi bi-hourglass-split me-2"></i>Subscription In Process
                                </h6>
                                <p class="mb-0 small">Bukti pembayaran Anda sedang diverifikasi oleh admin. Akses premium akan aktif setelah persetujuan.</p>
                            </div>

                            <!-- Feature Comparison -->
                            <div class="mb-3">
                                <label class="form-label text-muted small">Fitur yang Akan Tersedia</label>
                                <ul class="small list-unstyled">
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle text-success me-2"></i>
                                        <span>Akses Unlimited Template Dokumen</span>
                                    </li>
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle text-success me-2"></i>
                                        <span>Generate dengan AI (Unlimited)</span>
                                    </li>
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle text-success me-2"></i>
                                        <span>Download Unlimited (PDF/Word)</span>
                                    </li>
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle text-success me-2"></i>
                                        <span>Priority Support</span>
                                    </li>
                                    <li>
                                        <i class="bi bi-check-circle text-success me-2"></i>
                                        <span>Custom Branding</span>
                                    </li>
                                </ul>
                            </div>

                            <div class="mt-4 pt-3 border-top">
                                <button class="btn btn-secondary w-100" disabled>
                                    <i class="bi bi-hourglass-split me-2"></i>Menunggu Verifikasi...
                                </button>
                                <small class="text-muted d-block text-center mt-2">Bukti pembayaran sedang diverifikasi</small>
                            </div>
                        @elseif($user->isFreeMember())
                            <!-- Free Member Info -->
                            <div class="alert alert-secondary mb-4">
                                <h6 class="alert-heading fw-bold">
                                    <i class="bi bi-info-circle me-2"></i>Free Member
                                </h6>
                                <p class="mb-2 small">Akun Anda adalah Free Member dengan batasan penggunaan.</p>
                            </div>

                            <!-- Download Limit -->
                            <div class="mb-4">
                                <label class="form-label text-muted small">Batas Download</label>
                                <div class="mb-2">
                                    <small class="text-muted">
                                        Downloads: <strong>{{ $user->download_count }}/1</strong>
                                    </small>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar" role="progressbar" 
                                         style="width: {{ ($user->download_count / 1) * 100 }}%" 
                                         aria-valuenow="{{ $user->download_count }}" 
                                         aria-valuemin="0" 
                                         aria-valuemax="1">
                                    </div>
                                </div>
                                @if($user->download_count >= 1)
                                    <small class="text-danger d-block mt-2">
                                        <i class="bi bi-exclamation-circle me-1"></i>Batas download telah tercapai
                                    </small>
                                @endif
                            </div>

                            <!-- Feature Comparison -->
                            <div class="mb-3">
                                <label class="form-label text-muted small">Fitur yang Tersedia</label>
                                <ul class="small list-unstyled">
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle text-success me-2"></i>
                                        <span>Akses Template Dokumen</span>
                                    </li>
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle text-success me-2"></i>
                                        <span>Generate dengan AI ({{ config('app.ai_prompts_free', 1) }} kali/bulan)</span>
                                    </li>
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle text-success me-2"></i>
                                        <span>Download PDF/Word (1 kali per dokumen)</span>
                                    </li>
                                    <li class="mb-2">
                                        <i class="bi bi-x-circle text-danger me-2"></i>
                                        <span class="text-muted">Preview Watermark</span>
                                    </li>
                                    <li>
                                        <i class="bi bi-x-circle text-danger me-2"></i>
                                        <span class="text-muted">Unlimited Downloads</span>
                                    </li>
                                </ul>
                            </div>

                            <!-- Upgrade Button -->
                            <div class="mt-4 pt-3 border-top">
                                <a href="{{ route('subscription.upgrade') }}" class="btn btn-warning w-100">
                                    <i class="bi bi-star-fill me-2"></i>Upgrade to Premium
                                </a>
                                <small class="text-muted d-block text-center mt-2">Aktif 30 hari setelah verifikasi</small>
                            </div>
                        @else
                            <!-- Other Premium Tier Info -->
                            <div class="alert alert-success mb-4">
                                <h6 class="alert-heading fw-bold">
                                    <i class="bi bi-star-fill me-2"></i>Premium Member
                                </h6>
                                <p class="mb-0 small">Anda memiliki akses penuh ke semua fitur!</p>
                            </div>

                            <ul class="small list-unstyled">
                                <li class="mb-2">
                                    <i class="bi bi-check-circle text-success me-2"></i>
                                    <span>Akses Unlimited Template Dokumen</span>
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-check-circle text-success me-2"></i>
                                    <span>Generate dengan AI (Unlimited)</span>
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-check-circle text-success me-2"></i>
                                    <span>Download Unlimited (PDF/Word)</span>
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-check-circle text-success me-2"></i>
                                    <span>Priority Support</span>
                                </li>
                                <li>
                                    <i class="bi bi-check-circle text-success me-2"></i>
                                    <span>Custom Branding</span>
                                </li>
                            </ul>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
