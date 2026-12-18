<?php

namespace App\Providers;

use App\Contracts\LetterRenderer;
use App\Contracts\MalwareScanner;
use App\Contracts\WhatsappSender;
use App\Models\Pengajuan;
use App\Services\Pdf\DompdfLetterRenderer;
use App\Services\Security\BasicMagicBytesScanner;
use App\Services\Security\ClamAvScanner;
use App\Services\Whatsapp\HttpGatewayWhatsappSender;
use App\Services\Whatsapp\LogWhatsappSender;
use Carbon\Carbon;
use Illuminate\Auth\Middleware\RedirectIfAuthenticated;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(MalwareScanner::class, function ($app) {
            return config('lantas.malware_scanner') === 'clamav'
                ? $app->make(ClamAvScanner::class)
                : $app->make(BasicMagicBytesScanner::class);
        });

        $this->app->bind(LetterRenderer::class, DompdfLetterRenderer::class);

        $this->app->bind(WhatsappSender::class, function ($app) {
            return config('lantas.whatsapp_driver') === 'gateway'
                ? $app->make(HttpGatewayWhatsappSender::class)
                : $app->make(LogWhatsappSender::class);
        });
    }

    public function boot(): void
    {
        Carbon::setLocale('id');

        // Logged-in users who open guest URLs (login/register/reset) are sent back
        // to the default dashboard that matches their own role.
        RedirectIfAuthenticated::redirectUsing(function () {
            $user = request()->user();

            if (! $user) {
                return route('login');
            }

            return $user->isAdmin()
                ? route('admin.dashboard')
                : route('user.dashboard');
        });

        if ($this->app->environment('production') && str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        View::composer(['layouts.app', 'layouts.admin'], function ($view) {
            if (auth()->check() && auth()->user()->isAdmin()) {
                $countStnkBelum = Pengajuan::where('status', Pengajuan::STATUS_DIAJUKAN)->count();

                $stnkBelumDitangani = Pengajuan::with('user')
                    ->where('status', Pengajuan::STATUS_DIAJUKAN)
                    ->latest()
                    ->take(5)
                    ->get();

                $view->with([
                    'countStnkBelum'     => $countStnkBelum,
                    'totalNotifAdmin'    => $countStnkBelum,
                    'stnkBelumDitangani' => $stnkBelumDitangani,
                ]);
            }
        });
    }
}
