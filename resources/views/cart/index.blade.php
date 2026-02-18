<x-app-layout>
    <div class="max-w-7xl mx-auto py-6 px-4">

        {{-- Page Heading --}}
        <h2 class="text-2xl font-semibold text-gray-800 mb-6">
            🛒 My Cart
        </h2>

        {{-- Success Message --}}
        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if($cartItems->count() > 0)

        <div class="bg-white shadow rounded-lg overflow-x-auto">

            <table class="w-full border-collapse">
                {{-- TABLE HEADER --}}
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border px-4 py-2 text-left">Product</th>
                        <th class="border px-4 py-2 text-center">Price</th>
                        <th class="border px-4 py-2 text-center">Quantity</th>
                        <th class="border px-4 py-2 text-center">Total</th>
                        <th class="border px-4 py-2 text-center">Action</th>
                    </tr>
                </thead>

                {{-- TABLE BODY --}}
                <tbody>
                    @php $grandTotal = 0; @endphp

                    @foreach($cartItems as $item)
                        @php
                            $total = $item->product_price * $item->quantity;
                            $grandTotal += $total;
                        @endphp

                        <tr class="hover:bg-gray-50">

                            {{-- Product --}}
                            <td class="border px-4 py-2">
                                {{ $item->product->title ?? 'Product not found' }}
                            </td>

                            {{-- Price --}}
                            <td class="border px-4 py-2 text-center">
                                ₹ {{ number_format($item->product_price, 2) }}
                            </td>

                            {{-- Quantity --}}
                            <td class="border px-4 py-2 text-center">
                                <div class="flex items-center justify-center gap-2">

                                    <button
                                        onclick="updateQty({{ $item->id }}, 'decrease')"
                                        class="px-3 py-1 bg-gray-300 rounded hover:bg-gray-400">
                                        −
                                    </button>

                                    <span id="qty-{{ $item->id }}" class="px-3 font-semibold">
                                        {{ $item->quantity }}
                                    </span>

                                    <button
                                        onclick="updateQty({{ $item->id }}, 'increase')"
                                        class="px-3 py-1 bg-gray-300 rounded hover:bg-gray-400">
                                        +
                                    </button>

                                </div>
                            </td>

                            {{-- Total --}}
                            <td id="total-{{ $item->id }}"
                                class="border px-4 py-2 text-center font-semibold">
                                ₹ {{ number_format($total, 2) }}
                            </td>

                            {{-- Action --}}
                            <td class="border px-4 py-2 text-center">
                                <form action="{{ route('cart.destroy', $item->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 text-sm">
                                        Remove
                                    </button>
                                </form>
                            </td>

                        </tr>
                    @endforeach
                </tbody>

                {{-- TABLE FOOTER --}}
                <tfoot>
                    <tr class="bg-gray-100">
                        <td colspan="3" class="border px-4 py-2 text-right font-bold">
                            Grand Total
                        </td>
                        <td colspan="2" id="grand-total"
                            class="border px-4 py-2 text-center font-bold">
                            ₹ {{ number_format($grandTotal, 2) }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- Buttons --}}
        <div class="mt-6 flex gap-4">
            <a href="{{ route('cartlist') }}"
               class="bg-gray-600 text-black px-4 py-2 rounded hover:bg-gray-700">
                ← Continue Shopping
            </a>

            <a href="{{ route('checkout.index') }}"
               class="bg-gray-600 text-black px-4 py-2 rounded hover:bg-gray-700">
               checkout
            </a>
        </div>

        @else
            <div class="bg-white p-6 rounded shadow text-center text-gray-600">
                Your cart is empty 🛒
            </div>
        @endif

    </div>

    {{-- AJAX SCRIPT --}}
    <script>
        function updateQty(cartId, action) {

            let url = action === 'increase'
                ? `/cart/increase/${cartId}`
                : `/cart/decrease/${cartId}`;

            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                document.getElementById(`qty-${cartId}`).innerText = data.quantity;
                document.getElementById(`total-${cartId}`).innerText =
                    '₹ ' + data.total.toFixed(2);

                // Refresh grand total (simple & safe)
                location.reload();
            })
            .catch(err => console.error(err));
        }
    </script>

</x-app-layout>
