<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Détails de la commande #' . $order->id) }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
            @endif

            <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
                <div class="p-6">
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div>
                            <p class="text-gray-600">Date de commande</p>
                            <p class="font-semibold">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600">Statut</p>
                            <span class="px-3 py-1 rounded-full text-sm 
                                {{ $order->status === 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                    </div>

                    <h3 class="font-semibold text-lg mb-4">Articles commandés</h3>
                    <table class="w-full">
                        <thead>
                            <tr class="border-b bg-gray-50">
                                <th class="text-left py-3 px-4">Produit</th>
                                <th class="text-left py-3 px-4">Quantité</th>
                                <th class="text-left py-3 px-4">Prix unitaire</th>
                                <th class="text-right py-3 px-4">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr class="border-b">
                                <td class="py-4 px-4">
                                    <div class="flex items-center">
                                        @if($item->product->image)
                                        <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-12 h-12 object-cover rounded mr-3">
                                        @endif
                                        <span>{{ $item->product->name }}</span>
                                    </div>
                                </td>
                                <td class="py-4 px-4">{{ $item->quantity }}</td>
                                <td class="py-4 px-4">{{ number_format($item->price, 2) }} €</td>
                                <td class="py-4 px-4 text-right font-semibold">{{ number_format($item->price * $item->quantity, 2) }} €</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="py-4 px-4 text-right font-bold text-lg">Total:</td>
                                <td class="py-4 px-4 text-right font-bold text-lg text-blue-600">{{ number_format($order->total, 2) }} €</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            @if($order->shipping_address_line1)
            <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
                <div class="p-6">
                    <h3 class="font-semibold text-lg mb-4">Adresse de livraison</h3>
                    <div class="text-gray-700">
                        @if($order->shipping_name)
                        <p class="font-semibold mb-2">{{ $order->shipping_name }}</p>
                        @endif
                        <p>{{ $order->shipping_address_line1 }}</p>
                        @if($order->shipping_address_line2)
                        <p>{{ $order->shipping_address_line2 }}</p>
                        @endif
                        <p>
                            @if($order->shipping_postal_code)
                            {{ $order->shipping_postal_code }}
                            @endif
                            @if($order->shipping_city)
                            {{ $order->shipping_city }}
                            @endif
                        </p>
                        @if($order->shipping_state)
                        <p>{{ $order->shipping_state }}</p>
                        @endif
                        @if($order->shipping_country)
                        <p class="mb-2">{{ strtoupper($order->shipping_country) }}</p>
                        @endif
                        @if($order->shipping_email)
                        <p class="mt-2"><strong>Email:</strong> {{ $order->shipping_email }}</p>
                        @endif
                        @if($order->shipping_phone)
                        <p><strong>Téléphone:</strong> {{ $order->shipping_phone }}</p>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            <div class="text-center">
                <a href="{{ route('orders.index') }}" class="text-blue-600 hover:text-blue-800">
                    ← Retour aux commandes
                </a>
            </div>
        </div>
    </div>
</x-app-layout>