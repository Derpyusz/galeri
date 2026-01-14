@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="row align-items-center g-4">
    <div class="col-lg-6 d-flex justify-content-center">
        <div class="mock-phone">
            <div class="mock-shot one">
                <div class="bar"></div>
                <div class="img"></div>
            </div>
            <div class="mock-shot two">
                <div class="bar"></div>
                <div class="img"></div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="auth-card">
            <div class="ig-logo">Instagram</div>

            @include('partials.flash')

            <form method="POST" action="/login">
                @csrf

                <div class="mb-2">
                    <input type="email" class="form-control auth-input @error('email') is-invalid @enderror"
                           name="email" value="{{ old('email') }}" placeholder="Nomor telepon, nama pengguna, atau email" required autofocus>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <input type="password" class="form-control auth-input @error('password') is-invalid @enderror"
                           name="password" placeholder="Kata Sandi" required>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <button type="submit" class="btn btn-primary w-100 auth-btn">Masuk</button>

                <div class="text-center mt-3">
                    <a href="#" class="small text-decoration-none">Lupa kata sandi?</a>
                </div>
            </form>
        </div>

        <div class="auth-subcard mt-3 text-center">
            <span class="small">Belum punya akun?</span>
            <a class="small text-decoration-none fw-semibold" href="/register">Buat akun</a>
        </div>
    </div>
</div>
@endsection
