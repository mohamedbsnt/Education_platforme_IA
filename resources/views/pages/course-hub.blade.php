@extends('layouts.app')

@section('title', $hub['title'] . ' – FAD Academy Learning')
@section('description', $hub['description'])

@push('styles')
<style>
.font-serif { font-family: 'Playfair Display', serif; }
.hide-scroll { scrollbar-width: none; -ms-overflow-style: none; }
.hide-scroll::-webkit-scrollbar { display: none; }
.module-thumb { transition: transform 0.3s ease, box-shadow 0.3s ease; }
.module-thumb:hover { transform: scale(1.03); box-shadow: 0 8px 30px rgba(0,0,0,0.18); }
</style>
@endpush

@section('content')

{{-- =====================================================================
     1. HERO HEADER
===================================================================== --}}
<div class="relative overflow-hidden" style="background: linear-gradient(135deg, {{ $hub['color_from'] }} 0%, {{ $hub['color_to'] }} 100%);">
    <div class="absolute inset-0 opacity-10">
        <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
            <defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="white" stroke-width="0.5"/></pattern></defs>
            <rect width="100" height="100" fill="url(#grid)"/>
        </svg>
    </div>

    <div class="relative max-w-7xl mx-auto px-6 py-16 lg:py-24">
        <div class="flex flex-col lg:flex-row items-center gap-12">

            {{-- Texte gauche --}}
            <div class="lg:w-3/5 text-white">
                {{-- Fil d'Ariane --}}
                <nav class="flex items-center gap-2 text-sm text-white/70 mb-6">
                    <a href="{{ route('home') }}" class="hover:text-white transition-colors">Accueil</a>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    <span>Learning Courses</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    <span class="text-white font-semibold">{{ $hub['title'] }}</span>
                </nav>

                <h1 class="text-4xl lg:text-6xl font-extrabold leading-tight mb-6 font-serif">
                    {{ $hub['headline'] }}
                </h1>
                <p class="text-lg text-white/80 leading-relaxed mb-8 max-w-2xl">
                    {{ $hub['description'] }}
                </p>

                {{-- Tags de compétences --}}
                <div class="flex flex-wrap gap-2 mb-8">
                    @foreach($hub['skills'] as $skill)
                    <span class="px-3 py-1.5 bg-white/20 backdrop-blur-sm text-white text-sm font-semibold rounded-full border border-white/30">{{ $skill }}</span>
                    @endforeach
                </div>

                {{-- Stats rapides --}}
                <div class="flex flex-wrap gap-8">
                    <div><div class="text-3xl font-black">{{ $hub['stats']['learners'] }}</div><div class="text-sm text-white/70">Apprenants actifs</div></div>
                    <div><div class="text-3xl font-black">{{ $hub['stats']['courses'] }}</div><div class="text-sm text-white/70">Cours disponibles</div></div>
                    <div><div class="text-3xl font-black">{{ $hub['stats']['hours'] }}</div><div class="text-sm text-white/70">Heures de contenu</div></div>
                </div>
            </div>

            {{-- Illustration droite --}}
            <div class="lg:w-2/5 flex justify-center">
                <div class="relative">
                    <div class="absolute inset-0 bg-white/10 rounded-[2.5rem] rotate-3"></div>
                    <img src="{{ $hub['hero_image'] }}" alt="{{ $hub['title'] }}" class="relative w-full max-w-sm rounded-[2.5rem] shadow-2xl border-4 border-white/30 object-cover aspect-[4/3]" loading="lazy">
                    {{-- Badge flottant --}}
                    <div class="absolute -bottom-4 -left-4 bg-white text-gray-900 px-4 py-2 rounded-2xl shadow-xl font-bold text-sm flex items-center gap-2">
                        <span class="text-yellow-500">⭐</span> {{ $hub['rating'] }} · {{ $hub['reviews'] }} avis
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- =====================================================================
     CORPS DE LA PAGE
===================================================================== --}}
<div class="max-w-7xl mx-auto px-6 py-12" x-data="{ level: 'all' }">

    {{-- =====================================================================
         2. SÉLECTEUR DE NIVEAU
    ===================================================================== --}}
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mb-12 pb-8 border-b border-gray-100">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Filtrez par niveau</h2>
            <p class="text-gray-500 text-sm">{{ count($hub['paths']) + count($hub['courses']) }} ressources disponibles</p>
        </div>
        <div class="flex gap-2 bg-gray-100 p-1.5 rounded-2xl">
            <button @click="level = 'all'"
                    :class="level === 'all' ? 'bg-white shadow text-gray-900 font-bold' : 'text-gray-500 hover:text-gray-700'"
                    class="px-5 py-2 rounded-xl text-sm transition-all">
                Tous
            </button>
            <button @click="level = 'beginner'"
                    :class="level === 'beginner' ? 'bg-white shadow text-emerald-700 font-bold' : 'text-gray-500 hover:text-gray-700'"
                    class="px-5 py-2 rounded-xl text-sm transition-all">
                🟢 Débutant
            </button>
            <button @click="level = 'intermediate'"
                    :class="level === 'intermediate' ? 'bg-white shadow text-amber-700 font-bold' : 'text-gray-500 hover:text-gray-700'"
                    class="px-5 py-2 rounded-xl text-sm transition-all">
                🟡 Intermédiaire
            </button>
            <button @click="level = 'advanced'"
                    :class="level === 'advanced' ? 'bg-white shadow text-red-700 font-bold' : 'text-gray-500 hover:text-gray-700'"
                    class="px-5 py-2 rounded-xl text-sm transition-all">
                🔴 Avancé
            </button>
        </div>
    </div>

    {{-- =====================================================================
         3. PARCOURS SPÉCIALISÉS (Bundles avec mini-carrousel)
    ===================================================================== --}}
    <section class="mb-16">
        <div class="flex items-center gap-3 mb-8">
            <div class="w-1 h-8 rounded-full" style="background: {{ $hub['color_from'] }}"></div>
            <h2 class="text-3xl font-extrabold text-gray-900 font-serif">Parcours Recommandés</h2>
        </div>

        <div class="space-y-8">
            @foreach($hub['paths'] as $path)
            <div x-show="level === 'all' || level === '{{ $path['level_key'] }}'"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-3"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="bg-white border border-gray-200 rounded-3xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden">

                <div class="flex flex-col xl:flex-row">

                    {{-- Infos globales (gauche) --}}
                    <div class="xl:w-[38%] p-8 flex flex-col justify-between border-b xl:border-b-0 xl:border-r border-gray-100">
                        <div>
                            <div class="flex items-center gap-2 mb-4">
                                <span class="px-2.5 py-1 text-xs font-bold rounded-full
                                    @if($path['badge'] === 'Bestseller') bg-amber-100 text-amber-700
                                    @elseif($path['badge'] === 'Nouveau') bg-brand-primary/10 text-brand-primary
                                    @else bg-emerald-100 text-emerald-700 @endif">
                                    {{ $path['badge_icon'] }} {{ $path['badge'] }}
                                </span>
                                <span class="text-xs font-semibold px-2.5 py-1 rounded-full
                                    @if($path['level'] === '🟢 Débutant') bg-emerald-50 text-emerald-700
                                    @elseif($path['level'] === '🟡 Intermédiaire') bg-amber-50 text-amber-700
                                    @else bg-red-50 text-red-700 @endif">
                                    {{ $path['level'] }}
                                </span>
                            </div>

                            <h3 class="text-xl font-bold text-gray-900 leading-tight mb-3">{{ $path['title'] }}</h3>
                            <p class="text-sm text-gray-500 leading-relaxed mb-4">{{ $path['description'] }}</p>

                            <div class="flex items-center gap-1 mb-2">
                                @for($s = 0; $s < 5; $s++)
                                <svg class="w-4 h-4 {{ $s < floor($path['rating']) ? 'text-yellow-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @endfor
                                <span class="text-sm font-bold text-gray-800 ml-1">{{ $path['rating'] }}</span>
                                <span class="text-sm text-gray-500">({{ $path['reviews'] }} avis)</span>
                            </div>

                            <div class="flex items-center gap-4 text-xs text-gray-500 mb-6">
                                <span>👨‍🏫 {{ $path['author'] }}</span>
                                <span>⏱ {{ $path['duration'] }}</span>
                                <span>🎬 {{ count($path['modules']) }} modules</span>
                            </div>
                        </div>

                        <div class="flex flex-col gap-3">
                            <a href="{{ route('products.index') }}" class="flex items-center justify-center gap-2 px-6 py-3 font-bold text-white rounded-xl transition-all hover:-translate-y-0.5 hover:shadow-lg" style="background: {{ $hub['color_from'] }}">
                                S'inscrire — {{ $path['price'] }}
                            </a>
                            <button class="px-6 py-2.5 font-semibold text-gray-700 border border-gray-200 rounded-xl hover:border-gray-400 transition-colors text-sm">
                                Voir les détails
                            </button>
                        </div>
                    </div>

                    {{-- Mini-carrousel modules (droite) --}}
                    <div class="xl:w-[62%] p-6 xl:p-8">
                        <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-4">Modules inclus dans ce parcours</p>
                        <div class="flex gap-4 overflow-x-auto pb-3 hide-scroll">
                            @foreach($path['modules'] as $i => $module)
                            <div class="module-thumb min-w-[195px] max-w-[195px] flex-shrink-0 cursor-pointer group">
                                <div class="relative h-28 bg-gray-900 rounded-xl overflow-hidden mb-3">
                                    <img src="{{ $module['thumb'] }}" alt="{{ $module['title'] }}" class="w-full h-full object-cover opacity-70 group-hover:opacity-90 transition-opacity">
                                    {{-- durée --}}
                                    <span class="absolute bottom-2 right-2 bg-black/80 text-white text-[10px] font-bold px-1.5 py-0.5 rounded">{{ $module['duration'] }}</span>
                                    {{-- Icône Play --}}
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <div class="w-10 h-10 bg-white/90 rounded-full flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                                            <svg class="w-5 h-5 ml-0.5" fill="currentColor" viewBox="0 0 20 20" style="color: {{ $hub['color_from'] }}"><path d="M4 4l12 6-12 6z"/></svg>
                                        </div>
                                    </div>
                                </div>
                                <p class="text-xs font-bold mb-1" style="color: {{ $hub['color_from'] }}">Module {{ $i+1 }}</p>
                                <p class="text-sm font-semibold text-gray-900 leading-snug">{{ $module['title'] }}</p>
                            </div>
                            @endforeach

                            {{-- Card "Voir tout" --}}
                            <div class="min-w-[130px] flex-shrink-0 flex items-center justify-center">
                                <div class="text-center p-4 rounded-xl border-2 border-dashed border-gray-200 hover:border-brand-primary cursor-pointer group transition-colors">
                                    <div class="w-10 h-10 rounded-full bg-gray-100 group-hover:bg-brand-primary/10 flex items-center justify-center mx-auto mb-2 transition-colors">
                                        <svg class="w-5 h-5 text-gray-400 group-hover:text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </div>
                                    <p class="text-xs font-bold text-gray-500 group-hover:text-brand-primary">Voir tout</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    {{-- =====================================================================
         4. COURS INDIVIDUELS À LA CARTE
    ===================================================================== --}}
    <section class="mb-16">
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center gap-3">
                <div class="w-1 h-8 rounded-full bg-amber-400"></div>
                <div>
                    <h2 class="text-3xl font-extrabold text-gray-900 font-serif">Ciblez une compétence</h2>
                    <p class="text-gray-500 text-sm">Cours individuels, sans abonnement</p>
                </div>
            </div>
            <a href="{{ route('products.index') }}" class="hidden sm:flex items-center gap-1 text-sm font-bold text-brand-primary hover:text-primary-hover transition-colors">
                Voir tout
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($hub['courses'] as $course)
            <a href="{{ isset($course['link']) ? route('product.show', $course['link']) : '#' }}"
               x-show="level === 'all' || level === '{{ $course['level_key'] }}'"
               x-transition:enter="transition ease-out duration-300"
               x-transition:enter-start="opacity-0 translate-y-3"
               x-transition:enter-end="opacity-100 translate-y-0"
               class="group bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden block">

                {{-- Thumbnail --}}
                <div class="relative h-40 overflow-hidden bg-gray-900">
                    <img src="{{ $course['thumb'] }}" alt="{{ $course['title'] }}" class="w-full h-full object-cover opacity-75 group-hover:opacity-90 group-hover:scale-105 transition-all duration-500">
                    <span class="absolute bottom-2 right-2 bg-black/80 text-white text-[10px] font-bold px-1.5 py-0.5 rounded">{{ $course['duration'] }}</span>
                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                        <div class="w-12 h-12 bg-white/90 rounded-full flex items-center justify-center shadow-xl">
                            <svg class="w-5 h-5 ml-0.5 text-brand-primary" fill="currentColor" viewBox="0 0 20 20"><path d="M4 4l12 6-12 6z"/></svg>
                        </div>
                    </div>
                    {{-- Badge niveau --}}
                    <span class="absolute top-2 left-2 text-xs font-bold px-2 py-0.5 rounded-full
                        @if($course['level_key'] === 'beginner') bg-emerald-500 text-white
                        @elseif($course['level_key'] === 'intermediate') bg-amber-500 text-white
                        @else bg-red-500 text-white @endif">
                        {{ $course['level'] }}
                    </span>
                </div>

                {{-- Infos --}}
                <div class="p-5">
                    <h3 class="font-bold text-gray-900 leading-snug mb-2 group-hover:text-brand-primary transition-colors line-clamp-2 h-10">{{ $course['title'] }}</h3>
                    <p class="text-xs text-gray-500 mb-3">Par {{ $course['author'] }}</p>
                    <div class="flex items-center gap-1 mb-4">
                        <span class="text-yellow-400 text-sm">⭐</span>
                        <span class="text-sm font-bold text-gray-800">{{ $course['rating'] }}</span>
                        <span class="text-xs text-gray-500">({{ $course['reviews'] }})</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="font-black text-lg {{ $course['price'] === 'Gratuit' ? 'text-emerald-600' : 'text-brand-primary' }}">{{ $course['price'] }}</span>
                        <div class="px-3 py-1.5 text-xs font-bold text-white rounded-lg transition-all hover:opacity-90 flex items-center" style="background: {{ $hub['color_from'] }}">
                            S'inscrire
                        </div>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </section>

    {{-- =====================================================================
         5. RESSOURCES ANNEXES (Cross-selling)
    ===================================================================== --}}
    <section class="mb-16 bg-gradient-to-br from-sky-50 to-blue-50 rounded-3xl p-8 border border-sky-100">
        <div class="flex items-center gap-3 mb-8">
            <div class="w-1 h-8 rounded-full bg-brand-primary"></div>
            <div>
                <h2 class="text-2xl font-extrabold text-gray-900 font-serif">Boîte à outils de l'apprenant</h2>
                <p class="text-gray-500 text-sm">Ressources complémentaires pour accélérer votre progression</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($hub['resources'] as $resource)
            <div class="group bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300 cursor-pointer flex gap-4">
                <div class="flex-shrink-0 w-12 h-12 rounded-xl flex items-center justify-center text-2xl" style="background: {{ $hub['color_from'] }}20">
                    {{ $resource['icon'] }}
                </div>
                <div class="flex-1 min-w-0">
                    <span class="text-xs font-bold uppercase tracking-wider text-gray-400">{{ $resource['type'] }}</span>
                    <h3 class="font-bold text-gray-900 leading-snug mt-1 mb-2 group-hover:text-brand-primary transition-colors">{{ $resource['title'] }}</h3>
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-sm {{ $resource['price'] === 'Gratuit' ? 'text-emerald-600' : 'text-brand-primary' }}">{{ $resource['price'] }}</span>
                        <button class="text-xs text-brand-primary font-bold hover:underline">Télécharger →</button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    {{-- =====================================================================
         6. TÉMOIGNAGES
    ===================================================================== --}}
    <section class="mb-8">
        <div class="flex items-center gap-3 mb-8">
            <div class="w-1 h-8 rounded-full bg-purple-500"></div>
            <h2 class="text-2xl font-extrabold text-gray-900 font-serif">Ils ont décroché leur poste</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($hub['testimonials'] as $t)
            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center gap-1 mb-4">
                    @for($s = 0; $s < 5; $s++)<svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>@endfor
                </div>
                <p class="text-sm leading-relaxed text-gray-600 italic mb-6">"{{ $t['quote'] }}"</p>
                <div class="flex items-center gap-3">
                    <img src="{{ $t['avatar'] }}" alt="{{ $t['name'] }}" class="w-10 h-10 rounded-full object-cover border-2 border-gray-100">
                    <div>
                        <p class="font-bold text-gray-900 text-sm">{{ $t['name'] }}</p>
                        <p class="text-xs text-gray-500">{{ $t['role'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>

</div>

@endsection
