@extends('layouts.app')

@section('title', 'Newsroom & Blog — Paytrel Announcements & Insights')
@section('meta_description', 'Company announcements, product updates, financial security insights, and technical writeups from the Paytrel team.')

@section('content')
    <section class="bg-paytrel-navy text-white py-16 sm:py-24 border-b border-paytrel-navy700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <span class="text-xs font-bold uppercase tracking-widest text-paytrel-mint">The Paytrel Dispatch</span>
                <h1 class="text-4xl sm:text-5xl font-bold font-sora tracking-tight mt-3 mb-6">
                    Newsroom & Financial Insights
                </h1>
                <p class="text-lg text-paytrel-fog leading-relaxed">
                    Official product releases, security disclosures, and plain-language articles to help you navigate everyday digital money in Nigeria.
                </p>
            </div>
        </div>
    </section>

    <section class="py-20 sm:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($articles as $article)
                    <article class="p-8 rounded-3xl bg-paytrel-mist border border-paytrel-cloud flex flex-col justify-between hover:shadow-lg transition">
                        <div>
                            <div class="flex items-center justify-between text-xs font-semibold mb-4">
                                <span class="text-paytrel-evergreen uppercase tracking-wider font-mono">{{ $article['category'] }}</span>
                                <span class="text-paytrel-steel">{{ $article['read_time'] }}</span>
                            </div>
                            <h2 class="text-xl font-bold font-sora text-paytrel-navy mb-3 leading-snug">
                                <a href="{{ route('blog.show', $article['slug']) }}" class="hover:text-paytrel-evergreen transition">
                                    {{ $article['title'] }}
                                </a>
                            </h2>
                            <p class="text-sm text-paytrel-slate leading-relaxed mb-6">
                                {{ $article['excerpt'] }}
                            </p>
                        </div>
                        <div class="pt-4 border-t border-paytrel-cloud flex items-center justify-between text-xs">
                            <span class="text-paytrel-steel">{{ $article['published_at'] }}</span>
                            <a href="{{ route('blog.show', $article['slug']) }}" class="font-bold text-paytrel-evergreen hover:underline">
                                Read Article &rarr;
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
