@extends('layouts.app')

@section('title', $course['lesson']['title'] . ' - FAD Academy')

@section('content')
<div class="bg-gradient-to-br from-[#0a192f] via-[#112240] to-[#0a192f] h-[calc(100vh-64px)] overflow-hidden flex" x-data="{ sidebarOpen: true, activeTab: 'about', loading: false, isCompleted: false, openModules: [0] }">
    
    <!-- 1. SYLLABUS SIDEBAR (LEFT) - Modular -->
    <aside class="w-80 bg-[#0a192f]/40 backdrop-blur-xl border-r border-blue-500/10 flex flex-col shrink-0 transition-all duration-500 ease-in-out relative z-20" 
           :class="sidebarOpen ? 'translate-x-0 overflow-visible' : '-translate-x-full lg:w-0 lg:opacity-0 overflow-hidden'">
        
        <div class="p-6 border-b border-white/5 bg-blue-900/10">
            <h3 class="text-[10px] font-black text-blue-400 uppercase tracking-[0.3em] mb-2 opacity-80">PROGRÈS GLOBAL</h3>
            <div class="flex items-center justify-between mb-1">
                <span class="text-white font-bold text-xs truncate">{{ $course['title'] }}</span>
                <span class="text-blue-400 text-xs font-black">45%</span>
            </div>
            <div class="w-full bg-blue-900/40 h-1 rounded-full overflow-hidden">
                <div class="bg-gradient-to-r from-blue-500 to-indigo-500 h-full w-[45%] rounded-full"></div>
            </div>
        </div>
        
        <div class="flex-1 overflow-y-auto custom-scrollbar">
            <!-- Simulated Modular Grouping -->
            <div class="divide-y divide-white/5">
                @php 
                    $modules = [
                        ['title' => 'Module 1 : Fondamentaux', 'lessons' => array_slice($course['sidebar'], 0, 3)],
                        ['title' => 'Module 2 : Pratique avancée', 'lessons' => array_slice($course['sidebar'], 3)]
                    ];
                @endphp

                @foreach($modules as $mIndex => $module)
                <div class="flex flex-col">
                    <button @click="openModules.includes({{ $mIndex }}) ? openModules = openModules.filter(i => i !== {{ $mIndex }}) : openModules.push({{ $mIndex }})" 
                            class="flex items-center justify-between px-6 py-4 bg-white/5 hover:bg-white/10 transition-all text-left group">
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest group-hover:text-blue-400 transition-colors">{{ $module['title'] }}</span>
                        <svg class="w-3 h-3 text-slate-500 transition-transform duration-300" :class="openModules.includes({{ $mIndex }}) ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>
                    </button>

                    <div x-show="openModules.includes({{ $mIndex }})" x-collapse>
                        @foreach($module['lessons'] as $sLesson)
                        <a href="{{ route('course.video', ['slug' => $course['slug'], 'lesson_id' => $sLesson['id']]) }}" 
                           @click="loading = true"
                           class="flex items-start gap-4 px-8 py-3.5 transition-all group relative
                           {{ isset($sLesson['current']) && $sLesson['current'] ? 'bg-blue-600/10' : 'hover:bg-white/5' }}">
                            
                            @if(isset($sLesson['current']) && $sLesson['current'])
                                <div class="absolute left-0 top-0 bottom-0 w-1 bg-blue-500 shadow-[0_0_12px_rgba(59,130,246,0.8)]"></div>
                            @endif

                            <div class="mt-0.5 flex-shrink-0 w-5 h-5 rounded-md flex items-center justify-center text-[9px] font-bold transition-all
                                {{ isset($sLesson['completed']) && $sLesson['completed'] ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : 
                                   (isset($sLesson['current']) && $sLesson['current'] ? 'bg-blue-500 text-white' : 'bg-slate-800 text-slate-500 border border-white/5') }}">
                                @if(isset($sLesson['completed']) && $sLesson['completed']) 
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                @elseif(isset($sLesson['current']) && $sLesson['current'])
                                    <div class="flex gap-0.5 items-end h-2.5">
                                        <div class="w-0.5 bg-white equalizer-bar" style="animation-delay: 0.1s"></div>
                                        <div class="w-0.5 bg-white equalizer-bar" style="animation-delay: 0.3s"></div>
                                        <div class="w-0.5 bg-white equalizer-bar" style="animation-delay: 0.2s"></div>
                                    </div>
                                @else 
                                    {{ $loop->iteration }} 
                                @endif
                            </div>

                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-bold leading-tight {{ isset($sLesson['current']) && $sLesson['current'] ? 'text-white' : 'text-slate-400 group-hover:text-slate-200' }}">
                                    {{ $sLesson['title'] }}
                                </p>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Sidebar Toggle -->
        <button @click="sidebarOpen = !sidebarOpen" 
                class="absolute -right-4 top-1/2 -translate-y-1/2 w-8 h-20 bg-blue-600 text-white rounded-r-xl flex items-center justify-center shadow-2xl z-50 hover:bg-blue-500 transition-all border border-blue-400/20">
            <svg class="w-4 h-4 transition-transform duration-300" :class="sidebarOpen ? 'rotate-0' : 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"></path>
            </svg>
        </button>
    </aside>

    <!-- 2. MAIN CONTENT AREA -->
    <main class="flex-1 flex flex-col overflow-hidden relative">
        <!-- Floating AI Action Button -->
        <button @click="chatOpen = true" 
                class="absolute bottom-6 right-6 p-4 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-2xl shadow-2xl z-50 hover:scale-110 active:scale-90 transition-all border border-white/20 group animate-bounce-subtle">
            <div class="flex items-center gap-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                <span class="text-xs font-black uppercase tracking-widest hidden group-hover:block transition-all">Smart Tutor</span>
            </div>
        </button>

        <!-- Video Header -->
        <div class="h-16 px-8 flex items-center justify-between border-b border-white/5 bg-[#0a192f]/20 backdrop-blur-md sticky top-0 z-30">
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-2">
                    <span class="text-xs font-black text-blue-500 uppercase tracking-widest">Leçon</span>
                    <span class="text-xs font-bold text-slate-300 truncate max-w-md">{{ $course['lesson']['title'] }}</span>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <button @click="isCompleted = !isCompleted" 
                        class="px-5 py-2.5 rounded-xl text-xs font-black transition-all border flex items-center gap-2"
                        :class="isCompleted ? 'bg-emerald-500/20 text-emerald-400 border-emerald-500/30' : 'bg-white text-black hover:bg-slate-200 border-white'">
                    <template x-if="isCompleted">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                    </template>
                    <span x-text="isCompleted ? 'Complété' : 'Terminer la leçon'"></span>
                </button>
            </div>
        </div>

        <!-- Video Player -->
        <div class="flex-1 overflow-y-auto custom-scrollbar p-8">
            <div class="max-w-6xl mx-auto space-y-8">
                
                <!-- Player Container with Skeleton Overlay -->
                <div class="relative group rounded-3xl overflow-hidden bg-black aspect-video shadow-[0_20px_50px_rgba(0,0,0,0.5)] border border-white/5" x-init="setTimeout(() => loading = false, 1500)">
                    <!-- Skeleton Loader -->
                    <div x-show="loading" 
                         class="absolute inset-0 bg-[#0a192f] z-40 flex items-center justify-center animate-pulse">
                        <div class="flex flex-col items-center gap-4">
                            <div class="w-20 h-20 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center">
                                <div class="w-8 h-8 rounded-full border-2 border-t-blue-500 border-white/10 animate-spin"></div>
                            </div>
                            <span class="text-[10px] font-black text-blue-400 uppercase tracking-widest">Chargement de la leçon...</span>
                        </div>
                    </div>

                    <iframe class="w-full h-full" 
                            src="{{ $course['lesson']['video_url'] }}" 
                            frameborder="0" 
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                            allowfullscreen>
                    </iframe>
                    
                    <div class="absolute inset-x-0 bottom-0 p-8 bg-gradient-to-t from-black/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex justify-between items-center pointer-events-none">
                        <div class="flex gap-4 pointer-events-auto">
                            <button class="bg-white/10 backdrop-blur-md px-6 py-2.5 rounded-2xl text-white text-xs font-black uppercase hover:bg-white/20 transition-all border border-white/10">Précédent</button>
                            <button class="bg-blue-600 px-6 py-2.5 rounded-2xl text-white text-xs font-black uppercase hover:bg-blue-500 transition-all shadow-lg shadow-blue-900/40">Suivant</button>
                        </div>
                    </div>
                </div>

                <!-- Info Tabs Section -->
                <div class="bg-white/5 backdrop-blur-md rounded-[2.5rem] p-8 border border-white/10 shadow-2xl">
                    <div class="flex items-center gap-12 border-b border-white/5 mb-8">
                        @foreach(['about' => 'À propos', 'notes' => 'Notes', 'resources' => 'Ressources'] as $key => $label)
                        <button @click="activeTab = '{{ $key }}'" 
                                class="pb-4 text-sm font-bold uppercase tracking-widest transition-all relative"
                                :class="activeTab === '{{ $key }}' ? 'text-blue-400' : 'text-slate-500 hover:text-slate-300'">
                            {{ $label }}
                            <div x-show="activeTab === '{{ $key }}'" 
                                 x-transition.scale.x
                                 class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full shadow-[0_4px_12px_rgba(59,130,246,0.5)]"></div>
                        </button>
                        @endforeach
                    </div>

                    <div class="min-h-[200px]">
                        <div x-show="activeTab === 'about'" x-cloak class="animate-in fade-in slide-in-from-bottom-4 duration-500">
                            <div class="flex items-start justify-between gap-8">
                                <div class="max-w-2xl">
                                    <h2 class="text-2xl font-black text-white mb-4 tracking-tight leading-tight">{{ $course['lesson']['title'] }}</h2>
                                    <p class="text-slate-400 leading-relaxed text-sm font-medium">{{ $course['lesson']['description'] }}</p>
                                </div>
                                <div class="w-64 flex-shrink-0 bg-blue-500/5 rounded-2xl p-6 border border-blue-500/10">
                                    <h4 class="text-[10px] font-black text-blue-400 uppercase tracking-widest mb-4">Votre instructeur</h4>
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center font-black text-white text-xs shadow-lg">JD</div>
                                        <div>
                                            <p class="text-sm font-bold text-white">Jean Dupont</p>
                                            <p class="text-[10px] text-slate-500">Master Data Analyst</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div x-show="activeTab === 'notes'" x-cloak class="animate-in fade-in slide-in-from-bottom-4 duration-500">
                            <div class="relative group">
                                <textarea placeholder="Capturez vos idées clés ici..." 
                                          class="w-full bg-[#0a192f]/40 border border-white/5 rounded-3xl p-6 text-slate-200 outline-none focus:ring-2 focus:ring-blue-500/30 transition-all font-medium text-sm h-48 custom-scrollbar"></textarea>
                                <div class="absolute bottom-4 right-4 flex items-center gap-3">
                                    <span class="text-[10px] text-slate-500 font-bold opacity-0 group-hover:opacity-100 transition-opacity">Auto-save activé</span>
                                    <button class="bg-blue-600 text-white px-6 py-2 rounded-2xl text-xs font-black hover:bg-blue-500 transition-all shadow-xl shadow-blue-900/20">Enregistrer</button>
                                </div>
                            </div>
                        </div>

                        <div x-show="activeTab === 'resources'" x-cloak class="grid grid-cols-2 gap-4 animate-in fade-in slide-in-from-bottom-4 duration-500">
                            @foreach($course['lesson']['resources'] as $res)
                            <a href="{{ $res['url'] }}" class="group flex items-center p-5 bg-white/5 rounded-2xl border border-white/5 hover:border-blue-500/30 hover:bg-blue-500/5 transition-all">
                                <div class="w-10 h-10 rounded-xl bg-blue-500/10 text-blue-400 flex items-center justify-center mr-4 group-hover:bg-blue-500 group-hover:text-white transition-all duration-300">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"></path></svg>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-bold text-white group-hover:text-blue-400 transition-colors">{{ $res['name'] }}</p>
                                    <p class="text-[10px] text-slate-500 font-medium tracking-tight">Support de cours PDF • 2.4 MB</p>
                                </div>
                            </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 4px; height: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(59, 130, 246, 0.15); border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(59, 130, 246, 0.3); }

    @keyframes equalizer {
        0%, 100% { height: 4px; }
        50% { height: 10px; }
    }
    .equalizer-bar {
        animation: equalizer 1s ease-in-out infinite;
    }

    @keyframes bounce-subtle {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-5px); }
    }
    .animate-bounce-subtle {
        animation: bounce-subtle 3s ease-in-out infinite;
    }
</style>
@endsection
