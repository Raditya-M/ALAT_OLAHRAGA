<x-guest-layout>
    <!-- Enhanced heading typography and spacing -->
    <div class="mb-10 text-center">
        <h1 class="text-3xl font-bold text-gray-900 mb-3 tracking-tight">Verify Your Email</h1>
        <p class="text-gray-500 text-base">Check your inbox to get started</p>
    </div>

    <!-- Enhanced description styling with better visual hierarchy -->
    <div class="mb-8 p-6 bg-gray-50 rounded-xl border border-gray-100">
        <p class="text-base text-gray-700 leading-relaxed">
            {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
        </p>
    </div>

    <!-- Enhanced success message styling -->
    @if (session('status') == 'verification-link-sent')
        <div class="mb-8 p-6 bg-green-50 border border-green-200 rounded-xl">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-green-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <p class="font-semibold text-base text-green-800">
                    {{ __('A new verification link has been sent to the email address you provided during registration.') }}
                </p>
            </div>
        </div>
    @endif

    <!-- Improved button layout and styling -->
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-2">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button class="px-8 py-4 bg-gray-900 hover:bg-black text-white font-semibold rounded-xl transition-all duration-200 text-base shadow-lg hover:shadow-xl">
                {{ __('Resend Verification Email') }}
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-base text-gray-500 hover:text-gray-900 font-medium transition-colors duration-200">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
