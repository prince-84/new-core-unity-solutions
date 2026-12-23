<?php

namespace App\Providers\Filament;

use App\Filament\Resources\CaseStudies\CaseStudyResource;
use App\Filament\Resources\CityPages\CityPageResource;
use App\Filament\Resources\IndustryPages\IndustryPageResource;
use App\Filament\Resources\MenuSections\MenuSectionResource;
use App\Filament\Resources\FooterSections\FooterSectionResource;
use App\Filament\Resources\GlobalSeoSettings\GlobalSeoSettingResource;
use App\Filament\Resources\OurClientsSections\OurClientsSectionResource;
use App\Filament\Resources\Pages\PageResource;
use App\Filament\Resources\Posts\PostResource;
use App\Filament\Resources\Services\ServiceResource;
use App\Filament\Resources\TeamSections\TeamSectionResource;
use App\Filament\Resources\TestimonialSections\TestimonialSectionResource;
use App\Filament\Resources\Users\UserResource;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationBuilder;
use Filament\Navigation\NavigationGroup;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\HtmlString;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->favicon(asset('Core Unity Logo-05.svg'))
            ->brandLogo(fn () => view('filament.components.brand-header'))
            ->brandLogoHeight('2.75rem')
            ->brandName('Content Management System Core Unity Solutions')
            ->globalSearch(false)
            ->font('Poppins')
            ->darkMode(false)
            ->sidebarWidth('16rem')
            ->sidebarCollapsibleOnDesktop()
            ->colors([
                'primary' => Color::Red,
                'danger' => Color::Red,
                'gray' => Color::Neutral,
                'info' => Color::Sky,
                'success' => Color::Emerald,
                'warning' => Color::Amber,
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): HtmlString => new HtmlString('<link rel="stylesheet" href="' . asset('css/filament-custom.css?v=' . filemtime(public_path('css/filament-custom.css'))) . '">')
            )
            ->renderHook(
                PanelsRenderHook::BODY_END,
                fn (): HtmlString => new HtmlString('<script src="' . asset('js/cms-image-click.js') . '"></script>')
            )
            ->navigationGroups([
                NavigationGroup::make('Content')
                    ->collapsible(),
                NavigationGroup::make('Global Section')
                    ->collapsible(),
                NavigationGroup::make('Services Page')
                    ->collapsible(),
                NavigationGroup::make('Blog & Contact')
                    ->collapsible(),
                NavigationGroup::make('Site Settings')
                    ->collapsible(),
            ])
            // Sidebar bilkul pehle jaisa (Dashboard, Content, Global Section,
            // Site Settings -- wohi naam, icon aur order), bas ek farq:
            // Global Section par click karte hi list/table page ki bajaye
            // seedha us section ka editor khulta hai.
            ->navigation(function (NavigationBuilder $builder): NavigationBuilder {
                return $builder
                    ->items([
                        ...Dashboard::getNavigationItems(),
                        ...static::directEditorItems(MenuSectionResource::class),
                    ])
                    ->groups([
                        NavigationGroup::make('Content')->collapsible()->items([
                            ...PageResource::getNavigationItems(),
                            ...CityPageResource::getNavigationItems(),
                            ...IndustryPageResource::getNavigationItems(),
                            ...PostResource::getNavigationItems(),
                            ...ServiceResource::getNavigationItems(),
                            ...CaseStudyResource::getNavigationItems(),
                        ]),
                        NavigationGroup::make('Global Section')->collapsible()->items([
                            ...static::directEditorItems(OurClientsSectionResource::class),
                            ...static::directEditorItems(TeamSectionResource::class),
                            ...static::directEditorItems(TestimonialSectionResource::class),
                            ...static::directEditorItems(FooterSectionResource::class),
                        ]),
                        NavigationGroup::make('Site Settings')->collapsible()->items([
                            ...GlobalSeoSettingResource::getNavigationItems(),
                            ...UserResource::getNavigationItems(),
                        ]),
                    ]);
            })
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
                FilamentInfoWidget::class,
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
            ]);
    }

    /**
     * Global Section ke single-record sections ke sidebar items:
     * naam/icon/order resource wala hi rehta hai, sirf link list page
     * ki bajaye seedha editor (edit page) par jata hai. Record abhi
     * na ho to create form khulta hai (wo bhi editor hi hai).
     */
    protected static function directEditorItems(string $resource): array
    {
        return array_map(
            fn ($item) => $item->url(function () use ($resource): string {
                try {
                    $record = $resource::getModel()::query()->orderBy('id')->first();

                    return $record
                        ? $resource::getUrl('edit', ['record' => $record])
                        : $resource::getUrl('create');
                } catch (\Throwable) {
                    return $resource::getUrl('index');
                }
            }),
            $resource::getNavigationItems(),
        );
    }
}
