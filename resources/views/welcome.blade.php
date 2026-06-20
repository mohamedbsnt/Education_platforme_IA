@extends('layouts.app')

@section('title', 'FAD Academy – Apprenez sans limites, Créez sans frontières')
@section('description', 'Découvrez des milliers de ressources éducatives, de modèles techniques et de cours créés par des experts. De la maternelle à l\'expertise professionnelle.')

@section('content')
<style>
.font-serif  { font-family: 'Playfair Display', serif; }
.typewriter-cursor::after { content: '|'; animation: blink 0.8s step-end infinite; }
@keyframes blink { 50% { opacity: 0; } }
.hide-scroll { scrollbar-width: none; -ms-overflow-style: none; }
.hide-scroll::-webkit-scrollbar { display: none; }
.card-hover:hover { transform: translateY(-6px); }
.profile-card { transition: all 0.35s cubic-bezier(0.4,0,0.2,1); }
</style>

<div class="mx-auto">

    {{-- =========================================================
         1. HERO SECTION
    ========================================================= --}}
    <div class="flex flex-col lg:flex-row items-center gap-12 mx-6 mb-20 bg-gradient-to-r from-sky-50 to-blue-50 p-10 md:p-16 rounded-[3rem] shadow-sm border border-sky-100">

        {{-- Texte --}}
        <div class="flex flex-col justify-center lg:w-1/2">
            <div class="inline-flex items-center px-4 py-2 mb-6 space-x-2 text-sm font-bold text-sky-700 bg-sky-100/80 rounded-full w-max backdrop-blur-sm">
                <span class="flex w-2 h-2 rounded-full bg-brand-primary animate-pulse"></span>
                <span>FAD Academy Marketplace</span>
            </div>

            <h1 class="mb-6 text-5xl font-extrabold leading-tight text-gray-900 lg:text-6xl font-serif">
                Maîtrisez<br>
                <span class="text-brand-primary italic typewriter-cursor" id="typewriter-text">le Machine Learning</span>
            </h1>

            <p class="mb-10 text-xl leading-relaxed text-gray-600">
                Des formations de pointe, des ressources téléchargeables et une communauté d'experts pour propulser votre carrière. De la maternelle à l'expertise.
            </p>

            {{-- 2 CTAs --}}
            <div class="flex flex-col sm:flex-row gap-4 mb-8">
                <a href="{{ route('products.index') }}" class="inline-flex justify-center items-center gap-2 px-7 py-4 text-base font-bold text-white rounded-2xl bg-brand-primary hover:bg-primary-hover hover:-translate-y-1 transition-all shadow-lg shadow-sky-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    Explorer les Parcours
                </a>
                <a href="{{ route('products.index') }}" class="inline-flex justify-center items-center gap-2 px-7 py-4 text-base font-bold text-brand-primary rounded-2xl border-2 border-brand-primary hover:bg-brand-primary hover:text-white hover:-translate-y-1 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    Découvrir la Boutique
                </a>
            </div>

            {{-- Smart Search Bar --}}
            <div class="relative w-full max-w-xl">
                <input id="smart-search" type="text" class="w-full py-4 pl-12 pr-4 bg-white border border-gray-200 shadow-sm rounded-2xl focus:ring-4 focus:ring-sky-100 focus:border-brand-primary transition-all text-gray-800" placeholder="">
                <svg class="w-5 h-5 text-gray-400 absolute left-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
        </div>

        {{-- Image --}}
        <div class="lg:w-1/2 relative w-full">
            <div class="absolute inset-0 bg-brand-primary/10 rounded-[3rem] transform rotate-3 scale-105 transition-transform hover:rotate-6"></div>
            <img
                src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=2071"
                alt="Apprentissage Universel"
                class="w-full h-96 lg:h-[520px] object-cover rounded-[3rem] shadow-2xl border-[12px] border-white relative z-10"
                loading="lazy"
            >
            {{-- Badge flottant --}}
            <div class="absolute bottom-10 -left-6 z-20 bg-white p-4 rounded-2xl shadow-2xl flex items-center gap-4 border border-gray-100">
                <div class="bg-yellow-100 p-3 rounded-full text-yellow-600">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                </div>
                <div>
                    <p class="text-sm font-bold text-gray-900">+10 000 Ressources</p>
                    <p class="text-xs text-gray-500">Créées par des experts</p>
                </div>
            </div>
        </div>
    </div>

    {{-- =========================================================
         2. BARRE DE CONFIANCE
    ========================================================= --}}
    <div class="mx-6 mb-20 py-8 px-10 bg-white rounded-2xl border border-gray-100 shadow-sm">
        <p class="text-center text-xs font-bold uppercase tracking-widest text-gray-400 mb-6">Ils apprennent et recrutent chez nous</p>
        <div class="flex items-center justify-center gap-10 flex-wrap opacity-40 grayscale hover:opacity-70 hover:grayscale-0 transition-all duration-500">
            <img src="https://upload.wikimedia.org/wikipedia/commons/4/44/Microsoft_logo.svg" alt="Microsoft" class="h-6">
            <img src="https://upload.wikimedia.org/wikipedia/commons/2/2f/Google_2015_logo.svg" alt="Google" class="h-6">
            <img src="https://upload.wikimedia.org/wikipedia/commons/a/a9/Amazon_logo.svg" alt="Amazon" class="h-5">
            <img src="https://upload.wikimedia.org/wikipedia/commons/0/08/Netflix_2015_logo.svg" alt="Netflix" class="h-5">
            <img src="https://upload.wikimedia.org/wikipedia/commons/5/51/IBM_logo.svg" alt="IBM" class="h-5">
        </div>
    </div>

    {{-- =========================================================
         3. SÉLECTEUR DE PROFIL DYNAMIQUE (Alpine.js)
    ========================================================= --}}
    <section class="py-16 px-6 bg-white" x-data="{ tab: 'students' }">
        <div class="max-w-7xl mx-auto">

            {{-- Header --}}
            <div class="text-center mb-12">
                <span class="px-3 py-1 bg-brand-primary/10 text-brand-primary text-[10px] font-bold uppercase tracking-widest rounded-full mb-4 inline-block">Catalogue Personnalisé</span>
                <h2 class="text-4xl font-extrabold text-gray-900 font-serif mb-4">
                    Des ressources adaptées à <span class="text-brand-primary italic">votre profil</span>
                </h2>
                <p class="text-gray-500 text-lg max-w-2xl mx-auto">Sélectionnez votre niveau pour découvrir les ressources les plus pertinentes pour vous.</p>

                {{-- Switch Tabs --}}
                <div class="mt-8 inline-flex items-center bg-sky-50 rounded-2xl p-1.5 gap-1 shadow-inner border border-sky-100">
                    <button @click="tab = 'kids'"
                            :class="tab === 'kids' ? 'bg-white text-brand-primary shadow-md scale-105' : 'text-gray-500 hover:text-brand-primary'"
                            class="px-5 py-2.5 rounded-xl font-bold text-sm transition-all duration-300">
                        👧 Kids & Parents
                    </button>
                    <button @click="tab = 'students'"
                            :class="tab === 'students' ? 'bg-white text-brand-primary shadow-md scale-105' : 'text-gray-500 hover:text-brand-primary'"
                            class="px-5 py-2.5 rounded-xl font-bold text-sm transition-all duration-300">
                        🎓 Étudiants
                    </button>
                    <button @click="tab = 'pros'"
                            :class="tab === 'pros' ? 'bg-white text-brand-primary shadow-md scale-105' : 'text-gray-500 hover:text-brand-primary'"
                            class="px-5 py-2.5 rounded-xl font-bold text-sm transition-all duration-300">
                        💼 Pros & Tech
                    </button>
                </div>
            </div>

            {{-- KIDS --}}
            <div x-show="tab === 'kids'"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-end="opacity-0"
                 class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach([['🎨','Kit Coloriages Montessori','FAD Kids Teacher','Gratuit','rose'],['🔢','Flashcards Maths CP','École Maternelle Plus','3.99 €','rose'],['📖','Cahier d\'Éveil Sensoriel','Studio Créatif','5.99 €','rose'],['🎵','Chansons & Comptines','FAD Petits Chanteurs','2.99 €','rose']] as [$icon,$title,$author,$price,$color])
                <div class="profile-card group bg-rose-50 rounded-3xl p-6 border border-rose-100 hover:shadow-xl hover:-translate-y-2 cursor-pointer">
                    <div class="h-36 rounded-2xl mb-4 bg-white border-2 border-dashed border-rose-200 flex items-center justify-center text-5xl group-hover:border-rose-300 transition-colors">{{ $icon }}</div>
                    <h3 class="font-bold text-gray-900 mb-1 group-hover:text-rose-500 transition-colors">{{ $title }}</h3>
                    <p class="text-xs text-gray-500 mb-4">Par {{ $author }}</p>
                    <div class="flex justify-between items-center">
                        <span class="font-black text-rose-500 text-lg">{{ $price }}</span>
                        <button class="p-2 bg-white rounded-full text-rose-400 shadow-sm hover:bg-rose-100 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        </button>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- ÉTUDIANTS --}}
            <div x-show="tab === 'students'"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-end="opacity-0"
                 class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach([['📚','Fiches de Révision Bac','Academic Masters','4.99 €'],['🧪','Méthodo Dissertation','Prépa Excellence','7.99 €'],['📐','Annales Mathématiques','Prof Dupont','3.49 €'],['🎓','Guide Grandes Écoles','Orientation Pro','12.99 €']] as [$icon,$title,$author,$price])
                <div class="profile-card group bg-sky-50 rounded-3xl p-6 border border-sky-100 hover:shadow-xl hover:-translate-y-2 cursor-pointer">
                    <div class="h-36 rounded-2xl mb-4 bg-white border-2 border-dashed border-sky-200 flex items-center justify-center text-5xl group-hover:border-sky-300 transition-colors">{{ $icon }}</div>
                    <h3 class="font-bold text-gray-900 mb-1 group-hover:text-brand-primary transition-colors">{{ $title }}</h3>
                    <p class="text-xs text-gray-500 mb-4">Par {{ $author }}</p>
                    <div class="flex justify-between items-center">
                        <span class="font-black text-brand-primary text-lg">{{ $price }}</span>
                        <button class="p-2 bg-white rounded-full text-brand-primary shadow-sm hover:bg-sky-100 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        </button>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- PROS --}}
            <div x-show="tab === 'pros'"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-end="opacity-0"
                 class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach([['💻','Laravel E-commerce API','Dev Academy','49.00 €'],['🤖','NLP & Transformers Guide','AI Research Lab','34.99 €'],['📊','Dashboard Data Science','Dataviz Studio','27.00 €'],['🔐','Cybersécurité Bootcamp','CyberPro Training','59.99 €']] as [$icon,$title,$author,$price])
                <div class="profile-card group bg-[#0f172a] text-white rounded-3xl p-6 border border-gray-800 hover:shadow-2xl hover:shadow-indigo-900/30 hover:-translate-y-2 cursor-pointer">
                    <div class="h-36 rounded-2xl mb-4 bg-gray-900 border border-gray-700 flex items-center justify-center text-5xl group-hover:border-gray-600 transition-colors">{{ $icon }}</div>
                    <span class="px-2 py-0.5 text-[10px] font-bold tracking-wider uppercase text-brand-primary bg-sky-900/40 rounded mb-2 inline-block">Tech</span>
                    <h3 class="font-bold mb-1 group-hover:text-secondary transition-colors">{{ $title }}</h3>
                    <p class="text-xs text-gray-400 mb-4">Par {{ $author }}</p>
                    <div class="flex justify-between items-center">
                        <span class="font-black text-secondary text-lg">{{ $price }}</span>
                        <button class="p-2 bg-gray-800 rounded-full text-secondary shadow-sm hover:bg-gray-700 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        </button>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Voir tout --}}
            <div class="text-center mt-10">
                <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl border border-brand-primary text-brand-primary font-bold hover:bg-brand-primary hover:text-white transition-all text-sm">
                    Voir tout le catalogue
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
        </div>
    </section>

    {{-- =========================================================
         4. CRÉATEURS À LA UNE
    ========================================================= --}}
    <section class="py-20 px-6 bg-gradient-to-b from-sky-50/50 to-white border-t border-sky-100">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12">
                <span class="px-3 py-1 bg-brand-primary/10 text-brand-primary text-[10px] font-bold uppercase tracking-widest rounded-full mb-4 inline-block">Communauté</span>
                <h2 class="text-4xl font-extrabold text-gray-900 font-serif mb-4">Nos Top Créateurs <span class="text-brand-primary italic">du Mois</span></h2>
                <p class="text-gray-500 max-w-xl mx-auto">Des experts passionnés qui partagent leur savoir et créent des ressources de qualité pour votre progression.</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6 mb-12">
                @foreach([
                    ['https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=200','Amina B.','Professeure des Écoles','⭐ 4.9','142 avis','bg-rose-100 text-rose-600'],
                    ['https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=200','Yassine K.','Senior Data Scientist','⭐ 4.8','98 avis','bg-sky-100 text-sky-600'],
                    ['https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=200','Sofia M.','Designer UX/UI','⭐ 5.0','76 avis','bg-purple-100 text-purple-600'],
                    ['https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=200','Karim D.','Expert Cybersécurité','⭐ 4.7','203 avis','bg-indigo-100 text-indigo-600'],
                    ['https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=200','Leila T.','Coach Académique','⭐ 4.9','115 avis','bg-emerald-100 text-emerald-600'],
                ] as [$img,$name,$role,$stars,$reviews,$badge])
                <div class="group flex flex-col items-center text-center p-6 bg-white rounded-3xl border border-gray-100 shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-300 cursor-pointer">
                    <div class="relative mb-4">
                        <img src="{{ $img }}" alt="{{ $name }}" class="w-20 h-20 rounded-full object-cover border-4 border-white shadow-lg group-hover:scale-110 transition-transform duration-300">
                        <div class="absolute -bottom-1 -right-1 w-6 h-6 bg-brand-primary rounded-full border-2 border-white flex items-center justify-center">
                            <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        </div>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-1">{{ $name }}</h3>
                    <p class="text-xs text-gray-500 mb-3">{{ $role }}</p>
                    <span class="text-xs px-3 py-1 rounded-full font-semibold {{ $badge }}">{{ $stars }} · {{ $reviews }}</span>
                </div>
                @endforeach
            </div>

            <div class="text-center">
                <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-brand-primary text-white font-bold rounded-2xl hover:bg-primary-hover hover:-translate-y-1 transition-all shadow-lg shadow-sky-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    Devenir Vendeur & Partager votre Expertise
                </a>
            </div>
        </div>
    </section>

    {{-- =========================================================
         5. L'EXPÉRIENCE FAD ACADEMY (Section Détaillée)
    ========================================================= --}}
    <section class="py-24 px-6 bg-slate-50 relative overflow-hidden">
        {{-- Décoration d'arrière-plan --}}
        <div class="absolute top-0 left-0 w-full h-full opacity-5 pointer-events-none">
            <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                <path d="M0 100 C 20 0 50 0 100 100 Z" fill="currentColor" class="text-brand-primary"></path>
            </svg>
        </div>

        <div class="max-w-7xl mx-auto relative z-10">
            <div class="text-center mb-20">
                <span class="px-4 py-1.5 bg-brand-primary text-white text-[10px] font-black uppercase tracking-[0.2em] rounded-full mb-6 inline-block shadow-lg shadow-sky-200">The Journey</span>
                <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 font-serif mb-6 leading-tight">
                    Votre Route vers <span class="text-brand-primary italic">l'Excellence</span>
                </h2>
                <p class="text-gray-500 text-lg max-w-2xl mx-auto">
                    Découvrez comment FAD Academy transforme votre curiosité en expertise reconnue à travers un parcours structuré et immersif.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 relative">
                {{-- Ligne de connexion (Desktop) --}}
                <div class="hidden lg:block absolute top-1/2 left-0 w-full h-0.5 bg-gradient-to-r from-transparent via-sky-200 to-transparent -translate-y-1/2 z-0"></div>

                @foreach([
                    [
                        'step' => '01',
                        'title' => 'Exploration Ciblée',
                        'desc' => 'Trouvez la perle rare parmi nos 5 pôles d\'expertise (Tech, Kids, Design...).',
                        'icon' => '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>',
                        'color' => 'bg-white text-sky-600',
                    ],
                    [
                        'step' => '02',
                        'title' => 'Apprentissage Immersif',
                        'desc' => 'Plongez dans notre Course Player interactif assisté par une IA pédagogique.',
                        'icon' => '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
                        'color' => 'bg-brand-primary text-white',
                    ],
                    [
                        'step' => '03',
                        'title' => 'Mise en Pratique',
                        'desc' => 'Appliquez vos acquis avec des templates pro et des projets du monde réel.',
                        'icon' => '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>',
                        'color' => 'bg-white text-emerald-600',
                    ],
                    [
                        'step' => '04',
                        'title' => 'Validation & Succès',
                        'desc' => 'Obtenez vos certificats et rejoignez notre réseau d\'experts certifiés.',
                        'icon' => '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>',
                        'color' => 'bg-slate-900 text-white',
                    ],
                ] as $item)
                <div class="relative z-10 flex flex-col items-center text-center p-8 bg-white rounded-[2.5rem] border border-gray-100 shadow-sm hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 group">
                    <div class="absolute -top-4 -right-4 w-12 h-12 flex items-center justify-center font-black text-xs text-gray-100 bg-white rounded-full border border-gray-100 shadow-inner group-hover:text-brand-primary transition-colors">
                        {{ $item['step'] }}
                    </div>
                    <div class="w-16 h-16 {{ $item['color'] }} rounded-2xl flex items-center justify-center mb-8 shadow-lg group-hover:scale-110 transition-transform">
                        {!! $item['icon'] !!}
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">{{ $item['title'] }}</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">{{ $item['desc'] }}</p>
                </div>
                @endforeach
            </div>

            <div class="mt-20 flex flex-col sm:flex-row items-center justify-center gap-6">
                <div class="flex -space-x-4">
                    @foreach(['44','12','33','45','22'] as $id)
                    <img src="https://randomuser.me/api/portraits/{{ $id % 2 == 0 ? 'men' : 'women' }}/{{ $id }}.jpg" class="w-12 h-12 rounded-full border-4 border-white shadow-md">
                    @endforeach
                </div>
                <p class="text-gray-600 font-medium">Rejoignez plus de <span class="text-brand-primary font-bold">12 000</span> passionnés déjà en route.</p>
            </div>
        </div>
    </section>

    {{-- =========================================================
         6. AVANTAGES PLATEFORME
    ========================================================= --}}
    <section class="py-24 px-6 bg-white border-t border-gray-100">
        <div class="mx-auto max-w-7xl">
            <div class="flex flex-col items-start justify-between mb-16 md:flex-row md:items-end">
                <div class="max-w-2xl">
                    <span class="px-3 py-1 bg-brand-primary/10 text-brand-primary text-[10px] font-bold uppercase tracking-widest rounded-full mb-4 inline-block">Notre Philosophie</span>
                    <h2 class="mb-4 font-serif text-5xl leading-tight text-gray-900">
                        Les Avantages de <span class="italic text-brand-primary">La Plateforme FAD</span>
                    </h2>
                    <p class="text-lg leading-relaxed text-gray-500">Notre mission : démocratiser l'accès au savoir et permettre à chacun de partager son expertise.</p>
                </div>
            </div>
            <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
                <div class="group card-hover bg-white p-10 rounded-[2.5rem] border border-gray-100 shadow-sm hover:shadow-2xl transition-all duration-500">
                    <div class="flex items-center justify-center w-16 h-16 mb-8 bg-emerald-50 rounded-2xl group-hover:bg-emerald-500 group-hover:text-white text-emerald-600 transition-colors duration-500">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <h3 class="mb-4 font-serif text-2xl font-bold">🚀 Apprentissage Immédiat</h3>
                    <p class="text-sm leading-relaxed text-gray-500">Accédez instantanément à vos ressources numériques après achat. Téléchargez, imprimez ou lisez en ligne à votre rythme.</p>
                </div>
                <div class="group card-hover bg-slate-900 p-10 rounded-[2.5rem] text-white shadow-xl transition-all duration-500">
                    <div class="flex items-center justify-center w-16 h-16 mb-8 bg-white/10 rounded-2xl group-hover:bg-secondary transition-colors duration-500">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <h3 class="mb-4 font-serif text-2xl font-bold">🤝 Créé par la Communauté</h3>
                    <p class="text-sm leading-relaxed text-gray-400">Soutenez des enseignants, développeurs et créateurs indépendants qui partagent leur véritable expertise du terrain.</p>
                </div>
                <div class="group card-hover bg-white p-10 rounded-[2.5rem] border border-gray-100 shadow-sm hover:shadow-2xl transition-all duration-500">
                    <div class="flex items-center justify-center w-16 h-16 mb-8 bg-brand-primary/10 rounded-2xl group-hover:bg-brand-primary group-hover:text-white text-brand-primary transition-colors duration-500">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="mb-4 font-serif text-2xl font-bold">♿ 100% Inclusif & Accessible</h3>
                    <p class="text-sm leading-relaxed text-gray-500">Text-to-speech, polices adaptées et formats FALC. Notre plateforme s'adapte à tous les profils cognitifs.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- =========================================================
         7. IA & NOUVELLES SOLUTIONS ÉDUCATIVES
    ========================================================= --}}
    <section class="py-24 px-6 bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto flex flex-col lg:flex-row items-center gap-16">
            {{-- Image / Illustration --}}
            <div class="lg:w-1/2 relative group">
                <div class="absolute -inset-4 bg-blue-100/50 rounded-[3rem] blur-2xl group-hover:scale-110 transition-transform duration-700"></div>
                <img src="{{ asset('images/ai-education.png') }}" alt="AI in Education" class="relative rounded-[3rem] shadow-2xl border-8 border-white group-hover:rotate-1 transition-all duration-500">
                {{-- Decorative floating tag --}}
                <div class="absolute -top-6 -right-6 bg-slate-900 text-white p-6 rounded-3xl shadow-2xl max-w-[200px] animate-bounce-slow">
                    <p class="text-xs font-black uppercase tracking-widest mb-2 text-blue-400">Innovation</p>
                    <p class="text-[10px] font-medium leading-relaxed opacity-80">Notre IA analyse votre rythme d'apprentissage pour personnaliser chaque leçon.</p>
                </div>
            </div>

            {{-- Texte --}}
            <div class="lg:w-1/2 space-y-8">
                <span class="px-3 py-1 bg-blue-600 text-white text-[10px] font-black uppercase tracking-[0.2em] rounded-full">New Era of Education</span>
                <h2 class="text-4xl md:text-5xl font-black text-slate-900 font-serif leading-tight">
                    L'Éducation Propulsée par <span class="blue-gradient-text italic">l'Intelligence Artificielle</span>
                </h2>
                <p class="text-lg text-slate-500 leading-relaxed">
                    FAD Academy ne se contente pas de délivrer du contenu. Nous utilisons des solutions d'IA avancées pour créer une expérience symbiotique entre l'apprenant et le savoir.
                </p>
                <div class="space-y-6">
                    @foreach([
                        ['🤖', 'Tuteur IA 24/7', 'Un assistant disponible à chaque leçon pour répondre à vos questions complexes.'],
                        ['📈', 'Parcours Adaptatif', 'Le catalogue s\'ajuste dynamiquement selon vos réussites et vos lacunes.'],
                        ['🖋️', 'Génération de Templates', 'Créez vos outils pédagogiques en un clic grâce à nos modèles génératifs.']
                    ] as [$emoji, $title, $desc])
                    <div class="flex gap-5 group cursor-default">
                        <div class="w-12 h-12 bg-slate-50 rounded-2xl flex items-center justify-center text-2xl group-hover:bg-blue-600 group-hover:scale-110 transition-all duration-300">
                            {{ $emoji }}
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-900 mb-1">{{ $title }}</h4>
                            <p class="text-sm text-slate-500">{{ $desc }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- =========================================================
         8. TÉMOIGNAGES & CITATIONS (Style Coursera)
    ========================================================= --}}
    <section class="py-24 px-6 bg-slate-50 border-y border-slate-100">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-black text-slate-900 font-serif mb-4">Pourquoi choisir <span class="text-blue-600">FAD Academy</span> ?</h2>
                <p class="text-slate-500 font-medium">Ils ont transformé leur carrière et partagent leur expérience.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach([
                    [
                        'quote' => "Grâce aux templates Pro de FAD Academy, j'ai pu lancer mon agence de data science en moins de 3 mois. L'accompagnement IA est révolutionnaire.",
                        'name' => 'Marc-André L.',
                        'role' => 'Freelance Data Analyst',
                        'img' => 'https://randomuser.me/api/portraits/men/32.jpg'
                    ],
                    [
                        'quote' => "Les ressources pour ma classe de CP sont d'une qualité rare. Mes élèves sont plus engagés et j'économise 5h de préparation par semaine.",
                        'name' => 'Élodie P.',
                        'role' => 'Institutrice Montessori',
                        'img' => 'https://randomuser.me/api/portraits/women/44.jpg'
                    ],
                    [
                        'quote' => "Le Dashboard d'apprentissage est le plus fluide que j'ai utilisé. On sent que chaque détail a été pensé pour la réussite de l'étudiant.",
                        'name' => 'Hassen B.',
                        'role' => 'Étudiant en Master IA',
                        'img' => 'https://randomuser.me/api/portraits/men/12.jpg'
                    ]
                ] as $item)
                <div class="bg-white p-10 rounded-[3rem] border border-slate-100 shadow-sm relative group hover:shadow-2xl transition-all duration-500">
                    <div class="text-blue-600 mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-4.765 2.627-4.765 5.617h4.765v10.232h-10.232zm-12.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.437.917-4.764 2.627-4.764 5.617h4.764v10.232h-9.996z"/></svg>
                    </div>
                    <p class="text-slate-600 italic leading-relaxed mb-8">"{{ $item['quote'] }}"</p>
                    <div class="flex items-center gap-4 border-t border-slate-50 pt-6">
                        <img src="{{ $item['img'] }}" class="w-12 h-12 rounded-full border-2 border-white shadow-md">
                        <div>
                            <h4 class="font-bold text-slate-900 text-sm">{{ $item['name'] }}</h4>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">{{ $item['role'] }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- =========================================================
         9. FAQ (Frequently Asked Questions)
    ========================================================= --}}
    <section class="py-24 px-6 bg-white shrink-0">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-16">
                <span class="px-3 py-1 bg-slate-100 text-slate-500 text-[10px] font-black uppercase tracking-widest rounded-full mb-4 inline-block">Questions Fréquentes</span>
                <h2 class="text-4xl font-black text-slate-900 font-serif leading-tight">Des réponses à <span class="italic text-blue-600">toutes vos questions</span></h2>
            </div>

            <div class="space-y-4" x-data="{ active: null }">
                @foreach([
                    ['Comment fonctionne le tuteur IA ?', 'Notre tuteur IA est intégré directement dans le lecteur vidéo. Il "écoute" la leçon en temps réel et peut répondre à toute question contextuelle sur le cours que vous suivez.'],
                    ['Quels formats de ressources sont disponibles ?', 'Vous trouverez des fiches PDF, des modèles Excel automatisés, des templates Canva modifiables et des guides interactifs.'],
                    ['Puis-je devenir vendeur sur la plateforme ?', 'Absolument ! Cliquez sur le bouton "Devenir Vendeur" en haut de page pour soumettre votre candidature et commencer à monétiser votre savoir.'],
                    ['Y a-t-il une limite de téléchargement ?', 'Non. Une fois une ressource achetée, elle vous appartient à vie et vous pouvez la télécharger autant de fois que nécessaire.'],
                    ['Les certificats sont-ils reconnus ?', 'Nos certificats prouvent l\'acquisition de compétences techniques réelles demandées par le marché, validées par nos experts du domaine.']
                ] as $index => [$q, $a])
                <div class="border border-slate-100 rounded-[2rem] overflow-hidden transition-all duration-300" :class="active === {{ $index }} ? 'shadow-xl border-blue-100' : ''">
                    <button @click="active = (active === {{ $index }} ? null : {{ $index }})" class="w-full p-8 text-left flex items-center justify-between group">
                        <span class="font-bold text-slate-900 group-hover:text-blue-600 transition-colors">{{ $q }}</span>
                        <svg class="w-6 h-6 transition-transform duration-300 text-slate-300 group-hover:text-blue-600" :class="active === {{ $index }} ? 'rotate-45 text-blue-600' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </button>
                    <div x-show="active === {{ $index }}" x-collapse x-cloak>
                        <div class="px-8 pb-8 text-slate-500 leading-relaxed text-sm">
                            {{ $a }}
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- =========================================================
         6. TARIFS
    ========================================================= --}}
    <section id="pricing-section" class="mx-6 px-8 py-20 mb-8 shadow-inner bg-gradient-to-br from-sky-50 to-blue-100 rounded-3xl">
        <div class="mb-12 text-center">
            <h2 class="mb-4 text-3xl font-extrabold text-gray-900 lg:text-4xl font-serif">Choisissez votre plan</h2>
            <div class="w-24 h-1.5 mb-6 mx-auto rounded-full bg-brand-primary"></div>
            <p class="max-w-2xl mx-auto text-lg text-gray-600">Démarrez gratuitement et montez en gamme selon vos besoins. Tous les plans incluent notre support premium.</p>
        </div>
        <div class="grid max-w-6xl gap-8 mx-auto md:grid-cols-3">
            {{-- Starter --}}
            <div class="p-8 bg-white border border-gray-100 shadow-sm rounded-2xl hover:shadow-md transition-shadow">
                <div class="mb-6 text-center">
                    <h3 class="mb-2 text-xl font-bold text-gray-900">Starter</h3>
                    <div class="text-4xl font-black text-gray-900">Gratuit</div>
                    <p class="mt-2 font-medium text-gray-500">Pour débuter</p>
                </div>
                <ul class="mb-8 space-y-4">
                    @foreach(["Jusqu'à 25 produits","1 intégration","Support email"] as $feature)
                    <li class="flex items-center text-gray-600">
                        <svg class="w-5 h-5 mr-3 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        {{ $feature }}
                    </li>
                    @endforeach
                </ul>
                <button class="w-full px-6 py-3 font-bold text-gray-700 bg-gray-100 rounded-xl hover:bg-gray-200 transition-colors">Commencer gratuitement</button>
            </div>
            {{-- Pro --}}
            <div class="relative z-10 p-8 bg-white border-2 border-brand-primary shadow-xl rounded-2xl lg:scale-105">
                <div class="absolute -top-4 left-1/2 -translate-x-1/2">
                    <span class="px-6 py-1.5 text-xs font-black uppercase tracking-widest text-white rounded-full bg-brand-primary shadow-lg">Plus populaire</span>
                </div>
                <div class="mb-6 text-center">
                    <h3 class="mb-2 text-xl font-bold text-gray-900">Pro</h3>
                    <div class="text-4xl font-black text-gray-900">29€<span class="text-lg font-normal text-gray-500">/mois</span></div>
                    <p class="mt-2 font-medium text-gray-500">Pour les entrepreneurs</p>
                </div>
                <ul class="mb-8 space-y-4">
                    @foreach(["Jusqu'à 2 500 produits","Intégrations illimitées","Support prioritaire","Automatisation avancée"] as $feature)
                    <li class="flex items-center font-medium text-gray-700">
                        <svg class="w-5 h-5 mr-3 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        {{ $feature }}
                    </li>
                    @endforeach
                </ul>
                <button class="w-full px-6 py-3 font-bold text-white bg-brand-primary rounded-xl hover:bg-primary-hover transition-colors shadow-lg shadow-sky-200">Essayer Pro</button>
            </div>
            {{-- Enterprise --}}
            <div class="p-8 bg-white border border-gray-100 shadow-sm rounded-2xl hover:shadow-md transition-shadow">
                <div class="mb-6 text-center">
                    <h3 class="mb-2 text-xl font-bold text-gray-900">Enterprise</h3>
                    <div class="text-4xl font-black text-gray-900">Sur mesure</div>
                    <p class="mt-2 font-medium text-gray-500">Pour les grandes organisations</p>
                </div>
                <ul class="mb-8 space-y-4">
                    @foreach(["Produits illimités","API dédiée","Support 24/7","Gestionnaire de compte"] as $feature)
                    <li class="flex items-center text-gray-600">
                        <svg class="w-5 h-5 mr-3 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        {{ $feature }}
                    </li>
                    @endforeach
                </ul>
                <button class="w-full px-6 py-3 font-bold text-gray-700 bg-gray-100 rounded-xl hover:bg-gray-200 transition-colors">Nous contacter</button>
            </div>
        </div>
    </section>

