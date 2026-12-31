<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.partials.head')
    <title>@yield('title', 'Admin') - VibeTool.Id</title>
</head>
@php
    $is = fn (...$names) => request()->routeIs(...$names);
    $groups = [
        [
            ['Overview', 'home', route('admin.index'), $is('admin.index')],
        ],
        'Produk' => [
            ['Produk', 'box', route('admin.products.index'), $is('admin.products.*')],
            ['Page Builder', 'puzzle', route('admin.page-builder.index'), $is('admin.page-builder.*')],
            ['Kupon', 'tag', route('admin.coupons.index'), $is('admin.coupons.*')],
            ['Lisensi', 'key', route('admin.licenses'), $is('admin.licenses*')],
        ],
        'Keuangan' => [
            ['Pesanan', 'clipboard', route('admin.orders'), $is('admin.orders')],
            ['Komisi Member', 'coin', route('admin.commissions'), $is('admin.commissions*')],
            ['Setting Komisi Khusus', 'edit', route('admin.member-commissions.index'), $is('admin.member-commissions*')],
            ['Bagian Pembuat Produk', 'shield', route('admin.creator-shares.index'), $is('admin.creator-shares*')],
            ['Penarikan', 'card', route('admin.withdrawals'), $is('admin.withdrawals')],
        ],
        'Member' => [
            ['Member', 'members', route('admin.members'), $is('admin.members*')],
            ['Pesan', 'chat', route('admin.messages.index'), $is('admin.messages*'), $adminUnreadMessages ?? 0, 'alert'],
            ['Broadcast', 'megaphone', route('admin.broadcasts.index'), $is('admin.broadcasts*')],
            ['Template Promo', 'file', route('admin.promo-templates.index'), $is('admin.promo-templates*'), $adminPendingPromoTemplates ?? 0],
            ['Request Software', 'bulb', route('admin.software-requests.index'), $is('admin.software-requests*'), $adminPendingSoftwareRequests ?? 0],
        ],
        'Akun' => [
            ['Pengaturan', 'gear', route('admin.settings'), $is('admin.settings*')],
            ['Profil Saya', 'user', route('admin.profile.edit'), $is('admin.profile.*')],
            ['Dashboard Member', 'back', route('dashboard'), false],
        ],
    ];
@endphp
<body class="vt-body" x-data="{ sidebarOpen: false }">
    @include('layouts.partials.shell', ['homeUrl' => route('admin.index'), 'panelTag' => 'Admin', 'groups' => $groups])
</body>
</html>
