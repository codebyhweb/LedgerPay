@extends('layouts.app')

@section('title', $article['title'] . ' — Paytrel Newsroom')
@section('meta_description', $article['excerpt'])

@section('content')
    <article>
        <!-- Header -->
        <header class="bg-paytrel-navy text-white py-16 sm:py-20 border-b border-paytrel-navy700">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-3 text-xs font-semibold text-paytrel-mint uppercase tracking-wider mb-4">
                    <span>{{ $article['category'] }}</span>
                    <span>•</span>
                    <span>{{ $article['read_time'] }}</span>
                    <span>•</span>
                    <span class="text-paytrel-fog">{{ $article['published_at'] }}</span>
                </div>
                <h1 class="text-3xl sm:text-5xl font-bold font-sora tracking-tight leading-[1.15] mb-6">
                    {{ $article['title'] }}
                </h1>
                <p class="text-lg text-paytrel-fog leading-relaxed">
                    {{ $article['excerpt'] }}
                </p>
            </div>
        </header>

        <!-- Body Content -->
        <div class="py-16 sm:py-24 bg-white">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-paytrel-slate text-base leading-relaxed space-y-6">
                <p class="font-medium text-lg text-paytrel-navy">
                    {{ $article['content'] }}
                </p>
                <p>
                    Every day across Nigeria, people wake up, purchase airtime, transfer funds for goods and groceries, pay for electricity units, and settle family obligations. These are not luxury transactions; they are the fundamental heartbeat of everyday survival and business commerce.
                </p>
                <div class="p-6 bg-paytrel-mist rounded-2xl border-l-4 border-paytrel-evergreen my-8">
                    <p class="italic text-paytrel-navy font-semibold m-0">
                        "Financial technology should not be an emotional rollercoaster. When you send money, you should know within three seconds that it arrived. That is our promise at Paytrel."
                    </p>
                </div>
                <p>
                    Over the coming months, we will continue publishing detailed technical deep-dives into our zero-latency switching architecture, our upcoming Virtual Card integrations, and our financial security guidelines.
                </p>
                <div class="pt-8 border-t border-paytrel-cloud">
                    <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-paytrel-evergreen hover:underline">
                        &larr; Back to all articles
                    </a>
                </div>
            </div>
        </div>
    </article>
@endsection
