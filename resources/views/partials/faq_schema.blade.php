@php
    $schemaEntities = [];
    foreach ((array) ($items ?? []) as $item) {
        $q = trim(strip_tags((string) ($item['question'] ?? '')));
        $a = trim(strip_tags((string) ($item['answer'] ?? '')));
        if ($q !== '' && $a !== '') {
            $schemaEntities[] = [
                '@type' => 'Question',
                'name' => $q,
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $a,
                ],
            ];
        }
    }
@endphp
@if(!empty($schemaEntities))
    @if(!empty($inline))
<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => $schemaEntities,
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    @else
@push('head')
<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => $schemaEntities,
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endpush
    @endif
@endif

