@props(['title', 'price', 'url', 'badge' => null, 'rating' => null])

<div class="product-box">
    @if ($badge)
        <span class="product-badge">{{ $badge }}</span>
    @endif
    <h3>{{ $title }}</h3>
    @if ($rating)
        <div class="rating-stars" aria-label="Rating {{ $rating }}/5">
            @for ($i = 1; $i <= 5; $i++)
                <span class="star {{ $i <= $rating ? '' : 'empty' }}">★</span>
            @endfor
        </div>
        <span class="rating-text">{{ $rating }}/5</span>
    @endif
    @if ($price)
        <div class="product-price">{{ $price }}</div>
    @endif>
    @if ($url)
        <a href="{{ $url }}" class="product-btn" target="_blank" rel="nofollow sponsored">Buy Now →</a>
    @endif
</div>
