<link rel="icon" type="image/x-icon" href="{{ asset('assets/favicon.ico/favicon.ico') }}" />
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@100;200;300;400;500;600;700;800;900&amp;display=swap" rel="stylesheet" />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" rel="stylesheet" />
        <link href="{{ asset('css/styles.css') }}" rel="stylesheet" />
<nav class="navbar navbar-expand-lg navbar-light bg-white py-3">
                <div class="container px-5">
                    @if(auth()->check())
                        <a class="navbar-brand" href="{{ route('documents.user.list', ['user' => auth()->user()->name]) }}"><span class="fw-bolder text-primary">DocGen</span></a>
                    @else
                        <a class="navbar-brand" href="{{ url('/') }}"><span class="fw-bolder text-primary">DocGen</span></a>
                    @endif
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 small fw-bolder">
                            <li class="nav-item">
                                @if(auth()->check())
                                    @if(auth()->user()->role === 'admin')
                                        <a class="nav-link" href="{{ route('admin.dashboard') }}">Home Page</a>
                                    @else
                                        <a class="nav-link" href="{{ route('documents.user.list', ['user' => auth()->user()->name]) }}">Home Page</a>
                                    @endif
                                @else
                                    <a class="nav-link" href="{{ url('/') }}">Home Page</a>
                                @endif
                            </li>
                            <li class="nav-item"><a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#contactModal">Contact</a></li>
                            @if(auth()->check())
                                <li class="nav-item">
                                    <span class="nav-link" style="cursor: default;">
                                        Status Member:
                                        @if(auth()->user()->isSubscriptionPending())
                                            <span class="badge" style="background-color: #ff69b4;">In Process</span>
                                        @elseif(auth()->user()->isSubscribed())
                                            <span class="badge bg-success">Subscribed</span>
                                        @elseif(auth()->user()->isFreeMember())
                                            <span class="badge bg-secondary" style="background-color: #999 !important;">Free</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Premium</span>
                                        @endif
                                    </span>
                                </li>
                            @endif
                            @if(auth()->check())
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" id="profileDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                                        <li><span class="dropdown-item-text">{{ auth()->user()->email }}</span></li>
                                        @if(auth()->user()->isSubscriptionPending())
                                            <li><span class="dropdown-item-text small"><span class="badge" style="background-color: #ff69b4;">In Process</span></span></li>
                                        @elseif(auth()->user()->isSubscribed())
                                            <li><span class="dropdown-item-text small"><span class="badge bg-success">Subscribed</span></span></li>
                                        @elseif(auth()->user()->isFreeMember())
                                            <li><span class="dropdown-item-text small"><span class="badge bg-secondary" style="background-color: #999 !important;">Free Member</span></span></li>
                                        @else
                                            <li><span class="dropdown-item-text small"><span class="badge bg-warning text-dark">Premium</span></span></li>
                                        @endif
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item" href="{{ route('profile') }}">
                                            <i class="bi bi-person me-2"></i>Profile
                                        </a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                                                @csrf
                                                <button type="submit" class="dropdown-item">
                                                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </nav>