<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Product Management Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-lg p-6 mb-6">
                <h3 class="text-lg font-bold">
                    Welcome, {{ Auth::user()->name }} 👋
                </h3>
                <p class="text-gray-600">
                    Manage your products easily and securely.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <!-- Manage Products -->
                
                <a href="{{ route('product.index') }}"
                   class="block p-6 bg-blue-600 text-black rounded-lg shadow hover:bg-blue-700 text-decoration-none">
                    <h4 class="text-lg font-bold ">📦 Manage Products</h4>
                   
                </a>

               

               
               
</x-app-layout>
