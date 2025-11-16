<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Finaliser la commande') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Formulaire de commande -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Étape 1: Informations de livraison -->
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <div class="p-6 border-b bg-gray-50">
                            <div class="flex items-center">
                                <div
                                    class="flex-shrink-0 w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold">
                                    1</div>
                                <h3 class="ml-3 text-lg font-semibold">Informations de livraison</h3>
                            </div>
                        </div>
                        <div class="p-6">
                            <form id="checkout-form" method="POST" action="{{ route('checkout') }}">
                                @csrf

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Nom complet
                                            *</label>
                                        <input type="text" name="shipping_name" value="{{ Auth::user()->name }}"
                                            required
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                                        <input type="email" name="shipping_email" value="{{ Auth::user()->email }}"
                                            required
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone *</label>
                                        <input type="tel" name="shipping_phone" required
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Pays *</label>
                                        <select name="shipping_country" required id="shipping_country"
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                            <option value="FR" selected>France</option>
                                            <option value="BE">Belgique</option>
                                            <option value="CH">Suisse</option>
                                            <option value="DE">Allemagne</option>
                                            <option value="ES">Espagne</option>
                                            <option value="IT">Italie</option>
                                            <option value="GB">Royaume-Uni</option>
                                            <option value="US">États-Unis</option>
                                            <option value="CA">Canada</option>
                                        </select>
                                    </div>

                                    <div class="md:col-span-2">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Adresse *</label>
                                        <input type="text" name="shipping_address_line1" required
                                            id="shipping_address_line1"
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    </div>

                                    <div class="md:col-span-2">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Complément
                                            d'adresse</label>
                                        <input type="text" name="shipping_address_line2" id="shipping_address_line2"
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Ville *</label>
                                        <input type="text" name="shipping_city" required id="shipping_city"
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Code postal
                                            *</label>
                                        <input type="text" name="shipping_postal_code" required
                                            id="shipping_postal_code"
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Région/État</label>
                                        <input type="text" name="shipping_state" id="shipping_state"
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Étape 2: Méthode de livraison -->
                    <div class="bg-white rounded-lg shadow overflow-hidden" id="shipping-section"
                        style="display: none;">
                        <div class="p-6 border-b bg-gray-50">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center text-white font-bold"
                                    id="step-2-number">2</div>
                                <h3 class="ml-3 text-lg font-semibold">Méthode de livraison</h3>
                            </div>
                        </div>
                        <div class="p-6">
                            <div id="shipping-rates" class="space-y-3">
                                <div class="flex items-center justify-center py-8">
                                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-500"></div>
                                    <span class="ml-3 text-gray-600">Calcul des tarifs en cours...</span>
                                </div>
                            </div>
                            <input type="hidden" name="shipping_rate_id" id="shipping_rate_id" form="checkout-form">
                            <input type="hidden" name="shipping_cost" id="shipping_cost" value="0" form="checkout-form">
                        </div>
                    </div>

                    <!-- Étape 3: Méthode de paiement -->
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <div class="p-6 border-b bg-gray-50">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center text-white font-bold"
                                    id="step-3-number">3</div>
                                <h3 class="ml-3 text-lg font-semibold">Méthode de paiement</h3>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="space-y-3">
                                <label
                                    class="flex items-start p-4 border-2 border-indigo-500 rounded-lg cursor-pointer hover:bg-indigo-50 transition payment-method-option">
                                    <input type="radio" name="payment_method" value="stripe" checked
                                        form="checkout-form" class="mt-1 mr-3">
                                    <div class="flex-1">
                                        <div class="font-semibold text-lg mb-1">💳 Carte bancaire</div>
                                        <div class="text-sm text-gray-600 mb-2">Paiement sécurisé via Stripe</div>
                                        <div class="flex flex-wrap gap-2">
                                            <span class="text-xs bg-gray-100 px-2 py-1 rounded">Visa</span>
                                            <span class="text-xs bg-gray-100 px-2 py-1 rounded">Mastercard</span>
                                            <span class="text-xs bg-gray-100 px-2 py-1 rounded">American Express</span>
                                            <span class="text-xs bg-gray-100 px-2 py-1 rounded">Apple Pay</span>
                                            <span class="text-xs bg-gray-100 px-2 py-1 rounded">Google Pay</span>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Récapitulatif -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-lg shadow overflow-hidden sticky top-4">
                        <div class="p-6 border-b bg-gray-50">
                            <h3 class="text-lg font-semibold">Récapitulatif</h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-3 mb-4 max-h-64 overflow-y-auto">
                                @foreach($cart as $id => $item)
                                <div class="flex justify-between text-sm">
                                    <div class="flex-1">
                                        <div class="font-medium">{{ $item['name'] }}</div>
                                        <div class="text-gray-500">Quantité: {{ $item['quantity'] }}</div>
                                    </div>
                                    <div class="font-semibold ml-4">
                                        {{ number_format($item['price'] * $item['quantity'], 2) }} €</div>
                                </div>
                                @endforeach
                            </div>

                            <div class="border-t pt-4 space-y-2">
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Sous-total</span>
                                    <span class="font-medium">{{ number_format($subtotal, 2) }} €</span>
                                </div>
                                <div class="flex justify-between text-sm text-gray-600" id="shipping-summary"
                                    style="display: none;">
                                    <span>Livraison</span>
                                    <span id="shipping-cost-display" class="font-medium">0,00 €</span>
                                </div>
                                <div class="flex justify-between font-bold text-xl pt-3 border-t">
                                    <span>Total</span>
                                    <span class="text-indigo-600" id="total-display">{{ number_format($subtotal, 2) }}
                                        €</span>
                                </div>
                            </div>

                            <button type="submit" form="checkout-form" id="pay-button"
                                class="w-full mt-6 bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 text-lg font-semibold transition shadow-lg">
                                Payer <span id="total-amount">{{ number_format($subtotal, 2) }}</span> €
                            </button>

                            <p class="text-xs text-gray-500 text-center mt-4">
                                🔒 Paiement sécurisé par Stripe
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    const subtotal = {
        {
            $subtotal
        }
    };
    let selectedShippingCost = 0;
    let shippingRatesLoaded = false;

    // Fonction pour calculer les tarifs de livraison
    async function calculateShipping() {
        const form = document.getElementById('checkout-form');
        const formData = new FormData(form);

        // Vérifier que tous les champs requis sont remplis
        const requiredFields = ['shipping_address_line1', 'shipping_city', 'shipping_postal_code',
            'shipping_country'
        ];
        let allFilled = true;

        requiredFields.forEach(field => {
            const input = form.querySelector(`[name="${field}"]`);
            if (!input || !input.value || input.value.trim() === '') {
                allFilled = false;
            }
        });

        if (!allFilled) {
            document.getElementById('shipping-section').style.display = 'none';
            updateStepNumbers();
            return;
        }

        // Afficher la section et un indicateur de chargement
        document.getElementById('shipping-section').style.display = 'block';
        updateStepNumbers();

        const shippingRatesDiv = document.getElementById('shipping-rates');
        shippingRatesDiv.innerHTML = `
                <div class="flex items-center justify-center py-8">
                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-500"></div>
                    <span class="ml-3 text-gray-600">Calcul des tarifs en cours...</span>
                </div>
            `;

        try {
            const response = await fetch('{{ route("checkout.calculate-shipping") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    address_line1: formData.get('shipping_address_line1'),
                    address_line2: formData.get('shipping_address_line2'),
                    city: formData.get('shipping_city'),
                    postal_code: formData.get('shipping_postal_code'),
                    state: formData.get('shipping_state'),
                    country: formData.get('shipping_country'),
                })
            });

            const data = await response.json();

            if (data.success && data.rates && data.rates.length > 0) {
                let html = '';
                data.rates.forEach((rate, index) => {
                    const rateId = rate.id || rate.rate_id || '';
                    const courier = rate.courier?.name || rate.courier_name || 'Transporteur';
                    const service = rate.service?.name || rate.service_name || 'Service';
                    const cost = parseFloat(rate.total_charge || rate.price || 0);
                    const deliveryDate = rate.estimated_delivery_date || '';

                    const isFirst = index === 0;
                    html += `
                            <label class="flex items-start p-4 border-2 ${isFirst ? 'border-indigo-500 bg-indigo-50' : 'border-gray-200'} rounded-lg cursor-pointer hover:border-indigo-300 hover:bg-indigo-50 transition shipping-option">
                                <input type="radio" name="shipping_rate" value="${rateId}" data-cost="${cost}" ${isFirst ? 'checked' : ''} class="mt-1 mr-3">
                                <div class="flex-1">
                                    <div class="font-semibold text-lg mb-1">${courier}</div>
                                    <div class="text-sm text-gray-600 mb-1">${service}</div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs text-gray-500">
                                            ${deliveryDate ? '📅 Livraison: ' + new Date(deliveryDate).toLocaleDateString('fr-FR', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }) : 'Date de livraison non disponible'}
                                        </span>
                                        <span class="font-bold text-lg text-indigo-600">${cost.toFixed(2)} €</span>
                                    </div>
                                </div>
                            </label>
                        `;
                });

                shippingRatesDiv.innerHTML = html;
                shippingRatesLoaded = true;

                // Sélectionner le premier par défaut
                const firstOption = shippingRatesDiv.querySelector('input[type="radio"]');
                if (firstOption) {
                    updateShippingCost(firstOption);
                }

                // Ajouter les écouteurs d'événements
                shippingRatesDiv.querySelectorAll('input[type="radio"]').forEach(radio => {
                    radio.addEventListener('change', function() {
                        // Mettre à jour le style visuel
                        document.querySelectorAll('.shipping-option').forEach(opt => {
                            opt.classList.remove('border-indigo-500', 'bg-indigo-50');
                            opt.classList.add('border-gray-200');
                        });
                        this.closest('.shipping-option').classList.remove('border-gray-200');
                        this.closest('.shipping-option').classList.add('border-indigo-500',
                            'bg-indigo-50');

                        updateShippingCost(this);
                    });
                });
            } else {
                shippingRatesDiv.innerHTML = `
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <p class="text-yellow-800 text-sm">
                                ⚠️ Aucune option de livraison disponible pour cette adresse. 
                                Vous pouvez continuer, l'administrateur gérera l'expédition.
                            </p>
                        </div>
                    `;
                selectedShippingCost = 0;
                updateTotal();
            }
        } catch (error) {
            console.error('Erreur calcul livraison:', error);
            shippingRatesDiv.innerHTML = `
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                        <p class="text-red-800 text-sm">
                            ❌ Erreur lors du calcul des tarifs. Vous pouvez continuer sans sélection.
                        </p>
                    </div>
                `;
            selectedShippingCost = 0;
            updateTotal();
        }
    }

    function updateShippingCost(radio) {
        selectedShippingCost = parseFloat(radio.dataset.cost) || 0;
        document.getElementById('shipping_rate_id').value = radio.value;
        document.getElementById('shipping_cost').value = selectedShippingCost;
        updateTotal();
    }

    function updateTotal() {
        const total = subtotal + selectedShippingCost;
        document.getElementById('total-display').textContent = total.toFixed(2) + ' €';
        document.getElementById('total-amount').textContent = total.toFixed(2);

        if (selectedShippingCost > 0) {
            document.getElementById('shipping-cost-display').textContent = selectedShippingCost.toFixed(2) + ' €';
            document.getElementById('shipping-summary').style.display = 'flex';
        } else {
            document.getElementById('shipping-summary').style.display = 'none';
        }
    }

    function updateStepNumbers() {
        const step2 = document.getElementById('step-2-number');
        const step3 = document.getElementById('step-3-number');

        if (document.getElementById('shipping-section').style.display !== 'none') {
            step2.classList.remove('bg-gray-300');
            step2.classList.add('bg-blue-500');
        } else {
            step2.classList.remove('bg-blue-500');
            step2.classList.add('bg-gray-300');
        }

        step3.classList.remove('bg-gray-300');
        step3.classList.add('bg-blue-500');
    }

    // Écouter les changements dans les champs d'adresse
    const addressFields = ['shipping_address_line1', 'shipping_city', 'shipping_postal_code', 'shipping_country'];
    addressFields.forEach(field => {
        const input = document.querySelector(`[name="${field}"]`);
        if (input) {
            let timeout;
            input.addEventListener('input', function() {
                clearTimeout(timeout);
                timeout = setTimeout(calculateShipping,
                    1500); // Attendre 1.5 secondes après la dernière frappe
            });
        }
    });

    // Mettre à jour le style des moyens de paiement
    document.querySelectorAll('.payment-method-option').forEach(option => {
        option.addEventListener('click', function() {
            document.querySelectorAll('.payment-method-option').forEach(opt => {
                opt.classList.remove('border-indigo-500', 'bg-indigo-50');
                opt.classList.add('border-gray-200');
            });
            this.classList.remove('border-gray-200');
            this.classList.add('border-indigo-500', 'bg-indigo-50');
        });
    });

    // Calculer au chargement si les champs sont déjà remplis
    window.addEventListener('load', function() {
        setTimeout(calculateShipping, 500);
        updateStepNumbers();
    });
    </script>
</x-app-layout>