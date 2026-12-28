@props(['products' => [], 'best' => null])

<div class="comparison-box">
    @foreach ($products as $index => $product)
        @php $isBest = ($best !== null && $index === $best); @endphp
        <div class="comparison-col {{ $isBest ? 'best' : '' }}">
            @if ($isBest)
                <span class="product-badge">Best Pick</span>
            @endif
            <div class="col-label">{{ $product['label'] ?? 'Option ' . ($index + 1) }}</div>
            <h3>{{ $product['title'] }}</h3>
            @if ($product['price'] ?? null)
                <div class="col-price">{{ $product['price'] }}</div>
            @endif
            <ul>
                @foreach ($product['features'] ?? [] as $feature)
                    <li><span aria-hidden="true">✓</span> {{ $feature }}</li>
                @endforeach
            </ul>
            @if ($product['url'] ?? null)
                <a href="{{ $product['url'] }}" class="col-btn" target="_blank" rel="nofollow sponsored">View →</a>
            @endif
        </div>
    @endforeach
</div>
