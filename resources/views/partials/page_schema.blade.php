@php
    $kContext = '@' . 'context';
    $kGraph = '@' . 'graph';
    $kType = '@' . 'type';
    $kId = '@' . 'id';

    $baseRoot = rtrim(url('/'), '/');
    $orgId = $baseRoot . '/#organization';
    $siteId = $baseRoot . '/#website';
    $logoId = $baseRoot . '/#logo';
    $defaultOgImage = url('/og-default.png');

    $kind = $kind ?? 'inner';
    $currentPageUrl = rtrim((string) ($url ?? url()->current()), '/');
    $pageTitleText = html_entity_decode(trim(strip_tags((string) ($title ?? ''))), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $pageDescText = html_entity_decode(trim(strip_tags((string) ($description ?? ''))), ENT_QUOTES | ENT_HTML5, 'UTF-8');

    $graph = [];

    if ($kind === 'home') {
        $graph = [
            [
                $kType => ['Organization', 'ProfessionalService'],
                $kId => $orgId,
                'name' => 'CoreUnity Solutions',
                'url' => $baseRoot . '/',
                'logo' => [
                    $kType => 'ImageObject',
                    $kId => $logoId,
                    'url' => $defaultOgImage,
                    'caption' => 'CoreUnity Solutions',
                ],
                'description' => 'CoreUnity Solutions is a digital marketing company in Dubai offering SEO, PPC, social media marketing, web development, mobile app development, AI solutions and branding.',
                'telephone' => '+17869924808',
                'email' => 'contact@coreunitysolutions.com',
                'address' => [
                    $kType => 'PostalAddress',
                    'streetAddress' => 'Churchill Tower, Business Bay',
                    'addressLocality' => 'Dubai',
                    'addressCountry' => 'AE',
                ],
                'areaServed' => [
                    [$kType => 'Country', 'name' => 'United Arab Emirates'],
                    [$kType => 'Country', 'name' => 'United States'],
                ],
                'contactPoint' => [
                    [
                        $kType => 'ContactPoint',
                        'telephone' => '+17869924808',
                        'email' => 'contact@coreunitysolutions.com',
                        'contactType' => 'customer service',
                        'areaServed' => 'AE',
                    ],
                    [
                        $kType => 'ContactPoint',
                        'telephone' => '+17869924808',
                        'email' => 'contact@coreunitysolutions.com',
                        'contactType' => 'customer service',
                        'areaServed' => 'US',
                    ],
                ],
                'sameAs' => [
                    'https://www.linkedin.com/company/coreunitysolutions',
                    'https://www.instagram.com/coreunitysolutions/',
                    'https://www.facebook.com/coreunitysolutions',
                    'https://www.youtube.com/@coreunitysolutions',
                    'https://www.tiktok.com/@coreunitysolutions',
                ],
            ],
            [
                $kType => 'WebSite',
                $kId => $siteId,
                'url' => $baseRoot . '/',
                'name' => 'CoreUnity Solutions',
                'publisher' => [$kId => $orgId],
                'inLanguage' => 'en',
            ],
        ];
    } elseif ($kind === 'city') {
        $cityLabel = trim((string) ($cityName ?? $pageTitleText));
        $graph = [
            [
                $kType => 'WebPage',
                $kId => $currentPageUrl . '/#webpage',
                'url' => $currentPageUrl,
                'name' => $pageTitleText ?: ($cityLabel . ' Digital Marketing Agency'),
                'isPartOf' => [$kId => $siteId],
                'about' => [$kId => $orgId],
                'inLanguage' => 'en',
            ],
            [
                $kType => 'BreadcrumbList',
                'itemListElement' => [
                    [$kType => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $baseRoot . '/'],
                    [$kType => 'ListItem', 'position' => 2, 'name' => $cityLabel, 'item' => $currentPageUrl],
                ],
            ],
            [
                $kType => 'Service',
                'name' => 'Digital Marketing Services in ' . $cityLabel,
                'serviceType' => 'Digital Marketing',
                'provider' => [$kId => $orgId],
                'areaServed' => [$kType => 'City', 'name' => $cityLabel],
                'telephone' => '+17869924808',
            ],
        ];
    } elseif ($kind === 'service') {
        $svcName = trim(strip_tags((string) ($serviceName ?? $pageTitleText)));
        $graph = [
            [
                $kType => 'WebPage',
                $kId => $currentPageUrl . '/#webpage',
                'url' => $currentPageUrl,
                'name' => $pageTitleText ?: $svcName,
                'isPartOf' => [$kId => $siteId],
                'inLanguage' => 'en',
            ],
            [
                $kType => 'BreadcrumbList',
                'itemListElement' => [
                    [$kType => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $baseRoot . '/'],
                    [$kType => 'ListItem', 'position' => 2, 'name' => 'Services', 'item' => $baseRoot . '/services'],
                    [$kType => 'ListItem', 'position' => 3, 'name' => $svcName, 'item' => $currentPageUrl],
                ],
            ],
            [
                $kType => 'Service',
                'name' => $svcName,
                'description' => $pageDescText,
                'provider' => [$kId => $orgId],
                'areaServed' => [$kType => 'Country', 'name' => 'United Arab Emirates'],
                'telephone' => '+17869924808',
                'url' => $currentPageUrl,
            ],
        ];
    } elseif ($kind === 'blog') {
        $headline = trim(strip_tags((string) ($headline ?? $pageTitleText)));
        $img = trim((string) ($image ?? '')) ?: $defaultOgImage;
        if (! str_starts_with($img, 'http://') && ! str_starts_with($img, 'https://')) {
            $img = $baseRoot . '/' . ltrim($img, '/');
        }
        $graph = [
            [
                $kType => 'BlogPosting',
                'headline' => $headline,
                'description' => $pageDescText,
                'image' => [$img],
                'author' => [$kId => $orgId],
                'publisher' => [$kId => $orgId],
                'datePublished' => (string) ($datePublished ?? date('Y-m-d')),
                'dateModified' => (string) ($dateModified ?? date('Y-m-d')),
                'inLanguage' => 'en',
            ],
            [
                $kType => 'BreadcrumbList',
                'itemListElement' => [
                    [$kType => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $baseRoot . '/'],
                    [$kType => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => $baseRoot . '/blog'],
                    [$kType => 'ListItem', 'position' => 3, 'name' => $headline, 'item' => $currentPageUrl],
                ],
            ],
        ];
    } else {
        $webType = in_array(($pageType ?? 'WebPage'), ['AboutPage', 'ContactPage', 'WebPage'], true)
            ? $pageType
            : 'WebPage';
        $crumbs = $breadcrumbs ?? [
            ['name' => 'Home', 'item' => $baseRoot . '/'],
            ['name' => ($crumbName ?? $pageTitleText ?: 'Page'), 'item' => $currentPageUrl],
        ];
        $listItems = [];
        foreach (array_values($crumbs) as $idx => $c) {
            $listItems[] = [
                $kType => 'ListItem',
                'position' => $idx + 1,
                'name' => (string) ($c['name'] ?? ''),
                'item' => (string) ($c['item'] ?? $currentPageUrl),
            ];
        }
        $graph = [
            [
                $kType => $webType,
                $kId => $currentPageUrl . '/#webpage',
                'url' => $currentPageUrl,
                'name' => $pageTitleText ?: ($crumbName ?? 'CoreUnity Solutions'),
                'isPartOf' => [$kId => $siteId],
                'about' => [$kId => $orgId],
                'inLanguage' => 'en',
            ],
            [
                $kType => 'BreadcrumbList',
                'itemListElement' => $listItems,
            ],
        ];
    }

    $pageSchemaJson = json_encode([
        $kContext => 'https://schema.org',
        $kGraph => $graph,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
@endphp
@if($pageSchemaJson)
    @if(!empty($inline))
<script type="application/ld+json">{!! $pageSchemaJson !!}</script>
    @else
@push('head')
<script type="application/ld+json">{!! $pageSchemaJson !!}</script>
@endpush
    @endif
@endif

