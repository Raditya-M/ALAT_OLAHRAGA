@props(['disabled' => false])

<!-- Clean black and white input styling with improved focus states -->
<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-2 border-black bg-white text-black placeholder-gray-500 focus:border-gray-600 focus:ring-2 focus:ring-black focus:ring-opacity-20 rounded-xl shadow-sm transition-all duration-200 font-medium px-4 py-3']) }}>
