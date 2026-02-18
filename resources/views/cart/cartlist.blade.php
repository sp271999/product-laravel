<x-app-layout>

    <!-- HEADER -->
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 fw-semibold text-dark mb-0">
                🛒 Product Cart
            </h2>

            <a href="{{ route('mycart') }}" 
               class="btn btn-outline-primary btn-sm text-decoration-none">
                My Cart
            </a>
        </div>
    </x-slot>

    <!-- PRODUCT GRID -->
    <div class="container py-4">

        <div class="row 
                    row-cols-1 
                    row-cols-sm-2 
                    row-cols-md-3 
                    row-cols-lg-3 
                    row-cols-xl-4 
                    row-cols-xxl-5 
                    g-4">

            @forelse ($products as $product)
                <div class="col">
                 <div class="card product-card h-100 border-0 position-relative overflow-hidden">


                        <!-- PRODUCT IMAGE -->
                        <div class="p-3 text-center">
                            <img src="{{ asset('storage/' . $product->image) }}"
                                 alt="{{ $product->title }}"
                                 class="img-fluid"
                                 style="height:200px; object-fit:contain;">
                        </div>

                        <!-- CARD BODY -->
                        <div class="card-body d-flex flex-column text-center">

                            <h5 class="card-title fs-6">
                                {{ $product->title }}
                            </h5>

                            <p class="card-text text-muted small mb-2">
                                {{ \Illuminate\Support\Str::limit($product->description, 60) }}
                            </p>

                            <div class="fw-bold mb-3">
                                ₹{{ number_format($product->price, 2) }}
                            </div>

                            <!-- BUTTON AREA -->
                           <div class="product-actions">


                                <div class="d-flex gap-2 justify-content-center">

                                    <!-- Quantity -->
                                    <input type="number"
                                           name="quantity"
                                           min="1"
                                           value="1"
                                           class="form-control quantity-input"
                                           style="width:70px;">

                                    <!-- Add to Cart -->
                                    <form action="{{ route('addcart', $product->id) }}"
                                          method="POST"
                                          class="flex-grow-1 add-cart-form">
                                        @csrf
                                        <input type="hidden"
                                               name="quantity"
                                               value="1"
                                               class="hidden-quantity">

                                        <button type="submit"
                                                class="btn btn-primary w-100">
                                            🛒 Add
                                        </button>
                                    </form>

                                    <!-- Wishlist -->
                                    <button type="button"
                                            class="favorite-btn btn btn-outline-dark"
                                            data-product-id="{{ $product->id }}">
                                        {{ in_array($product->id, $favoriteIds ?? []) ? '❤️' : '🤍' }}
                                    </button>

                                </div>

                            </div>

                        </div>

                    </div>
                </div>

            @empty
                <div class="col-12 text-center">
                    <p class="text-muted">No products available.</p>
                </div>
            @endforelse

        </div>
    </div>


    <!-- SCRIPTS -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            /* =========================
               Quantity Sync (Improved)
            ==========================*/
            document.querySelectorAll('.add-cart-form').forEach(function(form) {

                let quantityInput = form.parentElement.querySelector('.quantity-input');
                let hiddenInput = form.querySelector('.hidden-quantity');

                quantityInput.addEventListener('input', function() {
                    hiddenInput.value = this.value;
                });

            });


            /* =========================
               Wishlist Toggle (AJAX)
            ==========================*/
            document.querySelectorAll('.favorite-btn').forEach(button => {

                button.addEventListener('click', function() {

                    let productId = this.dataset.productId;
                    let heartBtn = this;

                    fetch(`/favorites/toggle/${productId}`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {

                        if (data.status === 'added') {
                            heartBtn.innerHTML = '❤️';
                        }

                        if (data.status === 'removed') {
                            heartBtn.innerHTML = '🤍';
                        }

                    })
                    .catch(error => console.error('Error:', error));

                });

            });

        });
    </script>

</x-app-layout>
