@extends('layouts.auth')

@section('title', 'Daftar Akun - IT Support & Helpdesk')

@section('content')

<div class="login-card">

    <div class="login-card-head">
        <h2>Buat Akun Baru</h2>
        <p>Daftar untuk mulai menggunakan layanan IT Support &amp; Helpdesk.</p>
    </div>

    <div class="login-card-body">

        <form action="{{ route('register.process') }}" method="POST">
            @csrf

            <!-- Nama Lengkap -->
            <div class="form-group">
                <label for="name">
                    Nama Lengkap <span class="required">*</span>
                </label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap"
                    required
                    autofocus
                >
            </div>

            <!-- Email -->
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
                >
            </div>

            <!-- Password -->
            <div class="form-group">
                <label for="password">
                    Password <span class="required">*</span>
                </label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Buat password"
                    minlength="8"
                    required
                >

                <div class="password-requirements">
                    <p>Ketentuan password:</p>
                    <ul>
                        <li>Minimal 8 karakter</li>
                        <li>Mengandung huruf kapital (A-Z)</li>
                        <li>Mengandung huruf kecil (a-z)</li>
                        <li>Mengandung angka (0-9)</li>
                        <li>Mengandung simbol (!, @, #, dll.)</li>
                    </ul>
                </div>
            </div>

            <!-- Konfirmasi Password -->
            <div class="form-group">
                <label for="password_confirmation">
                    Konfirmasi Password <span class="required">*</span>
                </label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Masukkan ulang password"
                    minlength="8"
                    required
                >
            </div>

            <p class="required-note">
                <span class="required">*</span> Wajib diisi
            </p>

            <button type="submit" class="btn btn-primary btn-block">
                Daftar Sekarang
            </button>
        </form>

        <p class="login-note">
            Sudah punya akun?
            <a href="{{ route('login') }}">Login di sini</a>
        </p>

    </div>

</div>

@endsection
