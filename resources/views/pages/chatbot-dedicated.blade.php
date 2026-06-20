@extends('layouts.app')

@section('title', 'AI Assistant - FAD Academy')

@section('content')
<div class="h-[calc(100vh-64px)] bg-gray-50 flex items-center justify-center p-6">
    <div class="w-full max-w-4xl h-full bg-white rounded-3xl shadow-2xl border border-gray-100 overflow-hidden flex flex-col">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between bg-white">
            <div>
                <h1 class="text-2xl font-black text-gray-900 tracking-tight">Assistant IA FAD Academy</h1>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">Mode conversationnel complet</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                <span class="text-xs font-bold text-gray-500">Connecté</span>
            </div>
        </div>
        
        <div class="flex-1 overflow-hidden">
            <livewire:chatbot :currentCourseTitle="'Général'" />
        </div>
    </div>
</div>
@endsection
