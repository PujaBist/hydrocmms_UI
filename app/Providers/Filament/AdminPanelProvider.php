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
                             Corrective Work Order Form
                        </a>

                        <div style="flex:1; max-width:500px; position:relative;">
                            <input id="hc-search-input" type="text" placeholder="Search work orders (Preventive & Corrective)..." 
                                   style="width:100%; padding:0.5rem 1rem; border-radius:6px; background:#f8fafc; border:1px solid #e2e8f0; color:#64748b; font-size:0.875rem; outline:none; transition:all 0.2s;" 
                                   onfocus="this.style.background=\'#fff\'; this.style.borderColor=\'#cbd5e1\';"
                                   onblur="setTimeout(() => { const dropdown = document.getElementById(\'hc-search-results\'); if (dropdown) dropdown.style.display = \'none\'; }, 200);" />
                            <div id="hc-search-results" style="display:none; position:absolute; top:100%; left:0; right:0; background:#fff; border:1px solid #e2e8f0; border-top:none; border-radius:0 0 6px 6px; max-height:400px; overflow-y:auto; box-shadow:0 10px 15px -3px rgba(0,0,0,0.1); z-index:1000; margin-top:-1px;"></div>
                        </div>
                    
                    <script>
                        let searchTimeout;
                        const searchInput = document.getElementById("hc-search-input");
                        const searchResults = document.getElementById("hc-search-results");

                        if (searchInput) {
                            searchInput.addEventListener("input", function() {
                                clearTimeout(searchTimeout);
                                const query = this.value.trim();

                                if (query.length < 2) {
                                    searchResults.style.display = "none";
                                    return;
                                }

                                searchTimeout = setTimeout(async () => {
                                    try {
                                        const response = await fetch("/api/search/work-orders?q=" + encodeURIComponent(query));
                                        const results = await response.json();

                                        if (results.length === 0) {
                                            searchResults.innerHTML = "<div style=\"padding: 1rem; text-align: center; color: #94a3b8;\">No work orders found</div>";
                                            searchResults.style.display = "block";
                                            return;
                                        }

                                        let html = "";
                                        results.forEach(result => {
                                            const icon = result.type === "Preventive" 
                                                ? \'<span style="display:inline-block; width:8px; height:8px; background:#3b82f6; border-radius:50%; margin-right:0.5rem;\"></span>\' 
                                                : \'<span style="display:inline-block; width:8px; height:8px; background:#ef4444; border-radius:50%; margin-right:0.5rem;\"></span>\';
                                            
                                            html += `<a href="${result.url}" style="display:flex; padding:0.75rem 1rem; border-bottom:1px solid #f1f5f9; text-decoration:none; color:inherit; align-items:center; justify-content:space-between; transition:background 0.2s;" onmouseover="this.style.background=\'#f8fafc\';" onmouseout="this.style.background=\'\';">
                                                <div style="flex:1;">
                                                    <div style="font-weight:600; color:#1e293b; display:flex; align-items:center;">${icon}<span>${result.title}</span></div>
                                                    <div style="font-size:0.75rem; color:#64748b; margin-top:0.25rem;">${result.type} • ${result.date}</div>
                                                </div>
                                                <span style="background:${result.type === "Preventive" ? "#dbeafe" : "#fee2e2"}; color:${result.type === "Preventive" ? "#1e40af" : "#991b1b"}; padding:0.25rem 0.5rem; border-radius:3px; font-size:0.7rem; font-weight:600; margin-left:0.5rem;">${result.status}</span>
                                            </a>`;
                                        });

                                        searchResults.innerHTML = html;
                                        searchResults.style.display = "block";
                                    } catch (error) {
                                        console.error("Search error:", error);
                                        searchResults.innerHTML = "<div style=\"padding: 1rem; text-align: center; color: #ef4444;\">Error searching work orders</div>";
                                        searchResults.style.display = "block";
                                    }
                                }, 300);
                            });

                            searchInput.addEventListener("keydown", function(e) {
                                if (e.key === "Enter") {
                                    e.preventDefault();
                                    const q = encodeURIComponent(this.value.trim());
                                    if (q) {
                                        // Close dropdown and navigate to work order
                                        const firstLink = searchResults.querySelector("a");
                                        if (firstLink) {
                                            firstLink.click();
                                        }
                                    }
                                }
                            });
                        }
                    </script>
                ')
            );
    }
}