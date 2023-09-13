<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Hvala vam na registraciji! Prije nego što počnete, molimo vas da potvrdite svoju adresu e-pošte klikom na link koji smo vam upravo poslali. Ako niste dobili mejl, rado ćemo vam poslati još jedan.') }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm text-green-600">
            {{ __('Link za verifikaciju je upravo poslat na vašu adresu e-pošte.') }}
        </div>
    @endif

    <div class="mt-4 flex items-center justify-between">
        <form method="POST" action="{{ route('verification.send') }}" autocomplete="off">
            @csrf

            <div>
                <x-primary-button>
                    {{ __('Ponovo pošalji verifikacioni mejl') }}
                </x-primary-button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit"
                class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500">
                {{ __('Odjava') }}
            </button>
        </form>
    </div>
</x-guest-layout>
