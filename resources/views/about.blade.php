@extends('layouts.site')

@section('content')
    <!-- Hero Section -->
    <div class="relative bg-gradient-to-br from-pink-500 via-pink-600 to-orange-500 overflow-hidden">
        <div class="absolute inset-0">
            <img class="w-full h-full object-cover mix-blend-overlay opacity-20"
                src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=1920&h=600&fit=crop"
                alt="Store background">
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <div class="text-center">
                <h1 class="text-5xl sm:text-6xl font-extrabold text-white tracking-tight mb-6">
                    À Propos de ChicFemme
                </h1>
                <p class="mt-4 max-w-2xl mx-auto text-xl text-white/90">
                    Votre destination mode depuis 2024
                </p>
            </div>
        </div>
    </div>

    <!-- Mission Section -->
    <div class="bg-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="lg:grid lg:grid-cols-2 lg:gap-16 items-center">
                <div>
                    <h2 class="text-4xl font-extrabold text-gray-900 mb-6">
                        Notre Vision
                    </h2>
                    <p class="text-lg text-gray-600 leading-relaxed mb-6">
                        Chez ChicFemme, nous croyons que chaque femme mérite de se sentir belle, confiante et unique. Notre
                        mission est de vous offrir des vêtements qui reflètent votre personnalité et célèbrent votre
                        individualité.
                    </p>
                    <p class="text-lg text-gray-600 leading-relaxed">
                        Nous sélectionnons avec soin chaque pièce de notre collection pour garantir qualité, confort et
                        style. De la femme moderne à la jeune fille dynamique, nous avons quelque chose pour chacune.
                    </p>
                </div>
                <div class="mt-10 lg:mt-0">
                    <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=800&h=600&fit=crop"
                        alt="Fashion" class="rounded-2xl shadow-2xl">
                </div>
            </div>
        </div>
    </div>

    <!-- Values Section -->
    <div class="bg-gradient-to-b from-gray-50 to-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-extrabold text-gray-900 sm:text-5xl">
                    Nos Valeurs
                </h2>
                <p class="mt-4 text-xl text-gray-600">
                    Ce qui nous guide au quotidien
                </p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white rounded-2xl shadow-lg p-8 hover:shadow-2xl transition-shadow duration-300">
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-pink-500 to-orange-500 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Qualité</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Nous sélectionnons uniquement des matériaux de première qualité pour garantir durabilité et confort.
                    </p>
                </div>

                <div class="bg-white rounded-2xl shadow-lg p-8 hover:shadow-2xl transition-shadow duration-300">
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Inclusivité</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Des collections pour toutes les femmes, toutes les morphologies et tous les styles.
                    </p>
                </div>

                <div class="bg-white rounded-2xl shadow-lg p-8 hover:shadow-2xl transition-shadow duration-300">
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Durabilité</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Engagement pour une mode responsable et respectueuse de l'environnement.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Section -->
    <div class="bg-gradient-to-r from-pink-500 to-orange-500 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <div class="text-5xl font-extrabold text-white mb-2">2024</div>
                    <div class="text-lg text-white/90">Année de création</div>
                </div>
                <div>
                    <div class="text-5xl font-extrabold text-white mb-2">1000+</div>
                    <div class="text-lg text-white/90">Clientes satisfaites</div>
                </div>
                <div>
                    <div class="text-5xl font-extrabold text-white mb-2">500+</div>
                    <div class="text-lg text-white/90">Produits</div>
                </div>
                <div>
                    <div class="text-5xl font-extrabold text-white mb-2">24/7</div>
                    <div class="text-lg text-white/90">Service client</div>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="bg-white py-20">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-extrabold text-gray-900 mb-6">
                Prête à découvrir votre style ?
            </h2>
            <p class="text-xl text-gray-600 mb-10">
                Explorez notre collection et trouvez les pièces parfaites pour vous
            </p>
            <a href="{{ route('shop.index') }}"
                class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-pink-500 to-orange-500 text-white text-lg font-semibold rounded-xl hover:from-pink-600 hover:to-orange-600 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                </svg>
                Découvrir la boutique
            </a>
        </div>
    </div>
@endsection