<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'IT Support & Helpdesk')</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body class="{{ Auth::check() ? 'dashboard-body' : '' }}">

    @if (Auth::check())

        @php
            $role = Auth::user()->role;

            // Menu untuk Admin
            if ($role === 'admin') {
                $menu = [
                    [
                        'label' => 'Laporan Masalah',
                        'route' => 'admin.laporan.index',
                    ],
                    [
                        'label' => 'Data Teknisi',
                        'route' => 'admin.teknisi.index',
                    ],
                    [
                        'label' => 'Kelola Panduan',
                        'route' => 'admin.panduan.index',
                    ],
                ];
            }

            // Menu untuk User
            else {
                $menu = [
                    [
                        'label' => 'Laporkan Masalah',
                        'route' => 'user.laporan.create',
                    ],
                    [
                        'label' => 'Panduan Pelaporan',
                        'route' => 'user.panduan.index',
                    ],
                ];
            }
        @endphp

        <div class="app-shell">

            <!-- SIDEBAR -->
            <aside class="sidebar">

                <!-- BRAND -->
                <div class="sidebar-brand">
                    <div>
                        <h2>IT SUPPORT</h2>
                        <span>HELPDESK SYSTEM</span>
                    </div>
                </div>

                <!-- MENU NAVIGASI -->
                <nav class="sidebar-menu">

                    <p class="menu-label">MENU UTAMA</p>

                    @foreach ($menu as $item)

                        @php
                            $namaRoute = $item['route'];
                            $routeTersedia = Route::has($namaRoute);
                        @endphp

                        @if ($routeTersedia)

                            <a href="{{ route($namaRoute) }}"
                            class="{{ request()->routeIs($namaRoute) ? 'active' : '' }}">

                                {{ $item['label'] }}

                            </a>

                        @else

                            <a href="#"
                            class="menu-disabled"
                            style="opacity: 0.65; cursor: not-allowed;"
                            onclick="return false;">

                                {{ $item['label'] }}

                            </a>

                        @endif

                    @endforeach

                </nav>

                <!-- PROFIL DAN LOGOUT -->
                <div class="sidebar-bottom">

                    <div class="sidebar-profile">
                        <strong>{{ Auth::user()->name }}</strong>
                        <span>{{ ucfirst($role) }}</span>
                    </div>

                    <form action="{{ route('logout') }}"
                        method="POST"
                        class="logout-form">

                        @csrf

                        <button type="submit" class="logout-button">
                            Logout
                        </button>

                    </form>

                </div>

            </aside>

            <!-- KONTEN UTAMA -->
            <main class="main-area">

                <div class="main-content">

                    @if (!request()->routeIs('user.laporan.create'))
                        <div class="page-heading">
                        <h1>@yield('title', 'IT Support & Helpdesk')</h1>
                </div>
                        @endif
                @else

        <!-- LAYOUT HALAMAN PUBLIK -->
        <div class="container">

            <header class="top-banner">
                <h1>IT SUPPORT &amp; HELPDESK</h1>
            </header>

    @endif

    <!-- NOTIFIKASI SUKSES -->
    @if (session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    <!-- NOTIFIKASI ERROR -->
    @if ($errors->any())
        <div class="alert error">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- KONTEN HALAMAN -->
    @yield('content')

    @if (Auth::check())
                </div>
            </main>
        </div>
    @else
        </div>
    @endif

</body>
</html>