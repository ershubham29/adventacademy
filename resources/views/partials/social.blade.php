@php
    $networks = array_filter([
        'instagram' => ['Instagram', setting('instagram_url')],
        'facebook' => ['Facebook', setting('facebook_url')],
        'youtube' => ['YouTube', setting('youtube_url')],
        'x' => ['X (Twitter)', setting('x_url')],
        'linkedin' => ['LinkedIn', setting('linkedin_url')],
        'telegram' => ['Telegram', setting('telegram_url')],
        'whatsapp' => ['WhatsApp', ($withWhatsapp ?? false) ? wa_link() : null],
    ], fn ($n) => filled($n[1]));
@endphp
@if($networks)<ul class="social {{ $class ?? '' }}" aria-label="{{ __('Follow us') }}">@foreach($networks as $key => [$label, $url])<li><a class="so-{{ $key }}" href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ $label }}" title="{{ $label }}">@include('partials.brand-icon', ['name' => $key])</a></li>@endforeach</ul>@endif
