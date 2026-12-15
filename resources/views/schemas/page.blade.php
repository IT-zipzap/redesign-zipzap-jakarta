@php
    $graph = $schemas ?? [];
    if (!empty($breadcrumbs)) {
        $items = [];
        foreach (array_values($breadcrumbs) as $index => $crumb) {
            $items[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $crumb['name'],
                'item' => $crumb['url'],
            ];
        }
        $graph[] = [
            '@type' => 'BreadcrumbList',
            '@id' => url()->current() . '#breadcrumb',
            'itemListElement' => $items,
        ];
    }
    $jsonLdOutput = json_encode([
        '@context' => 'https://schema.org',
        '@graph' => $graph,
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
@endphp
@if(!empty($graph))
<script type="application/ld+json">
{!! $jsonLdOutput !!}
</script>
@endif
