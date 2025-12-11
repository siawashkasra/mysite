@extends('layouts.app')

@section('content')
<div class="py-16 md:py-24 px-4">
    <div class="container mx-auto">
        <!-- Page Header -->
        <div class="max-w-3xl mx-auto text-center mb-16">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">
                Latest News & Updates
            </h1>
            <p class="text-lg text-slate-600 dark:text-slate-400">
                Stay informed with all announcements and updates from our team.
            </p>
        </div>

        @if($news->isNotEmpty())
            <!-- Featured Article Section -->
            @php
                $featured = $news->first();
                $colorGradient = match($featured->color) {
                    'blue' => 'from-blue-400/20 to-purple-400/20 dark:from-blue-900/30 dark:to-purple-900/30',
                    'green' => 'from-green-400/20 to-emerald-400/20 dark:from-green-900/30 dark:to-emerald-900/30',
                    'orange' => 'from-orange-400/20 to-red-400/20 dark:from-orange-900/30 dark:to-red-900/30',
                    default => 'from-slate-400/20 to-slate-400/20 dark:from-slate-900/30 dark:to-slate-900/30'
                };

                $colorText = match($featured->color) {
                    'blue' => 'text-blue-400 dark:text-blue-600',
                    'green' => 'text-green-400 dark:text-green-600',
                    'orange' => 'text-orange-400 dark:text-orange-600',
                    default => 'text-slate-400 dark:text-slate-600'
                };

                $categoryColor = match($featured->color) {
                    'blue' => 'text-blue-600 dark:text-blue-400',
                    'green' => 'text-green-600 dark:text-green-400',
                    'orange' => 'text-orange-600 dark:text-orange-400',
                    default => 'text-slate-600 dark:text-slate-400'
                };

                $linkColor = match($featured->color) {
                    'blue' => 'text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300',
                    'green' => 'text-green-600 dark:text-green-400 hover:text-green-700 dark:hover:text-green-300',
                    'orange' => 'text-orange-600 dark:text-orange-400 hover:text-orange-700 dark:hover:text-orange-300',
                    default => 'text-slate-600 dark:text-slate-400'
                };
            @endphp

            <div class="mb-16">
                <div class="bg-white dark:bg-slate-800 rounded-2xl overflow-hidden shadow-lg">
                    <div class="h-80 bg-gradient-to-br {{ $colorGradient }} flex items-center justify-center">
                        <svg class="w-24 h-24 {{ $colorText }} opacity-50" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V5h14v14zm-5.04-6.71l-2.75 3.54h2.5l1.96-2.36V8.5h-1.71v4.79z"/>
                        </svg>
                    </div>
                    <div class="p-8 md:p-12">
                        <div class="flex items-center gap-2 mb-4">
                            <span class="inline-block px-3 py-1 bg-slate-100 dark:bg-slate-700 rounded-full text-xs font-semibold {{ $categoryColor }} uppercase tracking-wide">Featured</span>
                            <span class="text-xs font-semibold {{ $categoryColor }} uppercase tracking-wide">{{ $featured->category }}</span>
                            <span class="text-sm text-slate-500 dark:text-slate-400">{{ $featured->published_date->format('M d, Y') }}</span>
                        </div>
                        <h2 class="text-3xl md:text-4xl font-bold mb-6">{{ $featured->title }}</h2>
                        <p class="text-slate-600 dark:text-slate-400 text-lg mb-8 leading-relaxed">
                            {{ $featured->description }}
                        </p>
                        <a href="{{ route('news.show', $featured->id) }}" class="{{ $linkColor }} font-semibold text-lg inline-flex items-center gap-2 group">
                            Read Full Article
                            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Other Articles Section -->
            @if($news->count() > 1)
                <div>
                    <h3 class="text-2xl font-bold mb-8">More Articles</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach($news->slice(1) as $article)
                            @php
                                $colorGradient = match($article->color) {
                                    'blue' => 'from-blue-400/20 to-purple-400/20 dark:from-blue-900/30 dark:to-purple-900/30',
                                    'green' => 'from-green-400/20 to-emerald-400/20 dark:from-green-900/30 dark:to-emerald-900/30',
                                    'orange' => 'from-orange-400/20 to-red-400/20 dark:from-orange-900/30 dark:to-red-900/30',
                                    default => 'from-slate-400/20 to-slate-400/20 dark:from-slate-900/30 dark:to-slate-900/30'
                                };

                                $colorText = match($article->color) {
                                    'blue' => 'text-blue-400 dark:text-blue-600',
                                    'green' => 'text-green-400 dark:text-green-600',
                                    'orange' => 'text-orange-400 dark:text-orange-600',
                                    default => 'text-slate-400 dark:text-slate-600'
                                };

                                $categoryColor = match($article->color) {
                                    'blue' => 'text-blue-600 dark:text-blue-400',
                                    'green' => 'text-green-600 dark:text-green-400',
                                    'orange' => 'text-orange-600 dark:text-orange-400',
                                    default => 'text-slate-600 dark:text-slate-400'
                                };

                                $linkColor = match($article->color) {
                                    'blue' => 'text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300',
                                    'green' => 'text-green-600 dark:text-green-400 hover:text-green-700 dark:hover:text-green-300',
                                    'orange' => 'text-orange-600 dark:text-orange-400 hover:text-orange-700 dark:hover:text-orange-300',
                                    default => 'text-slate-600 dark:text-slate-400'
                                };
                            @endphp

                            <article class="bg-white dark:bg-slate-800 rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition-shadow">
                                <div class="h-48 bg-gradient-to-br {{ $colorGradient }} flex items-center justify-center">
                                    <svg class="w-16 h-16 {{ $colorText }} opacity-50" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V5h14v14zm-5.04-6.71l-2.75 3.54h2.5l1.96-2.36V8.5h-1.71v4.79z"/>
                                    </svg>
                                </div>
                                <div class="p-6">
                                    <div class="flex items-center gap-2 mb-3">
                                        <span class="text-xs font-semibold {{ $categoryColor }} uppercase tracking-wide">{{ $article->category }}</span>
                                        <span class="text-xs text-slate-500 dark:text-slate-400">{{ $article->published_date->format('M d, Y') }}</span>
                                    </div>
                                    <h3 class="text-xl font-bold mb-3">{{ $article->title }}</h3>
                                    <p class="text-slate-600 dark:text-slate-400 text-sm mb-4">
                                        {{ Str::limit($article->description, 120) }}
                                    </p>
                                    <a href="{{ route('news.show', $article->id) }}" class="{{ $linkColor }} font-medium text-sm inline-flex items-center gap-1">
                                        Read More
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Back to Home Link -->
            <div class="flex justify-center mt-16">
                <a href="/" class="text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 font-medium inline-flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Back to Home
                </a>
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-20">
                <svg class="w-16 h-16 mx-auto mb-4 text-slate-400 dark:text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <p class="text-slate-600 dark:text-slate-400 text-lg">No news articles available yet.</p>
                <a href="/" class="mt-4 inline-block text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 font-medium">
                    Return to Home
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
