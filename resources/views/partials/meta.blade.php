<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, viewport-fit=cover">

<title>{!! $title ?? 'Yves Engetschwiler, web & applications since 2002' !!}</title>

<meta name="description" content="{{ $description ?? '' }}">
<meta name="author" content="Yves Engetschwiler">
<meta property="og:title" content="{{ $title ?? '' }}"/>
<meta property="og:description" content="{{ $description ?? '' }}"/>
<meta property="og:image" content="{{ $card ?? url('/images/og-image.png') }}"/>
@empty($card)
<meta property="og:image:width" content="1440">
<meta property="og:image:height" content="900">
@endempty
<meta content="Yves Engetschwiler — web & application developer" property="og:image:alt">
<meta property="og:url" content="{{ $canonical ?? url()->current() }}"/>
<meta property="og:type" content="website" />
<meta content="https://github.com/engetschwiler" property="og:see_also">
<meta content="https://www.linkedin.com/in/yves-engetschwiler/" property="og:see_also">
<meta content="https://pinkary.com/@interactive" property="og:see_also">
<meta content="https://x.com/yvesdesign" property="og:see_also">
<meta content="https://instagram.com/derailleurch" property="og:see_also">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:site" content="@yvesdesign">
<meta name="twitter:creator" content="@yvesdesign">
<meta name="twitter:title" content="{{ $title ?? '' }}">
<meta name="twitter:description" content="{{ $description ?? '' }}">
<meta name="twitter:image" content="{{ $card ?? url('/images/og-image.png') }}">
@empty($card)
<meta name="twitter:image:width" content="1440">
<meta name="twitter:image:height" content="900">
@endempty

<link href="https://engetschwiler.dev" hreflang="en" rel="home">

<link rel="sitemap" type="application/xml" title="Sitemap" href="/sitemap.xml" />
<link rel="alternate" type="application/rss+xml" title="Yves Engetschwiler — Articles" href="{{ route('feed') }}" />

<link rel="canonical" href="{{ $canonical ?? url()->current() }}" />

@isset($french)
<link rel="alternate" hreflang="en" href="{{ $canonical ?? url()->current() }}" />
<link rel="alternate" hreflang="fr" href="{{ $french }}" />
@endisset

@if (isset($noIndex) && $noIndex)
<meta name="robots" content="noindex">
@endif

@include('partials.favicons')

<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Person',
            '@id' => url('/#person'),
            'name' => 'Yves Engetschwiler',
            'url' => url('/'),
            'jobTitle' => 'Web & Application Developer',
            'image' => url('/images/og-image.png'),
            'sameAs' => [
                'https://github.com/engetschwiler',
                'https://www.linkedin.com/in/yves-engetschwiler/',
                'https://pinkary.com/@interactive',
                'https://x.com/yvesdesign',
                'https://instagram.com/derailleurch',
            ],
        ],
        [
            '@type' => 'WebSite',
            '@id' => url('/#website'),
            'url' => url('/'),
            'name' => 'Yves Engetschwiler',
            'description' => 'Personal site of Yves Engetschwiler — articles, talks, and notes on Laravel, PHP, and web development.',
            'inLanguage' => 'en',
            'publisher' => ['@id' => url('/#person')],
        ],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>

