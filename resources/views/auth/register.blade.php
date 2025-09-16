<x-guest-layout>
    <!-- Enhanced heading typography and spacing -->
    <div class="mb-10 text-center">
        <h1 class="text-3xl font-bold text-gray-900 mb-3 tracking-tight">Create Account</h1>
        <p class="text-gray-500 text-base">Join us and get started today</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-6">
        @csrf

        <!-- Name -->
        <div class="space-y-2">
            <x-input-label for="name" :value="__('Full Name')" class="text-gray-900 font-semibold text-sm" />
            <x-text-input id="name" 
                class="block w-full px-4 py-4 border border-gray-200 rounded-xl bg-white text-gray-900 placeholder-gray-400 focus:border-gray-900 focus:ring-2 focus:ring-gray-900 focus:ring-opacity-20 transition-all duration-200 text-base" 
                type="text" 
                name="name" 
                :value="old('name')" 
                required 
                autofocus 
                autocomplete="name"
                placeholder="Enter your full name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="space-y-2">
            <x-input-label for="email" :value="__('Email Address')" class="text-gray-900 font-semibold text-sm" />
            <x-text-input id="email" 
                class="block w-full px-4 py-4 border border-gray-200 rounded-xl bg-white text-gray-900 placeholder-gray-400 focus:border-gray-900 focus:ring-2 focus:ring-gray-900 focus:ring-opacity-20 transition-all duration-200 text-base" 
                type="email" 
                name="email" 
                :value="old('email')" 
                required 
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
                autocomplete="new-password"
                placeholder="Create a secure password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="space-y-2">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-gray-900 font-semibold text-sm" />
            <x-text-input id="password_confirmation" 
                class="block w-full px-4 py-4 border border-gray-200 rounded-xl bg-white text-gray-900 placeholder-gray-400 focus:border-gray-900 focus:ring-2 focus:ring-gray-900 focus:ring-opacity-20 transition-all duration-200 text-base"
                type="password"
                name="password_confirmation" 
                required 
                autocomplete="new-password"
                placeholder="Confirm your password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Enhanced button and link layout -->
        <div class="flex items-center justify-between pt-2">
            <a class="text-sm text-gray-500 hover:text-gray-900 font-medium transition-colors duration-200" 
               href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="px-8 py-4 bg-gray-900 hover:bg-black text-white font-semibold rounded-xl transition-all duration-200 text-base shadow-lg hover:shadow-xl">
                {{ __('Create Account') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
