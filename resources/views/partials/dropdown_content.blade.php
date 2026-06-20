{{-- resources/views/partials/dropdown_content.blade.php --}}


{{-- STORE / BOUTIQUE --}}
<div id="store" class="hidden dropdown-panel">
    <div class="container px-6 mx-auto">
        <div class="p-8 mb-8 bg-white rounded-xl shadow-sm border border-gray-100">
            <h2 class="mb-6 text-2xl font-bold text-gray-900 border-b pb-4">Formats d'Apprentissage</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                
                {{-- 1. Digital Products --}}
                <div>
                    <a href="{{ url('/products?type=digital_product') }}" class="flex items-center space-x-3 mb-4 group">
                        <div class="p-2 bg-sky-100 text-secondary rounded-lg group-hover:bg-secondary group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <h3 class="font-bold text-secondary text-lg group-hover:underline">Digital Products</h3>
                    </a>
                    <ul class="space-y-3">
                        <li><a href="{{ url('/products?type=digital_product&category=ebooks') }}" class="text-sm text-gray-600 hover:text-secondary transition-colors">E-books & Guides</a></li>
                        <li><a href="{{ url('/products?type=digital_product&category=flashcards') }}" class="text-sm text-gray-600 hover:text-secondary transition-colors">Flashcards & Printables</a></li>
                        <li><a href="{{ url('/products?type=digital_product&category=cheatsheets') }}" class="text-sm text-gray-600 hover:text-secondary transition-colors">Cheat Sheets</a></li>
                    </ul>
                </div>

                {{-- 2. Bundles --}}
                <div>
                    <a href="{{ url('/products?type=bundle') }}" class="flex items-center space-x-3 mb-4 group">
                        <div class="p-2 bg-sky-100 text-secondary rounded-lg group-hover:bg-secondary group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        </div>
                        <h3 class="font-bold text-secondary text-lg group-hover:underline">Bundles</h3>
                    </a>
                    <ul class="space-y-3">
                        <li><a href="{{ url('/products?type=bundle&category=starter_packs') }}" class="text-sm text-gray-600 hover:text-secondary transition-colors">Starter Packs</a></li>
                        <li><a href="{{ url('/products?type=bundle&category=masterclass') }}" class="text-sm text-gray-600 hover:text-secondary transition-colors">Masterclass Bundles</a></li>
                        <li><a href="{{ url('/products?type=bundle&category=mega_packs') }}" class="text-sm text-gray-600 hover:text-secondary transition-colors">Mega-Packs Thématiques</a></li>
                    </ul>
                </div>

                {{-- 3. Video Courses & Audio --}}
                <div>
                    <a href="{{ route('store.video-audio') }}" class="flex items-center space-x-3 mb-4 group">
                        <div class="p-2 bg-sky-100 text-secondary rounded-lg group-hover:bg-secondary group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664zM21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h3 class="font-bold text-secondary text-lg group-hover:underline">Video & Audio</h3>
                    </a>
                    <ul class="space-y-3">
                        <li><a href="{{ url('/products?type=video_audio&category=crash_courses') }}" class="text-sm text-gray-600 hover:text-secondary transition-colors">Crash Courses (Vidéos)</a></li>
                        <li><a href="{{ url('/products?type=video_audio&category=webinars') }}" class="text-sm text-gray-600 hover:text-secondary transition-colors">Webinaires Enregistrés</a></li>
                        <li><a href="{{ url('/products?type=video_audio&category=audiobooks') }}" class="text-sm text-gray-600 hover:text-secondary transition-colors">Audiobooks & Podcasts Premium</a></li>
                    </ul>
                </div>

                {{-- 4. Templates & Outils Techniques --}}
                <div>
                    <a href="{{ route('store.templates-tools') }}" class="flex items-center space-x-3 mb-4 group">
                        <div class="p-2 bg-sky-100 text-secondary rounded-lg group-hover:bg-secondary group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                        </div>
                        <h3 class="font-bold text-secondary text-lg group-hover:underline">Templates & Outils</h3>
                    </a>
                    <ul class="space-y-3">
                        <li><a href="{{ route('store.templates-tools') }}" class="text-sm text-gray-600 hover:text-secondary transition-colors">Google Sheets & Excel</a></li>
                        <li><a href="{{ route('store.templates-tools') }}" class="text-sm text-gray-600 hover:text-secondary transition-colors">Code & Scripts</a></li>
                        <li><a href="{{ route('store.templates-tools') }}" class="text-sm text-gray-600 hover:text-secondary transition-colors">Design & UI Kits</a></li>
                    </ul>
                </div>
                
            </div>
        </div>
    </div>
