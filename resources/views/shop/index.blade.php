@extends('layouts.site')

@section('content')
    <div class="bg-gradient-to-b from-gray-50 to-white min-h-screen">
        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            </div>
        @endif

        <!-- Header Section -->
        <div class="bg-gradient-to-r from-pink-500 to-orange-500 text-white">
            <div class="max-w-7xl mx-auto py-16 px-4 sm:py-20 sm:px-6 lg:px-8">
                <div class="text-center">
                    <h1 class="text-4xl font-extrabold tracking-tight sm:text-5xl lg:text-6xl">
                        {{ isset($category) ? $category->name : 'Notre Boutique' }}
                    </h1>
                    <p class="mt-4 text-xl text-white/90 max-w-2xl mx-auto">
                        Découvrez nos dernières collections. Élégance et style pour toutes les occasions.
                    </p>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
            <div class="lg:grid lg:grid-cols-4 lg:gap-8">
                <!-- Enhanced Category Sidebar -->
                <aside class="hidden lg:block">
                    <div class="sticky top-24 space-y-6">
                        <!-- All Products Card -->
                        <div
                            class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 {{ !isset($category) ? 'ring-2 ring-pink-500' : '' }}">
                            <div class="relative h-48 bg-gradient-to-br from-pink-500 to-orange-500 overflow-hidden group">
                                <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?w=400&h=300&fit=crop"
                                    alt="Toutes les catégories"
                                    class="w-full h-full object-cover mix-blend-overlay opacity-50 group-hover:scale-110 transition-transform duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                                <div class="absolute bottom-4 left-4 right-4">
                                    <h3 class="text-xl font-bold text-white">Toutes les collections</h3>
                                    <p class="text-sm text-white/90 mt-1">Découvrez tous nos produits</p>
                                </div>
                            </div>
                            <div class="p-4 space-y-2">
                                <a href="{{ route('shop.index') }}"
                                    class="block w-full text-center py-2.5 px-4 rounded-lg font-semibold transition-all duration-200 {{ !isset($category) ? 'bg-gradient-to-r from-pink-500 to-orange-500 text-white shadow-lg' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                                    <svg class="w-4 h-4 inline-block mr-2" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                        </path>
                                    </svg>
                                    Voir tous les produits
                                </a>
                            </div>
                        </div>

                        <!-- Category Cards -->
                        @php
                            $categoryImages = [
                                'women' => 'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=400&h=300&fit=crop',
                                'girls' => 'https://images.unsplash.com/photo-1518831959646-742c3a14ebf7?w=400&h=300&fit=crop',
                                'sports' => 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?w=400&h=300&fit=crop',
                                'accessoires' => 'https://images.unsplash.com/photo-1492707892479-7bc8d5a4ee93?w=400&h=300&fit=crop'
                            ];
                        @endphp

                        @foreach(\App\Models\Category::all() as $cat)
                            <div
                                class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 {{ (isset($category) && $category->id == $cat->id) ? 'ring-2 ring-pink-500' : '' }}">
                                <div class="relative h-48 bg-gray-200 overflow-hidden group">
                                    <img src="{{ $categoryImages[strtolower($cat->slug)] ?? 'https://placehold.co/400x300' }}"
                                        alt="{{ $cat->name }}"
                                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                                    <div class="absolute bottom-4 left-4 right-4">
                                        <h3 class="text-xl font-bold text-white">{{ $cat->name }}</h3>
                                        <p class="text-sm text-white/90 mt-1">Collection exclusive</p>
                                    </div>
                                    @if(isset($category) && $category->id == $cat->id)
                                        <div class="absolute top-4 right-4">
                                            <span
                                                class="bg-white text-pink-600 text-xs font-bold px-3 py-1.5 rounded-full shadow-lg">
                                                Actif
                                            </span>
                                        </div>
                                    @endif
                                </div>
                                <div class="p-4 space-y-2">
                                    <a href="{{ route('shop.category', $cat->slug) }}"
                                        class="block w-full text-center py-2.5 px-4 rounded-lg font-semibold transition-all duration-200 {{ (isset($category) && $category->id == $cat->id) ? 'bg-gradient-to-r from-pink-500 to-orange-500 text-white shadow-lg' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                                        <svg class="w-4 h-4 inline-block mr-2" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                            </path>
                                        </svg>
                                        Voir la collection
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </aside>

                <!-- Products Grid -->
                <section class="lg:col-span-3 mt-8 lg:mt-0">
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @forelse($products as $product)
                            <div
                                class="group bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                                <div class="relative aspect-square overflow-hidden bg-gray-200">
                                    <img src="{{ $product->image ?? 'https://placehold.co/400x400' }}"
                                        alt="{{ $product->name }}"
                                        class="w-full h-full object-center object-cover group-hover:scale-110 transition-transform duration-500">

                                    <!-- Quick View Badge -->
                                    <div class="absolute top-4 right-4">
                                        <span
                                            class="bg-white/90 backdrop-blur-sm text-gray-900 text-xs font-semibold px-3 py-1.5 rounded-full shadow-lg">
                                            {{ number_format($product->price, 2) }} €
                                        </span>
                                    </div>

                                    <!-- Hover Overlay with Buttons -->
                                    <div
                                        class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                        <div class="absolute bottom-4 left-4 right-4 space-y-2">
                                            <button onclick="openBuyModal{{ $product->id }}()"
                                                class="block w-full bg-gradient-to-r from-pink-500 to-orange-500 text-white text-center py-3 px-4 rounded-lg font-semibold hover:from-pink-600 hover:to-orange-600 transition-colors duration-200 shadow-lg">
                                                <svg class="w-4 h-4 inline-block mr-2" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z">
                                                    </path>
                                                </svg>
                                                Acheter
                                            </button>
                                            <a href="{{ route('shop.show', $product->id) }}"
                                                class="block w-full bg-white text-gray-900 text-center py-3 px-4 rounded-lg font-semibold hover:bg-gray-100 transition-colors duration-200 shadow-lg">
                                                Voir les détails
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <div class="p-6">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2">
                                        <a href="{{ route('shop.show', $product->id) }}"
                                            class="hover:text-pink-600 transition-colors">
                                            {{ $product->name }}
                                        </a>
                                    </h3>
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-gray-500">{{ $product->category->name }}</span>
                                        @if($product->color)
                                            <span class="text-xs text-gray-400">{{ $product->color }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Buy Modal for each product -->
                            <div id="buyModal{{ $product->id }}"
                                class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
                                <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6">
                                    <div class="flex justify-between items-center mb-4">
                                        <h3 class="text-2xl font-bold text-gray-900">Acheter ce produit</h3>
                                        <button onclick="closeBuyModal{{ $product->id }}()"
                                            class="text-gray-400 hover:text-gray-600">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                        </button>
                                    </div>

                                    <div class="mb-6">
                                        <img src="{{ $product->image ?? 'https://placehold.co/400x400' }}"
                                            alt="{{ $product->name }}" class="w-full h-48 object-cover rounded-lg">
                                        <h4 class="mt-4 text-lg font-semibold">{{ $product->name }}</h4>
                                        <p class="text-2xl font-bold text-pink-600 mt-2">{{ number_format($product->price, 2) }}
                                            €</p>
                                    </div>

                                    <form action="{{ route('product.quickBuy', $product) }}" method="POST" class="space-y-4">
                                        @csrf
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Quantité</label>
                                            <input type="number" name="quantity" value="1" min="1"
                                                max="{{ $product->stock ?? 10 }}"
                                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                                        </div>

                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Adresse de
                                                livraison</label>
                                            <textarea name="shipping_address" rows="3" required
                                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent"
                                                placeholder="Entrez votre adresse complète..."></textarea>
                                        </div>

                                        <button type="submit"
                                            class="w-full bg-gradient-to-r from-pink-500 to-orange-500 text-white font-semibold py-3 px-4 rounded-lg hover:from-pink-600 hover:to-orange-600 transition-all duration-200 shadow-lg">
                                            Confirmer la commande
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <script>
                                function openBuyModal{{ $product->id }}() {
                                    document.getElementById('buyModal{{ $product->id }}').classList.remove('hidden');
                                }
                                function closeBuyModal{{ $product->id }}() {
                                    document.getElementById('buyModal{{ $product->id }}').classList.add('hidden');
                                }
                            </script>
                        @empty
                            <div class="col-span-3 text-center py-16">
                                <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                                    </path>
                                </svg>
                                <h3 class="mt-4 text-lg font-medium text-gray-900">Aucun produit trouvé</h3>
                                <p class="mt-2 text-sm text-gray-500">Essayez une autre catégorie ou revenez plus tard.</p>
                            </div>
                        @endforelse
                    </div>

                    <!-- Pagination -->
                    @if($products->hasPages())
                        <div class="mt-12">
                            {{ $products->links() }}
                        </div>
                    @endif
                </section>
            </div>
        </div>
    </div>
@endsection