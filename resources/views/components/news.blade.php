<!-- News Section -->
<section id="news" class="py-16 md:py-24 px-4">
    <div class="container mx-auto">
        <div class="max-w-3xl mx-auto text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold mb-4">
                Latest News & Updates
            </h2>
            <p class="text-lg text-slate-600 dark:text-slate-400">
                Stay informed with the latest announcements and updates from our team.
            </p>
        </div>

        <!-- News Horizontal Scrollable Container -->
        <div class="relative">
            <!-- Scroll Container -->
            <div class="flex overflow-x-auto gap-8 pb-4 scroll-smooth snap-x snap-mandatory" id="newsScroll" style="scroll-behavior: smooth;">
                <div class="w-full flex-shrink-0"></div>
            @forelse($news as $article)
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

                <article class="bg-white dark:bg-slate-800 rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition-shadow flex-shrink-0 w-full sm:w-96 snap-center">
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
            @empty
                <div class="text-center py-12 w-full flex-shrink-0">
                    <p class="text-slate-600 dark:text-slate-400">No news articles available yet.</p>
                </div>
            @endforelse
            <div class="w-full flex-shrink-0"></div>
            </div>

            <!-- Scroll Indicators -->
            <div class="flex justify-center gap-2 mt-8">
                <button onclick="document.getElementById('newsScroll').scrollBy({left: -400, behavior: 'smooth'})" class="p-2 rounded-full bg-slate-200 dark:bg-slate-700 hover:bg-slate-300 dark:hover:bg-slate-600 transition-colors">
                    <svg class="w-5 h-5 text-slate-700 dark:text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>
                <button onclick="document.getElementById('newsScroll').scrollBy({left: 400, behavior: 'smooth'})" class="p-2 rounded-full bg-slate-200 dark:bg-slate-700 hover:bg-slate-300 dark:hover:bg-slate-600 transition-colors">
                    <svg class="w-5 h-5 text-slate-700 dark:text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- View All News Button -->
        <div class="flex justify-center mt-12">
            <a href="{{ route('news.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-medium transition-colors">
                View All News
            </a>
        </div>
    </div>
</section>
