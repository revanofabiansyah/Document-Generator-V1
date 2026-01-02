@extends('layouts.app')

@section('content')
<header class="py-5">
    <div class="container px-5 pb-5">
        <div class="row gx-5 align-items-center flex-column-reverse flex-lg-row">
            <div class="col-lg-5 col-12 mt-5 mt-lg-0">
                <div class="text-center text-lg-start">
                    <div class="badge bg-gradient-primary-to-secondary text-white mb-4"><div class="text-uppercase">Fast &middot; Easy &middot; Reliable</div></div>
                    <div class="fs-3 fw-light text-muted">Create and manage documents easily</div>
                    <h1 class="display-3 fw-bolder mb-5"><span class="text-gradient d-inline">Generate Smart Documents</span></h1>
                    <div class="d-grid gap-3 d-sm-flex justify-content-sm-center justify-content-lg-start mb-3">
                        <!-- <a class="btn btn-primary btn-lg px-5 py-3 me-sm-3 fs-6 fw-bolder" href="{{ url('/resume') }}">Resume</a> -->
                        <a class="btn btn-primary btn-lg px-5 py-3 me-sm-3 fs-6 fw-bolder" href="{{ url('/login') }}">Login</a>
                        <!-- <a class="btn btn-outline-dark btn-lg px-5 py-3 fs-6 fw-bolder" href="{{ url('/projects') }}">Projects</a> -->
                        <a class="btn btn-outline-dark btn-lg px-5 py-3 fs-6 fw-bolder" href="{{ url('/register') }}">Daftar</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-7 col-12">
                <div class="d-flex justify-content-center mt-5 mt-lg-0">
                    <div class="profile bg-gradient-primary-to-secondary">
                        <img class="profile-img" src="{{ asset('assets/profile.png/3.png') }}" alt="..." />
                        <div class="dots-1"></div>
                        <div class="dots-2"></div>
                        <div class="dots-3"></div>
                        <div class="dots-4"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

@include('components.about')

@endsection