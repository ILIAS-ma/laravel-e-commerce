<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Détails du produit') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="md:flex">
                    <div class="md:w-1/2">
                        @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        @else
                        <div class="w-full h-96 bg-gray-200 flex items-center justify-center">
                            <span class="text-gray-400 text-xl">Pas d'image</span>
                        </div>
                        @endif
                    </div>
                    <div class="md:w-1/2 p-8">
                        <h1 class="text-3xl font-bold mb-4">{{ $product->name }}</h1>
                        @if($product->category)
                        <p class="text-gray-600 mb-4">Catégorie: <span class="font-semibold">{{ $product->category->name }}</span></p>
                        @endif
                        <p class="text-4xl font-bold text-blue-600 mb-6">{{ number_format($product->price, 2) }} €</p>
                        <p class="text-gray-700 mb-8">{{ $product->description }}</p>
                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mb-4">
                            @csrf
                            <button type="submit" class="w-full bg-green-500 text-white px-6 py-3 rounded-lg hover:bg-green-600 text-lg font-semibold">
                                Ajouter au panier
                            </button>
                        </form>
                        <a href="{{ route('products.index') }}" class="block text-center text-blue-600 hover:text-blue-800">
                            ← Retour aux produits
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
