<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Zaboravili ste šifru? Nema problema. Samo unesite vašu adresu e-pošte i poslaćemo vam link za resetovanje šifre koji će vam omogućiti postavljanje nove.') }}
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" autocomplete="off">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required
                autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Podnesi zahtjev') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
