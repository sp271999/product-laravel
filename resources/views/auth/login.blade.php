<x-guest-layout>

    {{-- Header --}}
    <div class="mb-4 text-center">
        <h2 class="text-2xl font-semibold text-gray-800">Login</h2>
        <p class="text-sm text-gray-500">Choose a login method</p>
    </div>

    {{-- Tabs --}}
    <div class="flex justify-center mb-6 space-x-4 text-sm">
        <button type="button"
            onclick="showEmailLogin()"
            id="emailTab"
            class="px-6 py-2 rounded-lg font-medium bg-white text-gray-900 transition">
            Email OTP
        </button>

        <button type="button"
            onclick="showMobileLogin()"
            id="mobileTab"
            class="px-6 py-2 rounded-lg font-medium bg-gray-100 text-gray-500 transition">
            Mobile OTP
        </button>
    </div>

    {{-- ================= EMAIL OTP LOGIN ================= --}}
    <div id="emailLogin">
        <form method="POST" action="{{ route('email.send.otp') }}">
            @csrf

            <div class="mb-4">
                <x-input-label for="email" value="Email Address" />
                <x-text-input
                    id="email"
                    class="block mt-1 w-full"
                    type="email"
                    name="email"
                    placeholder="Enter your email"
                    required
                    autofocus />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <x-primary-button class="w-full justify-center">
                Send Email OTP
            </x-primary-button>
        </form>
    </div>

    {{-- ================= MOBILE OTP LOGIN ================= --}}
    <div id="mobileLogin" class="hidden">
        <form method="POST" action="{{ route('send.otp') }}">
            @csrf

            <div class="mb-4">
                <x-input-label for="mobile" value="Mobile Number" />
                <x-text-input
                    id="mobile"
                    class="block mt-1 w-full"
                    type="text"
                    name="mobile"
                    placeholder="Enter 10-digit mobile number"
                    required />
                <x-input-error :messages="$errors->get('mobile')" class="mt-2" />
            </div>

            <x-primary-button class="w-full justify-center">
                Send Mobile OTP
            </x-primary-button>
        </form>
    </div>

    {{-- ================= JS ================= --}}
    <script>
        const emailTab = document.getElementById('emailTab');
        const mobileTab = document.getElementById('mobileTab');
        const emailLogin = document.getElementById('emailLogin');
        const mobileLogin = document.getElementById('mobileLogin');

        function showEmailLogin() {
            emailLogin.classList.remove('hidden');
            mobileLogin.classList.add('hidden');

            emailTab.classList.add('bg-white', 'text-gray-900');
            emailTab.classList.remove('bg-gray-100', 'text-gray-500');

            mobileTab.classList.add('bg-gray-100', 'text-gray-500');
            mobileTab.classList.remove('bg-white', 'text-gray-900');
        }

        function showMobileLogin() {
            mobileLogin.classList.remove('hidden');
            emailLogin.classList.add('hidden');

            mobileTab.classList.add('bg-white', 'text-gray-900');
            mobileTab.classList.remove('bg-gray-100', 'text-gray-500');

            emailTab.classList.add('bg-gray-100', 'text-gray-500');
            emailTab.classList.remove('bg-white', 'text-gray-900');
        }
    </script>

</x-guest-layout>
