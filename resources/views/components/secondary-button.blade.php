<!-- Clean black and white secondary button styling -->
<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-6 py-3 bg-white border-2 border-black rounded-xl font-semibold text-sm text-black uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-black focus:ring-offset-2 disabled:opacity-25 transition-all duration-200 ease-in-out']) }}>
    {{ $slot }}
</button>
