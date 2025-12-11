<!-- Navbar -->
<nav class="fixed top-0 left-0 right-0 z-50 bg-white/80 dark:bg-slate-950/80 backdrop-blur-md border-b border-slate-200 dark:border-slate-800">
    <div class="container mx-auto px-4 md:px-6 lg:px-8 py-4 flex items-center justify-between">
        <!-- Logo -->
        <div class="flex items-center space-x-2">
            <div class="w-8 h-8 bg-blue-600 dark:bg-blue-500 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2l9 5v10l-9 5-9-5V7l9-5z"/>
                </svg>
            </div>
            <span class="text-xl font-bold hidden sm:inline">TechFlow</span>
        </div>

        <!-- Mobile Menu Button -->
        <button id="mobileMenuBtn" class="md:hidden p-2 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

        <!-- Desktop Menu -->
        <div id="navMenu" class="hidden md:flex items-center space-x-8">
            <a href="#home" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors text-sm">Home</a>
            <a href="#features" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors text-sm">Features</a>
            <a href="#mobile" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors text-sm">Mobile App</a>
            <a href="#partners" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors text-sm">Partners</a>
            <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors text-sm font-medium">
                Get Started
            </button>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobileNavMenu" class="hidden md:hidden border-t border-slate-200 dark:border-slate-800">
        <div class="container mx-auto px-4 py-3 space-y-2">
            <a href="#home" class="block py-2 hover:text-blue-600 dark:hover:text-blue-400">Home</a>
            <a href="#features" class="block py-2 hover:text-blue-600 dark:hover:text-blue-400">Features</a>
            <a href="#mobile" class="block py-2 hover:text-blue-600 dark:hover:text-blue-400">Mobile App</a>
            <a href="#partners" class="block py-2 hover:text-blue-600 dark:hover:text-blue-400">Partners</a>
            <button class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors font-medium mt-2">
                Get Started
            </button>
        </div>
    </div>
</nav>
