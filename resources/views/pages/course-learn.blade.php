@extends('layouts.app')

@section('title', $course['title'] . ' - FAD Academy Learning')

@section('content')
<div class="flex h-[calc(100vh-64px)] overflow-hidden" x-data="{ sidebarOpen: true }">
    <!-- SIDEBAR GAUCHE (Syllabus) -->
    <aside class="w-64 border-r border-gray-200 bg-gray-50 flex flex-col shrink-0 overflow-y-auto transition-all" 
           x-show="sidebarOpen"
           x-transition>
        <div class="p-6">
            <h2 class="text-sm font-bold text-gray-900 leading-tight mb-6">{{ $course['title'] }}</h2>
            
            <nav class="space-y-1">
                @foreach($course['sidebar'] as $item)
                <a href="#" class="flex items-center justify-between px-3 py-2 rounded-md transition-all font-medium text-sm
                    {{ $item['active'] ? 'bg-blue-100 text-brand-primary border-l-4 border-brand-primary font-semibold' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900' }}">
                    <span class="flex items-center">
                        @if($item['icon'] === 'book')
                        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        @elseif($item['icon'] === 'pencil')
                        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                        @elseif($item['icon'] === 'chat')
                        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                        @elseif($item['icon'] === 'mail')
                        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        @endif
                        {{ $item['label'] }}
                    </span>
                    @if(isset($item['badge']))
                    <span class="bg-brand-primary text-white text-[10px] font-black px-1.5 py-0.5 rounded-full">{{ $item['badge'] }}</span>
                    @endif
                </a>
                @endforeach
            </nav>
        </div>
    </aside>

    <!-- CONTENU CENTRAL -->
    <main class="flex-1 overflow-y-auto bg-white p-8 lg:p-12 scroll-smooth">
        <div class="max-w-4xl mx-auto">
            <!-- Breadcrumb Interne -->
            <nav class="flex items-center gap-2 text-xs font-bold text-gray-400 uppercase tracking-widest mb-8">
                <span>{{ $course['title'] }}</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                <span class="text-brand-primary">{{ $course['current_module']['title'] }}</span>
            </nav>

            <h1 class="text-3xl lg:text-4xl font-extrabold text-gray-900 mb-6 tracking-tight">{{ $course['current_module']['title'] }}</h1>
            
            <div class="mb-12 bg-gradient-to-r from-blue-50 to-transparent p-6 rounded-2xl border-l-4 border-brand-primary">
                <p class="text-gray-700 leading-relaxed text-lg">{{ $course['current_module']['description'] }}</p>
            </div>

            <!-- Liste des leçons -->
            <div class="space-y-4">
                @foreach($course['current_module']['lessons'] as $lesson)
                <div class="flex flex-col sm:flex-row sm:items-center justify-between p-6 border rounded-2xl transition-all hover:border-gray-300 bg-white">
                    <div class="flex items-start">
                        <div class="mt-1 mr-5 flex-shrink-0 w-10 h-10 rounded-xl flex items-center justify-center bg-gray-50 text-gray-400">
                            @if($lesson['type'] === 'video') 🎬 @else 📄 @endif
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">{{ $lesson['title'] }}</h3>
                            <p class="text-sm text-gray-500 font-medium">{{ $lesson['duration'] }}</p>
                        </div>
                    </div>
                    <div class="mt-6 sm:mt-0">
                        @if($lesson['status'] === 'next')
                        <a href="{{ route('course.video', ['slug' => $course['slug'], 'id' => $lesson['id']]) }}" 
                           class="inline-flex items-center justify-center px-8 py-3 bg-brand-primary hover:bg-sky-700 text-white font-black rounded-xl transition-all shadow-md">
                            Commencer
                        </a>
                        @else
                        <button class="px-8 py-3 bg-gray-50 text-gray-400 font-bold rounded-xl cursor-not-allowed border border-gray-100" disabled>Verrouillé</button>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </main>
</div>
@endsection
