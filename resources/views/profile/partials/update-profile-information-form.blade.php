<section>
    <header>
        <h2 class="font-heading text-lg font-semibold text-[#202923]">
            {{ __('Informasi Profil') }}
        </h2>

        <p class="mt-1 text-sm text-[#46514A]">
            {{ __('Perbarui data profil, nomor telepon/WhatsApp, dan informasi rekening/instruksi pembayaran Anda.') }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('patch')

        <x-ui.input
            label="{{ __('Nama Lengkap') }}"
            name="name"
            type="text"
            :value="old('name', $user->name)"
            required
            autofocus
            autocomplete="name"
        />

        <div>
            <x-ui.input
                label="{{ __('Email') }}"
                name="email"
                type="email"
                :value="old('email', $user->email)"
                required
                autocomplete="username"
            />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2">
                    <p class="text-sm text-[#202923]">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="underline text-sm text-[#205438] hover:text-[#163D2B] rounded-[6px] focus:outline-none focus:ring-2 focus:ring-[#205438]/20">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-[#23834B]">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div>
            <x-ui.input
                label="{{ __('Nomor Telepon / WhatsApp') }}"
                name="phone"
                type="text"
                :value="old('phone', $user->phone)"
                placeholder="Contoh: 081234567890"
                autocomplete="tel"
                class="tabular-nums"
            />
            <p class="mt-1 text-xs text-[#737D75]">Nomor ini digunakan untuk koordinasi transaksi antara Petani dan Pedagang.</p>
        </div>

        <div>
            <x-ui.textarea
                label="{{ __('Informasi Rekening / Instruksi Pembayaran (QRIS / Bank)') }}"
                name="payment_info"
                :value="old('payment_info', $user->payment_info)"
                rows="3"
                placeholder="Contoh: Transfer Bank Mandiri 123-456-7890 a.n. Budi Santoso atau scan QRIS saat serah terima"
            />
            <p class="mt-1 text-xs text-[#737D75]">Informasi ini akan ditampilkan pada tab rekapitulasi dan nota ketika Anda bertindak sebagai Petani penerima pembayaran.</p>
        </div>

        <div class="flex items-center gap-4">
            <x-ui.button type="submit" context="brand" size="lg">{{ __('Simpan') }}</x-ui.button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-[#23834B] font-medium"
                >{{ __('Tersimpan.') }}</p>
            @endif
        </div>
    </form>
</section>
