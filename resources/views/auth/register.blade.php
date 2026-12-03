<x-guest-layout>
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <x-ui.input
            label="{{ __('Name') }}"
            name="name"
            type="text"
            :value="old('name')"
            required
            autofocus
            autocomplete="name"
        />

        <x-ui.input
            label="{{ __('Email') }}"
            name="email"
            type="email"
            :value="old('email')"
            required
            autocomplete="username"
        />

        <x-ui.input
            label="{{ __('Password') }}"
            name="password"
            type="password"
            required
            autocomplete="new-password"
        />

        <x-ui.input
            label="{{ __('Confirm Password') }}"
            name="password_confirmation"
            type="password"
            required
            autocomplete="new-password"
        />

        <div class="flex items-center justify-end gap-3 pt-2">
            <a class="underline text-sm text-[#46514A] hover:text-[#202923] rounded-[6px] focus:outline-none focus:ring-2 focus:ring-[#205438]/20" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-ui.button type="submit" context="brand" size="lg">
                {{ __('Register') }}
            </x-ui.button>
        </div>
    </form>
</x-guest-layout>