</div>

{{-- LEARNING COURSES --}}
<div id="courses" class="hidden dropdown-panel">
    <div class="container px-6 mx-auto">
        <div class="p-8 mb-8 bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="grid grid-cols-1 md:grid-cols-5 gap-8">
                
                {{-- Machine Learning --}}
                <div>
                    <a href="{{ route('course.hub', 'machine-learning') }}" class="flex items-center gap-2 mb-4 group">
                        <h3 class="font-bold text-secondary text-lg group-hover:underline">Machine Learning</h3>
                        <svg class="w-4 h-4 text-secondary opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                    <ul class="space-y-3">
                        <li><a href="{{ route('course.hub', 'machine-learning') }}" class="text-sm text-gray-600 hover:text-secondary transition-colors">Supervised Learning</a></li>
                        <li><a href="{{ route('course.hub', 'machine-learning') }}" class="text-sm text-gray-600 hover:text-secondary transition-colors">Unsupervised Learning</a></li>
                        <li><a href="{{ route('course.hub', 'machine-learning') }}" class="text-sm text-gray-600 hover:text-secondary transition-colors">Reinforcement Learning</a></li>
                        <li><a href="{{ route('course.hub', 'machine-learning') }}" class="text-sm text-gray-600 hover:text-secondary transition-colors">Scikit-Learn Mastery</a></li>
                    </ul>
                </div>

                {{-- Data Science --}}
                <div>
                    <a href="{{ route('course.hub', 'data-science') }}" class="flex items-center gap-2 mb-4 group">
                        <h3 class="font-bold text-secondary text-lg group-hover:underline">Data Science</h3>
                        <svg class="w-4 h-4 text-secondary opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                    <ul class="space-y-3">
                        <li><a href="{{ route('course.hub', 'data-science') }}" class="text-sm text-gray-600 hover:text-secondary transition-colors">Python & R Essentials</a></li>
                        <li><a href="{{ route('course.hub', 'data-science') }}" class="text-sm text-gray-600 hover:text-secondary transition-colors">Data Visualization (Tableau)</a></li>
                        <li><a href="{{ route('course.hub', 'data-science') }}" class="text-sm text-gray-600 hover:text-secondary transition-colors">Statistical Analysis</a></li>
                        <li><a href="{{ route('course.hub', 'data-science') }}" class="text-sm text-gray-600 hover:text-secondary transition-colors">Exploratory Data Analysis</a></li>
                    </ul>
                </div>

                {{-- Data Load --}}
                <div>
                    <a href="{{ route('course.hub', 'data-load') }}" class="flex items-center gap-2 mb-4 group">
                        <h3 class="font-bold text-secondary text-lg group-hover:underline">Data Load & ETL</h3>
                        <svg class="w-4 h-4 text-secondary opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                    <ul class="space-y-3">
                        <li><a href="{{ route('course.hub', 'data-load') }}" class="text-sm text-gray-600 hover:text-secondary transition-colors">ETL Pipelines (Airflow)</a></li>
                        <li><a href="{{ route('course.hub', 'data-load') }}" class="text-sm text-gray-600 hover:text-secondary transition-colors">Big Data (Hadoop & Spark)</a></li>
                        <li><a href="{{ route('course.hub', 'data-load') }}" class="text-sm text-gray-600 hover:text-secondary transition-colors">Cloud Data Warehouses</a></li>
                        <li><a href="{{ route('course.hub', 'data-load') }}" class="text-sm text-gray-600 hover:text-secondary transition-colors">Data Engineering Basics</a></li>
                    </ul>
                </div>

                {{-- Deep Learning --}}
                <div>
                    <a href="{{ route('course.hub', 'deep-learning') }}" class="flex items-center gap-2 mb-4 group">
                        <h3 class="font-bold text-secondary text-lg group-hover:underline">Deep Learning</h3>
                        <svg class="w-4 h-4 text-secondary opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                    <ul class="space-y-3">
                        <li><a href="{{ route('course.hub', 'deep-learning') }}" class="text-sm text-gray-600 hover:text-secondary transition-colors">Neural Networks (PyTorch)</a></li>
                        <li><a href="{{ route('course.hub', 'deep-learning') }}" class="text-sm text-gray-600 hover:text-secondary transition-colors">Computer Vision (CNN)</a></li>
                        <li><a href="{{ route('course.hub', 'deep-learning') }}" class="text-sm text-gray-600 hover:text-secondary transition-colors">NLP & Transformers</a></li>
                        <li><a href="{{ route('course.hub', 'deep-learning') }}" class="text-sm text-gray-600 hover:text-secondary transition-colors">TensorFlow Fundamentals</a></li>
                    </ul>
                </div>

                {{-- Optimization --}}
                <div>
                    <a href="{{ route('course.hub', 'optimization') }}" class="flex items-center gap-2 mb-4 group">
                        <h3 class="font-bold text-secondary text-lg group-hover:underline">Optimization</h3>
                        <svg class="w-4 h-4 text-secondary opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                    <ul class="space-y-3">
                        <li><a href="{{ route('course.hub', 'optimization') }}" class="text-sm text-gray-600 hover:text-secondary transition-colors">Linear Programming</a></li>
                        <li><a href="{{ route('course.hub', 'optimization') }}" class="text-sm text-gray-600 hover:text-secondary transition-colors">Metaheuristics & Algorithms</a></li>
                        <li><a href="{{ route('course.hub', 'optimization') }}" class="text-sm text-gray-600 hover:text-secondary transition-colors">Supply Chain Optimization</a></li>
                        <li><a href="{{ route('course.hub', 'optimization') }}" class="text-sm text-gray-600 hover:text-secondary transition-colors">Operations Research</a></li>
                    </ul>
                </div>

            </div>
        </div>
    </div>
