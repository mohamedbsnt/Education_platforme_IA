<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js" defer></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'E-Commerce Platform')</title>
    <meta name="description" content="@yield('description', 'Plateforme e-commerce moderne et performante')">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('images/favicon.png') }}">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    {{-- DÉTAIL 2 : Chargement des styles de Livewire. --}}
    {{-- Doit être dans le <head> pour éviter les "sauts" d'affichage (FOUC ). --}}
    @livewireStyles
    
    <!-- Styles compilés -->
    <link href="{{ mix('css/app.css' ) }}" rel="stylesheet">
    
    <!-- Styles additionnels des vues enfants -->
    @stack('styles')
    
</head>

<body class="antialiased text-gray-900 bg-gray-50">
    
    <!-- Navigation principale avec dropdowns -->
    @include('partials.navbar')
    
    <!-- Conteneur Flex avec Alpine.js pour la gestion du tiroir mobile -->
    <div x-data="{ chatOpen: false, isScrolled: false }" 
         @scroll.window="isScrolled = (window.pageYOffset > 10)"
         class="relative flex min-h-screen transition-all duration-500"
         :class="isScrolled ? 'pt-14' : 'pt-20'">
        
        <!-- Contenu Principal de la Page -->
        <main class="flex-1 overflow-y-auto">
            @yield('content')
        </main>

        <!-- Panneau Latéral / Tiroir (Mobile & Desktop Toggle) -->
        <aside id="chatbot-sidebar" 
               class="fixed lg:sticky right-0 w-80 bg-white border-l shadow-2xl transition-all duration-500 z-40 flex flex-col shrink-0"
               :class="[
                    chatOpen ? 'translate-x-0 opacity-100' : 'translate-x-full lg:translate-x-full opacity-0 lg:w-0 lg:border-none',
                    isScrolled ? 'top-14 h-[calc(100vh-56px)]' : 'top-20 h-[calc(100vh-80px)]'
               ]"
               x-cloak>
            
            @livewire('chatbot')
            
            <!-- Bouton de fermeture (Mobile & Desktop) -->
            <button @click="chatOpen = false" 
                    class="absolute top-4 left-4 text-gray-400 hover:text-gray-900 transition-all active:scale-95 group"
                    title="Fermer le chat">
                <svg class="w-6 h-6 transition-transform group-hover:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </aside>

        <!-- Overlay pour le mobile (Visible uniquement quand le tiroir est ouvert sur petit écran) -->
        <div x-show="chatOpen" 
             x-transition:opacity
             @click="chatOpen = false" 
             class="fixed inset-0 bg-black/20 backdrop-blur-sm z-30 lg:hidden"
             x-cloak></div>

        <!-- Bouton flottant UNIFIÉ (Visible quand le chat est fermé) -->
        <button x-show="!chatOpen"
                @click="chatOpen = true" 
                x-transition:scale
                class="fixed bottom-6 right-6 bg-blue-600 text-white p-4 rounded-full shadow-2xl z-50 hover:bg-blue-700 transition-all hover:scale-110 active:scale-90 flex items-center justify-center group"
                title="Ouvrir l'assistant IA">
            <svg class="w-6 h-6 transition-transform group-hover:rotate-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
            </svg>
        </button>
    </div>

    <!-- Pied de page -->
    @include('partials.footer')
    
    @livewireScripts
    <!-- Scripts JavaScript compilés -->
    <script src="{{ mix('js/app.js') }}"></script>
    
    <!-- Script global pour gérer les onglets et dropdowns -->
    <script>
        // Fonction principale pour basculer les sections et dropdowns
        function toggleDropdown(id) {
            const targetPanel = document.getElementById(id);
            
            // Fermer tous les autres dropdowns
            document.querySelectorAll('.dropdown-panel').forEach(panel => {
                if (panel.id !== id) {
                    panel.classList.add('hidden');
                }
            });
            
            // Basculer l'affichage du dropdown cible
            if (targetPanel) {
                targetPanel.classList.toggle('hidden');
            }
        }
        
        // Fonction pour gérer le menu mobile
        function toggleMobileMenu() {
            const mobileMenu = document.getElementById('mobile-menu');
            if (mobileMenu) {
                mobileMenu.classList.toggle('hidden');
            }
        }
        
        // Initialisation au chargement de la page
        document.addEventListener('DOMContentLoaded', function() {
            // Aucune section n'est activée par défaut, les dropdowns sont cachés.
            
            // Gestion du bouton menu mobile
            const mobileMenuBtn = document.getElementById('mobile-menu-btn');
            if (mobileMenuBtn) {
                mobileMenuBtn.addEventListener('click', toggleMobileMenu);
            }
            
            // Fermer les dropdowns quand on clique ailleurs
            document.addEventListener('click', function(event) {
                const isTabButton = event.target.closest('button[onclick^="toggleDropdown"]');
                const isDropdown = event.target.closest('.dropdown-panel');
                
                if (!isTabButton && !isDropdown) {
                    document.querySelectorAll('.dropdown-panel').forEach(panel => {
                        panel.classList.add('hidden');
                    });
                }
            });
            
            // Animation d'apparition pour les cartes hover
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('opacity-100', 'translate-y-0');
                        entry.target.classList.remove('opacity-0', 'translate-y-4');
                    }
                });
            }, observerOptions);
            
            // Observer les éléments avec animation
            document.querySelectorAll('.card-hover').forEach(element => {
                observer.observe(element);
                element.classList.add('opacity-0', 'translate-y-4', 'transition-all', 'duration-700');
            });
        });
    </script>
    
    <!-- Scripts additionnels des vues enfants (déjà correct) -->
    @stack('scripts')

</body>
</html>
