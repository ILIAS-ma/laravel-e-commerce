<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Commande #' . $order->id) }}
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

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Colonne principale -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Informations de la commande -->
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <div class="p-6">
                            <div class="grid grid-cols-2 gap-4 mb-6">
                                <div>
                                    <p class="text-gray-600">Date de commande</p>
                                    <p class="font-semibold">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-600">Client</p>
                                    <p class="font-semibold">{{ $order->user->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $order->user->email }}</p>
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
                                                @if($item->product->image ?? null)
                                                <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-12 h-12 object-cover rounded mr-3">
                                                @endif
                                                <span>{{ $item->product->name ?? 'Produit supprimé' }}</span>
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
                </div>

                <!-- Colonne latérale -->
                <div class="space-y-6">
                    <!-- Gestion du statut -->
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <div class="p-6">
                            <h3 class="font-semibold text-lg mb-4">Gestion de la commande</h3>

                            <div class="mb-4">
                                <p class="text-gray-600 mb-2">Statut actuel</p>
                                <span class="px-3 py-1 rounded-full text-sm 
                                    {{ $order->status === 'paid' ? 'bg-blue-100 text-blue-800' : 
                                       ($order->status === 'processing' ? 'bg-yellow-100 text-yellow-800' : 
                                       ($order->status === 'shipped' ? 'bg-purple-100 text-purple-800' : 
                                       ($order->status === 'delivered' ? 'bg-green-100 text-green-800' : 
                                       ($order->status === 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800')))) }}">
                                    @if($order->status === 'paid') Payé
                                    @elseif($order->status === 'processing') En préparation
                                    @elseif($order->status === 'shipped') Expédié
                                    @elseif($order->status === 'delivered') Livré
                                    @elseif($order->status === 'cancelled') Annulé
                                    @else En attente
                                    @endif
                                </span>
                            </div>

                            <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" class="mb-4">
                                @csrf
                                @method('PATCH')
                                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                                    Changer le statut
                                </label>
                                <select name="status" id="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 mb-3">
                                    <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>En attente</option>
                                    <option value="paid" {{ $order->status === 'paid' ? 'selected' : '' }}>Payé</option>
                                    <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>En préparation</option>
                                    <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Expédié</option>
                                    <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>Livré</option>
                                    <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Annulé</option>
                                </select>
                                <button type="submit" class="w-full bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                                    Mettre à jour
                                </button>
                            </form>

                            @if($order->shipping_address_line1)
                            <a href="{{ route('admin.orders.shipping-label', $order->id) }}"
                                class="block w-full bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 text-center mb-4">
                                📦 Télécharger le bon d'envoi (PDF)
                            </a>
                            @endif

                            <!-- Expédition Sendcloud -->
                            @if($order->easypost_shipment_id)
                            <div class="mt-4 p-4 bg-green-50 border border-green-200 rounded-lg">
                                <div class="flex items-center mb-3">
                                    <span class="text-2xl mr-2">✅</span>
                                    <p class="text-sm font-semibold text-green-800">Expédition créée et étiquette achetée</p>
                                </div>

                                @if($order->tracking_number)
                                <div class="mb-2">
                                    <p class="text-sm text-gray-700">
                                        <strong>Numéro de suivi:</strong>
                                        <span class="font-mono bg-white px-2 py-1 rounded">{{ $order->tracking_number }}</span>
                                    </p>
                                </div>
                                @endif

                                @if($order->shipping_carrier)
                                <p class="text-sm text-gray-600 mb-2">
                                    <strong>Transporteur:</strong> {{ $order->shipping_carrier }}
                                    @if($order->shipping_service)
                                    - {{ $order->shipping_service }}
                                    @endif
                                </p>
                                @endif

                                @if($order->shipping_cost)
                                <p class="text-sm text-gray-600 mb-3">
                                    <strong>Coût:</strong> {{ number_format($order->shipping_cost, 2) }} €
                                </p>
                                @endif

                                <div class="flex gap-2 mt-3">
                                    @if($order->tracking_url)
                                    <a href="{{ $order->tracking_url }}" target="_blank"
                                        class="flex-1 bg-blue-500 text-white px-3 py-2 rounded text-sm text-center hover:bg-blue-600">
                                        🔍 Suivre le colis
                                    </a>
                                    @endif
                                    <a href="{{ route('admin.orders.easypost-label', $order->id) }}"
                                        class="flex-1 bg-green-500 text-white px-3 py-2 rounded text-sm text-center hover:bg-green-600">
                                        📥 Télécharger l'étiquette
                                    </a>
                                </div>
                            </div>

                            @if(session('label_url'))
                            <div class="mt-3 p-3 bg-blue-50 border border-blue-200 rounded">
                                <p class="text-sm text-blue-800 mb-2">📦 Votre étiquette est prête !</p>
                                <a href="{{ session('label_url') }}" target="_blank"
                                    class="block w-full bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 text-center text-sm">
                                    Télécharger l'étiquette maintenant
                                </a>
                            </div>
                            @endif
                            @elseif(!empty($shippingRates) && $order->status !== 'shipped' && $order->status !== 'delivered')
                            <div class="mt-4">
                                <h4 class="font-semibold text-sm mb-2">Options de livraison Sendcloud</h4>
                                <form action="{{ route('admin.orders.create-shipment', $order->id) }}" method="POST" id="create-shipment-form">
                                    @csrf
                                    <div class="space-y-2 mb-3">
                                        @foreach($shippingRates as $index => $rate)
                                        @php
                                        $rateId = $rate['id'] ?? $rate['rate_id'] ?? '';
                                        $courier = $rate['courier']['name'] ?? $rate['courier_name'] ?? 'Transporteur';
                                        $service = $rate['service']['name'] ?? $rate['service_name'] ?? 'Service';
                                        $cost = $rate['total_charge'] ?? $rate['price'] ?? 0;
                                        $deliveryDate = $rate['estimated_delivery_date'] ?? null;
                                        @endphp
                                        <label class="flex items-start p-3 border-2 {{ $index === 0 ? 'border-indigo-500 bg-indigo-50' : 'border-gray-200' }} rounded-lg cursor-pointer hover:border-indigo-300 hover:bg-indigo-50 transition">
                                            <input type="radio" name="rate_id" value="{{ $rateId }}" {{ $index === 0 ? 'checked' : '' }} class="mt-1 mr-3">
                                            <div class="flex-1">
                                                <div class="font-semibold">{{ $courier }}</div>
                                                <div class="text-sm text-gray-600">{{ $service }}</div>
                                                @if($deliveryDate)
                                                <div class="text-xs text-gray-500 mt-1">📅 Livraison: {{ date('d/m/Y', strtotime($deliveryDate)) }}</div>
                                                @endif
                                            </div>
                                            <div class="font-bold text-indigo-600 ml-3">{{ number_format($cost, 2) }} €</div>
                                        </label>
                                        @endforeach
                                    </div>
                                    <button type="submit" class="w-full bg-purple-500 text-white px-4 py-2 rounded hover:bg-purple-600 text-sm font-semibold">
                                        🚀 Acheter et créer l'expédition Sendcloud
                                    </button>
                                    <p class="text-xs text-gray-500 text-center mt-2">
                                        L'étiquette sera générée automatiquement après l'achat
                                    </p>
                                </form>
                            </div>
                            @elseif(isset($shippingError))
                            <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded">
                                <p class="text-sm text-yellow-800 font-semibold mb-2">
                                    ⚠️ {{ $shippingError }}
                                </p>

                                @if(str_contains($shippingError, 'n\'est pas configuré'))
                                <p class="text-xs text-yellow-700 mt-2">
                                    Pour configurer Sendcloud, ajoutez dans votre fichier <code>.env</code> :<br>
                                    <code>SENDCLOUD_PUBLIC_KEY=votre_public_key</code><br>
                                    <code>SENDCLOUD_SECRET_KEY=votre_secret_key</code>
                                </p>
                                @elseif(str_contains($shippingError, 'permissions'))
                                <div class="text-xs text-yellow-700 mt-2 space-y-1">
                                    <p class="font-semibold">⚠️ Problème de permissions détecté</p>
                                    <p class="mt-2">Si vous rencontrez des problèmes avec Sendcloud, vérifiez :</p>
                                    <ul class="list-disc list-inside space-y-1 ml-2 mt-1">
                                        <li>Vos clés API sont correctes et actives dans le dashboard Sendcloud</li>
                                        <li>Les clés ont les permissions nécessaires pour créer des expéditions</li>
                                        <li>Votre compte Sendcloud est actif et configuré</li>
                                    </ul>
                                    <p class="mt-2 font-semibold">Solution recommandée :</p>
                                    <ol class="list-decimal list-inside space-y-1 ml-2">
                                        <li>Vérifiez vos clés API dans le dashboard Sendcloud</li>
                                        <li>Contactez le support Sendcloud si nécessaire : <a href="https://support.sendcloud.com" target="_blank" class="text-blue-600 underline">support.sendcloud.com</a></li>
                                        <li>Vérifiez que les clés sont correctement configurées dans votre fichier .env</li>
                                    </ol>
                                </div>
                                @elseif(str_contains($shippingError, 'invalide') || str_contains($shippingError, 'expirée'))
                                <p class="text-xs text-yellow-700 mt-2">
                                    Vérifiez que vos clés API sont correctes et actives dans le dashboard Sendcloud.
                                </p>
                                @endif
                            </div>
                            @elseif($order->status !== 'shipped' && $order->status !== 'delivered' && $order->shipping_address_line1)
                            <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded">
                                <p class="text-sm text-yellow-800">
                                    ⚠️ Aucune option de livraison disponible. Vérifiez la configuration Sendcloud.
                                </p>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Adresse de livraison -->
                    @if($order->shipping_address_line1)
                    <div class="bg-white rounded-lg shadow overflow-hidden">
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

                            @if($order->tracking_number)
                            <div class="mt-4 pt-4 border-t">
                                <h4 class="font-semibold mb-2">Informations d'expédition</h4>
                                <p class="text-sm"><strong>Numéro de suivi:</strong> {{ $order->tracking_number }}</p>
                                @if($order->shipping_carrier)
                                <p class="text-sm"><strong>Transporteur:</strong> {{ $order->shipping_carrier }}</p>
                                @endif
                                @if($order->shipping_service)
                                <p class="text-sm"><strong>Service:</strong> {{ $order->shipping_service }}</p>
                                @endif
                                @if($order->shipping_cost)
                                <p class="text-sm"><strong>Coût:</strong> {{ number_format($order->shipping_cost, 2) }} €</p>
                                @endif
                                @if($order->tracking_url)
                                <a href="{{ $order->tracking_url }}" target="_blank" class="text-sm text-blue-600 hover:underline mt-2 inline-block">
                                    🔍 Suivre le colis →
                                </a>
                                @endif
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <div class="mt-6 text-center">
                <a href="{{ route('admin.orders.index') }}" class="text-blue-600 hover:text-blue-800">
                    ← Retour à la liste des commandes
                </a>
            </div>
        </div>
    </div>
</x-app-layout>