<x-guest-layout>
    <!-- Enhanced heading typography and spacing -->
    <div class="mb-10 text-center">
        <h1 class="text-3xl font-bold text-gray-900 mb-3 tracking-tight">Reset Password</h1>
        <p class="text-gray-500 text-base">We'll send you a reset link</p>
    </div>

    <!-- Enhanced description styling -->
    <div class="mb-8 p-6 bg-gray-50 rounded-xl border border-gray-100">
        <p class="text-base text-gray-700 leading-relaxed">
            {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-6" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div class="space-y-2">
            <x-input-label for="email" :value="__('Email Address')" class="text-gray-900 font-semibold text-sm" />
            <x-text-input id="email" 
                class="block w-full px-4 py-4 border border-gray-200 rounded-xl bg-white text-gray-900 placeholder-gray-400 focus:border-gray-900 focus:ring-2 focus:ring-gray-900 focus:ring-opacity-20 transition-all duration-200 text-base" 
                type="email" 
                name="email" 
                :value="old('email')" 
                required 
                autofocus
                placeholder="Enter your email address" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Enhanced button styling -->
        <div class="pt-2">
            <x-primary-button class="w-full justify-center py-4 bg-gray-900 hover:bg-black text-white font-semibold rounded-xl transition-all duration-200 text-base shadow-lg hover:shadow-xl">
                {{ __('Send Reset Link') }}
            </x-primary-button>
        </div>
    </form>

    <!-- Enhanced footer section -->
    <div class="mt-10 pt-8 border-t border-gray-100 text-center">
        <p class="text-sm text-gray-500">
            Remember your password? 
            <a href="{{ route('login') }}" class="text-gray-900 hover:text-black font-semibold transition-colors duration-200">
                Sign in
            </a>
        </p>
    </div>
</x-guest-layout>
