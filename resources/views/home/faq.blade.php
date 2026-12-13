<section id="faq" class="home-section mx-auto max-w-3xl space-y-5 sm:space-y-6" aria-labelledby="home-faq-title">
    <h2 id="home-faq-title" class="home-section-title text-2xl font-extrabold sm:text-4xl">{{ __('home.faq_title') }}</h2>
    <div class="space-y-3">
        @foreach (['available', 'difference', 'languages', 'seller'] as $question)
            <details class="collapse collapse-arrow rounded-2xl border border-base-300 bg-base-100">
                <summary class="collapse-title cursor-pointer font-semibold !py-5">{{ __('home.faq_'.$question.'_question') }}</summary>
                <div class="collapse-content">
                    <p class="leading-relaxed text-base-content/80">{{ __('home.faq_'.$question.'_answer') }}</p>
                </div>
            </details>
        @endforeach
    </div>
</section>
