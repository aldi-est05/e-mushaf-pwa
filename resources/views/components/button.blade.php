<!-- resources/views/components/button.blade.php -->
<button {{ $attributes->merge(['class' => 'rounded-xl px-4 py-2 text-sm font-medium transition-colors duration-200 bg-emerald-700 text-white hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2']) }}>
    {{ $slot }}
</button>
