@extends('layouts.app')

@section('title', 'Merci pour votre confiance ! - FAD Academy')

@section('content')
<div class="min-h-screen bg-white flex items-center justify-center py-20 px-6 relative overflow-hidden">
    
    {{-- Celebration Canvas --}}
    <canvas id="confetti-canvas" class="absolute inset-0 pointer-events-none z-50"></canvas>

    <div class="max-w-2xl w-full text-center relative z-10">
        
        <div class="mb-12 relative inline-block">
            <div class="w-24 h-24 bg-blue-600 rounded-[2rem] flex items-center justify-center text-white shadow-2xl shadow-blue-600/40 relative z-10 mx-auto">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <div class="absolute -inset-4 bg-blue-100 rounded-[2.5rem] animate-pulse"></div>
        </div>

        <h1 class="text-5xl font-black text-slate-900 mb-6 font-serif">Paiement Réussi !</h1>
        <p class="text-xl text-slate-500 font-medium mb-12 leading-relaxed">
            Merci <span class="text-slate-900 font-bold">Apprenant</span> ! Votre commande pour <span class="blue-gradient-text font-black italic">"{{ $product['title'] }}"</span> a été confirmée. Prêt à commencer ?
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-16">
            <a href="{{ route('dashboard') }}" class="p-8 bg-slate-900 text-white rounded-[2.5rem] text-left hover:scale-[1.02] transition-all group border border-transparent hover:border-blue-500/30">
                <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center mb-6 group-hover:bg-blue-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                </div>
                <h3 class="text-lg font-bold mb-2 tracking-tight">Mon Dashboard</h3>
                <p class="text-xs text-slate-400 font-medium">Gérez vos cours et outils.</p>
            </a>
            
            <a href="{{ route('course.video', ['slug' => $product['slug'] ?? 'introduction-programmation-lineaire-simplex']) }}" class="p-8 bg-blue-50 rounded-[2.5rem] text-left hover:scale-[1.02] transition-all group border border-blue-100">
                <div class="w-10 h-10 bg-blue-600 text-white rounded-xl flex items-center justify-center mb-6 group-hover:bg-slate-900 transition-colors shadow-lg shadow-blue-600/20">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2 tracking-tight">Commencer le cours</h3>
                <p class="text-xs text-slate-500 font-medium">Accédez à la première leçon.</p>
            </a>
        </div>

        <div class="pt-12 border-t border-slate-100 flex flex-col md:flex-row items-center justify-center gap-8">
            <div class="flex items-center gap-3">
                <div class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></div>
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Facture envoyée par email</span>
            </div>
            <a href="{{ route('home') }}" class="text-[10px] font-black text-blue-600 uppercase tracking-widest hover:underline">Retour à l'accueil</a>
        </div>
    </div>
</div>

{{-- Confetti Script --}}
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Launch initial burst
        confetti({
            particleCount: 150,
            spread: 70,
            origin: { y: 0.6 },
            colors: ['#2563eb', '#3b82f6', '#60a5fa', '#93c5fd']
        });

        // Launch side bursts
        var duration = 3 * 1000;
        var end = Date.now() + duration;

        (function frame() {
            confetti({
                particleCount: 2,
                angle: 60,
                spread: 55,
                origin: { x: 0 },
                colors: ['#2563eb', '#3b82f6']
            });
            confetti({
                particleCount: 2,
                angle: 120,
                spread: 55,
                origin: { x: 1 },
                colors: ['#2563eb', '#3b82f6']
            });

            if (Date.now() < end) {
                requestAnimationFrame(frame);
            }
        }());
    });
</script>
@endsection
