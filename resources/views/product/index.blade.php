<x-app-layout>

    {{-- Page Header --}}
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">


                
                Product List
            </h2>

            <div class="flex gap-2">
                <a href="{{ url()->previous() }}"
                    class="px-4 py-2 bg-gray-600 text-black rounded hover:bg-gray-700 text-sm  text-decoration-none">
                    ← Back
                </a>

                <a href="{{ route('product.create') }}"
                    class="px-4 py-2 bg-blue-600 text-black rounded hover:bg-blue-700 text-sm  text-decoration-none">
                    + Create Product
                </a>
 <a href="{{ route('cartlist') }}"
                    class="px-4 py-2 bg-blue-600 text-black rounded hover:bg-blue-700 text-sm  text-decoration-none">
                    + All Carts
                </a>
              
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto bg-white p-6 rounded shadow">

            {{-- Filter Form --}}
            <form method="GET" action="{{ route('product.index') }}" class="mb-4">
                <div class="flex gap-3 items-center">

                    <input type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search by title"
                        class="border px-3 py-2 rounded w-1/3">

                    <select name="status" class="border px-3 py-2 rounded">
                        <option value="">Status</option>
                        @foreach (\App\Enums\Status::cases() as $status)
                            <option value="{{ $status->value }}"
                                {{ request('status') === $status->value ? 'selected' : '' }}>
                                {{ ucfirst($status->value) }}
                            </option>
                        @endforeach
                    </select>

                    <button class="bg-gray-500 text-black px-4 py-2 rounded  text-decoration-none">
                        Search
                    </button>

                    <a href="{{ route('product.index') }}"
                        class="bg-gray-500 text-black px-4 py-2 rounded  text-decoration-none">
                        Reset
                    </a>
                </div>
            </form>

            {{-- Product Table --}}
            <table class="w-full border border-gray-300 text-sm">
                <thead class="bg-gray-200 text-gray-700">
                    <tr>
                        <th class="border px-4 py-2">ID</th>
                        <th class="border px-4 py-2">Title</th>
                        <th class="border px-4 py-2">Description</th>
                        <th class="border px-4 py-2">Price</th>
                        <th class="border px-4 py-2">Status</th>

                        @role('admin')
                            <th class="border px-4 py-2">Actions</th>
                        @endrole

                        <th class="border px-4 py-2">Image</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($products as $product)
                        <tr class="hover:bg-gray-50">
                            <td class="border px-4 py-2 text-center">{{ $product->id }}</td>
                            <td class="border px-4 py-2">{{ $product->title }}</td>
                            <td class="border px-4 py-2">{{ $product->description }}</td>
                            <td class="border px-4 py-2">{{ $product->price }}</td>

                            <td class="border px-4 py-2 text-center">
                                <span
                                    class="inline-flex px-3 py-1 rounded-full text-white text-xs font-semibold 
                                    {{ $product->status->value === \App\Enums\Status::COMPLETED ? 'bg-green-600' : 'bg-red-600' }}">
                                    {{ ucfirst($product->status->value) }}
                                </span>
                            </td>

                            @canany(['edit product', 'delete product'])
                                <td class="border px-4 py-2">
                                    <div class="flex gap-2 justify-center">

                                        @can('edit product')
                                            <a href="{{ route('product.edit', $product->id) }}"
                                                class="px-3 py-1 bg-yellow-500 text-black rounded text-xs">
                                                Edit
                                            </a>
                                        @endcan

                                        @can('delete product')
                                            <form action="{{ route('product.destroy', $product->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure?')">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    class="px-3 py-1 bg-red-600 text-white rounded text-xs">
                                                    Delete
                                                </button>
                                            </form>
                                        @endcan

                                    </div>
                                </td>
                            @endcanany

                            <td class="border px-4 py-2 text-center">
                                @if ($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                        class="w-16 h-16 object-cover rounded mx-auto">
                                @else
                                    <span class="text-gray-400">No Image</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7"
                                class="text-center py-4 text-gray-500">
                                No products found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</x-app-layout>
