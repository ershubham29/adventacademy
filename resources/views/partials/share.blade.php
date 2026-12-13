@php
    $shareText = rawurlencode($title);
    $shareUrl = rawurlencode($url);
    $networks = [
        'whatsapp' => ['WhatsApp', 'https://wa.me/?text='.$shareText.'%20'.$shareUrl],
        'facebook' => ['Facebook', 'https://www.facebook.com/sharer/sharer.php?u='.$shareUrl],
        'x' => ['X', 'https://twitter.com/intent/tweet?text='.$shareText.'&url='.$shareUrl],
        'linkedin' => ['LinkedIn', 'https://www.linkedin.com/sharing/share-offsite/?url='.$shareUrl],
        'telegram' => ['Telegram', 'https://t.me/share/url?url='.$shareUrl.'&text='.$shareText],
    ];
@endphp
<div class="sharebar" data-share data-title="{{ $title }}" data-url="{{ $url }}">
<span class="sharebar-l">{{ __('Share this post') }}</span>
<div class="sharebar-btns">
<button type="button" class="sh sh-native" data-share-native hidden aria-label="{{ __('Share') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="m8.6 13.5 6.8 4M15.4 6.5l-6.8 4"/></svg></button>
@foreach($networks as $key => [$label, $href])<a class="sh sh-{{ $key }}" href="{{ $href }}" target="_blank" rel="noopener" aria-label="{{ __('Share on :network', ['network' => $label]) }}" title="{{ $label }}">@include('partials.brand-icon', ['name' => $key])</a>@endforeach
<button type="button" class="sh sh-copy" data-share-copy data-copied="{{ __('Link copied!') }}" aria-label="{{ __('Copy link') }}" title="{{ __('Copy link') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.5.5l3-3a5 5 0 0 0-7-7l-1.7 1.7"/><path d="M14 11a5 5 0 0 0-7.5-.5l-3 3a5 5 0 0 0 7 7l1.7-1.7"/></svg></button>
</div>
<span class="sharebar-msg" role="status" aria-live="polite"></span>
</div>
