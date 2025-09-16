<x-guest-layout>
    <!-- Improved heading typography and spacing -->
    <div class="mb-10 text-center">
        <h1 class="text-3xl font-bold text-gray-900 mb-3 tracking-tight">Welcome Back</h1>
        <p class="text-gray-500 text-base">Sign in to continue to your account</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-6" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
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
                autocomplete="username"
                placeholder="Enter your email address" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="space-y-2">
            <x-input-label for="password" :value="__('Password')" class="text-gray-900 font-semibold text-sm" />
            <x-text-input id="password" 
                class="block w-full px-4 py-4 border border-gray-200 rounded-xl bg-white text-gray-900 placeholder-gray-400 focus:border-gray-900 focus:ring-2 focus:ring-gray-900 focus:ring-opacity-20 transition-all duration-200 text-base"
                type="password"
                name="password"
                required 
                autocomplete="current-password"
                placeholder="Enter your password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Enhanced checkbox styling -->
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <input id="remember_me" type="checkbox" 
                    class="rounded-md border-gray-300 text-gray-900 shadow-sm focus:ring-gray-900 focus:ring-2 focus:ring-opacity-20 w-5 h-5" 
                    name="remember">
                <label for="remember_me" class="ml-3 text-sm text-gray-600 font-medium">
                    {{ __('Remember me') }}
                </label>
            </div>

            @if (Route::has('password.request'))
                <a class="text-sm text-gray-600 hover:text-gray-900 font-medium transition-colors duration-200" 
                   href="{{ route('password.request') }}">
                    {{ __('Forgot password?') }}
                </a>
            @endif
        </div>

        <!-- Enhanced button with better styling -->
        <div class="pt-2">
            <x-primary-button class="w-full justify-center py-4 bg-gray-900 hover:bg-black text-white font-semibold rounded-xl transition-all duration-200 text-base shadow-lg hover:shadow-xl">
                {{ __('Sign In') }}
            </x-primary-button>
        </div>
    </form>

    <!-- Improved footer section -->
    <div class="mt-10 pt-8 border-t border-gray-100 text-center">
        <p class="text-sm text-gray-500">
            Don't have an account? 
            <a href="{{ route('register') }}" class="text-gray-900 hover:text-black font-semibold transition-colors duration-200">
                Create one
            </a>
        </p>
    </div>
</x-guest-layout>
