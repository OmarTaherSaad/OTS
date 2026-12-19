@php
    $onHome = request()->routeIs('index');
    $base = $onHome ? '' : route('index');
    $activeKey = $onHome ? 'home' : (request()->routeIs('projects.ship-to-post') ? 'ship-to-post' : 'pricing');
    $sectionLinks = array_values(array_filter([
        ['href' => $base.'#about', 'label' => 'About'],
        ['href' => $base.'#experience', 'label' => 'Experience'],
        ['href' => $base.'#service', 'label' => 'Services'],
        ['href' => $base.'#work', 'label' => 'Work'],
        config('app.landing_show_testimonials')
            ? ['href' => $base.'#testimonials', 'label' => 'Reviews']
            : null,
        ['href' => route('pricing'), 'label' => 'Pricing', 'key' => 'pricing'],
        ['href' => route('projects.ship-to-post'), 'label' => 'Ship-to-post', 'key' => 'ship-to-post'],
        ['href' => $base.'#contact', 'label' => 'Contact', 'key' => 'contact'],
    ]));
@endphp
<header
    x-data="landingNav"
    x-init="active = '{{ $activeKey }}'"
    @scroll.window="scrolled = window.scrollY > 24"
    class="fixed top-0 inset-x-0 z-50 transition-all duration-300"
    :class="scrolled ? 'py-2' : 'py-4'">
    <div class="container mx-auto px-4 max-w-7xl">
        <nav
            class="flex items-center gap-3 transition-all duration-300 no-underline"
            :class="scrolled ? 'h-14' : 'h-16'"
            aria-label="Primary">

            {{-- Logo --}}
            <a href="{{ $base }}#home"
               class="flex items-center gap-2.5 shrink-0 rounded-full pl-1 pr-3 py-1 hover:bg-ink-100/60 dark:hover:bg-ink-800/60 transition-colors focus-ring"
               aria-label="Omar Taher Saad — Home">
                <img src="{{ Storage::url('assets/images/logo.png') }}"
                     alt="Omar Taher Saad"
                     style="background:#fff;"
                     width="36" height="36"
                     class="h-9 w-9 rounded-full object-contain p-1 ring-1 ring-ink-200 dark:ring-white/30">
            </a>

            {{-- Desktop pill links inside a soft inner track. A single absolute
                 indicator slides under the active pill. --}}
            <ul x-ref="track"
                class="hidden lg:flex relative items-center gap-0.5 mx-auto p-1 rounded-full bg-ink-100/70 dark:bg-ink-800/40">
                <span
                    aria-hidden="true"
                    class="absolute top-1 bottom-1 left-0 rounded-full bg-white dark:bg-ink-900 shadow-sm ring-1 ring-ink-200/70 dark:ring-ink-700/70 pointer-events-none will-change-transform"
                    style="transition: transform 350ms cubic-bezier(0.22, 1, 0.36, 1), width 350ms cubic-bezier(0.22, 1, 0.36, 1), opacity 200ms ease;"
                    :style="indicatorStyle"></span>
                @foreach ($sectionLinks as $link)
                    @php $key = $link['key'] ?? ltrim(strrchr($link['href'], '#'), '#'); @endphp
                    <li class="relative z-10 flex items-stretch">
                        <a href="{{ $link['href'] }}"
                           data-section="{{ $key }}"
                           @click="active = '{{ $key }}'"
                           :class="active === '{{ $key }}'
                               ? 'text-ink-900 dark:text-white'
                               : 'text-ink-600 dark:text-ink-300 hover:text-ink-900 dark:hover:text-white'"
                           class="grid place-items-center px-3.5 py-2 min-h-11 rounded-full text-sm font-semibold transition-colors focus-ring no-underline leading-none"
                           style="margin:0;">
                            {{ $link['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>

            <div class="ml-auto lg:ml-0 flex items-center gap-1.5 shrink-0 pr-1">
                {{-- Theme toggle --}}
                <button
                    type="button"
                    id="theme-toggle-landing"
                    aria-label="Toggle dark mode"
                    aria-pressed="false"
                    class="inline-flex items-center justify-center w-11 h-11 rounded-full text-ink-700 dark:text-ink-100 hover:bg-ink-100 dark:hover:bg-ink-800 transition-colors focus-ring">
                    <svg class="w-5 h-5 dark:hidden" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M21.64 13a1 1 0 00-1.05-.14 8.05 8.05 0 01-3.37.73 8.15 8.15 0 01-8.14-8.1 8.59 8.59 0 01.25-2A1 1 0 008 2.36a10.14 10.14 0 1014 11.69 1 1 0 00-.36-1.05z"/>
                    </svg>
                    <svg class="w-5 h-5 hidden dark:block" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M12 7a5 5 0 100 10 5 5 0 000-10zm0-5a1 1 0 011 1v2a1 1 0 11-2 0V3a1 1 0 011-1zm0 17a1 1 0 011 1v2a1 1 0 11-2 0v-2a1 1 0 011-1zM4.22 4.22a1 1 0 011.42 0l1.4 1.42a1 1 0 11-1.4 1.4L4.22 5.64a1 1 0 010-1.42zm12.72 12.72a1 1 0 011.42 0l1.4 1.42a1 1 0 11-1.42 1.4l-1.4-1.42a1 1 0 010-1.4zM2 12a1 1 0 011-1h2a1 1 0 110 2H3a1 1 0 01-1-1zm17 0a1 1 0 011-1h2a1 1 0 110 2h-2a1 1 0 01-1-1zM4.22 19.78a1 1 0 010-1.42l1.42-1.4a1 1 0 111.4 1.4l-1.4 1.42a1 1 0 01-1.42 0zm12.72-12.72a1 1 0 010-1.42l1.42-1.4a1 1 0 111.4 1.42l-1.4 1.4a1 1 0 01-1.42 0z"/>
                    </svg>
                </button>

                {{-- Auth-aware CTA --}}
                @auth
                    <a href="{{ route('users.home') }}"
                       class="hidden sm:inline-flex items-center px-4 h-11 rounded-full text-sm font-bold bg-ink-900 dark:bg-ink-50 text-white dark:text-ink-900 hover:bg-brand-700 dark:hover:bg-brand-700 dark:hover:text-white transition-colors focus-ring no-underline">
                        Dashboard
                    </a>
                @else
                    <a href="{{ $base }}#contact"
                       @click="active = 'contact'"
                       class="hidden sm:inline-flex items-center px-4 h-11 rounded-full text-sm font-bold bg-gradient-to-r from-brand-700 to-accent-700 text-white shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all focus-ring no-underline">
                        Hire Me
                    </a>
                @endauth

                {{-- Mobile menu trigger --}}
                <button
                    type="button"
                    @click="open = !open"
                    aria-label="Toggle menu"
                    :aria-expanded="open"
                    class="lg:hidden inline-flex items-center justify-center w-11 h-11 rounded-full text-ink-700 dark:text-ink-100 hover:bg-ink-100 dark:hover:bg-ink-800 transition-colors focus-ring">
                    <svg x-show="!open" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M4 7h16M4 12h16M4 17h16"/>
                    </svg>
                    <svg x-show="open" x-cloak class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M6 6l12 12M18 6L6 18"/>
                    </svg>
                </button>
            </div>
        </nav>

        {{-- Mobile menu sheet --}}
        <div
            x-show="open"
            x-cloak
            x-transition.opacity
            @click.outside="open = false"
            @keydown.escape.window="open = false"
            class="lg:hidden mt-2 rounded-3xl bg-white/95 dark:bg-ink-950/95 ring-1 ring-ink-200 dark:ring-ink-800 shadow-2xl backdrop-blur-xl p-3">
            <ul class="flex flex-col gap-1">
                @foreach ($sectionLinks as $link)
                    @php $key = $link['key'] ?? ltrim(strrchr($link['href'], '#'), '#'); @endphp
                    <li>
                        <a href="{{ $link['href'] }}" @click="open = false; active = '{{ $key }}'"
                           :class="active === '{{ $key }}'
                               ? 'bg-ink-100 dark:bg-ink-800 text-ink-900 dark:text-white'
                               : 'text-ink-700 dark:text-ink-200 hover:bg-ink-100 dark:hover:bg-ink-800'"
                           class="block px-4 py-3 rounded-2xl text-base font-semibold transition-colors focus-ring no-underline">
                            {{ $link['label'] }}
                        </a>
                    </li>
                @endforeach
                @auth
                    <li class="mt-1">
                        <a href="{{ route('users.home') }}" @click="open = false"
                           class="block px-4 py-3 rounded-2xl text-base font-bold bg-ink-900 dark:bg-ink-50 text-white dark:text-ink-900 text-center no-underline">
                            Dashboard
                        </a>
                    </li>
                @else
                    <li class="mt-1">
                        <a href="{{ $base }}#contact" @click="open = false; active = 'contact'"
                           class="block px-4 py-3 rounded-2xl text-base font-bold bg-gradient-to-r from-brand-700 to-accent-700 text-white text-center shadow-md no-underline">
                            Hire Me
                        </a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</header>
