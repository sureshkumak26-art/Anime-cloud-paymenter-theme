<div class="container flex flex-col gap-14 pb-20 pt-6">
    <section class="anime-hero anime-fade-up">
        <div class="anime-grid absolute inset-0"></div>
        <div class="anime-hero-orb" aria-hidden="true"></div>
        <div class="relative z-10 grid items-center gap-10 px-6 py-14 sm:px-10 sm:py-20 lg:grid-cols-[1.12fr_.88fr] lg:px-16">
            <div class="flex flex-col items-start gap-6">
                <span class="anime-eyebrow"><span class="anime-dot"></span>{{ theme('hero_badge', 'NEXT-GEN CLOUD INFRASTRUCTURE') }}</span>
                <h1 class="anime-title">{{ theme('hero_title', 'POWER BEYOND') }} <span class="anime-gradient-text">HOSTING.</span></h1>
                <p class="max-w-2xl text-base leading-8 text-slate-300 sm:text-lg">{{ theme('hero_description', 'Deploy faster. Scale without limits. Experience reliable cloud infrastructure built for your next big idea.') }}</p>
                <div class="flex flex-wrap gap-3">
                    <a href="#cloud-plans" class="anime-cta">{{ theme('hero_cta', 'Explore cloud plans') }} <x-ri-arrow-right-line class="size-5" /></a>
                    <a href="{{ route('login') }}" class="anime-outline-cta">{{ __('navigation.login') }}</a>
                </div>
                <div class="mt-3 flex flex-wrap gap-x-6 gap-y-3 text-xs font-semibold tracking-wide text-slate-400">
                    <span class="flex items-center gap-2"><span class="anime-dot"></span> SIMPLE SERVICE MANAGEMENT</span>
                    <span>FLEXIBLE CLOUD PLANS</span>
                    <span>SECURE CUSTOMER PORTAL</span>
                </div>
            </div>

            <div class="anime-console relative mx-auto w-full max-w-md">
                <div class="anime-console-top">
                    <div class="flex items-center gap-2"><span class="anime-window-dot"></span><span class="anime-window-dot"></span><span class="anime-window-dot"></span></div>
                    <span class="text-[.65rem] font-bold tracking-[.2em] text-slate-400">CLOUD / OVERVIEW</span>
                    <span class="anime-live"><span class="anime-dot"></span> READY</span>
                </div>
                <div class="p-5 sm:p-6">
                    <div class="mb-5 flex items-center justify-between">
                        <div><p class="text-xs font-semibold uppercase tracking-[.18em] text-slate-400">Your infrastructure</p><p class="mt-1 text-xl font-black text-white">Everything in one place.</p></div>
                        <div class="anime-console-symbol"><x-ri-cloud-line class="size-6" /></div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="anime-console-tile"><div class="anime-feature-icon mb-4"><x-ri-server-line class="size-5" /></div><p class="text-xs text-slate-400">Compute</p><p class="mt-1 font-bold text-white">Cloud servers</p></div>
                        <div class="anime-console-tile"><div class="anime-feature-icon mb-4"><x-ri-database-2-line class="size-5" /></div><p class="text-xs text-slate-400">Storage</p><p class="mt-1 font-bold text-white">Fast storage</p></div>
                        <div class="anime-console-tile"><div class="anime-feature-icon mb-4"><x-ri-shield-check-line class="size-5" /></div><p class="text-xs text-slate-400">Account</p><p class="mt-1 font-bold text-white">Protected access</p></div>
                        <div class="anime-console-tile"><div class="anime-feature-icon mb-4"><x-ri-customer-service-2-line class="size-5" /></div><p class="text-xs text-slate-400">Help</p><p class="mt-1 font-bold text-white">Customer support</p></div>
                    </div>
                    <div class="anime-console-foot"><span class="text-xs font-semibold text-slate-300">A clearer way to manage hosting</span><span class="text-xs font-bold text-teal-300">BUILT FOR YOU ↗</span></div>
                </div>
            </div>
        </div>
    </section>

    <section id="cloud-plans" class="scroll-mt-24">
        <div class="anime-section-heading mb-7">
            <div><p class="anime-section-kicker">Explore our services</p><h2 class="mt-2 text-3xl font-black tracking-tight text-white sm:text-4xl">{{ __('services.services') }}</h2><p class="mt-2 max-w-2xl text-sm leading-6 text-slate-400">Choose a category to find the right service for your project.</p></div>
            <span class="anime-count-pill">{{ count($categories) }} CATEGORIES</span>
        </div>

        @if (count($categories))
            <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($categories as $category)
                    <article class="anime-category group flex min-w-0 flex-col p-5">
                        @if ($category->image)
                            <div class="anime-category-image-wrap mb-5">
                                <img src="{{ Storage::url($category->image) }}" alt="{{ $category->name }}" loading="lazy" class="{{ theme('small_images', false) ? 'h-16 w-16 object-cover' : 'aspect-[16/9] w-full object-cover' }} rounded-xl">
                            </div>
                        @else
                            <div class="anime-category-placeholder mb-5"><x-ri-cloud-line class="size-7" /></div>
                        @endif
                        <div class="flex-1">
                            <h3 class="text-xl font-extrabold text-white">{{ $category->name }}</h3>
                            @if(theme('show_category_description', true) && $category->description)
                                <div class="prose prose-invert mt-2 max-w-none text-sm text-slate-400">{!! $category->description !!}</div>
                            @else
                                <p class="mt-2 text-sm leading-6 text-slate-400">Explore available plans and find the right fit for your needs.</p>
                            @endif
                        </div>
                        <a href="{{ route('category.show', ['category' => $category->slug]) }}" wire:navigate class="anime-category-link mt-6">
                            <span>{{ __('common.button.view_all') }}</span><x-ri-arrow-right-line class="size-5 transition-transform group-hover:translate-x-1" />
                        </a>
                    </article>
                @endforeach
            </div>
        @else
            <div class="anime-empty-state p-9 text-center">
                <div class="anime-feature-icon mx-auto"><x-ri-server-line class="size-6" /></div>
                <h3 class="mt-4 text-lg font-bold text-white">Services are being prepared</h3>
                <p class="mt-2 text-sm text-slate-400">Please check back soon or contact our support team.</p>
            </div>
        @endif
    </section>

    <section class="anime-benefits">
        <div class="mb-7"><p class="anime-section-kicker">A better hosting experience</p><h2 class="mt-2 text-2xl font-black tracking-tight text-white sm:text-3xl">Everything you need. Nothing you don't.</h2></div>
        <div class="grid gap-4 md:grid-cols-3">
            <article class="anime-benefit-card"><div class="anime-feature-icon mb-4"><x-ri-zap-line class="size-6" /></div><h3 class="font-bold text-white">Straightforward setup</h3><p class="mt-2 text-sm leading-6 text-slate-400">Find a service, choose a plan and follow the familiar Paymenter checkout process.</p></article>
            <article class="anime-benefit-card"><div class="anime-feature-icon mb-4"><x-ri-layout-grid-line class="size-6" /></div><h3 class="font-bold text-white">One customer portal</h3><p class="mt-2 text-sm leading-6 text-slate-400">Keep your services, invoices and account details together in your customer area.</p></article>
            <article class="anime-benefit-card"><div class="anime-feature-icon mb-4"><x-ri-customer-service-2-line class="size-6" /></div><h3 class="font-bold text-white">Help when you need it</h3><p class="mt-2 text-sm leading-6 text-slate-400">Use the support options provided by the store to get help with your services.</p></article>
        </div>
    </section>

    <section class="anime-bottom-cta">
        <div><p class="anime-section-kicker">Ready when you are</p><h2 class="mt-2 text-2xl font-black text-white sm:text-3xl">Find your next cloud platform.</h2><p class="mt-2 text-sm text-slate-300">Browse the available categories and choose what works for you.</p></div>
        <a href="#cloud-plans" class="anime-cta">Browse services <x-ri-arrow-right-line class="size-5" /></a>
    </section>

    {!! hook('pages.home') !!}
</div>
