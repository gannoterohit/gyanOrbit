@props(['value' => 0, 'label' => null])

<div class="rating-stars" aria-label="Rating {{ $value }}/5" style="display:inline-flex; gap:2px;">
    @for ($i = 1; $i <= 5; $i++)
        <span class="star {{ $i <= $value ? '' : 'empty' }}">★</span>
    @endfor
</div>
@if ($label)
    <span class="rating-text">{{ $label }}</span>
@endif
