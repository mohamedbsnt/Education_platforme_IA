@extends('layouts.app')

@section('title', $course['title'] . ' | FAD Academy')
@section('description', $course['description'])

@section('content')
<style>
    :root {
        --primary: {{ $course['theme']['primary'] }};
        --primary-light: {{ $course['theme']['primary_light'] }};
        --primary-dark: {{ $course['theme']['primary_dark'] }};
        --accent: {{ $course['theme']['accent'] }};
        --radius: {{ $course['theme']['radius'] }};
    }
    
    .bg-theme-primary { background-color: var(--primary); }
    .text-theme-primary { color: var(--primary); }
    .border-theme-primary { border-color: var(--primary); }
    .hover-bg-theme-primary:hover { background-color: var(--primary-dark); }
    
    .bg-theme-light { background-color: var(--primary-light); }
    .text-theme-accent { color: var(--accent); }
    
    .rounded-theme { border-radius: var(--radius); }
    
    .font-inter { font-family: 'Inter', sans-serif; }
    
    @if($course['theme']['culture'] == 'academic')
        .font-culture { font-family: 'Georgia', serif; }
    @elseif($course['theme']['culture'] == 'playful')
        .font-culture { font-family: 'Comic Sans MS', 'Inter', sans-serif; }
    @else
        .font-culture { font-family: 'Inter', sans-serif; }
    @endif
    
    .sticky-cta {
        position: sticky;
        top: 64px;
        z-index: 40;
        background: white;
        border-bottom: 1px solid #e5e7eb;
        transition: all 0.3s ease;
    }
    
    .accordion-content {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease-out;
    }
    .accordion-open .accordion-content {
        max-height: 1000px;
    }
    .accordion-icon {
        transition: transform 0.3s ease;
    }
    .accordion-open .accordion-icon {
        transform: rotate(180deg);
    }
</style>