</div>

{{-- DEGREES --}}
<div id="degrees" class="hidden dropdown-panel">
    <div class="container px-6 mx-auto">
        <div class="p-8 mb-8 bg-white rounded-xl shadow-sm border border-gray-100">
            <h2 class="mb-6 text-2xl font-bold text-gray-900 border-b pb-4">Academic Degrees & Levels</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                
                {{-- Early Education --}}
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="p-2 bg-orange-100 text-orange-600 rounded-lg">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <a href="{{ route('course.show', 'kids-creative-arts') }}" class="font-bold text-secondary text-lg hover:underline transition-colors">Kids & Early Ed</a>
                    </div>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-sm text-gray-600 hover:text-secondary transition-colors">Pre-School / Maternelle</a></li>
                        <li><a href="#" class="text-sm text-gray-600 hover:text-secondary transition-colors">Kindergarten</a></li>
                        <li><a href="#" class="text-sm text-gray-600 hover:text-secondary transition-colors">Primary School</a></li>
                        <li><a href="#" class="text-sm text-gray-600 hover:text-secondary transition-colors">Special Education (FALC)</a></li>
                    </ul>
                </div>

                {{-- Middle & High School --}}
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="p-2 bg-emerald-100 text-emerald-600 rounded-lg">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        </div>
                        <a href="{{ route('course.show', 'algebra-foundations') }}" class="font-bold text-secondary text-lg hover:underline transition-colors">Secondary Ed</a>
                    </div>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-sm text-gray-600 hover:text-secondary transition-colors">Middle School / Collège</a></li>
                        <li><a href="#" class="text-sm text-gray-600 hover:text-secondary transition-colors">High School / Lycée</a></li>
                        <li><a href="#" class="text-sm text-gray-600 hover:text-secondary transition-colors">Standardized Test Prep</a></li>
                        <li><a href="#" class="text-sm text-gray-600 hover:text-secondary transition-colors">Vocational Training</a></li>
                    </ul>
                </div>

                {{-- Higher Education --}}
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="p-2 bg-red-100 text-red-700 rounded-lg">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 14l9-5-9-5-9 5 9 5z"></path><path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"></path></svg>
                        </div>
                        <a href="{{ route('course.show', 'molecular-biology') }}" class="font-bold text-secondary text-lg hover:underline transition-colors">Higher Education</a>
                    </div>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-sm text-gray-600 hover:text-secondary transition-colors">Bachelor's Degree</a></li>
                        <li><a href="#" class="text-sm text-gray-600 hover:text-secondary transition-colors">Master's Degree</a></li>
                        <li><a href="#" class="text-sm text-gray-600 hover:text-secondary transition-colors">PhD / Doctorate</a></li>
                        <li><a href="#" class="text-sm text-gray-600 hover:text-secondary transition-colors">Academic Research</a></li>
                    </ul>
                </div>

                {{-- Professional --}}
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="p-2 bg-blue-100 text-blue-600 rounded-lg">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <a href="{{ route('course.show', 'sql-for-data-science') }}" class="font-bold text-secondary text-lg hover:underline transition-colors">Pro & Auto-Formation</a>
                    </div>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-sm text-gray-600 hover:text-secondary transition-colors">Certifications (AWS, Cisco)</a></li>
                        <li><a href="#" class="text-sm text-gray-600 hover:text-secondary transition-colors">Bootcamps & Crash Courses</a></li>
                        <li><a href="#" class="text-sm text-gray-600 hover:text-secondary transition-colors">Corporate Training</a></li>
                        <li><a href="#" class="text-sm text-gray-600 hover:text-secondary transition-colors">Continuous Learning</a></li>
                    </ul>
                </div>
                
            </div>
        </div>
    </div>
