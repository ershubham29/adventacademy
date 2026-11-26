@if(setting('popup_enabled'))
<dialog class="popup" id="enq-popup" data-scroll="{{ (int) setting('popup_scroll', 40) }}" data-days="{{ (int) setting('popup_days', 3) }}" aria-labelledby="pop-title">
<div class="pop-in @if(setting('popup_image')) has-img @endif">
@if(setting('popup_image'))<img class="pop-img" src="{{ media_url(setting('popup_image')) }}" alt="" loading="lazy">@endif
<div class="pop-body">
<button type="button" class="pop-x" data-close aria-label="{{ __('Close') }}">×</button>
@if(setting('popup_kicker'))<div class="kicker">{{ setting('popup_kicker') }}</div>@endif
<h2 id="pop-title">{{ setting('popup_heading', __('Book a free demo class')) }}</h2>
@if(setting('popup_text'))<p>{{ setting('popup_text') }}</p>@endif
@include('partials.enquiry-form', ['title' => null, 'prefix' => 'pop-'])
</div></div>
</dialog>
@endif
