@extends('layouts.app')
@section('title', 'Ship-to-post')
@section('meta_description', 'Ship-to-post: turning merged pull requests into Buffer drafts, built in public by Omar Taher Saad.')
@section('head')
    <script>document.documentElement.classList.add('js')</script>
    @vite(['resources/css/landing.css'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700;800&display=swap" rel="stylesheet">
@endsection
@section('content')
    @php
        $show = $content['show'];
        $linkClass = 'font-bold text-brand-700 dark:text-brand-400 hover:text-accent-700 dark:hover:text-accent-400 underline underline-offset-4';
        $h2Class = 'text-2xl sm:text-3xl font-extrabold mb-4';
    @endphp
    <div class="landing antialiased">
        @include('landing.partials.navbar')
        <div class="pt-20"></div>

        <main class="bg-white dark:bg-ink-950 text-ink-900 dark:text-ink-50">
            {{-- Hero --}}
            <section class="py-20 bg-gradient-to-b from-white via-ink-50 to-white dark:from-ink-900 dark:via-ink-950 dark:to-ink-900">
                <div class="container mx-auto px-6 max-w-3xl">
                    <p class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold uppercase tracking-widest bg-brand-500/10 text-brand-700 dark:text-brand-300 ring-1 ring-brand-500/20 mb-4">
                        Built in public · Status: {{ $content['status'] }}
                    </p>
                    <h1 class="text-5xl sm:text-6xl font-extrabold leading-tight gradient-text">Ship-to-post</h1>
                    <p class="mt-4 text-2xl font-semibold">Turn the code you ship into posts you can share.</p>
                    <p class="mt-4 text-lg text-ink-600 dark:text-ink-300">
                        A small open-source tool that drafts social posts from your merged pull requests and releases, then drops them into Buffer for you to review. Nothing is published automatically.
                    </p>
                </div>
            </section>

            <div class="container mx-auto px-6 max-w-3xl pb-24 space-y-14">
                {{-- Why --}}
                <section aria-labelledby="why">
                    <h2 id="why" class="{{ $h2Class }}">Why I'm building it</h2>
                    <p class="text-lg text-ink-600 dark:text-ink-300">
                        I recently started creating content and went back to Buffer, a tool I found years ago and always liked. As a Backend Engineer, most of what I do every week lives in pull requests and releases, and turning that into posts was always the step I skipped.
                    </p>
                    <p class="mt-4 text-lg text-ink-600 dark:text-ink-300">
                        Ship-to-post closes that gap without taking control away: every draft lands in Buffer Ideas, and I decide what goes out.
                    </p>
                </section>

                {{-- Progress --}}
                <section aria-labelledby="progress">
                    <h2 id="progress" class="{{ $h2Class }}">Progress</h2>
                    <ul class="space-y-2">
                        @foreach ($content['milestones'] as $milestone)
                            <li class="flex items-start gap-3 text-lg">
                                <span aria-hidden="true" class="mt-1 inline-flex w-5 h-5 shrink-0 items-center justify-center rounded-full text-xs font-bold {{ $milestone['done'] ? 'bg-brand-700 text-white' : 'ring-2 ring-ink-300 dark:ring-ink-600' }}">{{ $milestone['done'] ? '✓' : '' }}</span>
                                <span class="{{ $milestone['done'] ? '' : 'text-ink-600 dark:text-ink-300' }}">
                                    {{ $milestone['title'] }}
                                    <span class="sr-only">({{ $milestone['done'] ? 'done' : 'not done' }})</span>
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </section>

                {{-- How it works --}}
                @if ($show['how_it_works'])
                    <section aria-labelledby="how">
                        <h2 id="how" class="{{ $h2Class }}">How it works</h2>
                        <ol class="list-decimal pl-6 space-y-2 text-lg text-ink-600 dark:text-ink-300">
                            <li>You merge a pull request or publish a release.</li>
                            <li>GitHub sends a webhook, and the event is queued.</li>
                            <li>An LLM drafts a short post in your voice.</li>
                            <li>The draft appears in Buffer Ideas, where you edit and schedule it.</li>
                        </ol>
                    </section>
                @endif

                {{-- Demo --}}
                @if ($show['demo'] && $content['demo_image'])
                    <section aria-labelledby="demo">
                        <h2 id="demo" class="{{ $h2Class }}">See it work</h2>
                        <img src="{{ $content['demo_image'] }}" alt="A Ship-to-post draft in Buffer Ideas"
                             loading="lazy" class="w-full h-auto rounded-3xl ring-1 ring-ink-200 dark:ring-ink-700">
                    </section>
                @endif

                {{-- Stack --}}
                @if ($show['stack'])
                    <section aria-labelledby="stack">
                        <h2 id="stack" class="{{ $h2Class }}">Stack</h2>
                        <p class="text-lg text-ink-600 dark:text-ink-300">TypeScript, GraphQL, MongoDB, BullMQ on Redis, the Buffer API, and Claude.</p>
                    </section>
                @endif

                {{-- Build log --}}
                <section aria-labelledby="log">
                    <h2 id="log" class="{{ $h2Class }}">Build log</h2>
                    <ol class="space-y-8">
                        @foreach ($content['log'] as $entry)
                            <li>
                                <time datetime="{{ $entry['date'] }}" class="text-sm font-semibold uppercase tracking-widest text-ink-500 dark:text-ink-400">{{ \Illuminate\Support\Carbon::parse($entry['date'])->format('j M Y') }}</time>
                                <h3 class="mt-1 text-xl font-bold">
                                    @if ($entry['url'])
                                        <a href="{{ $entry['url'] }}" target="_blank" rel="noopener" class="{{ $linkClass }}">{{ $entry['title'] }}</a>
                                    @else
                                        {{ $entry['title'] }}
                                    @endif
                                </h3>
                                <p class="mt-1 text-lg text-ink-600 dark:text-ink-300">{{ $entry['summary'] }}</p>
                            </li>
                        @endforeach
                    </ol>
                </section>

                {{-- Follow along --}}
                <section aria-labelledby="follow">
                    <h2 id="follow" class="{{ $h2Class }}">Follow along</h2>
                    <ul class="space-y-2 text-lg">
                        <li><a href="{{ $content['linkedin_url'] }}" target="_blank" rel="noopener" class="{{ $linkClass }}">Weekly posts on LinkedIn</a></li>
                        @if ($content['repo_url'])
                            <li><a href="{{ $content['repo_url'] }}" target="_blank" rel="noopener" class="{{ $linkClass }}">Code on GitHub</a></li>
                        @endif
                    </ul>
                </section>
            </div>
        </main>

        @include('landing.partials.footer')
    </div>
@endsection
