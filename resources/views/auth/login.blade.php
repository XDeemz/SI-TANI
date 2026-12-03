<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <x-ui.input
            label="{{ __('Email') }}"
            name="email"
            type="email"
            :value="old('email')"
            placeholder="nama@domain.com"
            required
            autofocus
            autocomplete="username"
        />

        <x-ui.input
            label="{{ __('Password') }}"
            name="password"
            type="password"
            required
            autocomplete="current-password"
        />

        <div>
            <x-ui.checkbox id="remember_me" name="remember" label="{{ __('Remember me') }}" />
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-[#46514A] hover:text-[#202923] rounded-[6px] focus:outline-none focus:ring-2 focus:ring-[#205438]/20" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-ui.button type="submit" context="brand" size="lg">
                {{ __('Log in') }}
            </x-ui.button>
        </div>
    </form>
</x-guest-layout>
