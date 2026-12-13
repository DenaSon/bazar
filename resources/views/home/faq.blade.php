<section id="faq" class="scroll-mt-6 space-y-4" aria-labelledby="home-faq-title">
    <h2 id="home-faq-title" class="text-2xl font-bold">{{ __('home.faq_title') }}</h2>
    <div class="space-y-2">
        @foreach (['available', 'difference', 'languages', 'seller'] as $question)
            <details class="collapse collapse-arrow rounded-box border border-base-300 bg-base-100">
                <summary class="collapse-title cursor-pointer font-semibold">{{ __('home.faq_'.$question.'_question') }}</summary>
                <div class="collapse-content">
                    <p class="leading-relaxed text-base-content/80">{{ __('home.faq_'.$question.'_answer') }}</p>
                </div>
            </details>
        @endforeach
    </div>
</section>
