<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mes commandes') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if($orders->count() > 0)
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-50 border-b">
                                <th class="text-left py-3 px-6">N° Commande</th>
                                <th class="text-left py-3 px-6">Date</th>
                                <th class="text-left py-3 px-6">Total</th>
                                <th class="text-left py-3 px-6">Statut</th>
                                <th class="text-right py-3 px-6">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="py-4 px-6">#{{ $order->id }}</td>
                                <td class="py-4 px-6">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                <td class="py-4 px-6 font-semibold">{{ number_format($order->total, 2) }} €</td>
                                <td class="py-4 px-6">
                                    <span class="px-3 py-1 rounded-full text-sm 
                                                {{ $order->status === 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <a href="{{ route('orders.show', $order->id) }}"
                                        class="text-blue-600 hover:text-blue-800">
                                        Voir détails
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-6">
                {{ $orders->links() }}
            </div>
            @else
            <div class="bg-white rounded-lg shadow p-12 text-center">
                <p class="text-gray-500 text-lg mb-4">Vous n'avez aucune commande.</p>
                <a href="{{ route('products.index') }}" class="text-blue-600 hover:text-blue-800">
                    Commencer vos achats →
                </a>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
