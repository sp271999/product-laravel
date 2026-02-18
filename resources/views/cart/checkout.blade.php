<x-app-layout>
    <div class="max-w-6xl mx-auto py-6 px-4">

        <h2 class="text-2xl font-semibold mb-6">
            🧾 Checkout
        </h2>

        <div class="bg-white shadow rounded-lg overflow-x-auto">
            <table class="w-full border-collapse">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border px-4 py-2 text-left">Product</th>
                        <th class="border px-4 py-2 text-center">Price</th>
                        <th class="border px-4 py-2 text-center">Qty</th>
                        <th class="border px-4 py-2 text-center">Total</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($cartItems as $item)
                        <tr>
                            <td class="border px-4 py-2">
                                {{ $item->product->title }}
                            </td>
                            <td class="border px-4 py-2 text-center">
                                ₹ {{ number_format($item->product_price, 2) }}
                            </td>
                            <td class="border px-4 py-2 text-center">
                                {{ $item->quantity }}
                            </td>
                            <td class="border px-4 py-2 text-center">
                                ₹ {{ number_format($item->product_price * $item->quantity, 2) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>

                <tfoot>
                    <tr class="bg-gray-100 font-bold">
                        <td colspan="3" class="border px-4 py-2 text-right">
                            Grand Total
                        </td>
                        <td class="border px-4 py-2 text-center">
                            ₹ {{ number_format($grandTotal, 2) }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- Confirm Order --}}
        <form action="{{ route('checkout.confirm') }}" method="POST" class="mt-6 text-right">
            @csrf
            <button
                class="bg-blue-600 text-black px-6 py-2 rounded hover:bg-blue-700">
                Confirm Order
            </button>
        </form>

    </div>
</x-app-layout>
