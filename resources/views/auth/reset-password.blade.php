<x-guest-layout>
    <!-- Enhanced heading typography and spacing -->
    <div class="mb-10 text-center">
        <h1 class="text-3xl font-bold text-gray-900 mb-3 tracking-tight">Set New Password</h1>
        <p class="text-gray-500 text-base">Create a secure password for your account</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-6">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div class="space-y-2">
            <x-input-label for="email" :value="__('Email Address')" class="text-gray-900 font-semibold text-sm" />
            <x-text-input id="email" 
                class="block w-full px-4 py-4 border border-gray-200 rounded-xl bg-white text-gray-900 placeholder-gray-400 focus:border-gray-900 focus:ring-2 focus:ring-gray-900 focus:ring-opacity-20 transition-all duration-200 text-base" 
                type="email" 
                name="email" 
                :value="old('email', $request->email)" 
                required 
                autofocus 
                autocomplete="username"
                placeholder="Your email address" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="space-y-2">
            <x-input-label for="password" :value="__('New Password')" class="text-gray-900 font-semibold text-sm" />
            <x-text-input id="password" 
                class="block w-full px-4 py-4 border border-gray-200 rounded-xl bg-white text-gray-900 placeholder-gray-400 focus:border-gray-900 focus:ring-2 focus:ring-gray-900 focus:ring-opacity-20 transition-all duration-200 text-base" 
                type="password" 
                name="password" 
                required 
                autocomplete="new-password"
                placeholder="Enter new password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="space-y-2">
            <x-input-label for="password_confirmation" :value="__('Confirm New Password')" class="text-gray-900 font-semibold text-sm" />
            <x-text-input id="password_confirmation" 
                class="block w-full px-4 py-4 border border-gray-200 rounded-xl bg-white text-gray-900 placeholder-gray-400 focus:border-gray-900 focus:ring-2 focus:ring-gray-900 focus:ring-opacity-20 transition-all duration-200 text-base"
                type="password"
                name="password_confirmation" 
                required 
                autocomplete="new-password"
                placeholder="Confirm new password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Enhanced button styling -->
        <div class="pt-2">
            <x-primary-button class="w-full justify-center py-4 bg-gray-900 hover:bg-black text-white font-semibold rounded-xl transition-all duration-200 text-base shadow-lg hover:shadow-xl">
                {{ __('Update Password') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
