@extends('layouts.app')

@section('title', 'Mon Espace Apprentissage - FAD Academy')

@section('content')
<style>
    .progress-ring { transition: stroke-dashoffset 0.35s; transform: rotate(-90deg); transform-origin: 50% 50%; }
    .glass-effect { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.2); }
</style>

<div class="min-h-screen bg-slate-50/50 pb-20">
    
    {{-- 1. HEADER / WELCOME BANNER --}}
    <header class="bg-white border-b border-slate-100 pt-12 pb-20 px-6 relative overflow-hidden">
        {{-- Decor --}}
        <div class="absolute top-0 right-0 w-1/2 h-full bg-blue-50/50 -skew-x-12 translate-x-24"></div>
        
        <div class="max-w-7xl mx-auto relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-end gap-8">
                <div>
                    <span class="text-[10px] font-black text-blue-500 uppercase tracking-[0.2em] mb-4 block">Espace Personnel</span>
                    <h1 class="text-4xl md:text-5xl font-black text-slate-900 mb-4 font-serif">Bon retour, <span class="blue-gradient-text italic">Apprenant !</span></h1>
                    <p class="text-slate-500 font-medium">Vous avez complété <span class="text-slate-900 font-bold">75%</span> de votre objectif hebdomadaire. Continuez comme ça !</p>
                </div>
                
                {{-- Quick Stats Row --}}
                <div class="flex gap-4">
                    @foreach([
                        ['Heures Apprises', $stats['hours_learned'], 'bg-blue-50 text-blue-600'],
                        ['Cours Terminés', $stats['courses_completed'], 'bg-emerald-50 text-emerald-600'],
                        ['Compétences', $stats['skills_acquired'], 'bg-purple-50 text-purple-600']
                    ] as [$label, $val, $style])
                    <div class="{{ $style }} p-4 rounded-2xl border border-white/50 shadow-sm min-w-[120px] text-center">
                        <p class="text-2xl font-black mb-1">{{ $val }}</p>
                        <p class="text-[10px] font-bold uppercase tracking-widest opacity-70">{{ $label }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </header>

    {{-- 2. DASHBOARD CONTENT GRID --}}
    <main class="max-w-7xl mx-auto px-6 -mt-10 relative z-20">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            {{-- LEFT COLUMN: MY COURSES --}}
            <div class="lg:col-span-2 space-y-8">
                
                {{-- Resume Learning (Hero Card) --}}
                @php $lastCourse = $enrolledCourses[0]; @endphp
                <div class="bg-slate-900 rounded-[2.5rem] p-8 md:p-10 text-white shadow-2xl shadow-blue-900/20 relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-1/3 h-full opacity-20 pointer-events-none group-hover:scale-110 transition-transform duration-700">
                        <img src="{{ $lastCourse['image'] }}" class="w-full h-full object-cover rounded-l-[5rem]">
                    </div>
                    
                    <div class="relative z-10 max-w-lg">
                        <span class="inline-block px-3 py-1 bg-blue-500/20 text-blue-400 text-[10px] font-black uppercase tracking-widest rounded-full mb-6 border border-blue-500/30">Reprendre maintenant</span>
                        <h2 class="text-3xl font-black mb-4 leading-tight font-serif">{{ $lastCourse['title'] }}</h2>
                        <p class="text-slate-400 mb-8 font-medium">Dernière leçon : "Modélisation des contraintes" · {{ $lastCourse['completed_count'] }}/{{ $lastCourse['lessons_count'] }} leçons</p>
                        
                        <div class="flex items-center gap-6 mb-8">
                            <div class="flex-1 h-2 bg-white/10 rounded-full overflow-hidden">
                                <div class="h-full bg-blue-500 rounded-full" style="width: {{ $lastCourse['progress'] }}%"></div>
                            </div>
                            <span class="text-sm font-black">{{ $lastCourse['progress'] }}%</span>
                        </div>
                        
                        <a href="{{ route('course.video', ['slug' => $lastCourse['slug'], 'lesson_id' => 9]) }}" class="inline-flex items-center gap-3 px-8 py-4 bg-blue-600 text-white rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-blue-500 transition-all shadow-xl shadow-blue-900/40">
                             Continuer le cours
                             <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </a>
                    </div>
                </div>

                {{-- All Enrolled Courses --}}
                <div class="space-y-6">
                    <div class="flex items-center justify-between">
                        <h3 class="text-2xl font-black text-slate-900 font-serif">Mes Formations</h3>
                        <a href="{{ route('course.hub', 'all') }}" class="text-xs font-black text-blue-600 uppercase tracking-widest hover:underline">Voir tout</a>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($enrolledCourses as $course)
                        <div class="bg-white rounded-[2rem] p-6 border border-slate-100 shadow-sm hover:shadow-xl transition-all group flex flex-col">
                            <div class="aspect-video rounded-2xl overflow-hidden mb-6 relative">
                                <img src="{{ $course['image'] }}" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                     <a href="{{ route('course.video', ['slug' => $course['slug'], 'lesson_id' => 1]) }}" class="bg-white text-slate-900 p-3 rounded-full shadow-xl"><svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168l4.2 2.8a1 1 0 010 1.664l-4.2 2.8A1 1 0 018 13.562V7.438a1 1 0 011.555-.832z"></path></svg></a>
                                </div>
                            </div>
                            <h4 class="font-bold text-slate-900 mb-2 truncate">{{ $course['title'] }}</h4>
                            <p class="text-xs text-slate-400 font-medium mb-6">Par {{ $course['instructor'] }}</p>
                            
                            <div class="mt-auto">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-[10px] font-black text-slate-400">{{ $course['completed_count'] }}/{{ $course['lessons_count'] }} leçons</span>
                                    <span class="text-[10px] font-black text-blue-600">{{ $course['progress'] }}%</span>
                                </div>
                                <div class="h-1.5 bg-slate-50 rounded-full overflow-hidden">
                                    <div class="h-full bg-blue-500 transition-all duration-1000" style="width: {{ $course['progress'] }}%"></div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- RIGHT COLUMN: RESOURCES & ACTIVITY --}}
            <div class="space-y-8">
                
                {{-- My Tools & Templates --}}
                <div class="bg-white rounded-[2.5rem] p-8 border border-slate-100 shadow-sm">
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="text-xl font-black text-slate-900 font-serif">Mes Outils</h3>
                        <svg class="w-5 h-5 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    </div>
                    
                    <div class="space-y-4">
                        @foreach($myTools as $tool)
                        <div class="flex items-center gap-4 p-4 rounded-2xl hover:bg-slate-50 transition-colors group cursor-pointer border border-transparent hover:border-slate-100">
                            <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-all">
                                @if($tool['icon'] == 'chart-bar')
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2zm7 0V9a2 2 0 00-2-2h-2a2 2 0 00-2 2v10a2 2 0 002 2h2a2 2 0 002-2z"></path></svg>
                                @else
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path></svg>
                                @endif
                            </div>
                            <div class="flex-1">
                                <h4 class="text-sm font-bold text-slate-900 mb-1">{{ $tool['title'] }}</h4>
                                <p class="text-[10px] text-slate-400 font-medium tracking-wide">{{ $tool['type'] }} · {{ $tool['date'] }}</p>
                            </div>
                            <button class="p-2 text-slate-300 hover:text-blue-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                            </button>
                        </div>
                        @endforeach
                    </div>
                    
                    <a href="{{ route('store.templates-tools') }}" class="mt-8 w-full py-4 border-2 border-dashed border-slate-200 rounded-2xl flex items-center justify-center gap-2 text-xs font-black text-slate-400 hover:border-blue-300 hover:text-blue-500 transition-all tracking-widest uppercase">
                        Explorer le Store
                    </a>
                </div>

                {{-- Smart Tutor Recommendation --}}
                <div class="bg-gradient-to-br from-blue-600 to-blue-800 rounded-[2.5rem] p-8 text-white shadow-xl relative overflow-hidden">
                    <div class="absolute -bottom-6 -right-6 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
                    <div class="relative z-10">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-3 h-3 bg-blue-400 rounded-full animate-pulse shadow-[0_0_10px_rgba(96,165,250,0.8)]"></div>
                            <span class="text-[10px] font-black uppercase tracking-widest text-blue-200">Recommandé par l'IA</span>
                        </div>
                        <h3 class="text-lg font-black mb-4 font-serif leading-tight">Prêt à passer au niveau supérieur ?</h3>
                        <p class="text-blue-100 text-sm mb-6 leading-relaxed">Basé sur vos progrès en Programmation Linéaire, le cours <span class="font-bold underline">"Advanced Optimization with Python"</span> pourrait vous intéresser.</p>
                        <button class="px-6 py-3 bg-white text-blue-600 rounded-xl font-black text-[10px] uppercase tracking-widest shadow-lg hover:scale-105 transition-transform">En savoir plus</button>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

@endsection
