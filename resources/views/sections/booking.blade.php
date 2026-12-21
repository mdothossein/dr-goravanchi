@php($c = config('clinic'))
<section class="book" id="book">
    <div class="book__grid">
        <div class="book__text">
            <h2 class="display">
                <span>{{ $s->get('title_1') }}</span>
                @if ($s->get('title_2'))<span>{{ $s->get('title_2') }}</span>@endif
            </h2>
            @if ($s->get('script'))<p class="script">{{ $s->get('script') }}</p>@endif
            @if ($s->get('text'))<p>{{ $s->get('text') }}</p>@endif

            <form class="book__form" action="{{ $c['whatsapp'] }}" method="get" data-whatsapp-form data-wa="{{ $c['whatsapp'] }}">
                <input name="name" placeholder="{{ __('home.form_name') }}" aria-label="{{ __('home.form_name') }}" required autocomplete="name">
                <input name="phone" placeholder="{{ __('home.form_phone') }}" aria-label="{{ __('home.form_phone') }}" required autocomplete="tel" inputmode="tel">
                <input name="email" type="email" placeholder="{{ __('home.form_email') }}" aria-label="{{ __('home.form_email') }}" autocomplete="email" class="book__form-wide">
                <textarea name="interest" rows="4" placeholder="{{ __('home.form_interest') }}" aria-label="{{ __('home.form_interest') }}" class="book__form-wide"></textarea>
                <button class="btn-black book__form-wide" type="submit">{{ $s->get('submit_text', __('home.form_submit')) }} <span class="btn-black__arrow" aria-hidden="true">{{ $arrow }}</span></button>
                @if ($s->get('note'))<p class="book__note book__form-wide">{{ $s->get('note') }}</p>@endif
            </form>
        </div>
        <div class="book__visual">
            @if ($s->get('sketch', true))@include('partials.tehran-sketch', ['class' => 'tehran--book'])@endif
            @if ($s->get('image'))
                <figure class="arch arch--book">
                    <img src="{{ $s->get('image') }}" alt="" width="800" height="1100" loading="lazy" decoding="async">
                </figure>
            @endif
        </div>
    </div>
</section>
