<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Panier') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
            @endif

            @if(count($cart) > 0)
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="p-6">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b">
                                <th class="text-left py-3">Produit</th>
                                <th class="text-left py-3">Prix</th>
                                <th class="text-left py-3">Quantité</th>
                                <th class="text-left py-3">Total</th>
                                <th class="text-right py-3">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cart as $id => $item)
                            <tr class="border-b">
                                <td class="py-4">
                                    <div class="flex items-center">
                                        @if($item['image'])
                                        <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}"
                                            class="w-16 h-16 object-cover rounded mr-4">
                                        @endif
                                        <span class="font-semibold">{{ $item['name'] }}</span>
                                    </div>
                                </td>
                                <td class="py-4">{{ number_format($item['price'], 2) }} €</td>
                                <td class="py-4">
                                    <form action="{{ route('cart.update', $id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1"
                                            class="w-20 rounded border-gray-300" onchange="this.form.submit()">
                                    </form>
                                </td>
                                <td class="py-4 font-semibold">
                                    {{ number_format($item['price'] * $item['quantity'], 2) }} €</td>
                                <td class="py-4 text-right">
                                    <form action="{{ route('cart.remove', $id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="py-4 text-right font-bold text-lg">Total:</td>
                                <td class="py-4 font-bold text-lg text-blue-600">{{ number_format($total, 2) }} €</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <div class="bg-gray-50 px-6 py-4 flex justify-between">
                    <form action="{{ route('cart.clear') }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800">Vider le panier</button>
                    </form>
                    @auth
                    <a href="{{ route('checkout.show') }}"
                        class="bg-green-500 text-white px-6 py-2 rounded hover:bg-green-600 inline-block">
                        Passer la commande
                    </a>
                    @else
                    <a href="{{ route('login') }}" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600">
                        Se connecter pour commander
                    </a>
                    @endauth
                </div>
            </div>
            @else
            <div class="bg-white rounded-lg shadow p-12 text-center">
                <p class="text-gray-500 text-lg mb-4">Votre panier est vide.</p>
                <a href="{{ route('products.index') }}" class="text-blue-600 hover:text-blue-800">
                    Continuer vos achats →
                </a>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>