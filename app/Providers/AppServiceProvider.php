<?php

namespace App\Providers;

use App\Support\WebpConverter;
use Filament\Forms\Components\BaseFileUpload;
use Filament\Forms\Components\FileUpload;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        CreateRecord::disableCreateAnother();

        FileUpload::configureUsing(function (FileUpload $component): void {
            $component->saveUploadedFileUsing(static function (TemporaryUploadedFile $file, BaseFileUpload $component): string {
                return WebpConverter::storeToDisk(
                    $file,
                    $component->getDiskName(),
                    (string) $component->getDirectory(),
                    $component->getVisibility() ?: 'public',
                );
            });
        });

        Gate::before(function ($user, $ability) {
            return $user->hasRole('Super Admin') ? true : null;
        });

        // Register Model Policies
        Gate::policy(\App\Models\Service::class, \App\Policies\ServicePolicy::class);
        Gate::policy(\App\Models\Page::class, \App\Policies\PagePolicy::class);
        Gate::policy(\App\Models\CityPage::class, \App\Policies\CityPagePolicy::class);
        Gate::policy(\App\Models\Post::class, \App\Policies\PostPolicy::class);
        Gate::policy(\App\Models\CaseStudy::class, \App\Policies\CaseStudyPolicy::class);
        Gate::policy(\App\Models\TestimonialSection::class, \App\Policies\TestimonialSectionPolicy::class);
        Gate::policy(\App\Models\TeamSection::class, \App\Policies\TeamSectionPolicy::class);
        Gate::policy(\App\Models\OurWorkSection::class, \App\Policies\OurWorkSectionPolicy::class);
        Gate::policy(\App\Models\OurClientsSection::class, \App\Policies\OurClientsSectionPolicy::class);
        Gate::policy(\App\Models\FooterSection::class, \App\Policies\FooterSectionPolicy::class);
        Gate::policy(\App\Models\GlobalSeoSetting::class, \App\Policies\GlobalSeoSettingPolicy::class);
        Gate::policy(\App\Models\SiteSetting::class, \App\Policies\SiteSettingPolicy::class);
        Gate::policy(\App\Models\User::class, \App\Policies\UserPolicy::class);
        Gate::policy(\App\Models\CrmForm::class, \App\Policies\CrmFormPolicy::class);
        Gate::policy(\App\Models\FormSubmission::class, \App\Policies\FormSubmissionPolicy::class);

        // Page Sections Policies
        $sectionModels = [
            \App\Models\HeroSection::class,
            \App\Models\HomePageSection::class,
            \App\Models\AboutHeroSection::class,
            \App\Models\AboutIntroSection::class,
            \App\Models\AboutValuesSection::class,
            \App\Models\AboutIndustriesSection::class,
            \App\Models\ContactHeroSection::class,
            \App\Models\ContactDetailsSection::class,
            \App\Models\CoreStrengthsSection::class,
            \App\Models\ServicesHeroSection::class,
            \App\Models\ServicesSection::class,
            \App\Models\ServicesListSection::class,
            \App\Models\ServicesIndustriesSection::class,
            \App\Models\ServicesSmmSection::class,
            \App\Models\BlogHeroSection::class,
            \App\Models\BlogSection::class,
            \App\Models\CaseStudyHeroSection::class,
            \App\Models\CaseStudyPageSection::class,
            \App\Models\AboutPageSection::class,
            \App\Models\BlogPageSection::class,
            \App\Models\ContactPageSection::class,
            \App\Models\ServicesPageSection::class,
        ];

        foreach ($sectionModels as $sectionModel) {
            Gate::policy($sectionModel, \App\Policies\PageSectionPolicy::class);
        }

        // Normalize CMS slugs to lowercase on save so uppercase URLs can never be stored
        foreach ([
            \App\Models\Page::class,
            \App\Models\Service::class,
            \App\Models\IndustryPage::class,
            \App\Models\CityPage::class,
            \App\Models\Post::class,
            \App\Models\CaseStudy::class,
        ] as $slugModel) {
            $slugModel::saving(function ($model): void {
                if (is_string($model->slug) && trim($model->slug) !== '') {
                    $clean = Str::slug($model->slug);
                    if ($clean !== '') {
                        $model->slug = $clean;
                    }
                }
            });
        }
    }
}
