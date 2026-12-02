@extends('layouts.auth')

@section('title', 'Login - IT Support & Helpdesk')

@section('content')

<div class="login-card">

    <!-- HEADER LOGIN -->
    <div class="login-card-head">
        <h2>Selamat Datang!</h2>
        <p>Silakan masuk ke akun IT Support &amp; Helpdesk Anda.</p>
    </div>

    <!-- FORM LOGIN -->
    <div class="login-card-body">

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <!-- EMAIL -->
            <div class="form-group">
                <label for="email">
                    Email <span class="required">*</span>
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="contoh@email.com"
                    required
                    autofocus
                >
            </div>

            <!-- PASSWORD -->
            <div class="form-group">
                <label for="password">
                    Password <span class="required">*</span>
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <!-- KETERANGAN WAJIB ISI -->
            <p class="required-note">
                <span class="required">*</span> Wajib diisi
            </p>

            <!-- TOMBOL LOGIN -->
            <button type="submit" class="btn btn-primary btn-block">
                Login
            </button>

        </form>

        <!-- LINK REGISTER -->
        @if (Route::has('register'))
            <p class="login-note">
                Belum punya akun?
                <a href="{{ route('register') }}">Daftar di sini</a>
            </p>
        @endif

    </div>

</div>

@endsection
