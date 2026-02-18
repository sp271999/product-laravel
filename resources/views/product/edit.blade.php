<x-app-layout>

    {{-- Page Header --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Product
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-md rounded p-6">

                {{-- Validation Errors --}}
                @if ($errors->any())
                    <div class="mb-4 text-red-600">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Product Edit Form --}}
                <form action="{{ route('product.update', $product->id) }}" method="POST"  enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Title --}}
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">
                            Title
                        </label>
                        <input type="text" name="title"
                               value="{{ old('title', $product->title) }}"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                               required>
                    </div>

                    {{-- Description --}}
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">
                            Description
                        </label>
                        <textarea name="description"
                                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                                  rows="4"
                                  required>{{ old('description', $product->description) }}</textarea>
                    </div>

                    {{-- Price --}}
<div class="mb-4">
    <label class="block font-medium text-sm text-gray-700">
        Price
    </label>
    <input type="number"
           name="price"
           step="0.01"
           min="0"
           value="{{ old('price', $product->price) }}"
           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
           required>
</div>


                    {{-- Status --}}
                     {{-- Status (Enum-safe) --}}
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">
                            Status
                        </label>
                        <select name="status"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                                required>
                            <option value="">Select Status</option>

                            @foreach (\App\Enums\Status::cases() as $status)
                                <option value="{{ $status->value }}"
                                    {{ old('status') === $status->value ? 'selected' : '' }}>
                                    {{ $status->value }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                       {{-- Current Image --}}
@if($product->image)
    <div class="mb-2">
        <img src="{{ asset('storage/'.$product->image) }}"
             class="w-24 h-24 object-cover rounded border">
    </div>
@endif

{{-- Change Image --}}
<div class="mb-4">
    <label class="block font-medium text-sm text-gray-700">
        Change Image
    </label>
    <input type="file"
           name="image"
           accept="image/*"
           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
</div>


                    </div>


                    {{-- Buttons --}}
                    <div class="flex items-center gap-4">
                        <button type="submit"
                                class="bg-blue-600 text-black px-4 py-2 rounded hover:bg-blue-700">
                            Update
                        </button>

                        <a href="{{ route('product.index') }}"
                           class="text-gray-600 hover:underline">
                            Cancel
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>

</x-app-layout>
