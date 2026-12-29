<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>

<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
    <channel>
        <title>{{ $siteName }}</title>
        <link>{{ url('/') }}</link>
        <description>{{ $description }}</description>
        <language>en-in</language>
        <atom:link href="{{ route('seo.feed') }}" rel="self" type="application/rss+xml" />
        @foreach ($posts as $post)
            @php
                $tr = $post->translations->firstWhere('locale', 'en') ?? $post->translations->first();
            @endphp
            @continue(! $tr)
            <item>
                <title>{{ $tr->title }}</title>
                <link>{{ route('article.show', ['locale' => strtolower($tr->locale), 'slug' => $tr->slug]) }}</link>
                <guid isPermaLink="true">{{ route('article.show', ['locale' => strtolower($tr->locale), 'slug' => $tr->slug]) }}</guid>
                <description>{{ $tr->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($tr->content ?? ''), 200) }}</description>
                @if ($tr->published_at)
                    <pubDate>{{ $tr->published_at->toRssString() }}</pubDate>
                @endif
                @if ($post->category)
                    <category>{{ $post->category->displayName($tr->locale) }}</category>
                @endif
                @if ($post->author)
                    <author>{{ $post->author->name }}</author>
                @endif
                @if ($post->featuredMedia)
                    <enclosure url="{{ $post->featuredMedia->url() }}" length="{{ max(0, (int) $post->featuredMedia->size_bytes) }}" type="{{ $post->featuredMedia->mime_type ?: 'image/webp' }}" />
                @endif
            </item>
        @endforeach
    </channel>
</rss>
