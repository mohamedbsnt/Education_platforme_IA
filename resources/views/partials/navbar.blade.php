<style>
    .nav-transition { transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
    .nav-scrolled { background: rgba(255, 255, 255, 0.85) !important; backdrop-filter: blur(12px) !important; height: 3.5rem !important; border-bottom: 1px solid rgba(0, 0, 0, 0.05) !important; box-shadow: 0 4px 30px rgba(0, 0, 0, 0.03) !important; }
</style>

<nav x-data="{ isScrolled: false }" 
     @scroll.window="isScrolled = (window.pageYOffset > 10)"
     :class="isScrolled ? 'nav-scrolled' : ''"
     class="sticky top-0 z-50 h-20 bg-white border-b border-gray-100 shadow-sm nav-transition">
    <div class="container h-full px-6 mx-auto">
        <div class="flex items-center justify-between h-full">

            <!-- Logo -->
            <div class="flex items-center flex-shrink-0 h-full">
                <a href="{{ url('/') }}" class="flex items-center">
                    <span class="text-2xl font-black text-slate-800 tracking-tighter">FAD<span class="text-blue-600">Academy</span></span>
                </a>
            </div>

            <!-- Menu principal (Desktop) -->
            <div class="items-center hidden h-full space-x-8 lg:flex">
                

                <!-- Boutique (NOUVEAU) -->
                <div class="relative flex items-center h-full">
                    <button onclick="toggleDropdown('store')"
                            id="btn-store"
                            class="flex items-center h-full px-2 space-x-1 font-medium text-gray-700 transition-colors duration-200 nav-btn hover:text-secondary hover:border-secondary focus:outline-none">
                        <span>Store</span>
                        <svg class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                </div>

                <!-- Learning Courses -->
                <div class="relative flex items-center h-full">
                    <button onclick="toggleDropdown('courses')"
                            id="btn-courses"
                            class="flex items-center h-full px-2 space-x-1 font-medium text-gray-700 transition-colors duration-200 nav-btn hover:text-secondary hover:border-secondary focus:outline-none">
                        <span>Learning Courses</span>
                        <svg class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                </div>

                <!-- Degrees -->
                <div class="relative flex items-center h-full">
                    <button onclick="toggleDropdown('degrees')"
                            id="btn-degrees"
                            class="flex items-center h-full px-2 space-x-1 font-medium text-gray-700 transition-colors duration-200 nav-btn hover:text-secondary hover:border-secondary focus:outline-none">
                        <span>Degrees</span>
                        <svg class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                </div>

                <!-- Ressources -->
                <div class="relative flex items-center h-full">
                    <button onclick="toggleDropdown('resources')"
                            id="btn-resources"
                            class="flex items-center h-full px-2 space-x-1 font-medium text-gray-700 transition-colors duration-200 nav-btn hover:text-secondary hover:border-secondary focus:outline-none">
                        <span>Ressources</span>
                        <svg class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                </div>

                <!-- Tarifs -->
                <a href="#pricing-section"
                   class="flex items-center h-full px-2 font-medium text-gray-700 transition-colors duration-200 hover:text-secondary hover:border-secondary">
                    Tarifs
                </a>
            </div>

            <!-- Actions utilisateur -->
            <div class="items-center hidden space-x-4 lg:flex">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 group px-4 py-2 rounded-xl hover:bg-slate-50 transition-all font-medium text-slate-700">
                    <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-all shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                    <span>Mon Espace</span>
                </a>
                <a href="{{ route('dashboard') }}" class="btn-primary flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    Dashboard
                </a>
            </div>

            <!-- Bouton menu mobile -->
            <div class="flex items-center lg:hidden">
                <button id="mobile-menu-btn" class="p-2 text-gray-700 hover:text-gray-900 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Contenu des Dropdowns -->
        @include('partials.dropdown_content')

        <!-- Menu Mobile -->
        <div id="mobile-menu" class="absolute left-0 right-0 z-40 hidden bg-white border-t border-gray-100 shadow-lg top-16 lg:hidden">
            <div class="flex flex-col p-4 space-y-4">
                <a href="{{ url('/products') }}" class="block font-medium text-gray-700 hover:text-secondary">Store</a>
                <button onclick="toggleDropdown('courses')" class="block w-full font-medium text-left text-gray-700 hover:text-secondary">
                    Learning Courses</button>
                <button onclick="toggleDropdown('degrees')" class="block w-full font-medium text-left text-gray-700 hover:text-secondary">Degrees</button>
                <button onclick="toggleDropdown('resources')" class="block w-full font-medium text-left text-gray-700 hover:text-secondary">Ressources</button>
                <a href="#pricing-section" class="block font-medium text-gray-700 hover:text-secondary">Tarifs</a>
                <hr class="border-gray-200">
                <a href="{{ route('login') }}" class="block font-medium text-gray-700 hover:text-gray-900">Se connecter</a>
                <a href="{{ route('register') }}" class="inline-block w-full text-center btn-primary">Commencer</a>
            </div>
        </div>
    </div>
</nav>
