@props(['messages'])

@if ($messages)
    <!-- Clean black and white error styling with red accents -->
    <ul {{ $attributes->merge(['class' => 'text-sm text-red-600 space-y-2 mt-2']) }}>
        @foreach ((array) $messages as $message)
            <li class="flex items-start">
                <svg class="w-4 h-4 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
                <span class="font-medium">{{ $message }}</span>
            </li>
        @endforeach
    </ul>
@endif
