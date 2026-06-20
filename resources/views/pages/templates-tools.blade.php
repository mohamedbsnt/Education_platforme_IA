@extends('layouts.app')

@section('title', 'Templates & Outils - FAD Academy Marketplace')

@section('content')
<style>
    .glass-card {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.3);
    }
    .blue-gradient-text {
        background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
</style>

<div class="bg-slate-50 min-h-screen pb-20 overflow-hidden font-sans" 
     x-data="{ 
        searchQuery: '', 
        products: {{ json_encode($featuredTools) }},
        get filteredProducts() {
            if (!this.searchQuery) return this.products;
            return this.products.filter(p => 
                p.title.toLowerCase().includes(this.searchQuery.toLowerCase()) || 
                p.category.toLowerCase().includes(this.searchQuery.toLowerCase())
            );
        }
     }">
    
    {{-- 1. PREMIUM HERO SECTION --}}
    <section class="relative pt-20 pb-32 px-6 overflow-hidden">
        {{-- Background Decor --}}
        <div class="absolute -top-24 -left-20 w-96 h-96 bg-blue-400/10 rounded-full blur-3xl"></div>
        <div class="absolute top-40 -right-20 w-80 h-80 bg-indigo-400/10 rounded-full blur-3xl"></div>
        
        <div class="max-w-7xl mx-auto text-center relative z-10">
            <div class="inline-flex items-center px-4 py-2 mb-8 space-x-2 text-xs font-black text-blue-600 bg-blue-100 rounded-full uppercase tracking-widest animate-in fade-in slide-in-from-bottom-2 duration-700">
                <span class="flex w-2 h-2 rounded-full bg-blue-500 animate-pulse"></span>
                <span>Optimisez votre productivité</span>
            </div>
            
            <h1 class="text-5xl md:text-7xl font-black text-slate-900 mb-8 leading-[1.1] font-serif">
                Templates <span class="italic blue-gradient-text">&</span> Outils<br>
                de classe mondiale.
            </h1>
            
            <p class="text-xl text-slate-500 max-w-3xl mx-auto mb-12 leading-relaxed font-medium">
                Accélérez vos projets éducatifs et professionnels avec notre collection exclusive de modèles Excel, trackers de données et ressources pédagogiques prêtes à l'emploi.
            </p>
            
            {{-- Smart Search Bar --}}
            <div class="max-w-2xl mx-auto relative group">
                <input type="text" 
                       x-model="searchQuery"
                       placeholder="Rechercher un template (ex: Tableau de bord, Planificateur...)" 
                       class="w-full py-5 pl-14 pr-6 bg-white border border-slate-200 rounded-3xl shadow-xl shadow-blue-900/5 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all text-slate-800 font-medium">
                <svg class="w-6 h-6 text-slate-400 absolute left-5 top-1/2 -translate-y-1/2 group-focus-within:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
        </div>
    </section>

    {{-- ... (categories section remains same) ... --}}

    {{-- 3. FEATURED TOOLS SHOWCASE --}}
    <section class="py-24 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="flex items-end justify-between mb-16">
                <div>
                    <span class="text-[10px] font-black text-blue-500 uppercase tracking-[0.3em] mb-4 block">Sélection Exclusive</span>
                    <h2 class="text-4xl font-black text-slate-900 font-serif">Outils les plus <span class="text-blue-600 italic">populaires</span></h2>
                </div>
                <div class="flex items-center gap-4">
                    <span class="text-xs font-bold text-slate-400" x-show="searchQuery">Résultats pour "<span x-text="searchQuery"></span>" (<span x-text="filteredProducts.length"></span>)</span>
                    <a href="{{ route('products.index') }}" class="hidden md:flex items-center gap-2 text-sm font-black text-slate-400 hover:text-blue-600 transition-colors uppercase tracking-widest">
                        Voir tout
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                </div>
            </div>

            {{-- Product Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                <template x-for="tool in filteredProducts" :key="tool.id">
                    <div class="group bg-white rounded-[2.5rem] overflow-hidden border border-slate-100 hover:shadow-2xl transition-all duration-500 flex flex-col relative animate-in fade-in zoom-in-95">
                        {{-- Product Image --}}
                        <div class="aspect-square bg-slate-100 relative overflow-hidden">
                            <img :src="tool.image_url" :alt="tool.title" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-8">
                                <a :href="'/product/' + tool.slug" class="w-full py-4 bg-white text-slate-900 rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl text-center transition-transform hover:scale-105">Aperçu Rapide</a>
                            </div>
                            <template x-if="tool.is_new">
                                <div class="absolute top-6 left-6 px-4 py-1.5 bg-blue-500 text-white text-[10px] font-black uppercase tracking-widest rounded-full shadow-lg">Nouveau</div>
                            </template>
                        </div>
                        
                        {{-- Details --}}
                        <div class="p-8 flex-1 flex flex-col">
                            <div class="flex justify-between items-start mb-4">
                                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest" x-text="tool.category"></span>
                                <div class="flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-yellow-500 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                    <span class="text-xs font-bold text-slate-900" x-text="tool.rating_score || '4.9'"></span>
                                </div>
                            </div>
                            <h3 class="text-xl font-bold text-slate-900 mb-4 group-hover:text-blue-600 transition-colors leading-tight" x-text="tool.title"></h3>
                            
                            <div class="flex flex-wrap gap-2 mb-8">
                                <span class="px-3 py-1 bg-slate-50 text-[10px] font-bold text-slate-500 rounded-lg border border-slate-100">Excel</span>
                                <span class="px-3 py-1 bg-slate-50 text-[10px] font-bold text-slate-500 rounded-lg border border-slate-100">Editable</span>
                            </div>

                            <div class="mt-auto flex items-center justify-between pt-6 border-t border-slate-50">
                                <div>
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Prix</p>
                                    <p class="text-2xl font-black text-slate-900" x-text="tool.price"></p>
                                </div>
                                <a :href="'/checkout?id=' + tool.id" class="p-4 bg-slate-900 text-white rounded-2xl hover:bg-blue-600 transition-all shadow-xl shadow-slate-900/10 group/btn">
                                    <svg class="w-6 h-6 transition-transform group-hover/btn:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            {{-- Empty State --}}
            <div x-show="filteredProducts.length === 0" class="py-20 text-center animate-in fade-in">
                <div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-2">Aucun résultat trouvé</h3>
                <p class="text-slate-500">Essayez une autre recherche (ex: "Excel", "Marketing")</p>
            </div>
        </div>
    </section>

    {{-- 4. UTILITY / CTA SECTION --}}
    <section class="max-w-7xl mx-auto px-6 mb-20">
        <div class="bg-blue-600 rounded-[3rem] p-12 md:p-20 relative overflow-hidden shadow-[0_30px_100px_rgba(37,99,235,0.3)]">
            {{-- Graphics --}}
            <div class="absolute top-0 right-0 w-1/2 h-full opacity-10">
                <svg viewBox="0 0 100 100" preserveAspectRatio="none" class="w-full h-full">
                    <path d="M0 0 L100 0 L100 100 L0 100 Z" fill="white"></path>
                </svg>
            </div>
            
            <div class="relative z-10 grid lg:grid-cols-2 gap-12 items-center">
                <div class="text-white text-center lg:text-left">
                    <h2 class="text-4xl md:text-5xl font-black mb-8 leading-tight font-serif">Prêt à propulser votre<br>efficacité ?</h2>
                    <p class="text-blue-100 text-lg font-medium mb-10 leading-relaxed">Rejoignez des milliers de professionnels qui utilisent nos templates pour gagner du temps chaque jour.</p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('register') }}" class="px-10 py-5 bg-white text-blue-600 rounded-[1.5rem] font-black text-sm uppercase tracking-widest hover:scale-105 transition-all shadow-xl shadow-blue-900/20">Créer mon compte Gratuit</a>
                        <a href="#" class="px-10 py-5 border-2 border-white/30 text-white rounded-[1.5rem] font-bold text-sm uppercase tracking-widest hover:bg-white/10 transition-all">Support Technique</a>
                    </div>
                </div>
                <div class="hidden lg:flex justify-center relative">
                    {{-- Simulated Dashboard Preview --}}
                    <div class="w-full aspect-[4/3] bg-white/10 backdrop-blur-xl rounded-3xl border border-white/20 p-8 shadow-2xl relative">
                        <div class="flex gap-4 mb-8">
                            <div class="w-1/3 h-24 bg-white/5 rounded-2xl border border-white/10"></div>
                            <div class="w-1/3 h-24 bg-white/5 rounded-2xl border border-white/10"></div>
                            <div class="w-1/3 h-24 bg-white/20 rounded-2xl border border-white/20"></div>
                        </div>
                        <div class="w-full h-40 bg-white/5 rounded-2xl border border-white/10"></div>
                        {{-- Icon decorations --}}
                        <div class="absolute -top-10 -right-10 w-24 h-24 bg-emerald-400 rounded-3xl flex items-center justify-center shadow-2xl rotate-12">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2zm7 0V9a2 2 0 00-2-2h-2a2 2 0 00-2 2v10a2 2 0 002 2h2a2 2 0 002-2z"></path></svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>

@endsection
