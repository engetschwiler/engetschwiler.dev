<x-page :title="$article->title.' - Yves Engetschwiler'" :french="$article->french" :card="$article->coverUrl()">
    <x-slot name="description">{{ $article->description }}</x-slot>
    <x-slot name="pan">page-article</x-slot>

    @push('head')
        <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'BlogPosting',
                    'headline' => $article->title,
                    'description' => $article->description,
                    'datePublished' => $article->date->toAtomString(),
                    'dateModified' => $article->date->toAtomString(),
                    'url' => $article->url(),
                    'mainEntityOfPage' => [
                        '@type' => 'WebPage',
                        '@id' => $article->url(),
                    ],
                    'image' => $article->coverUrl() ?? url('/images/og-image.png'),
                    'inLanguage' => 'en',
                    'wordCount' => $article->wordCount(),
                    'author' => ['@id' => url('/#person')],
                    'publisher' => ['@id' => url('/#person')],
                    'isPartOf' => ['@id' => url('/#website')],
                ],
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Articles', 'item' => route('articles.index')],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => $article->title, 'item' => $article->url()],
                    ],
                ],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
        </script>
    @endpush

    <div class="flex space-x-4">
        <x-link href="{{ route('articles.index') }}">&larr; Articles</x-link>

        <x-text>{{ $article->date->format('j F Y') }}</x-text>

        @if ($article->french)
            <x-link href="{{ $article->french }}" hreflang="fr" lang="fr">Version française</x-link>
        @endif
    </div>

    <x-h1>{{ $article->title }}</x-h1>

    <div x-data="lightbox">
        <article class="prose prose-zinc dark:prose-invert max-w-none [&_img]:cursor-zoom-in" @click="open($event)">
            {!! $article->html !!}
        </article>

        <dialog x-ref="dialog" @click="close()" class="m-auto max-h-none max-w-none cursor-zoom-out bg-transparent p-0 outline-none backdrop:bg-zinc-950/90">
            <img :src="source" :alt="description" class="max-h-[92vh] max-w-[95vw] rounded-xl shadow-2xl">
        </dialog>
    </div>
</x-page>
