<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Catégories') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($categories as $category)
                <a href="{{ route('categories.show', $category->id) }}"
                    class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition block">
                    <h3 class="text-xl font-semibold mb-2">{{ $category->name }}</h3>
                    <p class="text-gray-600">{{ $category->products_count }} produit(s)</p>
                </a>
                @empty
                <div class="col-span-full text-center py-12">
                    <p class="text-gray-500">Aucune catégorie disponible.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
