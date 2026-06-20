@extends('layouts.app')

@section('title', 'Paiement Sécurisé - FAD Academy')

@section('content')
<div class="min-h-screen bg-slate-50 py-20 px-6">
    <div class="max-w-6xl mx-auto">
        
        {{-- Progress Indicator --}}
        <div class="flex items-center justify-center gap-4 mb-16">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center text-xs font-black">1</div>
                <span class="text-xs font-black text-slate-900 uppercase tracking-widest">Paiement</span>
            </div>
            <div class="w-12 h-px bg-slate-200"></div>
            <div class="flex items-center gap-2 opacity-30">
                <div class="w-8 h-8 rounded-full bg-slate-200 text-slate-500 flex items-center justify-center text-xs font-black">2</div>
                <span class="text-xs font-black text-slate-500 uppercase tracking-widest">Confirmation</span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-5 gap-12 items-start">
            
            {{-- LEFT: CHECKOUT FORM --}}
            <div class="lg:col-span-3 space-y-8">
                <div class="bg-white rounded-[2.5rem] p-10 border border-slate-100 shadow-sm">
                    <h2 class="text-3xl font-black text-slate-900 mb-8 font-serif">Informations de Paiement</h2>
                    
                    <form action="{{ route('checkout.success') }}" id="checkout-form" class="space-y-6">
                        <input type="hidden" name="id" value="{{ $product['id'] }}">
                        
                        <div class="grid grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Prénom</label>
                                <input type="text" placeholder="John" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-100 transition-all font-medium">
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Nom</label>
                                <input type="text" placeholder="Doe" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-100 transition-all font-medium">
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Adresse E-mail</label>
                            <input type="email" placeholder="john@example.com" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-100 transition-all font-medium">
                        </div>

                        <div class="pt-8 space-y-6 border-t border-slate-50">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="font-bold text-slate-900">Carte de Crédit</h3>
                                <div class="flex gap-2">
                                    <div class="px-2 py-1 bg-slate-100 rounded text-[10px] font-bold text-slate-400 uppercase">Visa</div>
                                    <div class="px-2 py-1 bg-slate-100 rounded text-[10px] font-bold text-slate-400 uppercase">Mastercard</div>
                                </div>
                            </div>
                            
                            <div class="relative">
                                <input type="text" placeholder="0000 0000 0000 0000" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-100 transition-all font-mono">
                                <svg class="w-5 h-5 text-slate-300 absolute right-5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                            </div>

                            <div class="grid grid-cols-2 gap-6">
                                <input type="text" placeholder="MM/YY" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-100 transition-all font-medium">
                                <input type="text" placeholder="CVC" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-100 transition-all font-medium">
                            </div>
                        </div>

                        <button type="submit" class="w-full py-5 bg-blue-600 text-white rounded-[1.5rem] font-black text-xs uppercase tracking-[0.2em] hover:bg-blue-700 transition-all shadow-xl shadow-blue-600/20 transform active:scale-[0.98] mt-8">
                            Confirmer et Payer ({{ $product['price'] }})
                        </button>
                    </form>
                    
                    <p class="text-center text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-8">
                        🔒 Paiement sécurisé SSL 256-bit
                    </p>
                </div>
                
                {{-- Testimonials / Trust Social --}}
                <div class="flex items-center gap-6 px-10">
                    <div class="flex -space-x-4">
                        <img src="https://i.pravatar.cc/100?u=1" class="w-10 h-10 rounded-full border-4 border-white shadow-sm">
                        <img src="https://i.pravatar.cc/100?u=2" class="w-10 h-10 rounded-full border-4 border-white shadow-sm">
                        <img src="https://i.pravatar.cc/100?u=3" class="w-10 h-10 rounded-full border-4 border-white shadow-sm">
                    </div>
                    <p class="text-sm text-slate-500 font-medium">+15,000 apprenants font confiance à FAD Academy.</p>
                </div>
            </div>

            {{-- RIGHT: ORDER SUMMARY --}}
            <div class="lg:col-span-2 space-y-8 sticky top-32">
                <div class="bg-slate-900 rounded-[2.5rem] p-10 text-white shadow-2xl relative overflow-hidden">
                    {{-- Decor --}}
                    <div class="absolute -top-12 -right-12 w-48 h-48 bg-blue-500/20 rounded-full blur-3xl"></div>
                    
                    <h3 class="text-xl font-black mb-8 font-serif leading-tight">Résumé de la commande</h3>
                    
                    <div class="flex gap-4 mb-8 p-4 bg-white/5 rounded-2xl border border-white/10">
                        <div class="w-16 h-16 rounded-xl overflow-hidden shadow-lg">
                            <img src="{{ $product['image_url'] ?? 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?q=80&w=800' }}" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1">
                            <h4 class="text-sm font-bold mb-1 leading-tight">{{ $product['title'] }}</h4>
                            <p class="text-[10px] font-medium text-slate-400 uppercase">{{ $product['category'] ?? 'Ressource' }}</p>
                        </div>
                    </div>

                    <div class="space-y-4 pt-6 border-t border-white/10 text-sm font-medium">
                        <div class="flex justify-between">
                            <span class="text-slate-400">Sous-total</span>
                            <span>{{ $product['price'] }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">TVA (0%)</span>
                            <span>0.00 DT</span>
                        </div>
                        <div class="flex justify-between pt-4 border-t border-white/10 text-lg font-black">
                            <span>Total</span>
                            <span class="text-blue-400">{{ $product['price'] }}</span>
                        </div>
                    </div>
                    
                    <div class="mt-10 p-6 bg-blue-500/10 rounded-2xl border border-blue-500/20">
                        <div class="flex gap-3 items-start">
                            <svg class="w-5 h-5 text-blue-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <p class="text-xs font-bold text-blue-100 leading-relaxed">Accès instantané après paiement. Téléchargement immédiat et mises à jour à vie incluses.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