</div>

{{-- RESOURCES --}}
<div id="resources" class="hidden dropdown-panel">
    <div class="container px-6 mx-auto">
        <div class="p-8 mb-8 bg-white rounded-xl shadow-sm border border-gray-100">
            <h2 class="mb-6 text-2xl font-bold text-gray-900 border-b pb-4">Ressources et Documentation</h2>

            <div class="grid gap-8 md:grid-cols-3">
                {{-- Documentation --}}
                <div class="p-6 rounded-xl bg-gradient-to-br from-sky-50 to-blue-50 border border-sky-100">
                    <div class="flex items-center justify-center w-12 h-12 mb-4 bg-brand-primary rounded-lg">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <h3 class="mb-2 font-semibold text-gray-900">Documentation</h3>
                    <p class="mb-4 text-sm text-gray-600">Guides complets et références API</p>
                    <a href="{{ route('documentation.index') }}" class="text-sm font-medium text-secondary hover:text-brand-primary hover:underline transition-colors">Consulter →</a>
                </div>

                {{-- Centre d'aide --}}
                <div class="p-6 rounded-xl bg-gradient-to-br from-sky-50 to-sky-100 border border-sky-100">
                    <div class="flex items-center justify-center w-12 h-12 mb-4 bg-brand-primary rounded-lg">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192L5.636 18.364M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                    <h3 class="mb-2 font-semibold text-gray-900">Centre d'aide</h3>
                    <p class="mb-4 text-sm text-gray-600">Support technique et FAQ</p>
                    <a href="{{ route('help-center.index') }}" class="text-sm font-medium text-secondary hover:text-brand-primary hover:underline transition-colors">Accéder →</a>
                </div>

                {{-- Blog --}}
                <div class="p-6 rounded-xl bg-gradient-to-br from-blue-50 to-indigo-50 border border-blue-100">
                    <div class="flex items-center justify-center w-12 h-12 mb-4 bg-brand-primary rounded-lg">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                        </svg>
                    </div>
                    <h3 class="mb-2 font-semibold text-gray-900">Blog</h3>
                    <p class="mb-4 text-sm text-gray-600">Actualités et conseils e-commerce</p>
                    <a href="{{ route('blog.index') }}" class="text-sm font-medium text-secondary hover:text-brand-primary hover:underline transition-colors">Lire →</a>
                </div>
            </div>
        </div>
    </div>
</div>
