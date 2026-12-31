<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.partials.head')
    <title>@yield('title', 'Dashboard') - VibeTool.Id</title>
</head>
@php
    $is = fn (...$names) => request()->routeIs(...$names);
    $member = auth()->user();
    $groups = [
        [
            ['Overview', 'home', route('dashboard'), $is('dashboard') && ! request()->is('dashboard/*')],
            ['Produk', 'box', route('dashboard.products'), $is('dashboard.products')],
        ],
        'Pembelian' => [
            ['Pembelian Saya', 'download', route('dashboard.purchases'), $is('dashboard.purchases')],
            ['Lisensi Saya', 'key', route('dashboard.licenses'), $is('dashboard.licenses')],
            ['Video Tutorial', 'video', route('dashboard.video-tutorials'), $is('dashboard.video-tutorials*')],
        ],
        'Afiliasi' => [
            ['Komisi', 'coin', route('dashboard.commissions'), $is('dashboard.commissions')],
            ['Penarikan', 'card', route('dashboard.withdrawals'), $is('dashboard.withdrawals')],
            ['Kuponku', 'tag', route('dashboard.coupons'), $is('dashboard.coupons')],
            ['Promo & Share', 'megaphone', route('dashboard.promo.index'), $is('dashboard.promo.*')],
            ['Tim / Downline', 'users', route('dashboard.team'), $is('dashboard.team')],
            ['Pembelian Tim', 'clipboard', route('dashboard.team-purchases'), $is('dashboard.team-purchases')],
        ],
    ];
    if ($member->canUploadProduct()) {
        $groups['Jual produk sendiri'] = [
            ['Produk Saya', 'upload', route('dashboard.member-products'), $is('dashboard.member-products*')],
            ['Page Builder', 'puzzle', route('dashboard.page-builder.index'), $is('dashboard.page-builder.*')],
            ['Template Promo Saya', 'file', route('dashboard.promo-templates.index'), $is('dashboard.promo-templates*')],
            ['Landing Page', 'layout', route('dashboard.member-products'), $is('dashboard.products.*')],
            ['Panduan Lisensi', 'book', route('dashboard.license-guide'), $is('dashboard.license-guide')],
        ];
    }
    $groups['Akun'] = array_values(array_filter([
        ['Pesan', 'chat', route('dashboard.messages'), $is('dashboard.messages*'), $memberUnreadMessages ?? 0, 'alert'],
        ['Request Software', 'bulb', route('dashboard.software-requests.index'), $is('dashboard.software-requests*'), $memberUnseenSoftwareResponses ?? 0],
        ['Verifikasi Email', 'mail', route('dashboard.email-verification'), $is('dashboard.email-verification*'), $member->email_verified_at ? 0 : '!'],
        ['Pengaturan', 'gear', route('dashboard.settings'), $is('dashboard.settings')],
        $member->isAdmin() ? ['Admin Panel', 'shield', route('admin.index'), false] : null,
    ]));
@endphp
<body class="vt-body" x-data="{ sidebarOpen: false }">
    @include('layouts.partials.shell', ['homeUrl' => route('home'), 'panelTag' => null, 'groups' => $groups])
</body>
</html>
