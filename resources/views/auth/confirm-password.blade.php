<x-guest-layout>
    <!-- Added elegant heading for password confirmation -->
    <div class="mb-8 text-center">
        <h1 class="text-2xl font-semibold text-black mb-2">Confirm Password</h1>
        <p class="text-gray-600 text-sm">Secure area access required</p>
    </div>

    <!-- Improved description styling -->
    <div class="mb-6 p-4 bg-gray-50 rounded-md border border-gray-200">
        <p class="text-sm text-gray-700 leading-relaxed">
            {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-6">
        @csrf

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Current Password')" class="text-black font-medium mb-2" />
            <x-text-input id="password" 
                class="block mt-1 w-full px-4 py-3 border border-gray-300 rounded-md bg-white text-black placeholder-gray-500 focus:border-black focus:ring-1 focus:ring-black transition-colors duration-200"
                type="password"
                name="password"
                required 
                autocomplete="current-password"
                placeholder="Enter your password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Centered button with better styling -->
        <div class="flex justify-center pt-4">
            <x-primary-button class="px-8 py-3 bg-black hover:bg-gray-800 text-white font-medium rounded-md transition-colors duration-200">
                {{ __('Confirm Password') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
