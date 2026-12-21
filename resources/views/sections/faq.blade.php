@php($items = array_values(array_filter($s->get('items', []), fn ($i) => ! empty($i['question']))))
<section class="wrap faq">
    @if ($s->get('title'))<h2 class="display">{{ $s->get('title') }}</h2>@endif
    @foreach ($items as $item)
        <details class="faq__item">
            <summary>{{ $item['question'] }}</summary>
            <p>{{ $item['answer'] ?? '' }}</p>
        </details>
    @endforeach
</section>
@if ($items)
    @php(seo()->schema(\App\Support\Seo\Schema::faqPage(array_map(fn ($i) => [$i['question'], $i['answer'] ?? ''], $items))))
@endif
