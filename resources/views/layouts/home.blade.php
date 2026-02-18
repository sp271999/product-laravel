<x-app-layout>


<section style="background-image: url('{{ asset('images/banner-1.jpg') }}'); background-repeat: no-repeat; background-size: cover;">

    <div class="container-lg py-5">
        <div class="row">
            <div class="col-lg-6 pt-5 mt-5">
                
                <h2 class="display-4">
                    <span class="fw-bold text-primary">Products</span> 
                    Foods at your 
                    <span class="fw-bold">Doorsteps</span>
                </h2>

                <p class="fs-5">Fresh and healthy products delivered to your home.</p>

                <div class="d-flex gap-3">

                    {{-- Start Shopping --}}
                    <a href="{{ route('cartlist') }}" 
                       class="btn btn-primary text-uppercase rounded-pill px-4 py-2">
                        Start Shopping
                    </a>

                    {{-- Show Join Now only if user is not logged in --}}
                  @guest
    <a href="{{ route('login') }}" 
       class="btn btn-dark text-uppercase rounded-pill px-4 py-2">
        Login
    </a>

    <a href="{{ route('register') }}" 
       class="btn btn-outline-primary text-uppercase rounded-pill px-4 py-2">
        Register
    </a>
@endguest


                    {{-- Show Go to Welcome if user logged in --}}
                    @auth
                        <a href="{{ route('welcome') }}" 
                           class="btn btn-success text-uppercase rounded-pill px-4 py-2">
                            Go to Welcome
                        </a>
                    @endauth

                </div>

                {{-- Statistics --}}
                <div class="row my-5 text-dark">
                    <div class="col">
                        <h4 class="fw-bold">14k+</h4>
                        <p class="text-uppercase small">Product Varieties</p>
                    </div>
                    <div class="col">
                        <h4 class="fw-bold">50k+</h4>
                        <p class="text-uppercase small">Happy Customers</p>
                    </div>
                    <div class="col">
                        <h4 class="fw-bold">10+</h4>
                        <p class="text-uppercase small">Store Locations</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

</x-app-layout>
