<?php

namespace App\Providers\Filament;

use App\Livewire\CustomLogin;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Illuminate\Support\HtmlString;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(CustomLogin::class)
            ->colors([
                'primary' => Color::Emerald,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                \App\Filament\Widgets\StatsOverview::class,
                \App\Filament\Widgets\WorkOrderStats::class,
                \App\Filament\Widgets\WorkOrdersMonitoring::class,

            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->brandName('HydroCMMS Live')
            ->favicon(asset('images/favicon.ico'))
            ->brandLogo(fn () => view('filament.admin.logo'))
            ->renderHook(
                'panels::topbar.start',
                fn () => new HtmlString('
                    <div style="display:flex; align-items:center; gap:1rem; margin-left:2rem; flex:1;">
                        <a href="/admin/corrective-work-orders/create" 
                           style="display:inline-flex; align-items:center; gap:0.6rem; padding:0.35rem 0.9rem; background:#f59e0b; color:#ffffff; border-radius:6px; text-decoration:none; font-weight:700; white-space:nowrap; margin-right:0.5rem; box-shadow: 0 1px 0 rgba(0,0,0,0.04);">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="margin-top:1px; color:inherit;">
                                <path d="M12 5v14M5 12h14" stroke="#ffffff"/>
                            </svg>
                            + Corrective Work Order Form
                        </a>

                        <form style="flex:1; max-width:500px;" onsubmit="return false;">
                            <input id="hc-search-input" type="text" placeholder="Search work orders..." 
                                   style="width:100%; padding:0.5rem 1rem; border-radius:6px; background:#f8fafc; border:1px solid #e2e8f0; color:#64748b; font-size:0.875rem; outline:none;" 
                                   onfocus="this.style.background=\'#fff\'; this.style.borderColor=\'#cbd5e1\';"
                                   onblur="this.style.background=\'#f8fafc\'; this.style.borderColor=\'#e2e8f0\';" />
                        </form>
                    
                    <script>
                        document.addEventListener("DOMContentLoaded", function() {
                            const input = document.getElementById("hc-search-input");
                            if (input) {
                                input.addEventListener("keydown", function(e) {
                                    if (e.key === "Enter") {
                                        e.preventDefault();
                                        const q = encodeURIComponent(this.value.trim());
                                        if (q) window.location.href = "/admin/resources/corrective-work-orders?search=" + q;
                                    }
                                });
                            }
                        });
                    </script>
                ')
            );
    }
}