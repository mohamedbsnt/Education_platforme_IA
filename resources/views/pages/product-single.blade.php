@extends('layouts.app')

{{-- Titre et description SEO --}}
@section('title', $product['title'] . ' - Furniro')
@section('description', strip_tags(substr($product['description'] ?? '', 0, 155)))

@section('content')
<div class="bg-white">
    <div class="container px-6 py-12 mx-auto">

        <!-- Fil d'Ariane -->
        <nav class="mb-8 text-sm text-gray-500">
            <a href="{{ route('home') }}" class="hover:text-brand-primary">Accueil</a>
            <span class="mx-2">›</span>
            <a href="{{ route('products.index') }}" class="hover:text-brand-primary">Produits</a>
            <span class="mx-2">›</span>
            <span class="text-gray-700">{{ $product['title'] }}</span>
        </nav>

        <div class="grid grid-cols-1 gap-12 lg:grid-cols-[1fr_400px]">
            <!-- Colonne de Gauche (Image, Reviews, Description) -->
            <div class="flex flex-col gap-12">
                <!-- Section Image Interactive -->
                <div x-data="{ activeImage: '{{ $product['image_url'] }}' }" class="flex gap-4">
                    <!-- Thumbnails (Vertical) -->
                    @if(!empty($product['thumbnails']))
                    <div class="flex flex-col gap-3 w-[72px] flex-shrink-0 overflow-y-auto max-h-[500px]" style="scrollbar-width: none; -ms-overflow-style: none;">
                        @foreach($product['thumbnails'] as $thumb)
                            <button @click="activeImage = '{{ $thumb }}'" 
                                    :class="activeImage === '{{ $thumb }}' ? 'border-blue-600 ring-1 ring-blue-600' : 'border-gray-200 hover:border-gray-400 opacity-90 hover:opacity-100'"
                                    class="border-2 rounded overflow-hidden transition-all w-[72px] h-[72px] bg-white">
                                <img src="{{ $thumb }}" class="w-full h-full object-cover" alt="Thumbnail">
                            </button>
                        @endforeach
                    </div>
                    @endif
                    
                    <!-- Main Image -->
                    <div class="flex-1 rounded p-1">
                        <div class="w-full relative flex flex-col rounded overflow-hidden">
                            <div class="p-4 border border-gray-200 bg-white shadow-soft rounded aspect-[4/3] flex items-center justify-center">
                                <img :src="activeImage" alt="{{ $product['title'] }}" 
                                     class="object-contain w-full h-full max-h-[500px] transition-opacity duration-300">
                            </div>
                        </div>
                        
                        <div class="flex flex-wrap items-center justify-between gap-4 mt-6">
                            <div class="flex bg-gray-100 p-1.5 rounded-full w-full lg:max-w-[400px]">
                                <button class="flex-1 px-4 py-2.5 text-sm font-bold text-white bg-blue-600 rounded-full shadow-md flex items-center justify-center gap-2 hover:bg-blue-700 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    Watch Video
                                </button>
                                <button class="flex-1 px-4 py-2.5 text-sm font-bold text-gray-600 hover:text-blue-600 rounded-full flex items-center justify-center gap-2 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                    Read PDF
                                </button>
                            </div>
                            <div class="flex items-center gap-3 text-sm text-gray-600 font-medium">
                                <span>Share</span>
                                <a href="#" class="w-6 h-6 flex items-center justify-center rounded-full text-gray-400 hover:text-blue-600 transition-colors">
                                    <svg class="w-4 h-4 fill-current"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg>
                                </a>
                                <a href="#" class="w-6 h-6 flex items-center justify-center rounded-full text-gray-400 hover:text-black transition-colors">
                                    <svg class="w-4 h-4 fill-current"><path d="M13.6823 10.6218L20.2391 3H18.6854L12.9921 9.61788L8.44486 3H3.2002L10.0765 13.0074L3.2002 21H4.75404L10.7663 14.0113L15.5685 21H20.8131L13.6819 10.6218H13.6823ZM11.5541 13.0956L10.8574 12.0991L5.31391 4.16971H7.70053L12.1742 10.5689L12.8709 11.5655L18.6861 19.8835H16.2995L11.5541 13.096V13.0956Z"/></svg>
                                </a>
                                <a href="#" class="w-6 h-6 flex items-center justify-center rounded-full text-gray-400 hover:text-secondary transition-colors">
                                    <svg class="w-4 h-4 fill-current"><path d="M12 2C6.477 2 2 6.477 2 12c0 4.237 2.636 7.855 6.356 9.312-.088-.791-.167-2.005.035-2.868.181-.768 1.171-4.97 1.171-4.97s-.299-.6-.299-1.486c0-1.39.806-2.428 1.81-2.428.853 0 1.264.64 1.264 1.408 0 .858-.546 2.14-.828 3.33-.236.995.5 1.807 1.481 1.807 1.778 0 3.143-1.876 3.143-4.58 0-2.39-1.72-4.06-4.173-4.06-2.825 0-4.485 2.119-4.485 4.312 0 .859.331 1.781.745 2.281.082.099.094.19.069.29-.078.324-.253 1.03-.288 1.173-.046.192-.153.234-.355.14C6.545 14.616 5.61 12.593 5.61 10.98c0-3.003 2.181-5.761 6.291-5.761 3.307 0 5.88 2.357 5.88 5.513 0 3.287-2.069 5.938-4.945 5.938-.966 0-1.876-.503-2.188-1.096l-.597 2.275c-.216.822-.796 1.85-1.189 2.478A9.957 9.957 0 0012 22c5.523 0 10-4.477 10-10S17.523 2 12 2z"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Description + Ce que les autres disent (SOUS L'IMAGE À GAUCHE) -->
                <div>
                    <!-- Description -->
                    <h2 class="mb-6 text-2xl font-bold text-gray-900 border-b pb-4">Description</h2>
                    @if(!empty($product['description']))
                    <div class="prose prose-lg text-gray-700 max-w-none prose-p:leading-relaxed prose-a:text-blue-600 hover:prose-a:underline mt-4 mb-12">
                        {!! $product['description'] !!}
                    </div>
                    @endif

                    <!-- What others say -->
                    <h2 class="mt-16 mb-6 text-2xl font-bold text-gray-900 border-b pb-4">What others say</h2>
                    <div class="space-y-6">
                        <div class="bg-gray-50 p-6 rounded-xl border border-gray-100 shadow-sm">
                            <p class="text-gray-700 italic text-lg leading-relaxed">"I used this to help some kiddos who needed an incentive to work at their desks. I love that you can change the goals and rewards!"</p>
                            <div class="flex items-center gap-2 mt-4 font-bold text-gray-900">
                                <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                Tawni V.
                            </div>
                        </div>
                        <div class="bg-gray-50 p-6 rounded-xl border border-gray-100 shadow-sm">
                            <p class="text-gray-700 italic text-lg leading-relaxed">"It is great to not have to spend time creating the resource and being able to quickly set this up instead."</p>
                            <div class="flex items-center gap-2 mt-4 font-bold text-gray-900">
                                <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                Amber B.
                            </div>
                        </div>
                    </div>
                    <button class="mt-6 px-6 py-2.5 text-sm font-bold border border-gray-300 rounded-full hover:bg-gray-100 transition-colors text-gray-800">
                        See 1,158 more reviews
                    </button>
                </div>
            </div>

            <!-- Colonne des informations (Right - STICKY) -->
            <div class="relative">
                <div class="sticky top-24 space-y-6">
                    <div>
                        @if(!empty($product['views']))
                        <span class="inline-flex items-center px-3 py-1 mb-4 text-xs font-bold text-blue-900 bg-blue-100 rounded-full">
                            <svg class="w-3.5 h-3.5 mr-1.5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/><path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/></svg>
                            {{ $product['views'] }}
                        </span>
                        @endif
                        
                        <h1 class="mb-3 text-2xl lg:text-3xl font-extrabold text-gray-900 leading-tight tracking-tight">{{ $product['title'] }}</h1>
                        
                        <!-- Évaluation -->
                        <div class="flex items-center gap-2 text-sm mb-6">
                            <div class="flex text-blue-600">
                                @for ($i = 0; $i < 5; $i++)
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                    </svg>
                                @endfor
                            </div>
                            <span class="font-extrabold text-gray-900">{{ $product['rating_score'] ?? '5.0' }}</span>
                            <a href="#reviews" class="text-gray-500 hover:underline font-medium">({{ $product['rating_count'] ?? '2' }} ratings) ▼</a>
                        </div>
                    </div>

                    <!-- Auteur -->
                    <div class="flex items-center gap-4 bg-gray-50 p-4 rounded-xl border border-gray-100">
                        <img src="https://randomuser.me/api/portraits/women/44.jpg" class="w-12 h-12 rounded-full ring-2 ring-white shadow-sm bg-gray-200">
                        <div class="flex-1">
                            <a href="#" class="font-bold text-gray-900 hover:text-blue-600 block text-lg">{{ $product['author'] ?? 'Brilliant Eduprints' }}</a>
                            <span class="text-sm text-gray-500">{{ $product['followers'] ?? '10k Followers' }}</span>
                        </div>
                        <button class="flex items-center gap-1.5 px-3 py-1.5 text-sm font-bold text-blue-700 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100 transition-colors shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                            Follow
                        </button>
                    </div>

                    <!-- Prix -->
                    <div class="bg-gray-50 p-6 rounded-xl border border-gray-100 mt-2">
                        <p class="text-4xl font-extrabold text-gray-900 mb-6">{{ $product['price'] }}</p>

                        <!-- Actions -->
                        <div class="flex flex-col gap-2.5">
                            <a href="#" class="w-full py-2.5 px-5 text-sm md:text-base font-bold tracking-wide text-center text-white transition-all duration-300 transform rounded-full shadow-md bg-gradient-to-r from-[#172554] via-blue-600 to-sky-400 hover:from-[#1e3a8a] hover:via-blue-700 hover:to-sky-500 hover:shadow-lg hover:-translate-y-0.5">
                                Add to cart
                            </a>
                            <button class="w-full py-2.5 px-5 text-sm md:text-base font-bold text-center text-blue-900 bg-white border-2 border-blue-200 transition-all duration-300 rounded-full shadow-sm hover:bg-blue-50 hover:border-blue-300 flex items-center justify-center gap-2">
                                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path>
                                </svg>
                                Wish List
                            </button>
                        </div>
                    </div>

                    <!-- Spécifications / Highlights -->
                    @if(!empty($product['highlights']))
                    <div class="pt-6">
                        <h3 class="mb-5 text-xl font-bold text-gray-900">Highlights</h3>
                        <div class="space-y-4 text-gray-700 text-[15px]">
                            @if(isset($product['highlights']['Digital downloads']))
                            <div class="flex items-start gap-4 p-3 bg-white rounded-lg border border-gray-100 shadow-sm">
                                <svg class="w-[22px] h-[22px] text-gray-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"></path></svg>
                                <div><span class="font-bold text-gray-900 block mb-0.5">Digital downloads</span> {{ $product['highlights']['Digital downloads'] }}</div>
                            </div>
                            @endif
                            @if(isset($product['highlights']['Grades']))
                            <div class="flex items-start gap-4 p-3 bg-white rounded-lg border border-gray-100 shadow-sm">
                                <svg class="w-[22px] h-[22px] text-gray-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"></path></svg>
                                <div><span class="font-bold text-gray-900 block mb-0.5">Grades</span> {{ $product['highlights']['Grades'] }}</div>
                            </div>
                            @endif
                            @if(isset($product['highlights']['Tags']))
                            <div class="flex items-start gap-4 p-3 bg-white rounded-lg border border-gray-100 shadow-sm">
                                <svg class="w-[22px] h-[22px] text-gray-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                                <div><span class="font-bold text-gray-900 block mb-0.5">Tags</span> <span class="leading-relaxed">{{ $product['highlights']['Tags'] }}</span></div>
                            </div>
                            @endif
                            @if(isset($product['highlights']['Pages']))
                            <div class="flex items-start gap-4 p-3 bg-white rounded-lg border border-gray-100 shadow-sm">
                                <svg class="w-[22px] h-[22px] text-gray-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                <div><span class="font-bold text-gray-900 block mb-0.5">Pages</span> {{ $product['highlights']['Pages'] }}</div>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Questions & Answers -->
        <div class="pt-12 mt-16 border-t border-gray-200">
            <h2 class="mb-6 text-2xl font-bold text-gray-800">Questions & Answers</h2>
            <p class="mb-8 text-gray-600">
                Please <a href="{{ route('login') }}" class="font-medium text-brand-primary hover:underline">log in</a> to post a question.
            </p>

            <!-- Q&A Item -->
            <div class="flex gap-4">
                <div class="flex-shrink-0">
                    <div class="flex items-center justify-center w-12 h-12 font-medium text-gray-600 bg-gray-200 rounded-full">
                        KD
                    </div>
                </div>
                <div class="flex-1" x-data="{ qExpanded: false, aExpanded: false }">
                    <p class="text-sm text-gray-500">
                        <strong class="text-gray-800">Question</strong> | March 24, 2022 from KATIE D.
                    </p>
                    <p :class="qExpanded ? '' : 'line-clamp-2'" class="mt-2 text-gray-700 transition-all duration-300">
                        Hi, Looking to purchase this product but am looking for a 3-token board with 3 rules. Is this possible? Thanks! Katie. I wanted to add some more text here to see if the show more button actually does something interactively on click when expanded.
                    </p>
                    <div class="flex items-center justify-between mt-2">
                        <button @click="qExpanded = !qExpanded" class="text-sm font-medium transition-colors text-blue-600 hover:text-blue-700 hover:underline">
                            <span x-text="qExpanded ? 'Show Less' : 'Show More'"></span> <span class="pl-1" :class="qExpanded ? 'inline-block rotate-180 transition-transform' : 'inline-block transition-transform'">▼</span>
                        </button>
                        <button class="text-gray-400 transition-colors hover:text-blue-600"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"></path></svg></button>
                    </div>

                    <!-- Answer -->
                    <div class="p-6 mt-4 transition-shadow border border-gray-200 rounded-xl bg-gray-50 hover:shadow-soft">
                        <div class="flex gap-4">
                            <div class="flex-shrink-0">
                                <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Seller" class="w-10 h-10 rounded-full shadow-sm">
                            </div>
                            <div class="flex-1">
                                <p class="text-sm text-gray-500">
                                    <strong class="text-gray-800">Answer</strong> | March 24, 2022 from NoodleNook (TPT Seller)
                                </p>
                                <p :class="aExpanded ? '' : 'line-clamp-2'" class="mt-2 text-gray-700 transition-all duration-300">
                                    Hey Katie! Yes, that's possible. Give me until end of day on Monday and I'll update the resource to include that format. If you have any other questions, feel free to ask. We love helping out!
                                </p>
                                <div class="flex items-center justify-between mt-2">
                                    <button @click="aExpanded = !aExpanded" class="text-sm font-medium transition-colors text-blue-600 hover:text-blue-700 hover:underline">
                                        <span x-text="aExpanded ? 'Show Less' : 'Show More'"></span> <span class="pl-1" :class="aExpanded ? 'inline-block rotate-180 transition-transform' : 'inline-block transition-transform'">▼</span>
                                    </button>
                                    <button class="text-gray-400 transition-colors hover:text-blue-600"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"></path></svg></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reviews -->
        <div class="pt-12 mt-16 border-t border-gray-200">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-2xl font-bold text-gray-800">Reviews</h2>
            </div>
            
            <div class="grid grid-cols-1 gap-12 lg:grid-cols-3">
                <!-- Overall Rating -->
                <div>
                    <div class="text-6xl font-bold text-gray-800">4.9</div>
                    <div class="flex mt-2 text-2xl text-blue-500">
                        ⭐⭐⭐⭐⭐
                    </div>
                    <div class="mt-1 text-sm text-gray-500">
                        <span class="font-medium text-gray-800">1160</span> ratings
                    </div>
                    
                    <div class="w-4/5 mt-6 space-y-2 text-sm text-gray-500">
                        <div class="flex items-center gap-3"><span class="w-4 font-bold text-blue-500 text-right">5 ★</span> <div class="w-full h-2 bg-gray-200 rounded-full overflow-hidden"><div class="h-full bg-blue-500" style="width: 90%"></div></div> <span class="w-8 text-right">1045</span></div>
                        <div class="flex items-center gap-3"><span class="w-4 font-bold text-blue-500 text-right">4 ★</span> <div class="w-full h-2 bg-gray-200 rounded-full overflow-hidden"><div class="h-full bg-blue-500" style="width: 10%"></div></div> <span class="w-8 text-right">111</span></div>
                        <div class="flex items-center gap-3"><span class="w-4 font-bold text-blue-500 text-right">3 ★</span> <div class="w-full h-2 bg-gray-200 rounded-full overflow-hidden"><div class="h-full bg-blue-500" style="width: 1%"></div></div> <span class="w-8 text-right">1</span></div>
                        <div class="flex items-center gap-3"><span class="w-4 font-bold text-blue-500 text-right">2 ★</span> <div class="w-full h-2 bg-gray-200 rounded-full overflow-hidden"><div class="h-full bg-blue-500" style="width: 0%"></div></div> <span class="w-8 text-right">0</span></div>
                        <div class="flex items-center gap-3"><span class="w-4 font-bold text-blue-500 text-right">1 ★</span> <div class="w-full h-2 bg-gray-200 rounded-full overflow-hidden"><div class="h-full bg-blue-500" style="width: 1%"></div></div> <span class="w-8 text-right">3</span></div>
                    </div>
                </div>

                <!-- Grades Chart -->
                <div class="lg:col-span-1">
                    <h3 class="font-bold text-gray-800">Grades used with</h3>
                    <div class="flex items-end h-32 gap-1 mt-6 lg:gap-2">
                        <div class="flex flex-col items-center flex-1 w-full gap-1"><span class="text-xs font-medium text-gray-500">148</span><div class="w-full bg-blue-500 rounded-t-sm lg:rounded-t-md" style="height: 44%"></div><span class="text-xs text-gray-500">PreK</span></div>
                        <div class="flex flex-col items-center flex-1 w-full gap-1"><span class="text-xs font-medium text-gray-500">327</span><div class="w-full bg-blue-500 rounded-t-sm lg:rounded-t-md" style="height: 97%"></div><span class="text-xs text-gray-500">K</span></div>
                        <div class="flex flex-col items-center flex-1 w-full gap-1"><span class="text-xs font-medium text-gray-500">336</span><div class="w-full bg-blue-500 rounded-t-sm lg:rounded-t-md" style="height: 100%"></div><span class="text-xs text-gray-500">1st</span></div>
                        <div class="flex flex-col items-center flex-1 w-full gap-1"><span class="text-xs font-medium text-gray-500">260</span><div class="w-full bg-blue-500 rounded-t-sm lg:rounded-t-md" style="height: 77%"></div><span class="text-xs text-gray-500">2nd</span></div>
                        <div class="flex flex-col items-center flex-1 w-full gap-1"><span class="text-xs font-medium text-gray-500">193</span><div class="w-full bg-blue-500 rounded-t-sm lg:rounded-t-md" style="height: 57%"></div><span class="text-xs text-gray-500">3rd</span></div>
                        <div class="flex flex-col items-center flex-1 w-full gap-1"><span class="text-xs font-medium text-gray-500">118</span><div class="w-full bg-blue-500 rounded-t-sm lg:rounded-t-md" style="height: 35%"></div><span class="text-xs text-gray-500">4th</span></div>
                        <div class="flex flex-col items-center flex-1 w-full gap-1"><span class="text-xs font-medium text-gray-500">109</span><div class="w-full bg-blue-500 rounded-t-sm lg:rounded-t-md" style="height: 32%"></div><span class="text-xs text-gray-500">5th</span></div>
                    </div>
                </div>

                <!-- What Customers Are Saying -->
                <div class="lg:col-span-1 lg:pl-8">
                    <h3 class="mb-5 font-bold text-gray-800">What customers are saying</h3>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between text-sm transition-transform hover:translate-x-1">
                            <div class="flex items-center gap-2">
                                <div class="flex items-center justify-center w-5 h-5 text-white rounded-full bg-blue-600 shadow-sm">✓</div>
                                <span class="text-gray-700">Met expectations</span>
                            </div>
                            <span class="font-medium text-gray-800">100%</span>
                        </div>
                        <div class="flex items-center justify-between text-sm transition-transform hover:translate-x-1">
                            <div class="flex items-center gap-2">
                                <div class="flex items-center justify-center w-5 h-5 text-white rounded-full bg-blue-600 shadow-sm">✓</div>
                                <span class="text-gray-700">Is a great value</span>
                            </div>
                            <span class="font-medium text-gray-800">100%</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabs -->
            <div class="pt-8 mt-12 border-t border-gray-200" x-data="{ activeTab: 'this' }">
                <div class="flex gap-8 mb-6 border-b border-gray-200">
                    <button @click="activeTab = 'this'" 
                            :class="activeTab === 'this' ? 'border-blue-600 text-blue-600 font-bold' : 'border-transparent text-gray-500 font-medium hover:text-gray-800'"
                            class="pb-4 text-sm tracking-wide transition-all duration-300 border-b-2">THIS PRODUCT (1,160)</button>
                    <button @click="activeTab = 'all'" 
                            :class="activeTab === 'all' ? 'border-blue-600 text-blue-600 font-bold' : 'border-transparent text-gray-500 font-medium hover:text-gray-800'"
                            class="pb-4 text-sm tracking-wide transition-all duration-300 border-b-2">ALL PRODUCTS (13,497)</button>
                </div>

                <!-- Filters -->
                <div class="flex flex-wrap items-center justify-between gap-4 mb-10">
                    <div class="flex items-center gap-2 text-sm font-medium text-blue-600">
                        <div class="flex items-center justify-center w-5 h-5 text-white rounded-full bg-blue-600 shadow-sm">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                        </div>
                        All verified TPT purchases
                    </div>
                    <div class="flex gap-3">
                        <select class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-gray-100/80 rounded-full appearance-none pr-10 border border-transparent hover:border-gray-300 transition outline-none shadow-sm" style="background-image: url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20width%3D%2220%22%20height%3D%2220%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cpath%20d%3D%22M5.293%207.293a1%201%200%20011.414%200L10%2010.586l3.293-3.293a1%201%200%20111.414%201.414l-4%204a1%201%200%2001-1.414%200l-4-4a1%201%200%20010-1.414z%22%20fill%3D%22%234B5563%22%2F%3E%3C%2Fsvg%3E'); background-size: 20px; background-repeat: no-repeat; background-position: right 12px center;"><option>All ratings</option></select>
                        <select class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-gray-100/80 rounded-full appearance-none pr-10 border border-transparent hover:border-gray-300 transition outline-none shadow-sm" style="background-image: url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20width%3D%2220%22%20height%3D%2220%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cpath%20d%3D%22M5.293%207.293a1%201%200%20011.414%200L10%2010.586l3.293-3.293a1%201%200%20111.414%201.414l-4%204a1%201%200%2001-1.414%200l-4-4a1%201%200%20010-1.414z%22%20fill%3D%22%234B5563%22%2F%3E%3C%2Fsvg%3E'); background-size: 20px; background-repeat: no-repeat; background-position: right 12px center;"><option>All grades</option></select>
                        <select class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-gray-100/80 rounded-full appearance-none pr-10 border border-transparent hover:border-gray-300 transition outline-none shadow-sm" style="background-image: url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20width%3D%2220%22%20height%3D%2220%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cpath%20d%3D%22M5.293%207.293a1%201%200%20011.414%200L10%2010.586l3.293-3.293a1%201%200%20111.414%201.414l-4%204a1%201%200%2001-1.414%200l-4-4a1%201%200%20010-1.414z%22%20fill%3D%22%234B5563%22%2F%3E%3C%2Fsvg%3E'); background-size: 20px; background-repeat: no-repeat; background-position: right 12px center;"><option>Population</option></select>
                        <select class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-transparent rounded-full appearance-none pr-10 border border-gray-300 hover:border-gray-400 transition outline-none" style="background-image: url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20width%3D%2220%22%20height%3D%2220%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cpath%20d%3D%22M5.293%207.293a1%201%200%20011.414%200L10%2010.586l3.293-3.293a1%201%200%20111.414%201.414l-4%204a1%201%200%2001-1.414%200l-4-4a1%201%200%20010-1.414z%22%20fill%3D%22%234B5563%22%2F%3E%3C%2Fsvg%3E'); background-size: 20px; background-repeat: no-repeat; background-position: right 12px center;"><option>Sort by: Most recent</option></select>
                    </div>
                </div>

                <!-- Review List -->
                <div class="space-y-12">
                    <!-- Review 1 -->
                    <div class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
                        <div class="lg:col-span-2">
                            <h4 class="font-bold text-gray-800">great resource</h4>
                            <div class="flex items-center gap-2 mt-2 mb-3">
                                <div class="flex text-blue-500">⭐⭐⭐⭐⭐</div>
                                <span class="text-sm text-gray-500">March 29, 2026</span>
                            </div>
                            <p class="text-gray-700">Great resource, students enjoyed. Will use again next year!</p>
                        </div>
                        <div class="text-sm lg:col-span-1 border-l-0 lg:border-l border-gray-100 lg:pl-8">
                            <h5 class="font-bold text-gray-800">Michelle P.</h5>
                            <p class="text-gray-500 mt-1">1,218 reviews • Texas</p>
                            <p class="mt-4 text-gray-700"><span class="font-medium text-gray-500">Grades taught:</span> PreK, K, 1st, 2nd</p>
                        </div>
                    </div>

                    <!-- Review 2 -->
                    <div class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
                        <div class="lg:col-span-2">
                            <h4 class="font-bold text-gray-800">Great Time Saver!</h4>
                            <div class="flex items-center gap-2 mt-2 mb-3">
                                <div class="flex text-blue-500">⭐⭐⭐⭐⭐</div>
                                <span class="text-sm text-gray-500">March 29, 2026</span>
                            </div>
                            <p class="text-gray-700">Thank you for creating this. It has saved me so much time!</p>
                        </div>
                        <div class="text-sm lg:col-span-1 border-l-0 lg:border-l border-gray-100 lg:pl-8">
                            <h5 class="font-bold text-gray-800">Life at the River-Jennifer Brewer <span class="font-normal text-gray-500">(TPT Seller)</span></h5>
                            <p class="text-gray-500 mt-1">1,052 reviews • Georgia</p>
                            <p class="mt-4 text-gray-700"><span class="font-medium text-gray-500">Grades taught:</span> 4th</p>
                            <p class="mt-1 text-gray-700"><span class="font-medium text-gray-500">Student populations:</span> Autism, Learning difficulties</p>
                        </div>
                    </div>
                </div>
                
                <div class="max-w-sm mx-auto mt-10 mb-8">
                    <button class="w-full py-3.5 font-bold border-2 border-blue-600 rounded-full text-blue-600 hover:bg-blue-600 hover:text-white transition-all duration-300 shadow-sm">See all 1,160 reviews</button>
                </div>
            </div>
        </div>

        <!-- Produits associés (You may also like) -->
        @if(!empty($relatedProducts))
        <div class="pt-16 mt-12 border-t border-gray-200">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-2xl font-semibold text-gray-900">You may also like</h2>
                <div class="flex gap-2">
                    <button class="flex items-center justify-center w-8 h-8 text-gray-400 transition-colors border border-gray-200 rounded-full shadow-sm hover:bg-blue-600 hover:text-white hover:border-blue-600">&lt;</button>
                    <button class="flex items-center justify-center w-8 h-8 text-gray-800 transition-colors border border-gray-200 rounded-full shadow-sm hover:bg-blue-600 hover:text-white hover:border-blue-600">&gt;</button>
                </div>
            </div>
            
            <div class="grid grid-cols-2 gap-4 md:grid-cols-4 lg:gap-6">
                @foreach($relatedProducts as $related)
                    <a href="{{ route('product.show', $related['slug'] ?? 'demo') }}" class="block transition-transform duration-300 transform group hover:-translate-y-1">
                        <div class="p-1 mb-3 bg-white border border-gray-200 rounded-none shadow-sm transition-shadow group-hover:shadow-soft group-hover:border-blue-600/50">
                            <!-- Le background et la bordure autour img mime le style TPT -->
                            <img src="{{ url($related['image_url'] ?? 'test.jpg') }}" alt="{{ $related['title'] }}" class="block object-cover w-full bg-gray-100 aspect-square">
                        </div>
                        <h3 class="mb-1 text-sm font-medium leading-tight text-gray-700 transition-colors line-clamp-2 group-hover:underline group-hover:text-blue-600">{{ $related['title'] }}</h3>
                        <div class="flex items-center gap-2 mt-2 text-sm text-gray-600">
                            <span class="font-bold text-gray-800">{{ $related['price'] }}</span>
                            <span class="text-xs line-through text-gray-400">{{ $related['old_price'] ? $related['old_price'] : '' }}</span>
                            
                            <!-- Rating stars TPT style -->
                            <div class="flex items-center gap-1 pb-1 ml-auto text-xs text-blue-500">
                                <span>★</span> <span class="font-medium text-gray-700">5.0</span> <span class="text-gray-400">(2)</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
            <!-- Points de pagination du carousel illustratifs -->
            <div class="flex justify-center gap-2 mt-8">
                <div class="w-2 h-2 transition-transform transform scale-125 rounded-full bg-blue-600"></div>
                <div class="w-2 h-2 transition-colors bg-gray-300 rounded-full cursor-pointer hover:bg-gray-400"></div>
            </div>
        </div>
        @endif

    </div>
</div>
@endsection