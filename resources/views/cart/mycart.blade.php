<x-app-layout>
       <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 fw-semibold text-dark mb-0">
                🛒 My Cart
            </h2>

            <a href="{{ route('cart.index') }}" class="btn btn-outline-primary btn-sm text-decoration-none">
                View Cart
            </a>

   


        </div>
    </x-slot>

    <div class="container py-4">

        @forelse ($carts as $cart)
            <div class="card mb-3 shadow-sm">

                <div class="row no-gutters align-items-center">

                    <!-- IMAGE -->
                    <div class="col-4 col-md-2 text-center bg-light"
                         style="height: 140px;">
                        <img
                            src="{{ asset('storage/' . $cart->product->image) }}"
                            class="img-fluid p-2"
                            style="max-height: 100%; object-fit: contain;"
                            alt="{{ $cart->product->title }}">
                    </div>

                    <!-- DETAILS -->
                    <div class="col-8 col-md-7">
                        <div class="card-body py-3">
                            <h5 class="card-title mb-1">
                                {{ $cart->product->title }}
                            </h5>

                            <p class="card-text text-muted small mb-2">
                                {{ $cart->product->description }}
                            </p>

                            <h6 class="text-success font-weight-bold mb-0">
                                ₹{{ number_format($cart->product_price, 2) }}
                            </h6>
                        </div>
                    </div>

                    <!-- QTY -->
                    <div class="col-md-3 text-center">
                        <div class="card-body py-3">
                            <span class="badge badge-secondary p-2">
                                Qty: {{ $cart->quantity }}
                            </span>
                        </div>
                    </div>

                </div>
            </div>
        @empty
            <div class="alert alert-info text-center">
                Your cart is empty.
            </div>
        @endforelse

    </div>
</x-app-layout>
