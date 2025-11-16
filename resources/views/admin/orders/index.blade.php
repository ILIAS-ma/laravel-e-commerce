<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gestion des commandes') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
            @endif

            @if($orders->count() > 0)
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-50 border-b">
                                <th class="text-left py-3 px-6">N° Commande</th>
                                <th class="text-left py-3 px-6">Client</th>
                                <th class="text-left py-3 px-6">Date</th>
                                <th class="text-left py-3 px-6">Total</th>
                                <th class="text-left py-3 px-6">Statut</th>
                                <th class="text-right py-3 px-6">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="py-4 px-6 font-semibold">#{{ $order->id }}</td>
                                <td class="py-4 px-6">
                                    {{ $order->user->name }}<br>
                                    <span class="text-sm text-gray-500">{{ $order->user->email }}</span>
                                </td>
                                <td class="py-4 px-6">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                <td class="py-4 px-6 font-semibold">{{ number_format($order->total, 2) }} €</td>
                                <td class="py-4 px-6">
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
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <a href="{{ route('admin.orders.show', $order->id) }}"
                                        class="text-blue-600 hover:text-blue-800 mr-3">
                                        Voir
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4 border-t">
                    {{ $orders->links() }}
                </div>
            </div>
            @else
            <div class="bg-white rounded-lg shadow p-12 text-center">
                <p class="text-gray-500 text-lg">Aucune commande pour le moment.</p>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
