<x-guest-layout>
    <h2 class="text-xl font-semibold mb-4">Verify Email OTP</h2>

    <form method="POST" action="{{ route('email.verify.otp') }}">
        @csrf

        <div class="mb-4">
            <x-input-label value="Enter OTP" />
            <x-text-input
                type="text"
                name="otp"
                class="block w-full mt-1"
                placeholder="6-digit OTP"
                required />
        </div>

        <x-primary-button class="w-full justify-center">
            Verify OTP
        </x-primary-button>
    </form>
</x-guest-layout>
