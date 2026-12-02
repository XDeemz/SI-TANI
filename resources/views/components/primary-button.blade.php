<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center gap-2 h-9 px-4 bg-brand-800 border border-transparent rounded-[6px] font-sans font-medium text-sm text-white hover:bg-brand-900 focus:bg-brand-900 active:bg-brand-900 focus:outline-none focus:ring-2 focus:ring-brand-800 focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