<div class="font-inter text-gray-800 bg-white">
    
    {{-- 1. HERO SECTION --}}
    <section class="relative py-16 md:py-24 overflow-hidden border-b border-gray-100 {{ $course['theme']['culture'] == 'playful' ? 'bg-yellow-50/30' : 'bg-gray-50' }}">
        <div class="container mx-auto px-6 relative z-10">
            <div class="flex flex-col lg:flex-row items-center gap-12">
                <div class="lg:w-3/5">
                    {{-- Badge fournisseur --}}
                    <div class="flex items-center gap-3 mb-6">
                        <div class="bg-white p-2 shadow-sm border border-gray-100 rounded-theme">
                            <span class="font-bold text-gray-500 text-sm tracking-widest uppercase">{{ $course['provider'] }}</span>
                        </div>
                    </div>
                    
                    {{-- Titre du cours --}}
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-theme-primary leading-tight mb-6 font-culture">
                        {{ $course['title'] }}
                    </h1>
                    
                    {{-- Description courte --}}
                    <p class="text-lg text-gray-600 mb-8 max-w-2xl">
                        {{ $course['description'] }}
                    </p>
                    
                    {{-- Niveau & Instructeur --}}
                    <div class="flex flex-wrap items-center gap-6 mb-10">
                        <div class="flex items-center gap-2">
                            <span class="px-3 py-1 bg-theme-light text-theme-primary text-xs font-bold rounded-full uppercase tracking-tighter">{{ $course['level'] }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <img src="{{ $course['instructor_img'] }}" alt="{{ $course['instructor'] }}" class="w-10 h-10 object-cover border-2 border-white shadow-sm rounded-theme">
                            <div>
                                <p class="text-sm font-bold text-gray-900">{{ $course['instructor'] }}</p>
                                <p class="text-xs text-gray-500">{{ $course['instructor_title'] }}</p>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Boutons d'Action --}}
                    <div class="flex flex-col sm:flex-row items-center gap-4 mb-10" x-data="{ enrolled: false }">
                        <template x-if="!enrolled">
                            <div class="flex flex-col sm:flex-row items-center gap-4 w-full">
                                <a href="{{ route('checkout', ['id' => $course['id'] ?? 1]) }}" class="w-full sm:w-auto px-10 py-4 bg-theme-primary text-white font-black rounded-theme hover-bg-theme-primary transition-all shadow-lg text-center transform hover:scale-105">
                                    S'inscrire au cours
                                </a>
                                <a href="#curriculum" class="w-full sm:w-auto px-10 py-4 border-2 border-theme-primary text-theme-primary font-bold rounded-theme hover:bg-theme-light transition-all text-center">
                                    Voir le programme
                                </a>
                            </div>
                        </template>
                        <template x-if="enrolled">
                            <div class="flex flex-col sm:flex-row items-center gap-4 w-full animate-in zoom-in-95 duration-300">
                                <a href="{{ route('course.video', ['slug' => 'comprendre-random-forests-1h', 'lesson_id' => 1]) }}" class="w-full sm:w-auto px-10 py-4 bg-emerald-600 text-white font-black rounded-theme hover:bg-emerald-700 transition-all shadow-lg text-center flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    Continuer l'apprentissage
                                </a>
                                <div class="px-6 py-4 bg-emerald-50 text-emerald-700 rounded-theme border border-emerald-100 flex items-center gap-3">
                                    <div class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></div>
                                    <span class="text-xs font-bold uppercase tracking-widest">Vous êtes inscrit</span>
                                </div>
                            </div>
                        </template>
                        
                        <div class="flex items-center gap-4 ml-0 sm:ml-4 mt-4 sm:mt-0">
                            <button class="p-3 text-gray-400 hover:text-theme-primary transition-colors" title="Partager">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
                            </button>
                        </div>
                    </div>
                    
                    {{-- Stats --}}
                    <div class="flex flex-wrap gap-8 py-6 border-t border-gray-200">
                        <div>
                            <p class="text-2xl font-bold text-gray-900">{{ $course['students'] }}</p>
                            <p class="text-sm text-gray-500">Students enrolled</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-gray-900">{{ $course['rating'] }} / 5</p>
                            <p class="text-sm text-gray-500">{{ $course['reviews_count'] }} ratings</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-gray-900">{{ $course['duration'] }}</p>
                            <p class="text-sm text-gray-500">Approx. to complete</p>
                        </div>
                        @if($course['is_certificate_available'])
                        <div>
                            <p class="text-2xl font-bold text-emerald-600">Yes</p>
                            <p class="text-sm text-gray-500">Certificate included</p>
                        </div>
                        @endif
                    </div>
                </div>
                
                {{-- Visuel Hero --}}
                <div class="lg:w-2/5 hidden lg:block">
                    <div class="relative">
                        <div class="absolute -inset-4 bg-theme-primary/5 blur-3xl rounded-theme"></div>
                        <img src="https://images.unsplash.com/photo-1544383835-bda2bc66a55d?w=800" alt="Course Visualization" class="relative z-10 w-full h-auto shadow-2xl border-8 border-white rounded-theme">
                        
                        {{-- Badge flottant --}}
                        <div class="absolute -bottom-6 -left-6 z-20 bg-white p-6 shadow-xl flex items-center gap-4 border border-blue-50 rounded-theme">
                            <div class="bg-theme-light p-3 text-theme-primary rounded-theme">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-gray-900">Verified Certificate</p>
                                <p class="text-xs text-gray-500">Upon completion</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        {{-- Décoration abstraite --}}
        <div class="absolute top-0 right-0 w-1/3 h-full opacity-10 pointer-events-none">
            <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg" class="w-full h-full">
                <path fill="{{ $course['theme']['primary'] }}" d="M45.7,-77.6C58.9,-69.3,69.1,-56.3,77.3,-42.2C85.5,-28.1,91.7,-14,92.5,0.4C93.3,14.9,88.7,29.8,80.5,43.3C72.3,56.9,60.5,69.1,46.5,77.4C32.5,85.6,16.2,89.9,0.3,89.3C-15.6,88.8,-31.2,83.4,-45.5,75.1C-59.8,66.8,-72.8,55.5,-80.7,41.9C-88.6,28.3,-91.4,12.5,-90.1,-2.9C-88.8,-18.2,-83.4,-33.2,-74,-46.2C-64.6,-59.2,-51.2,-70.2,-36.8,-77.9C-22.4,-85.6,-7,-90,8.2,-89.6C23.4,-89.2,32.5,-85.9,45.7,-77.6Z" transform="translate(100 100)" />
            </svg>
        </div>
    </section>

    {{-- STICKY NAVIGATION --}}
    <nav class="sticky-cta px-6">
        <div class="container mx-auto">
            <div class="flex items-center justify-between py-4">
                <div class="hidden md:flex items-center gap-8">
                    <a href="#about" class="text-sm font-bold text-gray-500 hover:text-theme-primary transition-colors">About</a>
                    <a href="#curriculum" class="text-sm font-bold text-gray-500 hover:text-theme-primary transition-colors">Curriculum</a>
                    <a href="#instructor" class="text-sm font-bold text-gray-500 hover:text-theme-primary transition-colors">Instructor</a>
                    <a href="#reviews" class="text-sm font-bold text-gray-500 hover:text-theme-primary transition-colors">Reviews</a>
                    <a href="#faq" class="text-sm font-bold text-gray-500 hover:text-theme-primary transition-colors">FAQ</a>
                </div>
                <div class="flex items-center gap-4">
                    <p class="hidden sm:block text-sm font-medium text-gray-600">Start your journey today</p>
                    <a href="{{ route('course.video', ['slug' => 'comprendre-random-forests-1h', 'lesson_id' => 1]) }}" class="px-6 py-2 bg-theme-primary text-white text-sm font-bold rounded-theme hover-bg-theme-primary transition-all">Accéder au cours</a>
                </div>
            </div>
        </div>
    </nav>

    {{-- 2. SECTION À PROPOS --}}
    <section id="about" class="py-20 border-b border-gray-100">
        <div class="container mx-auto px-6">
            <div class="grid lg:grid-cols-3 gap-16">
                {{-- Colonne Gauche: Objectifs & Détails --}}
                <div class="lg:col-span-2">
                    <h2 class="text-3xl font-bold text-gray-900 mb-8 font-culture">What you will learn</h2>
                    <div class="grid sm:grid-cols-2 gap-6 bg-theme-light p-8 border border-theme-primary/10 mb-12 rounded-theme">
                        @foreach([
                            'Master the core concepts of ' . $course['title'],
                            'Apply theoretical knowledge to real-world projects',
                            'Develop in-demand skills recognized by employers',
                            'Gain a deep understanding of subject fundamentals',
                            'Enhance critical thinking and problem-solving',
                            'Earn a certificate to boost your credentials'
                        ] as $objective)
                        <div class="flex gap-3">
                            <svg class="w-5 h-5 text-emerald-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                            <p class="text-gray-700 text-sm leading-relaxed">{{ $objective }}</p>
                        </div>
                        @endforeach
                    </div>
                    
                    <h3 class="text-2xl font-bold text-gray-900 mb-6 font-culture">Course Content</h3>
                    <p class="text-gray-600 leading-relaxed mb-8">
                        {{ $course['description'] }} This program is designed to provide a comprehensive learning path, guided by industry experts and academic leaders.
                    </p>
                </div>
                
                {{-- Colonne Droite: Badges & Tags --}}
                <div>
                    <div class="bg-gray-50 p-8 border border-gray-100 rounded-theme">
                        <h4 class="font-bold text-gray-900 mb-6">Skills you will gain</h4>
                        <div class="flex flex-wrap gap-2 mb-8">
                            @foreach($course['skills'] as $skill)
                            <span class="px-4 py-2 bg-white text-gray-700 text-xs font-bold border border-gray-200 shadow-sm rounded-theme">{{ $skill }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. SECTION MODULES (Curriculum) --}}
    <section id="curriculum" class="py-20 bg-gray-50/50">
        <div class="container mx-auto px-6">
            <div class="max-w-4xl mx-auto">
                <div class="flex items-center justify-between mb-12">
                    <div>
                        <h2 class="text-3xl font-bold text-gray-900 mb-2 font-culture">Syllabus</h2>
                        <p class="text-gray-500">There are {{ count($course['modules']) }} modules in this course</p>
                    </div>
                    <div class="bg-white px-4 py-2 border border-gray-200 rounded-theme">
                        <span class="text-sm font-bold text-theme-primary">Total: {{ $course['duration'] }}</span>
                    </div>
                </div>
                
                <div class="space-y-4">
                    @foreach($course['modules'] as $index => $module)
                    <div class="bg-white border border-gray-100 shadow-sm overflow-hidden accordion-item rounded-theme" x-data="{ open: false }" :class="{ 'accordion-open': open }">
                        <button @click="open = !open" class="w-full flex items-center justify-between p-8 text-left hover:bg-gray-50 transition-colors">
                            <div class="flex gap-6 items-start">
                                <div class="flex flex-col items-center">
                                    <span class="text-xs font-black text-theme-primary uppercase tracking-widest mb-1">Module</span>
                                    <span class="text-2xl font-black text-theme-primary">{{ $index + 1 }}</span>
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-gray-900 mb-2 font-culture">{{ $module['title'] }}</h3>
                                    <div class="flex flex-wrap gap-4 text-xs font-bold text-gray-400">
                                        <span class="flex items-center gap-1.5 uppercase tracking-wider">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                                            {{ $module['lessons_count'] }} Lessons
                                        </span>
                                        <span class="flex items-center gap-1.5 uppercase tracking-wider">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            {{ $module['duration'] }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <svg class="w-6 h-6 text-gray-400 accordion-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        
                        <div class="accordion-content border-t border-gray-50 bg-gray-50/30">
                            <div class="p-8">
                                <p class="text-gray-600 mb-8">{{ $module['description'] }}</p>
                                
                                <div class="space-y-3">
                                    @foreach($module['lessons'] as $lesson)
                                    <div class="flex items-center justify-between p-4 bg-white border border-gray-100 hover:border-theme-primary transition-colors group cursor-pointer shadow-sm rounded-theme">
                                        <div class="flex items-center gap-4">
                                            <div class="w-8 h-8 rounded-lg flex items-center justify-center bg-theme-light text-theme-primary">
                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M2 6a2 2 0 012-2h12a2 2 0 012 2v8a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zm10 4.168L7 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/></svg>
                                            </div>
                                            <div>
                                                <p class="text-sm font-bold text-gray-900 group-hover:text-theme-primary transition-colors">{{ $lesson['title'] }}</p>
                                                <p class="text-xs text-gray-400 font-bold uppercase tracking-widest mt-0.5">{{ $lesson['type'] }} · {{ $lesson['duration'] }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 6. INSTRUCTOR SECTION --}}
    <section id="instructor" class="py-24 bg-gray-50">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl font-bold text-gray-900 mb-16 text-center font-culture">Your Expert Instructor</h2>
            <div class="max-w-4xl mx-auto bg-white p-12 shadow-sm border border-gray-100 flex flex-col md:flex-row items-center gap-12 rounded-[2rem]">
                <div class="relative flex-shrink-0">
                    <img src="{{ $course['instructor_img'] }}" alt="{{ $course['instructor'] }}" class="w-48 h-48 object-cover border-8 border-theme-light shadow-lg rounded-theme">
                </div>
                <div>
                    <h3 class="text-3xl font-bold text-gray-900 mb-2 font-culture">{{ $course['instructor'] }}</h3>
                    <p class="text-theme-primary font-bold mb-6 text-lg">{{ $course['instructor_title'] }}</p>
                    <p class="text-gray-600 leading-relaxed mb-8">
                        Highly experienced in the field of {{ $course['level'] }} education, {{ $course['instructor'] }} has mentored thousands of learners globally.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- 9. CTA FINAL --}}
    <section class="py-24 bg-theme-primary text-white text-center relative overflow-hidden">
        <div class="container mx-auto px-6 relative z-10">
            <h2 class="text-4xl md:text-5xl font-bold mb-8 font-culture">Ready to start?</h2>
            <p class="text-xl opacity-90 mb-12 max-w-2xl mx-auto">Join {{ $course['students'] }} students and start building your future today.</p>
            <div class="flex flex-col sm:flex-row justify-center gap-6">
                <a href="#" class="px-12 py-4 bg-white text-theme-primary font-black rounded-theme hover:bg-gray-100 transition-all shadow-2xl text-lg">Enroll for Free</a>
                <a href="#" class="px-12 py-4 border-2 border-white/30 hover:border-white text-white font-bold rounded-theme transition-all text-lg">Explore Plans</a>
            </div>
        </div>
    </section>

</div>

@endsection

@push('scripts')
<script>
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                window.scrollTo({
                    top: target.offsetTop - 100,
                    behavior: 'smooth'
                });
            }
        });
    });
</script>
@endpush
