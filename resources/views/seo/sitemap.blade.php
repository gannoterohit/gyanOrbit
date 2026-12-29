<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>

<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:xhtml="http://www.w3.org/1999/xhtml">
    <url>
        <loc>{{ url('/') }}</loc>
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
    </url>

    @foreach ($pages as $page)
        <url>
            <loc>{{ route('page.show', $page->slug) }}</loc>
            @if ($page->updated_at)
                <lastmod>{{ $page->updated_at->toAtomString() }}</lastmod>
            @endif
            <changefreq>monthly</changefreq>
            <priority>0.5</priority>
        </url>
    @endforeach

    @foreach ($categories as $category)
        <url>
            <loc>{{ route('category.show', $category->slug) }}</loc>
            @if ($category->updated_at)
                <lastmod>{{ $category->updated_at->toAtomString() }}</lastmod>
            @endif
            <changefreq>weekly</changefreq>
            <priority>0.7</priority>
        </url>
    @endforeach

    @foreach ($authors ?? [] as $author)
        <url>
            <loc>{{ route('author.show', $author) }}</loc>
            @if ($author->updated_at)
                <lastmod>{{ $author->updated_at->toAtomString() }}</lastmod>
            @endif
            <changefreq>monthly</changefreq>
            <priority>0.4</priority>
        </url>
    @endforeach

    @foreach ($tags ?? [] as $tag)
        <url>
            <loc>{{ route('tag.show', $tag->slug) }}</loc>
            @if ($tag->updated_at)
                <lastmod>{{ $tag->updated_at->toAtomString() }}</lastmod>
            @endif
            <changefreq>weekly</changefreq>
            <priority>0.5</priority>
        </url>
    @endforeach

    @foreach ($posts as $post)
        @php
            $xDef = $post->translations->firstWhere('locale', 'en') ?? $post->translations->first();
        @endphp
        @foreach ($post->translations as $tr)
            <url>
                <loc>{{ route('article.show', ['locale' => strtolower($tr->locale), 'slug' => $tr->slug]) }}</loc>
                @if ($tr->updated_at)
                    <lastmod>{{ $tr->updated_at->toAtomString() }}</lastmod>
                @endif
                @foreach ($post->translations as $alt)
                    <xhtml:link rel="alternate"
                                hreflang="{{ config("gyanorbit.locales.{$alt->locale}.hreflang", $alt->locale) }}"
                                href="{{ route('article.show', ['locale' => strtolower($alt->locale), 'slug' => $alt->slug]) }}" />
                @endforeach
                @if ($xDef)
                    <xhtml:link rel="alternate"
                                hreflang="x-default"
                                href="{{ route('article.show', ['locale' => strtolower($xDef->locale), 'slug' => $xDef->slug]) }}" />
                @endif
                <changefreq>weekly</changefreq>
                <priority>0.8</priority>
            </url>
        @endforeach
    @endforeach
</urlset>
