<div class="container flex flex-col gap-12 pb-16 pt-6">
    <section class="anime-hero anime-fade-up">
        <div class="anime-grid absolute inset-0"></div>
        <div class="relative z-10 grid items-center gap-10 px-6 py-14 sm:px-10 sm:py-20 lg:grid-cols-[1.15fr_.85fr] lg:px-16">
            <div class="flex flex-col items-start gap-6">
                <span class="anime-eyebrow"><span class="anime-dot"></span>{{ theme('hero_badge', 'NEXT-GEN CLOUD INFRASTRUCTURE') }}</span>
                <h1 class="anime-title">{{ theme('hero_title', 'POWER BEYOND') }} <span class="anime-gradient-text">HOSTING.</span></h1>
                <p class="max-w-2xl text-base leading-8 text-slate-300 sm:text-lg">{{ theme('hero_description', 'Deploy faster. Scale without limits. Experience reliable cloud infrastructure built for your next big idea.') }}</p>
                <div class="flex flex-wrap gap-3">
                    <a href="#cloud-plans" class="anime-cta">{{ theme('hero_cta', 'Explore cloud plans') }} <x-ri-arrow-right-line class="size-5" /></a>
                    <a href="{{ route('login') }}" class="anime-outline-cta">{{ __('navigation.login') }}</a>
                </div>
                <div class="mt-3 flex flex-wrap gap-x-6 gap-y-3 text-xs font-semibold tracking-wide text-slate-400">
                    <span class="flex items-center gap-2"><span class="anime-dot"></span> CLOUD-READY INFRASTRUCTURE</span>
                    <span>NVMe PERFORMANCE</span>
                    <span>24/7 CUSTOMER PORTAL</span>
                </div>
            </div>

            <div class="anime-glass relative mx-auto w-full max-w-md p-5 sm:p-6">
                <div class="mb-6 flex items-center justify-between border-b border-white/10 pb-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[.2em] text-slate-400">Anime Cloud / Control</p>
                        <p class="mt-1 text-lg font-extrabold text-white">Infrastructure overview</p>
                    </div>
                    <span class="rounded-full border border-emerald-400/25 bg-emerald-400/10 px-3 py-1 text-xs font-bold text-emerald-300">SYSTEM ONLINE</span>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div class="rounded-xl border border-white/10 bg-slate-950/40 p-4">
                        <div class="anime-feature-icon mb-4"><x-ri-cloud-line class="size-6" /></div>
                        <p class="text-xs text-slate-400">Cloud platform</p>
                        <p class="mt-1 text-lg font-bold text-white">Ready</p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-slate-950/40 p-4">
                        <div class="anime-feature-icon mb-4"><x-ri-cpu-line class="size-6" /></div>
                        <p class="text-xs text-slate-400">Compute</p>
                        <p class="mt-1 text-lg font-bold text-white">High speed</p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-slate-950/40 p-4">
                        <div class="anime-feature-icon mb-4"><x-ri-database-2-line class="size-6" /></div>
                        <p class="text-xs text-slate-400">Storage</p>
                        <p class="mt-1 text-lg font-bold text-white">NVMe</p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-slate-950/40 p-4">
                        <div class="anime-feature-icon mb-4"><x-ri-shield-check-line class="size-6" /></div>
                        <p class="text-xs text-slate-400">Protection</p>
                        <p class="mt-1 text-lg font-bold text-white">Built in</p>
                    </div>
                </div>
                <div class="mt-4 rounded-xl border border-teal-300/15 bg-teal-300/[.06] p-4">
                    <div class="flex items-center justify-between text-xs font-semibold text-slate-300">
                        <span>DEPLOYMENT EXPERIENCE</span><span class="text-teal-300">STREAMLINED</span>
                    </div>
                    <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-slate-700"><div class="h-full w-4/5 rounded-full bg-gradient-to-r from-teal-400 to-cyan-300"></div></div>
                </div>
            </div>
        </div>
    </section>

    <section id="cloud-plans" class="scroll-mt-24">
        <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="anime-section-kicker">Find your platform</p>
                <h2 class="mt-2 text-3xl font-black tracking-tight text-white sm:text-4xl">{{ __('services.services') }}</h2>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-400">Choose the cloud service that fits your project and get started in a few steps.</p>
            </div>
            <span class="rounded-full border border-white/10 bg-white/[.03] px-3 py-2 text-xs font-semibold text-slate-400">{{ count($categories) }} SERVICE CATEGORIES</span>
        </div>

        @if (count($categories))
            <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($categories as $category)
                    <article class="anime-category flex min-w-0 flex-col p-5">
                        @if ($category->image)
                            <img src="{{ Storage::url($category->image) }}" alt="{{ $category->name }}" loading="lazy" class="mb-5 {{ theme('small_images', false) ? 'h-16 w-16 object-cover' : 'aspect-[16/9] w-full object-cover' }} rounded-xl border border-white/10">
                        @else
                            <div class="anime-feature-icon mb-5"><x-ri-cloud-line class="size-6" /></div>
                        @endif
                        <h3 class="text-xl font-extrabold text-white">{{ $category->name }}</h3>
                        @if(theme('show_category_description', true) && $category->description)
                            <article class="prose prose-invert mt-2 max-w-none text-sm text-slate-400">{!! $category->description !!}</article>
                        @endif
                        <a href="{{ route('category.show', ['category' => $category->slug]) }}" wire:navigate class="anime-outline-cta mt-6 w-full">
                            {{ __('common.button.view_all') }} <x-ri-arrow-right-line class="ml-2 size-4" />
                        </a>
                    </article>
                @endforeach
            </div>
        @else
            <div class="anime-glass p-8 text-center">
                <div class="anime-feature-icon mx-auto"><x-ri-server-line class="size-6" /></div>
                <h3 class="mt-4 text-lg font-bold text-white">Cloud plans are being prepared</h3>
                <p class="mt-2 text-sm text-slate-400">Please check back soon or contact our support team.</p>
            </div>
        @endif
    </section>

    <section class="grid gap-4 md:grid-cols-3">
        <div class="anime-glass p-5"><div class="anime-feature-icon mb-4"><x-ri-zap-line class="size-6" /></div><h3 class="font-bold text-white">Performance first</h3><p class="mt-2 text-sm leading-6 text-slate-400">A clean, focused interface designed to make choosing and managing services feel fast.</p></div>
        <div class="anime-glass p-5"><div class="anime-feature-icon mb-4"><x-ri-lock-2-line class="size-6" /></div><h3 class="font-bold text-white">Secure account access</h3><p class="mt-2 text-sm leading-6 text-slate-400">Use Paymenter's existing authentication, checkout and account protections.</p></div>
        <div class="anime-glass p-5"><div class="anime-feature-icon mb-4"><x-ri-customer-service-2-line class="size-6" /></div><h3 class="font-bold text-white">Customer support</h3><p class="mt-2 text-sm leading-6 text-slate-400">Your customer portal stays connected to Paymenter's service and billing workflows.</p></div>
    </section>

    {!! hook('pages.home') !!}
</div>
