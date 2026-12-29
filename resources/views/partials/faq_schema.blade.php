@php
    $kContext = '@' . 'context';
    $kType = '@' . 'type';
    $schemaEntities = [];
    foreach ((array) ($items ?? []) as $item) {
        $q = trim(strip_tags((string) ($item['question'] ?? '')));
        $a = trim(strip_tags((string) ($item['answer'] ?? '')));
        if ($q !== '' && $a !== '') {
            $schemaEntities[] = [
                $kType => 'Question',
                'name' => $q,
                'acceptedAnswer' => [
                    $kType => 'Answer',
                    'text' => $a,
                ],
            ];
        }
    }
    $schemaJson = !empty($schemaEntities)
        ? json_encode([
            $kContext => 'https://schema.org',
            $kType => 'FAQPage',
            'mainEntity' => $schemaEntities,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        : null;
@endphp
@if($schemaJson)
    @if(!empty($inline))
<script type="application/ld+json">{!! $schemaJson !!}</script>
    @else
@push('head')
<script type="application/ld+json">{!! $schemaJson !!}</script>
@endpush
    @endif
@endif
