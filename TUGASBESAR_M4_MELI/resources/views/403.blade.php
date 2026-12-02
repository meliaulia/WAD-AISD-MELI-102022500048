@extends('layouts.app')

@section('title', '403 - Akses Ditolak')

@section('content')

    <section class="panel" style="text-align: center; padding: 40px 25px;">
        <h2 style="font-size: 48px; margin: 0; color: #b91c1c;">403</h2>
        <h3 style="margin: 8px 0;">Akses Ditolak</h3>
        <p class="panel-description">
            {{ $exception->getMessage() ?: 'Anda tidak memiliki akses ke halaman ini.' }}
        </p>

        @auth
            <a href="{{ Auth::user()->role === 'admin' ? route('admin.kategori.index') : route('user.kategori.index') }}"
            class="btn btn-primary" style="margin-top: 16px;">
                Kembali ke Halaman Saya
            </a>
        @endauth
    </section>

@endsection