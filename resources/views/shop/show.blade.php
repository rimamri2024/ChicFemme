@extends('layouts.site')

@section('content')
    <div class="bg-white">
        <!-- Breadcrumb -->
        <nav class="bg-gray-50 border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                <ol class="flex items-center space-x-2 text-sm">
                    <li>
                        <a href="{{ route('home') }}" class="text-gray-500 hover:text-gray-700">Accueil</a>
                    </li>
                    <li class="flex items-center">
                        <svg class="h-5 w-5 text-gray-400 mx-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <a href="{{ route('shop.index') }}" class="text-gray-500 hover:text-gray-700">Boutique</a>
                    </li>
                    <li class="flex items-center">
                        <svg class="h-5 w-5 text-gray-400 mx-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-gray-900 font-medium">{{ $product->name }}</span>
                    </li>
                </ol>
            </div>
        </nav>

        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
            <div class="lg:grid lg:grid-cols-2 lg:gap-12 lg:items-start">
                <!-- Image Section -->
                <div class="lg:sticky lg:top-24">
                    <div class="aspect-square bg-gray-100 rounded-2xl overflow-hidden shadow-2xl">
                        <img src="{{ $product->image ?? 'https://placehold.co/800x800' }}" 
                             alt="{{ $product->name }}"
                             class="w-full h-full object-center object-cover">
                    </div>
                </div>

                <!-- Product Info -->
                <div class="mt-10 lg:mt-0">
                    <!-- Category Badge -->
                    <div class="mb-4">
                        <a href="{{ route('shop.category', $product->category->slug) }}"
                            class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium bg-gradient-to-r from-pink-100 to-orange-100 text-pink-700 hover:from-pink-200 hover:to-orange-200 transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                            </svg>
                            {{ $product->category->name }}
                        </a>
                    </div>

                    <!-- Product Name -->
                    <h1 class="text-4xl font-extrabold tracking-tight text-gray-900 sm:text-5xl">
                        {{ $product->name }}
                    </h1>

                    <!-- Price -->
                    <div class="mt-6">
                        <div class="flex items-baseline">
                            <p class="text-5xl font-bold bg-gradient-to-r from-pink-600 to-orange-600 bg-clip-text text-transparent">
                                {{ number_format($product->price, 2) }} €
                            </p>
                            <p class="ml-3 text-sm text-gray-500">TTC</p>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mt-8">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">Description</h2>
                        <div class="prose prose-sm text-gray-600 leading-relaxed">
                            <p>{{ $product->description }}</p>
                        </div>
                    </div>

                    <!-- Product Details -->
                    <div class="mt-8 border-t border-gray-200 pt-8">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">Détails du produit</h2>
                        <dl class="space-y-4">
                            @if($product->color)
                                <div class="flex items-center">
                                    <dt class="w-32 text-sm font-medium text-gray-500">Couleur</dt>
                                    <dd class="flex items-center">
                                        <span class="inline-flex items-center px-4 py-2 rounded-lg bg-gray-100 text-gray-900 text-sm font-medium">
                                            {{ $product->color }}
                                        </span>
                                    </dd>
                                </div>
                            @endif
                            @if($product->size)
                                <div class="flex items-center">
                                    <dt class="w-32 text-sm font-medium text-gray-500">Taille</dt>
                                    <dd class="flex items-center">
                                        <span class="inline-flex items-center px-4 py-2 rounded-lg bg-gray-100 text-gray-900 text-sm font-medium">
                                            {{ $product->size }}
                                        </span>
                                    </dd>
                                </div>
                            @endif
                            @if(isset($product->stock))
                                <div class="flex items-center">
                                    <dt class="w-32 text-sm font-medium text-gray-500">Disponibilité</dt>
                                    <dd class="flex items-center">
                                        @if($product->stock > 0)
                                            <span class="inline-flex items-center px-4 py-2 rounded-lg bg-green-100 text-green-800 text-sm font-medium">
                                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                                </svg>
                                                En stock ({{ $product->stock }})
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-4 py-2 rounded-lg bg-red-100 text-red-800 text-sm font-medium">
                                                Rupture de stock
                                            </span>
                                        @endif
                                    </dd>
                                </div>
                            @endif
                        </dl>
                    </div>

                    <!-- Add to Cart Button -->
                    <div class="mt-10">
                        <button type="button"
                            class="w-full bg-gradient-to-r from-pink-500 to-orange-500 text-white font-semibold py-4 px-8 rounded-xl hover:from-pink-600 hover:to-orange-600 focus:outline-none focus:ring-2 focus:ring-pink-500 focus:ring-offset-2 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 flex items-center justify-center">
                            <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            Ajouter au panier
                        </button>

                        <div class="mt-6 flex items-center justify-center space-x-6 text-sm text-gray-500">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Livraison gratuite
                            </div>
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Retour sous 30 jours
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection