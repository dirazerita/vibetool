<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.partials.head')
    <title>@yield('title', 'VibeTool.Id - Marketplace Produk Digital')</title>
    @stack('head')
</head>
<body class="vt-body vt-page">
    @include('layouts.partials.public-nav')

    <main class="vt-main">
        @if(session('error'))
            <div class="vt-wrap"><div class="vt-alert vt-alert-error" role="alert">{{ session('error') }}</div></div>
        @endif
        @if(session('success'))
            <div class="vt-wrap"><div class="vt-alert vt-alert-success" role="status">{{ session('success') }}</div></div>
        @endif
        @yield('content')
    </main>

    @include('layouts.partials.public-footer')
</body>
</html>
