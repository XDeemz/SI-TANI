<section>
    <header>
        <h2 class="font-heading text-lg font-semibold text-[#202923]">
            {{ __('Update Password') }}
        </h2>

        <p class="mt-1 text-sm text-[#46514A]">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('put')

        <x-ui.input
            id="update_password_current_password"
            label="{{ __('Current Password') }}"
            name="current_password"
            type="password"
            :error="$errors->updatePassword->first('current_password')"
            autocomplete="current-password"
        />

        <x-ui.input
            id="update_password_password"
            label="{{ __('New Password') }}"
            name="password"
            type="password"
            :error="$errors->updatePassword->first('password')"
            autocomplete="new-password"
        />

        <x-ui.input
            id="update_password_password_confirmation"
            label="{{ __('Confirm Password') }}"
            name="password_confirmation"
            type="password"
            :error="$errors->updatePassword->first('password_confirmation')"
            autocomplete="new-password"
        />

        <div class="flex items-center gap-4">
            <x-ui.button type="submit" context="brand" size="lg">{{ __('Save') }}</x-ui.button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-[#23834B] font-medium"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