</div>
@endsection

@push('scripts')
<script>
// ── TYPEWRITER EFFECT ──
(function() {
    const phrases = ['le Machine Learning', 'la Cybersécurité', 'la Data Science', 'le Développement Web', 'la Gestion de Projet'];
    let i = 0, charIndex = 0, deleting = false;
    const el = document.getElementById('typewriter-text');
    if (!el) return;
    function type() {
        const current = phrases[i];
        if (!deleting) {
            el.textContent = current.substring(0, charIndex + 1);
            charIndex++;
            if (charIndex === current.length) { deleting = true; setTimeout(type, 2200); return; }
        } else {
            el.textContent = current.substring(0, charIndex - 1);
            charIndex--;
            if (charIndex === 0) { deleting = false; i = (i + 1) % phrases.length; setTimeout(type, 400); return; }
        }
        setTimeout(type, deleting ? 50 : 80);
    }
    setTimeout(type, 800);
})();

// ── SMART SEARCH PLACEHOLDER TYPEWRITER ──
(function() {
    const searches = ['Rechercher "Cahier de coloriage"...', 'Rechercher "Algorithme Python"...', 'Rechercher "Template Laravel"...', 'Rechercher "Fiches de révision Bac"...', 'Rechercher "NLP & Transformers"...'];
    let i = 0;
    const el = document.getElementById('smart-search');
    if (!el) return;
    function cycle() { el.setAttribute('placeholder', searches[i % searches.length]); i++; }
    cycle();
    setInterval(cycle, 3000);
})();

// ── SCROLL APPEAR ANIMATION ──
document.addEventListener('DOMContentLoaded', function() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('opacity-100', 'translate-y-0');
                entry.target.classList.remove('opacity-0', 'translate-y-8');
            }
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
    document.querySelectorAll('section').forEach(el => {
        el.classList.add('opacity-0', 'translate-y-8', 'transition-all', 'duration-700', 'ease-out');
        observer.observe(el);
    });
});
</script>
@endpush