@extends('layouts.admin')

@section('content')

<div class="mb-4">
    <h2 class="h4 font-weight-bold text-gray-800">Pending Subscriptions</h2>
    <p class="text-muted">Verifikasi dan kelola permintaan subscription dari user</p>
</div>

<!-- Success Alert -->
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="card">
    <div class="card-header bg-primary">
        <h6 class="m-0 font-weight-bold text-white">
            <i class="fas fa-hourglass-half me-2"></i>Permintaan Subscription ({{ $pendingUsers->total() }})
        </h6>
    </div>
    <div class="card-body">
        @forelse($pendingUsers as $user)
            <div class="card border-left-warning mb-3">
                <div class="card-body">
                    <div class="row align-items-center">
                        <!-- User Info -->
                        <div class="col-lg-3">
                            <h6 class="mb-2">
                                <i class="fas fa-user-circle me-2"></i>{{ $user->name }}
                            </h6>
                            <p class="text-muted small mb-2">{{ $user->email }}</p>
                            <span class="badge bg-warning text-dark">
                                <i class="fas fa-clock me-1"></i>Submitted: {{ $user->updated_at->diffForHumans() }}
                            </span>
                        </div>

                        <!-- Proof Image -->
                        <div class="col-lg-3">
                            <h6 class="small mb-2">Bukti Transfer:</h6>
                            @if($user->subscription_proof)
                                <a href="{{ asset('storage/' . $user->subscription_proof) }}" 
                                   data-lightbox="proof" 
                                   data-title="Bukti Transfer - {{ $user->name }}"
                                   class="d-block">
                                    <img src="{{ asset('storage/' . $user->subscription_proof) }}" 
                                         alt="Bukti Transfer" 
                                         style="max-width: 100%; height: auto; border-radius: 4px; cursor: pointer; max-height: 200px;">
                                </a>
                                <small class="text-muted d-block mt-2">Klik untuk lihat gambar penuh</small>
                            @else
                                <span class="text-muted">Tidak ada bukti</span>
                            @endif
                        </div>

                        <!-- Verification Status -->
                        <div class="col-lg-3">
                            <h6 class="small mb-2">Status Verifikasi:</h6>
                            <div class="alert alert-light border-left-warning p-2 mb-0">
                                <p class="small mb-2">
                                    <strong>Status:</strong><br>
                                    <span class="badge" style="background-color: #ff69b4;">
                                        <i class="bi bi-hourglass-split me-1"></i>In Process
                                    </span>
                                </p>
                                <p class="small mb-0">
                                    <strong>Submitted:</strong><br>
                                    {{ $user->updated_at->format('d M Y H:i') }}
                                </p>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="col-lg-3">
                            <h6 class="small mb-2">Aksi:</h6>
                            <div class="d-flex gap-2 flex-column">
                                <!-- Accept Button -->
                                <form action="{{ route('admin.subscriptions.accept', $user) }}" 
                                      method="POST" 
                                      style="display: inline;">
                                    @csrf
                                    <button type="submit" 
                                            class="btn btn-sm btn-success w-100"
                                            onclick="return confirm('Approve subscription untuk user {{ $user->name }}?')">
                                        <i class="fas fa-check me-1"></i>Accept
                                    </button>
                                </form>

                                <!-- Decline Button (Trigger Modal) -->
                                <button type="button" 
                                        class="btn btn-sm btn-danger w-100"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#declineModal{{ $user->id }}">
                                    <i class="fas fa-times me-1"></i>Decline
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Decline Modal -->
            <div class="modal fade" id="declineModal{{ $user->id }}" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title">Decline Subscription</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="{{ route('admin.subscriptions.decline', $user) }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <p class="mb-3">Berikan alasan penolakan untuk user <strong>{{ $user->name }}</strong>:</p>
                                <textarea name="decline_reason" 
                                          class="form-control" 
                                          rows="4" 
                                          placeholder="Contoh: Nominal transfer tidak sesuai, atau bukti tidak jelas..."
                                          required></textarea>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-danger">Decline</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-5">
                <i class="fas fa-inbox" style="font-size: 48px; color: #ccc;"></i>
                <p class="text-muted mt-3 mb-0">Tidak ada permintaan subscription yang perlu diverifikasi</p>
            </div>
        @endforelse
    </div>
</div>

<!-- Pagination -->
@if($pendingUsers->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $pendingUsers->links() }}
    </div>
@endif

<!-- Info Alert -->
<div class="alert alert-info mt-4" role="alert">
    <i class="fas fa-info-circle me-2"></i>
    <strong>Cara Verifikasi:</strong>
    <ul class="mb-0 mt-2">
        <li>Cek bukti transfer di sebelah kiri - lihat gambar penuh dengan klik</li>
        <li>Verifikasi nominal sesuai dengan kesepakatan</li>
        <li>Jika sudah benar, klik <strong>Accept</strong> untuk mengaktifkan premium (30 hari)</li>
        <li>Jika ada masalah, klik <strong>Decline</strong> dan berikan alasan penolakan</li>
        <li>User akan menerima notifikasi hasil verifikasi di profile mereka</li>
    </ul>
</div>

<!-- Lightbox CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>

@endsection
