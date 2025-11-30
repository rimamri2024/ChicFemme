@extends('layouts.site')

@section('content')
    @if(session('success'))
        <div class="bg-gradient-to-r from-green-400 to-green-500 text-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                <div class="flex items-center">
                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            </div>
        </div>
    @endif

    <!-- Hero Section -->
    <div class="relative bg-gradient-to-br from-pink-500 via-pink-600 to-orange-500 overflow-hidden">
        <div class="absolute inset-0">
            <img class="w-full h-full object-cover mix-blend-overlay opacity-20"
                src="https://images.unsplash.com/photo-1483985988355-763728e1935b?w=1920&h=1080&fit=crop"
                alt="Fashion background">
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 sm:py-32">
            <div class="text-center">
                <h1 class="text-5xl sm:text-6xl lg:text-7xl font-extrabold text-white tracking-tight mb-6">
                    <span class="block">La mode réinventée</span>
                    <span class="block text-yellow-300">pour vous</span>
                </h1>
                <p class="mt-6 max-w-2xl mx-auto text-xl sm:text-2xl text-white/90 leading-relaxed">
                    Découvrez notre nouvelle collection. Élégance, confort et style pour toutes les occasions.
                </p>
                <div class="mt-10 flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('shop.index') }}"
                        class="inline-flex items-center justify-center px-8 py-4 border-2 border-white text-lg font-semibold rounded-xl text-white bg-white/10 backdrop-blur-sm hover:bg-white hover:text-pink-600 transition-all duration-300 shadow-xl hover:shadow-2xl transform hover:-translate-y-1">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                        Voir la boutique
                    </a>
                    <a href="{{ route('about') }}"
                        class="inline-flex items-center justify-center px-8 py-4 border-2 border-white text-lg font-semibold rounded-xl text-white hover:bg-white/10 backdrop-blur-sm transition-all duration-300">
                        En savoir plus
                    </a>
                </div>
            </div>
        </div>
        <div class="absolute bottom-0 left-0 right-0 h-20 bg-gradient-to-t from-white to-transparent"></div>
    </div>

    <!-- Categories Section -->
    <div class="bg-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-extrabold text-gray-900 sm:text-5xl">
                    Nos Catégories
                </h2>
                <p class="mt-4 text-xl text-gray-600">
                    Explorez nos collections exclusives
                </p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                @php
                    $categories = [
                        ['name' => 'Women', 'slug' => 'women', 'image' => 'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=600&h=800&fit=crop', 'color' => 'from-pink-500 to-rose-500'],
                        ['name' => 'Girls', 'slug' => 'girls', 'image' => 'https://images.unsplash.com/photo-1518831959646-742c3a14ebf7?w=600&h=800&fit=crop', 'color' => 'from-purple-500 to-pink-500'],
                        ['name' => 'Sports', 'slug' => 'sports', 'image' => 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?w=600&h=800&fit=crop', 'color' => 'from-blue-500 to-cyan-500'],
                        ['name' => 'Accessoires', 'slug' => 'accessoires', 'image' => 'https://images.unsplash.com/photo-1492707892479-7bc8d5a4ee93?w=600&h=800&fit=crop', 'color' => 'from-orange-500 to-yellow-500']
                    ];
                @endphp

                @foreach($categories as $cat)
                    <a href="{{ route('shop.category', strtolower($cat['slug'])) }}"
                        class="group relative rounded-2xl overflow-hidden shadow-xl hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2">
                        <div class="aspect-[3/4] relative">
                            <img src="{{ $cat['image'] }}" alt="{{ $cat['name'] }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            <div
                                class="absolute inset-0 bg-gradient-to-t {{ $cat['color'] }} opacity-60 group-hover:opacity-70 transition-opacity">
                            </div>
                            <div class="absolute inset-0 flex items-end p-6">
                                <div class="w-full">
                                    <h3 class="text-3xl font-bold text-white mb-2">{{ $cat['name'] }}</h3>
                                    <div
                                        class="flex items-center text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                        <span class="text-sm font-medium">Découvrir</span>
                                        <svg class="w-5 h-5 ml-2 transform group-hover:translate-x-2 transition-transform"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Featured Products -->
    <div class="bg-gradient-to-b from-gray-50 to-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-extrabold text-gray-900 sm:text-5xl">
                    Produits Phares
                </h2>
                <p class="mt-4 text-xl text-gray-600">
                    Nos coups de cœur de la saison
                </p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @forelse($featuredProducts as $product)
                    <div
                        class="group bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                        <div class="relative aspect-square overflow-hidden bg-gray-100">
                            <img src="{{ $product->image ?? 'https://placehold.co/400x400' }}" alt="{{ $product->name }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            <div class="absolute top-4 right-4">
                                <span
                                    class="bg-gradient-to-r from-pink-500 to-orange-500 text-white text-sm font-bold px-4 py-2 rounded-full shadow-lg">
                                    {{ number_format($product->price, 2) }} €
                                </span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2">{{ $product->name }}</h3>
                            <p class="text-sm text-gray-500 mb-4">{{ $product->category->name }}</p>
                            <a href="{{ route('shop.show', $product->id) }}"
                                class="block w-full text-center bg-gradient-to-r from-pink-500 to-orange-500 text-white py-3 rounded-lg font-semibold hover:from-pink-600 hover:to-orange-600 transition-all duration-200 shadow-md hover:shadow-lg">
                                Voir le produit
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-4 text-center py-12">
                        <p class="text-gray-500">Aucun produit mis en avant pour le moment.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Newsletter Section -->
    <div class="bg-gradient-to-r from-pink-500 to-orange-500 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-3xl font-extrabold text-white sm:text-4xl">
                    Restez informée de nos nouveautés
                </h2>
                <p class="mt-4 text-lg text-white/90">
                    Inscrivez-vous à notre newsletter et recevez 10% de réduction sur votre première commande
                </p>
                <form class="mt-8 sm:flex justify-center gap-4">
                    <input type="email" placeholder="Votre adresse email"
                        class="w-full sm:w-96 px-6 py-4 rounded-lg text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-white">
                    <button type="submit"
                        class="mt-4 sm:mt-0 w-full sm:w-auto px-8 py-4 bg-white text-pink-600 font-bold rounded-lg hover:bg-gray-100 transition-colors shadow-lg">
                        S'inscrire
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection