<?php

namespace App\Providers;

use App\Models\License;
use App\Models\Message;
use App\Models\Product;
use App\Models\PromoTemplate;
use App\Models\SoftwareRequest;
use App\Observers\LicenseObserver;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        License::observe(LicenseObserver::class);

        // Pesan kesalahan formulir (lang/id) dan waktu relatif seperti "2 jam yang lalu".
        App::setLocale('id');

        // Slug lama produk tetap berlaku di semua alamat ber-{slug}: halaman produk, checkout, klaim gratis, API aplikasi.
        Route::bind('slug', fn (string $slug) => Product::currentSlug($slug));

        View::composer(['layouts.dashboard', 'layouts.admin'], function ($view) {
            $user = auth()->user();
            if (! $user) {
                $view->with('memberUnreadMessages', 0)
                    ->with('adminUnreadMessages', 0)
                    ->with('memberUnseenSoftwareResponses', 0)
                    ->with('adminPendingSoftwareRequests', 0)
                    ->with('adminPendingPromoTemplates', 0);

                return;
            }

            $memberUnread = (int) Message::query()
                ->where('user_id', $user->id)
                ->where('sender_role', Message::ROLE_ADMIN)
                ->whereNull('read_at')
                ->count();

            $adminUnread = $user->isAdmin()
                ? (int) Message::query()
                    ->where('sender_role', Message::ROLE_MEMBER)
                    ->whereNull('read_at')
                    ->count()
                : 0;

            $memberUnseenSoftwareResponses = (int) SoftwareRequest::query()
                ->where('user_id', $user->id)
                ->whereNotNull('admin_responded_at')
                ->where(function ($q) {
                    $q->whereNull('user_seen_response_at')
                        ->orWhereColumn('admin_responded_at', '>', 'user_seen_response_at');
                })
                ->count();

            $adminPendingSoftwareRequests = $user->isAdmin()
                ? (int) SoftwareRequest::query()
                    ->where('status', SoftwareRequest::STATUS_PENDING)
                    ->count()
                : 0;

            $adminPendingPromoTemplates = $user->isAdmin()
                ? (int) PromoTemplate::query()
                    ->where('approval_status', PromoTemplate::STATUS_PENDING)
                    ->count()
                : 0;

            $view->with('memberUnreadMessages', $memberUnread)
                ->with('adminUnreadMessages', $adminUnread)
                ->with('memberUnseenSoftwareResponses', $memberUnseenSoftwareResponses)
                ->with('adminPendingSoftwareRequests', $adminPendingSoftwareRequests)
                ->with('adminPendingPromoTemplates', $adminPendingPromoTemplates);
        });
    }
}
