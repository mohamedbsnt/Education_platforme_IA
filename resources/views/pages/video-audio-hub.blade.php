@extends('layouts.app')

@section('title', 'Hub Vidéo & Audio Premium - FAD Academy')
@section('description', 'Explorez nos masterclasses, podcasts et formations rapides. Un espace conçu pour une expérience d\'apprentissage immersive.')

@push('styles')
<style>
    body { background-color: #020617 !important; } /* bg-slate-950 */
    #chatbot-sidebar { background-color: #0f172a !important; border-left-color: rgba(255,255,255,0.1) !important; color: white !important; }
</style>
@endpush

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,900;1,900&display=swap');
    
    .font-serif { font-family: 'Playfair Display', serif; }
    .typewriter-cursor::after { content: '|'; animation: blink 0.8s step-end infinite; }
    @keyframes blink { 50% { opacity: 0; } }
    
    .hide-scroll { scrollbar-width: none; -ms-overflow-style: none; }
    .hide-scroll::-webkit-scrollbar { display: none; }
    
    .glass-effect { background: rgba(255, 255, 255, 0.08); backdrop-filter: blur(16px); border: 1px solid rgba(255, 255, 255, 0.1); }
    .blue-gradient-text { background: linear-gradient(to right, #3b82f6, #60a5fa, #93c5fd); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    
    .reveal { opacity: 0; transform: translateY(30px); transition: all 0.8s cubic-bezier(0.22, 1, 0.36, 1); }
    .reveal.active { opacity: 1; transform: translateY(0); }

    /* Waveform Animation */
    .bar { background: #3b82f6; width: 3px; border-radius: 3px; animation: wave 1s infinite ease-in-out; }
    @keyframes wave {
        0%, 100% { height: 5px; }
        50% { height: 20px; }
    }

    /* Floating Animation */
    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-15px); }
        100% { transform: translateY(0px); }
    }
    .animate-float { animation: float 6s ease-in-out infinite; }
</style>

<div x-data="{ 
        currentProfile: 'all', 
        currentFormat: 'all',
        showKids: true,
        showStudents: true,
        showPros: true,
        updateFilters() {
            this.showKids = (this.currentProfile === 'all' || this.currentProfile === 'kids');
            this.showStudents = (this.currentProfile === 'all' || this.currentProfile === 'students');
            this.showPros = (this.currentProfile === 'all' || this.currentProfile === 'pros');
        }
    }" class="bg-slate-950 text-white min-h-screen overflow-x-hidden">

    {{-- =========================================================
         ZONE A : HERO HEADER ULTRA-PREMIUM
    ========================================================= --}}
    <header class="relative pt-32 pb-64 px-6 overflow-hidden">
        {{-- Effets de lumière en arrière-plan --}}
        <div class="absolute top-0 right-0 w-[800px] h-[800px] bg-blue-600/10 rounded-full blur-[160px] -mr-96 -mt-96 animate-pulse"></div>
        <div class="absolute bottom-0 left-0 w-[600px] h-[600px] bg-indigo-600/10 rounded-full blur-[140px] -ml-64 -mb-64"></div>

        <div class="max-w-7xl mx-auto relative z-10 text-center">
            <div class="inline-flex items-center px-6 py-2 mb-10 space-x-3 text-xs font-black text-blue-400 bg-blue-500/5 rounded-full border border-blue-500/20 uppercase tracking-[0.3em]">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-500"></span>
                </span>
                <span>Découvrez l'Espace Vidéo & Audio</span>
            </div>

            <h1 class="text-6xl md:text-8xl font-black mb-8 font-serif leading-none tracking-tighter">
                Le Savoir en<br>
                <span class="blue-gradient-text italic">Haute Définition.</span>
            </h1>

            <p class="text-slate-400 text-xl md:text-2xl max-w-3xl mx-auto mb-16 font-light leading-relaxed">
                Plongez dans un écosystème de masterclasses immersives et de podcasts inspirants, conçu pour les esprits curieux.
            </p>

            {{-- Smart Search Bar --}}
            <div class="relative w-full max-w-3xl mx-auto group reveal">
                <input id="video-search" type="text" 
                       class="w-full py-6 pl-16 pr-8 bg-white/5 border border-white/10 rounded-3xl text-white text-xl placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500/50 transition-all shadow-2xl" 
                       placeholder="">
                <svg class="w-8 h-8 text-blue-500 absolute left-6 top-1/2 -translate-y-1/2 group-focus-within:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
        </div>
    </header>

    {{-- =========================================================
         ZONE B : NAVIGATION & FILTRES (Sticky Glass)
    ========================================================= --}}
    <div class="sticky top-14 z-50 py-4 px-6">
        <div class="max-w-5xl mx-auto glass-effect rounded-[2rem] p-2 flex flex-col md:flex-row items-center justify-between gap-4 border border-white/20">
            <div class="flex items-center gap-1 p-1 bg-black/20 rounded-2xl w-full md:w-auto">
                <button @click="currentProfile = 'all'; updateFilters()" :class="currentProfile === 'all' ? 'bg-blue-600 text-white shadow-lg' : 'text-slate-400 hover:text-white'" class="flex-1 md:flex-none px-6 py-3 rounded-xl text-xs font-black uppercase tracking-widest transition-all">Tous</button>
                <button @click="currentProfile = 'kids'; updateFilters()" :class="currentProfile === 'kids' ? 'bg-rose-500 text-white shadow-lg' : 'text-slate-400 hover:text-white'" class="flex-1 md:flex-none px-6 py-3 rounded-xl text-xs font-black uppercase tracking-widest transition-all">Enfants</button>
                <button @click="currentProfile = 'students'; updateFilters()" :class="currentProfile === 'students' ? 'bg-indigo-600 text-white shadow-lg' : 'text-slate-400 hover:text-white'" class="flex-1 md:flex-none px-6 py-3 rounded-xl text-xs font-black uppercase tracking-widest transition-all">Étudiants</button>
                <button @click="currentProfile = 'pros'; updateFilters()" :class="currentProfile === 'pros' ? 'bg-slate-100 text-slate-900 shadow-lg' : 'text-slate-400 hover:text-white'" class="flex-1 md:flex-none px-6 py-3 rounded-xl text-xs font-black uppercase tracking-widest transition-all">Professionnels</button>
            </div>

            <div class="flex items-center gap-4 w-full md:w-auto px-4">
                <select x-model="currentFormat" class="bg-transparent text-white font-black text-xs uppercase tracking-widest outline-none cursor-pointer">
                    <option value="all" class="bg-slate-900">Tous les Formats</option>
                    <option value="video" class="bg-slate-900">Vidéos</option>
                    <option value="audio" class="bg-slate-900">Audios</option>
                </select>
                <div class="w-px h-6 bg-white/10"></div>
                <div class="flex gap-4">
                     <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                     <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m10 0a2 2 0 100-4m0 4a2 2 0 110-4m-6 0V2m0 18v-2m10-2v-4m-10-8v4"/></svg>
                </div>
            </div>
        </div>
    </div>

    {{-- =========================================================
         ZONE C : CONTENU (Swimlanes & Grids)
    ========================================================= --}}
    <main class="max-w-7xl mx-auto py-24 space-y-32">

        {{-- SECTION : TENDANCES (Mosaïque) --}}
        <section class="reveal relative" x-show="currentProfile === 'all' || currentProfile === 'pros' || currentProfile === 'students'">
            <div class="px-6 mb-12">
                <h2 class="text-4xl font-black font-serif mb-2">Tendances Actuelles</h2>
                <p class="text-slate-500 font-medium">Les contenus qui font vibrer la communauté FAD.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 px-6">
                @foreach($trending as $index => $item)
                <div class="{{ $index == 0 ? 'md:col-span-2 md:row-span-2' : '' }} group relative rounded-[2rem] overflow-hidden bg-white/5 border border-white/10 shadow-2xl hover:border-blue-500/50 transition-all">
                    <img src="{{ $item['image'] }}" class="absolute inset-0 w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/20 to-transparent"></div>
                    
                    {{-- Badges --}}
                    <div class="absolute top-6 left-6 flex gap-2">
                        <span class="px-3 py-1 bg-white/10 backdrop-blur-md rounded-full text-[10px] font-black uppercase tracking-widest">#{{ $index + 1 }} Trend</span>
                    </div>

                    <div class="absolute bottom-8 left-8 right-8">
                        <h3 class="{{ $index == 0 ? 'text-3xl' : 'text-xl' }} font-black mb-2">{{ $item['title'] }}</h3>
                        <div class="flex items-center justify-between">
                            <span class="text-blue-400 text-xs font-bold uppercase tracking-widest">{{ $item['type'] }} · {{ $item['views'] }} vues</span>
                            <span class="font-black text-white">{{ $item['price'] }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </section>

        {{-- SECTION : CRASH COURSES (Horizontal Swimlane) --}}
        <section class="reveal">
            <div class="px-6 mb-12 flex items-center justify-between">
                <div>
                    <h2 class="text-4xl font-black font-serif mb-2">Formations Accélérées</h2>
                    <p class="text-slate-500 font-medium">Le savoir condensé, prêt à être consommé.</p>
                </div>
                <div class="flex gap-2">
                    <button class="w-12 h-12 rounded-full border border-white/10 flex items-center justify-center hover:bg-white/10 transition-all"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg></button>
                    <button class="w-12 h-12 rounded-full border border-white/10 flex items-center justify-center hover:bg-white/10 transition-all"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></button>
                </div>
            </div>

            <div class="flex gap-8 overflow-x-auto px-6 pb-10 hide-scroll snap-x">
                @foreach($crashCourses as $course)
                <div x-show="currentProfile === 'all' || currentProfile === '{{ $course['profile'] }}'" 
                     class="flex-shrink-0 w-80 lg:w-[450px] snap-start reveal">
                    <div x-data="{ hover: false }" @mouseenter="hover = true" @mouseleave="hover = false"
                         class="relative aspect-video rounded-[2.5rem] overflow-hidden group border border-white/5 shadow-2xl">
                        
                        <img src="{{ $course['image'] }}" class="absolute inset-0 w-full h-full object-cover transition-opacity duration-500" :class="hover ? 'opacity-0' : 'opacity-100'">
                        <template x-if="hover">
                            <video class="absolute inset-0 w-full h-full object-cover" autoplay muted loop>
                                <source src="{{ $course['preview_video'] }}" type="video/mp4">
                            </video>
                        </template>

                        <div class="absolute inset-0 bg-slate-950/20 group-hover:bg-slate-950/0 transition-all"></div>
                        <div class="absolute top-6 right-6 px-4 py-2 bg-blue-600 rounded-2xl text-[10px] font-black uppercase tracking-tighter">{{ $course['duration'] }}</div>
                        
                        <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all">
                             <div class="w-20 h-20 bg-white text-slate-950 rounded-full flex items-center justify-center shadow-[0_0_30px_rgba(255,255,255,0.3)] transform scale-90 group-hover:scale-100 transition-transform">
                                 <svg class="w-10 h-10 ml-1" fill="currentColor" viewBox="0 0 20 20"><path d="M4 4l12 6-12 6z"></path></svg>
                             </div>
                        </div>
                    </div>
                    <div class="mt-6 px-4">
                        <h3 class="text-xl font-black mb-2 text-white/90">{{ $course['title'] }}</h3>
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-bold text-slate-500">Par <span class="text-slate-300">{{ $course['author'] }}</span></p>
                            <span class="text-blue-500 font-black">{{ $course['price'] }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </section>

        {{-- SECTION : TOP CRÉATEURS --}}
        <section class="reveal bg-white/5 py-24 -mx-6 px-6 rounded-[4rem] border-y border-white/5">
            <div class="max-w-7xl mx-auto text-center mb-16">
                <h2 class="text-4xl font-black font-serif mb-4">Rencontrez nos Experts</h2>
                <p class="text-slate-500">Ils partagent leur savoir et leurs outils avec vous chaque jour.</p>
            </div>

            <div class="flex flex-wrap justify-center gap-12">
                @foreach($topCreators as $creator)
                <div class="flex flex-col items-center group cursor-pointer">
                    <div class="w-32 h-32 rounded-[2.5rem] p-1 border-2 border-transparent group-hover:border-blue-500 transition-all mb-4 relative">
                        <img src="{{ $creator['avatar'] }}" class="w-full h-full object-cover rounded-[2 rem]">
                        <div class="absolute -bottom-2 -right-2 bg-blue-600 rounded-full p-2 border-4 border-slate-950 shadow-2xl">
                             <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3z"/></svg>
                        </div>
                    </div>
                    <h4 class="font-black text-lg group-hover:text-blue-400 transition-colors">{{ $creator['name'] }}</h4>
                    <p class="text-xs text-slate-500 font-medium">{{ $creator['specialty'] }}</p>
                    <p class="mt-2 text-[10px] font-black uppercase text-blue-500 tracking-widest opacity-0 group-hover:opacity-100 transition-all">{{ $creator['sales'] }}</p>
                </div>
                @endforeach
            </div>
        </section>

        {{-- SECTION : PODCASTS (Portrait/Spotify Style) --}}
        <section class="reveal">
            <div class="px-6 mb-12 flex items-center justify-between">
                <div>
                    <h2 class="text-4xl font-black font-serif mb-2">Espace Audio & Podcasts</h2>
                    <p class="text-slate-500 font-medium">Emportez le savoir partout avec vous.</p>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 px-6">
                @foreach($podcasts as $podcast)
                <div x-show="currentProfile === 'all' || currentProfile === '{{ $podcast['profile'] }}'" 
                     class="flex flex-col group reveal">
                    <div x-data="{ playing: false, audio: new Audio('{{ $podcast['preview_audio'] }}') }"
                         @mouseleave="playing = false; audio.pause(); audio.currentTime = 0"
                         class="relative aspect-square rounded-[3rem] overflow-hidden bg-white/5 border border-white/10 shadow-xl transition-all hover:scale-105 hover:shadow-blue-900/40">
                        
                        <img src="{{ $podcast['image'] }}" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/20 to-transparent"></div>

                        {{-- Metadata --}}
                        <div class="absolute bottom-6 left-6 right-6 z-10">
                            <span class="text-[10px] font-black text-blue-400 uppercase tracking-[0.2em] mb-1 block">{{ $podcast['duration'] }}</span>
                            <h3 class="text-white font-bold leading-tight line-clamp-2">{{ $podcast['title'] }}</h3>
                        </div>

                        {{-- Controls --}}
                        <div class="absolute inset-0 flex flex-col items-center justify-center opacity-0 group-hover:opacity-100 transition-all z-20">
                             <button @click.prevent="playing = !playing; playing ? audio.play() : audio.pause()" 
                                     class="w-20 h-20 bg-white text-slate-950 rounded-full flex items-center justify-center shadow-2xl hover:bg-blue-400 transition-all">
                                 <svg x-show="!playing" class="w-10 h-10 ml-1" fill="currentColor" viewBox="0 0 20 20"><path d="M4 4l12 6-12 6z"></path></svg>
                                 <svg x-show="playing" class="w-10 h-10 px-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zM7 8a1 1 0 012 0v4a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v4a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                             </button>
                             <div x-show="playing" class="flex gap-1 items-end h-6 mt-4">
                                @foreach(range(1, 4) as $i)
                                <div class="bar" style="animation-delay: {{ $i * 0.1 }}s"></div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </section>

        {{-- SECTION : REPLAYS (Modern List) --}}
        <section class="reveal relative">
            <div class="px-6 mb-12">
                <h2 class="text-4xl font-black font-serif mb-2">Replays de Webinaires</h2>
                <p class="text-slate-500 font-medium">Accédez aux sessions en direct que vous avez manquées.</p>
            </div>

            <div class="space-y-4 px-6">
                @foreach($replays as $replay)
                <div x-show="currentProfile === 'all' || currentProfile === '{{ $replay['profile'] }}'"
                     class="group flex flex-col md:flex-row items-center gap-8 p-6 bg-white/5 rounded-[2.5rem] border border-white/5 hover:border-blue-500/30 hover:bg-white/10 transition-all cursor-pointer">
                    <div class="w-full md:w-64 h-36 rounded-2xl overflow-hidden flex-shrink-0 relative">
                        <img src="{{ $replay['image'] }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000">
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center text-white border border-white/30">
                                <svg class="w-6 h-6 ml-0.5" fill="currentColor" viewBox="0 0 20 20"><path d="M4 4l12 6-12 6z"></path></svg>
                            </div>
                        </div>
                    </div>
                    <div class="flex-1 w-full">
                        <div class="flex items-center gap-3 mb-2">
                            <span class="px-3 py-1 bg-blue-500/10 text-blue-400 text-[10px] font-black uppercase tracking-widest rounded-full">Replay</span>
                            <span class="text-xs text-slate-500 font-bold">Mis en ligne {{ $replay['date'] }}</span>
                        </div>
                        <h4 class="text-2xl font-black mb-2">{{ $replay['title'] }}</h4>
                        <p class="text-slate-400 text-sm">Durée totale : {{ $replay['duration'] }} · HD 1080p</p>
                    </div>
                    <button class="w-full md:w-auto px-8 py-4 bg-white/5 border border-white/10 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-white text-slate-900 transition-all">Regarder</button>
                </div>
                @endforeach
            </div>
        </section>

    </main>

    {{-- =========================================================
         FINAL CALL TO ACTION
    ========================================================= --}}
    <footer class="max-w-7xl mx-auto px-6 pb-32 reveal">
        <div class="bg-gradient-to-br from-blue-700 to-indigo-900 rounded-[4rem] p-20 text-center relative overflow-hidden shadow-[0_40px_100px_rgba(59,130,246,0.2)]">
            <div class="absolute top-0 left-0 w-full h-full bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-10"></div>
            <div class="relative z-10">
                <h2 class="text-5xl font-black mb-8 leading-tight font-serif">Le futur de votre carrière<br>commence maintenant.</h2>
                <div class="flex flex-col sm:flex-row justify-center gap-6">
                    <button class="px-12 py-6 bg-white text-slate-950 rounded-3xl font-black text-sm uppercase tracking-widest hover:scale-105 transition-transform shadow-2xl">Découvrir le catalogue complet</button>
                    <button class="px-12 py-6 bg-white/10 glass-effect text-white rounded-3xl font-black text-sm uppercase tracking-widest hover:bg-white/20 transition-all">Devenir formateur</button>
                </div>
            </div>
            {{-- Elements flottants --}}
            <div class="absolute -bottom-10 -right-10 w-64 h-64 bg-blue-500/20 rounded-full blur-[80px] animate-float"></div>
        </div>
    </footer>

</div>

@endsection

@push('scripts')
<script>
    // ── EFFET TYPEWRITER POUR LE SEARCH ──
    (function() {
        const phrases = [
            'Rechercher "Advanced Python Replay"...', 
            'Rechercher "Podcast Intelligence Artificielle"...', 
            'Rechercher "Masterclass Design System"...',
            'Rechercher "Tutoriel Growth Hacking"...',
            'Rechercher "Audiobook Leadership"...'
        ];
        let i = 0;
        const el = document.getElementById('video-search');
        if (!el) return;
        
        function cycle() {
            let current = phrases[i % phrases.length];
            el.setAttribute('placeholder', current);
            i++;
        }
        cycle();
        setInterval(cycle, 4000);
    })();

    // ── SCROLL REVEAL OBSERVER ──
    document.addEventListener('DOMContentLoaded', () => {
        const reveals = document.querySelectorAll('.reveal');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                }
            });
        }, { threshold: 0.05 });
        
        reveals.forEach(el => observer.observe(el));
    });
</script>
@endpush
