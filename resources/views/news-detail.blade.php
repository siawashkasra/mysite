@extends('layouts.app')

@section('content')
<div class="py-16 md:py-24 px-4">
    <div class="container mx-auto">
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
        @endphp

        <!-- Article Header -->
        <div class="mb-12">
            <a href="{{ route('news.index') }}" class="inline-flex items-center gap-2 text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 font-medium mb-6">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Back to News
            </a>
        </div>

        <!-- Article Content -->
        <article class="max-w-4xl mx-auto">
            <!-- Article Header Image -->
            <div class="h-96 bg-gradient-to-br {{ $colorGradient }} rounded-2xl flex items-center justify-center mb-12 overflow-hidden shadow-lg">
                <svg class="w-32 h-32 {{ $colorText }} opacity-50" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V5h14v14zm-5.04-6.71l-2.75 3.54h2.5l1.96-2.36V8.5h-1.71v4.79z"/>
                </svg>
            </div>

            <!-- Article Meta -->
            <div class="flex items-center gap-3 mb-6 flex-wrap">
                <span class="inline-block px-4 py-2 bg-slate-100 dark:bg-slate-700 rounded-full text-sm font-semibold {{ $categoryColor }} uppercase tracking-wide">{{ $article->category }}</span>
                <time datetime="{{ $article->published_date }}" class="text-sm text-slate-600 dark:text-slate-400">
                    {{ $article->published_date->format('F j, Y') }}
                </time>
                <span class="text-sm text-slate-600 dark:text-slate-400">
                    • {{ $article->published_date->diffForHumans() }}
                </span>
            </div>

            <!-- Article Title -->
            <h1 class="text-4xl md:text-5xl font-bold mb-8 text-slate-900 dark:text-white">
                {{ $article->title }}
            </h1>

            <!-- Article Description/Content -->
            <div class="prose prose-invert max-w-none mb-12">
                <div class="text-lg text-slate-700 dark:text-slate-300 leading-relaxed space-y-6">
                    <p>{{ $article->description }}</p>

                    <p class="text-slate-600 dark:text-slate-400">
                        This article was published on {{ $article->published_date->format('M d, Y') }} and discusses important updates and announcements.
                        For more information or inquiries, please visit our main website or contact our team.
                    </p>

                    <div class="bg-blue-50 dark:bg-blue-900/20 border-l-4 border-blue-500 p-6 rounded">
                        <p class="text-blue-900 dark:text-blue-100">
                            <strong>Stay Updated:</strong> Subscribe to our newsletter to receive the latest news and updates directly to your inbox.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Share Section -->
            <div class="border-t border-b border-slate-200 dark:border-slate-700 py-8 my-12">
                <p class="text-slate-600 dark:text-slate-400 mb-4">Share this article:</p>
                <div class="flex gap-4">
                    <a href="#" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 hover:bg-blue-200 dark:hover:bg-blue-900/50 transition-colors" title="Share on Facebook">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                    </a>
                    <a href="#" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-400 dark:text-blue-300 hover:bg-blue-200 dark:hover:bg-blue-900/50 transition-colors" title="Share on Twitter">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2s9 5 20 5a9.5 9.5 0 00-9-5.5c4.75 2.25 7-7 7-7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
                        </svg>
                    </a>
                    <a href="#" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 hover:bg-blue-200 dark:hover:bg-blue-900/50 transition-colors" title="Share on LinkedIn">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.225 0z"/>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Related Articles -->
            @if($relatedArticles->isNotEmpty())
                <div class="mt-16">
                    <h2 class="text-3xl font-bold mb-8">More Articles</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach($relatedArticles as $related)
                            @php
                                $relColorGradient = match($related->color) {
                                    'blue' => 'from-blue-400/20 to-purple-400/20 dark:from-blue-900/30 dark:to-purple-900/30',
                                    'green' => 'from-green-400/20 to-emerald-400/20 dark:from-green-900/30 dark:to-emerald-900/30',
                                    'orange' => 'from-orange-400/20 to-red-400/20 dark:from-orange-900/30 dark:to-red-900/30',
                                    default => 'from-slate-400/20 to-slate-400/20 dark:from-slate-900/30 dark:to-slate-900/30'
                                };

                                $relColorText = match($related->color) {
                                    'blue' => 'text-blue-400 dark:text-blue-600',
                                    'green' => 'text-green-400 dark:text-green-600',
                                    'orange' => 'text-orange-400 dark:text-orange-600',
                                    default => 'text-slate-400 dark:text-slate-600'
                                };

                                $relCategoryColor = match($related->color) {
                                    'blue' => 'text-blue-600 dark:text-blue-400',
                                    'green' => 'text-green-600 dark:text-green-400',
                                    'orange' => 'text-orange-600 dark:text-orange-400',
                                    default => 'text-slate-600 dark:text-slate-400'
                                };

                                $relLinkColor = match($related->color) {
                                    'blue' => 'text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300',
                                    'green' => 'text-green-600 dark:text-green-400 hover:text-green-700 dark:hover:text-green-300',
                                    'orange' => 'text-orange-600 dark:text-orange-400 hover:text-orange-700 dark:hover:text-orange-300',
                                    default => 'text-slate-600 dark:text-slate-400'
                                };
                            @endphp

                            <article class="bg-white dark:bg-slate-800 rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition-shadow">
                                <div class="h-48 bg-gradient-to-br {{ $relColorGradient }} flex items-center justify-center">
                                    <svg class="w-16 h-16 {{ $relColorText }} opacity-50" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V5h14v14zm-5.04-6.71l-2.75 3.54h2.5l1.96-2.36V8.5h-1.71v4.79z"/>
                                    </svg>
                                </div>
                                <div class="p-6">
                                    <div class="flex items-center gap-2 mb-3">
                                        <span class="text-xs font-semibold {{ $relCategoryColor }} uppercase tracking-wide">{{ $related->category }}</span>
                                        <span class="text-xs text-slate-500 dark:text-slate-400">{{ $related->published_date->format('M d, Y') }}</span>
                                    </div>
                                    <h3 class="text-xl font-bold mb-3">{{ $related->title }}</h3>
                                    <p class="text-slate-600 dark:text-slate-400 text-sm mb-4">
                                        {{ Str::limit($related->description, 120) }}
                                    </p>
                                    <a href="{{ route('news.show', $related->id) }}" class="{{ $relLinkColor }} font-medium text-sm inline-flex items-center gap-1">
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
        </article>

        <!-- Footer Navigation -->
        <div class="flex justify-center mt-16">
            <a href="/" class="text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 font-medium inline-flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12a9 9 0 1118 0 9 9 0 01-18 0z"/>
                </svg>
                Back to Home
            </a>
        </div>
    </div>
</div>
@endsection
