<section class="{{ trim('s '.($data['background'] ?? '')) }}" @if(!empty($data['anchor'])) id="{{ $data['anchor'] }}" @endif><div class="wrap">@include('blocks._head')<div class="faq">
@foreach($data['items'] ?? [] as $item)<details><summary>{{ $item['question'] ?? '' }}</summary><p>{{ inline_html($item['answer'] ?? '') }}</p></details>
@endforeach
</div></div></section>
@push('head')
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => collect($data['items'] ?? [])->map(fn ($i) => ['@type' => 'Question', 'name' => $i['question'] ?? '', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($i['answer'] ?? '')]])->values()], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush
