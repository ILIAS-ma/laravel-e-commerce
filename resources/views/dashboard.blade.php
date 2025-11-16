<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-semibold mb-4">Bienvenue, {{ Auth::user()->name }} !</h3>
                        @if(Auth::user()->isAdmin())
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                            <p class="font-semibold text-blue-800">👑 Vous êtes administrateur</p>
                        </div>
                        @else
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 mb-4">
                            <p class="font-semibold text-gray-800">👤 Vous êtes un utilisateur</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Explication des différences -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Utilisateur normal -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold mb-4 text-gray-800">👤 Utilisateur Normal</h3>
                        <ul class="space-y-2 text-sm text-gray-600">
                            <li class="flex items-start">
                                <span class="text-green-500 mr-2">✓</span>
                                <span>Voir et acheter des produits</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-green-500 mr-2">✓</span>
                                <span>Gérer son panier</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-green-500 mr-2">✓</span>
                                <span>Voir SES propres commandes uniquement</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-green-500 mr-2">✓</span>
                                <span>Modifier son profil</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-red-500 mr-2">✗</span>
                                <span>Ne peut PAS voir les commandes des autres</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-red-500 mr-2">✗</span>
                                <span>Ne peut PAS changer le statut des commandes</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-red-500 mr-2">✗</span>
                                <span>Ne peut PAS télécharger les bons d'envoi</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Administrateur -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold mb-4 text-blue-800">👑 Administrateur</h3>
                        <ul class="space-y-2 text-sm text-gray-600">
                            <li class="flex items-start">
                                <span class="text-green-500 mr-2">✓</span>
                                <span>Tout ce qu'un utilisateur peut faire</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-green-500 mr-2">✓</span>
                                <span>Voir TOUTES les commandes (de tous les clients)</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-green-500 mr-2">✓</span>
                                <span>Changer le statut des commandes</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-green-500 mr-2">✓</span>
                                <span>Télécharger les bons d'envoi (PDF)</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-green-500 mr-2">✓</span>
                                <span>Voir les adresses de livraison de tous les clients</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-green-500 mr-2">✓</span>
                                <span>Gérer la préparation et l'expédition</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-green-500 mr-2">✓</span>
                                <span>Accès au panneau d'administration</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Actions rapides -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <a href="{{ route('products.index') }}"
                    class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 hover:bg-gray-50 transition">
                    <h4 class="font-semibold mb-2">🛍️ Voir les produits</h4>
                    <p class="text-sm text-gray-600">Parcourir le catalogue</p>
                </a>
                <a href="{{ route('orders.index') }}"
                    class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 hover:bg-gray-50 transition">
                    <h4 class="font-semibold mb-2">📦 Mes commandes</h4>
                    <p class="text-sm text-gray-600">Voir mes commandes</p>
                </a>
                @if(Auth::user()->isAdmin())
                <a href="{{ route('admin.orders.index') }}"
                    class="bg-blue-50 overflow-hidden shadow-sm sm:rounded-lg p-6 hover:bg-blue-100 transition border border-blue-200">
                    <h4 class="font-semibold mb-2 text-blue-800">👑 Administration</h4>
                    <p class="text-sm text-blue-600">Gérer toutes les commandes</p>
                </a>
                @else
                <a href="{{ route('cart.index') }}"
                    class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 hover:bg-gray-50 transition">
                    <h4 class="font-semibold mb-2">🛒 Mon panier</h4>
                    <p class="text-sm text-gray-600">Voir mon panier</p>
                </a>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>