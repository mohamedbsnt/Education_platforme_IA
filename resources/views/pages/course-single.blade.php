@extends('layouts.app')

@section('title', $product['title'] . ' - FAD Academy')

@section('content')
<div class="bg-gray-50 min-h-screen font-sans text-gray-900" x-data="{ activeTab: 'about', scrolled: false }" @scroll.window="scrolled = (window.pageYOffset > 500)">

    {{-- SECTION 1 : HERO BANNER --}}
    <div class="bg-white border-b border-gray-200 pt-8 pb-12 lg:pt-12 lg:pb-20">
        <div class="container mx-auto px-6">
            {{-- Breadcrumb --}}
            <nav class="flex mb-8 text-sm font-medium text-gray-500">
                <a href="{{ route('home') }}" class="hover:text-secondary transition-colors">Accueil</a>
                <span class="mx-2 text-gray-300">/</span>
                <a href="{{ route('products.index') }}" class="hover:text-secondary transition-colors">Browse</a>
                <span class="mx-2 text-gray-300">/</span>
                <span class="hover:text-secondary cursor-pointer">{{ $product['skills'][0] ?? 'Data Science' }}</span>
                <span class="mx-2 text-gray-300">/</span>
                <span class="text-gray-900 truncate font-semibold">{{ $product['title'] }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center relative">
                {{-- Logo Institution --}}
                <div class="absolute -top-12 left-0 lg:static lg:mb-6">
                    @if(isset($product['institution_logo']))
                    <img src="{{ $product['institution_logo'] }}" alt="{{ $product['institution_name'] }}" class="h-10 lg:h-12 object-contain filter grayscale hover:grayscale-0 transition-all duration-300">
                    @endif
                </div>
                <div>
                    @if(isset($product['badge']))
                    <span class="inline-block px-3 py-1 mb-4 text-xs font-bold uppercase tracking-wider text-white bg-secondary rounded shadow-sm">
                        {{ $product['badge'] }}
                    </span>
                    @endif

                    <h1 class="text-4xl lg:text-5xl font-extrabold text-gray-900 leading-tight mb-4">
                        {{ $product['title'] }}
                    </h1>

                    <p class="text-lg text-gray-600 mb-6 font-medium">
                        Cette formation fait partie du <span class="text-secondary font-bold cursor-pointer hover:underline">{{ $product['institution_name'] ?? 'FAD Academy' }} Specialization</span>
                    </p>

                    <div class="flex items-center gap-4 mb-8">
                        <img src="{{ $product['author_avatar'] }}" alt="{{ $product['author'] }}" class="w-10 h-10 rounded-full object-cover">
                        <p class="text-sm font-medium text-gray-700">Instructeur : <span class="font-bold underline cursor-pointer">{{ $product['author'] }}</span></p>
                    </div>

                    <div class="flex flex-wrap items-center gap-6 mb-4">
                        <a href="{{ route('course.learn', $product['slug']) }}" class="px-10 py-4 bg-brand-primary text-white font-black rounded-lg shadow-xl hover:shadow-2xl transform transition hover:-translate-y-1 active:translate-y-0 text-lg">
                            Enroll for Free
                        </a>
                        <a href="#" class="text-secondary font-bold hover:underline text-sm">
                            Financial aid available
                        </a>
                    </div>
                    <p class="text-sm text-gray-500 font-medium mb-8">
                        <span class="font-bold text-gray-900">{{ $product['enrolled_count'] ?? '10,000' }}</span> already enrolled
                    </p>

                    {{-- Stats Bar --}}
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 mt-12 pt-8 border-t border-gray-100">
                        @foreach($product['stats'] as $stat)
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-secondary">
                                @if($stat['icon'] === 'clock')
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                @elseif($stat['icon'] === 'star')
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @elseif($stat['icon'] === 'chart-bar')
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                                @elseif($stat['icon'] === 'globe')
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                                @endif
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 font-medium uppercase tracking-tighter">{{ $stat['label'] }}</p>
                                <p class="text-sm font-bold text-gray-900">{{ $stat['value'] }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="hidden lg:block relative">
                    {{-- Courbe bleue décorative style Coursera --}}
                    <div class="absolute -right-20 -top-20 w-[600px] h-[600px] opacity-10 pointer-events-none">
                        <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                            <path fill="#0284c7" d="M40,-68.2C53.3,-61,66.5,-52.3,73.5,-39.9C80.5,-27.5,81.4,-11.3,77.5,3.3C73.6,18,65,31.2,55.5,42.9C46.1,54.6,35.8,64.8,23.3,70.5C10.8,76.2,-4,77.3,-18.2,73.4C-32.4,69.5,-46.1,60.6,-56,49.2C-65.9,37.8,-71.9,23.9,-75,9.2C-78.1,-5.5,-78.2,-21,-72.3,-34.5C-66.3,-48.1,-54.3,-59.7,-40.8,-66.8C-27.3,-73.9,-13.7,-76.5,0.1,-76.7C13.9,-77,27.7,-75.4,40,-68.2Z" transform="translate(100 100)" />
                        </svg>
                    </div>
                    <div class="relative z-10 p-8">
                         <div class="bg-sky-50 rounded-full w-64 h-64 absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 opacity-50 blur-3xl"></div>
                         <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?q=80&w=800" alt="Concept" class="relative z-10 w-full rounded-2xl shadow-2xl skew-x-1 border-8 border-white">
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- SECTION 2 : STICKY MENU & WHAT YOU'LL LEARN --}}
    <div class="sticky top-[72px] bg-white border-b border-gray-200 z-40 transition-shadow" :class="scrolled ? 'shadow-md' : ''">
        <div class="container mx-auto px-6">
            <div class="flex gap-8 overflow-x-auto no-scrollbar">
                @foreach(['about' => 'À propos', 'syllabus' => 'Programme', 'instructor' => 'Formateur', 'reviews' => 'Avis', 'faq' => 'FAQ'] as $key => $label)
                <button @click="activeTab = '{{ $key }}'; document.getElementById('{{ $key }}').scrollIntoView({behavior: 'smooth', block: 'center'})" 
                        class="py-4 text-sm font-bold border-b-2 transition-all whitespace-nowrap"
                        :class="activeTab === '{{ $key }}' ? 'border-secondary text-secondary' : 'border-transparent text-gray-500 hover:text-gray-900'">
                    {{ $label }}
                </button>
                @endforeach
            </div>
        </div>
    </div>

    <div class="container mx-auto px-6 py-12 lg:py-16">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            
            {{-- Main Content Column --}}
            <div class="lg:col-span-2 space-y-16">
                
                {{-- Ce que vous allez apprendre --}}
                <div id="about" class="bg-white p-8 rounded-xl border border-gray-200 shadow-soft">
                    <h2 class="text-2xl font-bold text-gray-900 mb-8">Ce que vous allez apprendre</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($product['learnings'] as $learning)
                        <div class="flex items-start gap-3">
                            <span class="mt-1 w-5 h-5 rounded-full bg-green-100 text-green-600 flex items-center justify-center flex-shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                            </span>
                            <span class="text-gray-700 leading-relaxed">{{ $learning }}</span>
                        </div>
                        @endforeach
                    </div>

                    <div class="mt-10 pt-8 border-t border-gray-100">
                        <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-4">Compétences acquises</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach($product['skills'] as $skill)
                            <span class="px-3 py-1 bg-gray-100 text-gray-700 text-xs font-bold rounded-full border border-gray-200 uppercase tracking-tighter">{{ $skill }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- SECTION 3 : SYLLABUS / PROGRAMME --}}
                <div id="syllabus">
                    <div class="flex items-center justify-between mb-8">
                        <h2 class="text-2xl font-bold text-gray-900">Il y a {{ count($product['syllabus']) }} modules dans ce cours</h2>
                        <button class="text-secondary font-bold text-sm hover:underline">Tout développer</button>
                    </div>

                    <div class="space-y-4" x-data="{ selected: 0 }">
                        @foreach($product['syllabus'] as $index => $module)
                        <div class="border border-gray-200 rounded-xl bg-white overflow-hidden transition-all hover:border-blue-300">
                            <button @click="selected !== {{ $index }} ? selected = {{ $index }} : selected = null" 
                                    class="w-full flex items-center justify-between p-6 text-left focus:outline-none">
                                <div class="flex items-center gap-4">
                                    <span class="w-8 h-8 rounded-full bg-secondary/10 text-secondary flex items-center justify-center font-bold text-sm">
                                        {{ $index + 1 }}
                                    </span>
                                    <div>
                                        <h3 class="font-bold text-gray-900">{{ $module['title'] }}</h3>
                                        <p class="text-xs text-gray-500 font-medium">{{ $module['duration'] }} • {{ count($module['content']) }} leçons</p>
                                    </div>
                                </div>
                                <svg x-show="selected !== {{ $index }}" class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                <svg x-show="selected === {{ $index }}" class="w-5 h-5 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/></svg>
                            </button>
                            
                            <div class="max-h-0 transition-all duration-300 overflow-hidden" 
                                 :style="selected === {{ $index }} ? 'max-height: 500px' : ''">
                                <div class="px-6 pb-6 pt-2 border-t border-gray-50 flex flex-col gap-3 ml-12">
                                    @foreach($module['content'] as $content)
                                    <div class="flex items-center gap-3 group cursor-pointer">
                                        @if(str_contains($content, 'Quiz'))
                                        <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        @else
                                        <svg class="w-4 h-4 text-gray-400 group-hover:text-secondary transition-colors" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"/></svg>
                                        @endif
                                        <span class="text-sm font-medium text-gray-600 group-hover:text-gray-900">{{ $content }}</span>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- SECTION : BUILD YOUR SUBJECT MATTER EXPERTISE --}}
                <div class="bg-white p-8 lg:p-12 rounded-2xl border border-gray-100 shadow-sm flex flex-col lg:flex-row gap-12 items-center">
                    <div class="flex-1">
                        <h2 class="text-3xl font-bold text-gray-900 mb-6">Build your subject matter expertise</h2>
                        <p class="text-gray-600 mb-8 leading-relaxed">
                            Ce cours fait partie d'un programme complet conçu par des experts universitaires pour vous donner les clés du succès dans le monde de la donnée.
                        </p>
                        <ul class="space-y-4 font-medium text-gray-700">
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-brand-primary mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                <span>Apprenez des compétences recherchées auprès d'experts du milieu.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-brand-primary mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                <span>Maîtrisez un sujet ou un outil avec des projets pratiques.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-brand-primary mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                <span>Développez une compréhension profonde des concepts clés.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-brand-primary mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                <span>Obtenez un certificat de carrière de la part de l'institution.</span>
                            </li>
                        </ul>
                    </div>
                    <div class="lg:w-1/3">
                        <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=400" alt="Learning" class="rounded-2xl shadow-xl border-4 border-white rotate-1">
                    </div>
                </div>

                {{-- SECTION 4 : LE FORMATEUR --}}
                <div id="instructor" class="pt-16 border-t border-gray-200">
                    <h2 class="text-2xl font-bold text-gray-900 mb-8">Formateur</h2>
                    <div class="flex flex-col md:flex-row gap-8 items-start">
                        <div class="w-32 h-32 flex-shrink-0 relative">
                            <img src="{{ $product['author_avatar'] }}" alt="{{ $product['author'] }}" class="w-full h-full rounded-full object-cover border-4 border-white shadow-xl">
                            <div class="absolute bottom-1 right-1 w-8 h-8 bg-green-500 border-2 border-white rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $product['author'] }}</h3>
                            <p class="text-secondary font-bold text-sm mb-4 uppercase tracking-wider">Expert en Recherche Opérationnelle</p>
                            
                            <div class="flex flex-wrap gap-6 mb-6">
                                <div class="text-center md:text-left">
                                    <p class="text-lg font-bold text-gray-900">{{ $product['author_stats']['rating'] }}</p>
                                    <p class="text-xs text-gray-500 font-medium">Note formateur</p>
                                </div>
                                <div class="text-center md:text-left">
                                    <p class="text-lg font-bold text-gray-900">{{ $product['author_stats']['students'] }}</p>
                                    <p class="text-xs text-gray-500 font-medium">Étudiants</p>
                                </div>
                                <div class="text-center md:text-left">
                                    <p class="text-lg font-bold text-gray-900">{{ $product['author_stats']['courses'] }}</p>
                                    <p class="text-xs text-gray-500 font-medium">Cours créés</p>
                                </div>
                            </div>

                            <p class="text-gray-600 leading-relaxed mb-6">
                                {{ $product['author_bio'] }}
                            </p>

                            <div class="flex items-center gap-6">
                                <img src="https://upload.wikimedia.org/wikipedia/fr/4/4c/Logo_Polytechnique.png" alt="University Logo" class="h-12 opacity-50 grayscale hover:grayscale-0 hover:opacity-100 transition-all cursor-crosshair">
                                <button class="px-4 py-2 text-sm font-bold border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors text-gray-700">Voir le profil complet</button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SECTION 5 : AVIS & FAQ --}}
                <div id="reviews" class="pt-16 border-t border-gray-200">
                    <h2 class="text-2xl font-bold text-gray-900 mb-8">Avis des étudiants</h2>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
                        <div class="text-center md:text-left p-6 bg-white border border-gray-200 rounded-xl shadow-soft">
                            <p class="text-5xl font-extrabold text-secondary mb-2">{{ $product['rating_score'] }}</p>
                    <div class="mt-8 text-center">
                        <button class="text-secondary font-bold hover:underline">Voir les avis des étudiants</button>
                    </div>

                    {{-- SECTION : WHY PEOPLE CHOOSE FAD ACADEMY --}}
                    <div class="mt-20 pt-16 border-t border-gray-200">
                        <h2 class="text-3xl font-bold text-gray-900 mb-12 text-center font-serif">Pourquoi choisir FAD Academy pour votre carrière</h2>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                            @foreach([
                                ['Sarah L.', 'Data Analyst @ Google', 'Ce cours a été le tremplin dont j\'avais besoin pour mon changement de carrière.', 'https://randomuser.me/api/portraits/women/12.jpg'],
                                ['Marc A.', 'Developpeur Fullstack', 'La clarté des explications et le support de l\'IA intégrée font toute la différence.', 'https://randomuser.me/api/portraits/men/45.jpg'],
                                ['Sofia R.', 'Étudiante en Master', 'Le certificat de l\'institution a été un vrai plus sur mon CV.', 'https://randomuser.me/api/portraits/women/33.jpg']
                            ] as $testimonial)
                            <div class="flex flex-col items-center text-center group">
                                <img src="{{ $testimonial[3] }}" alt="{{ $testimonial[0] }}" class="w-20 h-20 rounded-full mb-6 object-cover border-4 border-white shadow-lg group-hover:scale-110 transition-transform">
                                <p class="font-bold text-gray-900 text-lg">{{ $testimonial[0] }}</p>
                                <p class="text-xs text-sky-600 font-bold uppercase tracking-widest mb-4">{{ $testimonial[1] }}</p>
                                <p class="text-gray-600 italic leading-relaxed">"{{ $testimonial[2] }}"</p>
                            </div>
                            @endforeach
                        </div>
                    </div>
                            <p class="text-sm text-gray-500 font-bold uppercase tracking-widest">{{ $product['rating_count'] }} avis</p>
                        </div>
                        <div class="md:col-span-3 space-y-3">
                            @foreach([['label' => '5★', 'w' => '70%', 'c' => '84'], ['label' => '4★', 'w' => '20%', 'c' => '24'], ['label' => '3★', 'w' => '5%', 'c' => '6'], ['label' => '2★', 'w' => '3%', 'c' => '4'], ['label' => '1★', 'w' => '2%', 'c' => '2']] as $bar)
                            <div class="flex items-center gap-4">
                                <span class="w-8 text-sm font-bold text-gray-400">{{ $bar['label'] }}</span>
                                <div class="flex-1 h-3 bg-gray-100 rounded-full overflow-hidden border border-gray-200">
                                    <div class="h-full bg-secondary shadow-inner" style="width: {{ $bar['w'] }}"></div>
                                </div>
                                <span class="w-8 text-sm text-gray-400 font-medium">{{ $bar['w'] }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
                        @foreach($product['reviews_list'] as $review)
                        <div class="p-6 bg-white border border-gray-200 rounded-xl shadow-soft hover:shadow-lg transition-shadow">
                            <div class="flex text-secondary mb-4">
                                @for($i=0; $i<$review['rating']; $i++)
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @endfor
                            <div class="mt-8 text-center">
                        <button class="text-secondary font-bold hover:underline">Voir les {{ $product['rating_count'] }} avis</button>
                    </div>

                    {{-- SECTION : WHY PEOPLE CHOOSE FAD ACADEMY --}}
                    <div class="mt-20 pt-16 border-t border-gray-200">
                        <h2 class="text-3xl font-bold text-gray-900 mb-12 text-center">Pourquoi choisir FAD Academy pour votre carrière</h2>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                            @foreach([
                                ['Sarah L.', 'Data Analyst @ Google', 'Ce cours a été le tremplin dont j\'avais besoin pour mon changement de carrière. Les projets pratiques sont incroyablement pertinents.', 'https://randomuser.me/api/portraits/women/12.jpg'],
                                ['Marc A.', 'Developpeur Fullstack', 'La clarté des explications et le support de l\'IA intégrée font toute la différence. Je me sens enfin maître de SQL.', 'https://randomuser.me/api/portraits/men/45.jpg'],
                                ['Sofia R.', 'Étudiante en Master', 'Le certificat de l\'institution a été un vrai plus sur mon CV. J\'ai décroché mon stage de rêve grâce à ces compétences.', 'https://randomuser.me/api/portraits/women/33.jpg']
                            ] as $testimonial)
                            <div class="flex flex-col items-center text-center p-6 grayscale hover:grayscale-0 transition-all duration-500">
                                <img src="{{ $testimonial[3] }}" alt="{{ $testimonial[0] }}" class="w-16 h-16 rounded-full mb-4 object-cover border-2 border-white shadow-md">
                                <p class="font-bold text-gray-900">{{ $testimonial[0] }}</p>
                                <p class="text-xs text-gray-500 mb-4">{{ $testimonial[1] }}</p>
                                <p class="text-sm text-gray-600 italic">"{{ $testimonial[2] }}"</p>
                            </div>
                            @endforeach
                        </div>
                    </div>
                            <p class="text-gray-700 italic mb-6 leading-relaxed">"{{ $review['quote'] }}"</p>
                            <div class="flex items-center gap-3 border-t border-gray-100 pt-4">
                                <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center font-bold text-xs text-secondary">{{ substr($review['name'], 0, 1) }}</div>
                                <p class="text-sm font-bold text-gray-900">{{ $review['name'] }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div id="faq" class="pt-16 border-t border-gray-200">
                        <h2 class="text-2xl font-bold text-gray-900 mb-8">Questions fréquentes</h2>
                        <div class="space-y-4" x-data="{ openFaq: null }">
                            @foreach($product['faq'] as $index => $item)
                            <div class="border border-gray-200 rounded-xl bg-white transition-all hover:border-gray-300">
                                <button @click="openFaq !== {{ $index }} ? openFaq = {{ $index }} : openFaq = null" 
                                        class="w-full flex items-center justify-between p-6 text-left focus:outline-none">
                                    <span class="font-bold text-gray-900">{{ $item['q'] }}</span>
                                    <svg x-show="openFaq !== {{ $index }}" class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                    <svg x-show="openFaq === {{ $index }}" class="w-5 h-5 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/></svg>
                                </button>
                                <div x-show="openFaq === {{ $index }}" 
                                     x-transition:enter="transition ease-out duration-200"
                                     x-transition:enter-start="opacity-0 transform -translate-y-2"
                                     x-transition:enter-end="opacity-100 transform translate-y-0"
                                     class="px-6 pb-6 pt-0 text-gray-600 leading-relaxed border-t border-gray-50 bg-gray-50/30">
                                    {{ $item['a'] }}
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>

            {{-- Sidebar Column (Sticky Buy Box on Desktop) --}}
            <div class="hidden lg:block lg:col-span-1">
                <div class="sticky top-28 space-y-6">
                    <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-2xl overflow-hidden group">
                        <div class="mb-6 rounded-xl overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?q=80&w=400" alt="Preview" class="w-full h-44 object-cover transform group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="flex items-baseline gap-2 mb-2 px-2">
                            <span class="text-4xl font-extrabold text-gray-900">{{ $product['price'] }}</span>
                            <span class="text-gray-400 line-through text-lg">99 €</span>
                        </div>
                        <p class="text-xs text-orange-600 font-black uppercase tracking-widest mb-6 px-2">Plus que 2 jours à ce prix !</p>
                        
                        <div class="space-y-3">
                            <a href="{{ route('course.learn', $product['slug']) }}" class="w-full py-4 px-6 bg-brand-primary text-white font-black rounded-xl shadow-lg hover:shadow-xl transition-all transform hover:-translate-y-1 active:translate-y-0 uppercase tracking-wide text-center">
                                Commencer le cours
                            </a>
                            <button class="w-full py-4 px-6 bg-white text-gray-900 font-bold rounded-xl border-2 border-gray-100 hover:border-gray-200 hover:bg-gray-50 transition-all flex items-center justify-center gap-2">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                Liste de souhaits
                            </button>
                        </div>

                        <div class="mt-8 space-y-4 px-2">
                            <h4 class="text-xs font-black text-gray-400 uppercase tracking-widest">Ce cours comprend :</h4>
                            <div class="flex items-center gap-3 text-sm text-gray-700">
                                <svg class="w-4 h-4 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                <span>8 heures de vidéo à la demande</span>
                            </div>
                            <div class="flex items-center gap-3 text-sm text-gray-700">
                                <svg class="w-4 h-4 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                <span>12 ressources téléchargeables</span>
                            </div>
                            <div class="flex items-center gap-3 text-sm text-gray-700">
                                <svg class="w-4 h-4 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                <span>Accès sur mobiles et TV</span>
                            </div>
                            <div class="flex items-center gap-3 text-sm text-gray-700">
                                <svg class="w-4 h-4 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.989-2.386l-.548-.547z"/></svg>
                                <span>Accès illimité à vie</span>
                            </div>
                        </div>

                        <div class="mt-8 pt-8 border-t border-gray-100 flex items-center justify-between">
                            <span class="text-xs font-bold text-gray-400 uppercase tracking-tighter">Partager le cours</span>
                            <div class="flex gap-2">
                                @foreach(['fb', 'tw', 'ln'] as $social)
                                <button class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-secondary hover:text-white transition-all">
                                    <span class="text-[10px] uppercase font-black">{{ $social }}</span>
                                </button>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-[#172554] to-secondary p-8 rounded-2xl text-white shadow-xl relative overflow-hidden group">
                        <div class="absolute -right-8 -top-8 w-32 h-32 bg-white/10 rounded-full blur-2xl group-hover:bg-white/20 transition-all"></div>
                        <h4 class="text-xl font-black mb-4 relative">FAD For Business</h4>
                        <p class="text-sm font-medium text-white/80 mb-6 relative">Offrez ce cours à l'ensemble de vos équipes à un tarif préférentiel.</p>
                        <button class="w-full py-3 bg-white text-secondary font-black rounded-lg hover:bg-secondary hover:text-white transition-all shadow-lg">En savoir plus</button>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>

<style>
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    [x-cloak] { display: none !important; }
</style>
@endsection
