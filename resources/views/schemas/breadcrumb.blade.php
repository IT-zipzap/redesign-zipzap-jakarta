@php
    $breadcrumbSchema = null;
    if (!empty($breadcrumbs) && is_array($breadcrumbs)) {
        $items = [];
        foreach (array_values($breadcrumbs) as $index => $crumb) {
            $items[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $crumb['name'],
                'item' => $crumb['url'],
            ];
        }
        $breadcrumbSchema = [
            '@type' => 'BreadcrumbList',
            '@id' => url()->current() . '#breadcrumb',
            'itemListElement' => $items,
        ];
    }
@endphp
