@extends('layouts.admin')

@section('title', 'Affiliate Settings')

@section('content')
    @include('partials.admin.page-header', [
        'title' => 'Affiliate Disclosure Settings',
        'description' => 'Configure the disclosure text automatically displayed on sponsored articles or articles containing /go/ affiliate links.',
    ])

    @include('admin.affiliate._nav')

    <form method="post" action="{{ route('admin.affiliate.settings.update') }}" class="admin-card max-w-2xl p-6">
        @csrf
        @method('PUT')
        <label class="admin-label" for="affiliate_disclosure_text">Affiliate Disclosure Text</label>
        <textarea class="field mt-1" id="affiliate_disclosure_text" name="affiliate_disclosure_text" rows="4" required>{{ old('affiliate_disclosure_text', $disclosure) }}</textarea>
        <p class="mt-2 text-xs text-slate-500">Displayed cleanly on relevant articles with proper transparency.</p>
        <button type="submit" class="admin-btn admin-btn-primary mt-4">Save Disclosure</button>
    </form>
@endsection
