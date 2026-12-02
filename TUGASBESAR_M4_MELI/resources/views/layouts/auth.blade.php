<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'IT Support & Helpdesk')</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>

<body class="auth-body">

    <main class="auth-page">

        <!-- PANEL KIRI: GAMBAR FULL -->
        <section class="auth-visual-panel">
            <img
                src="{{ asset('images/technical-support.jpg') }}"
                alt="Technical Support Illustration"
            >
        </section>

        <!-- PANEL KANAN: FORM -->
        <section class="auth-form-panel">

            <div class="auth-form-container">

                <!-- Notifikasi sukses -->
                @if (session('success'))
                    <div class="alert success">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Notifikasi error -->
                @if ($errors->any())
                    <div class="alert error">
                        <ul style="margin: 0; padding-left: 20px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Form Login atau Register -->
                @yield('content')

                <footer class="auth-footer">
                    IT Support &amp; Helpdesk
                </footer>

            </div>

        </section>

    </main>

</body>
</html>
