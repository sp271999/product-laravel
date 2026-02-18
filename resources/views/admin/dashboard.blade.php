<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight text-decoration-none">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

         <p class="text-red-600 font-semibold">
    ✅ You're logged in as Admin
</p>

<a href="{{ route('product.index') }}"
   class="mt-4 inline-block p-4 bg-blue-600 text-black rounded-lg text-decoration-none">
    📦 Manage Products
</a>


            </div>
        </div>
    </div>
</x-app-layout>
