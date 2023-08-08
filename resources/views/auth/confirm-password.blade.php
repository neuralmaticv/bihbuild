<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Potvrdite svoju šifru prije nego što nastavite dalje.') }}
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" autocomplete="off">
        @csrf

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Šifra')" />

            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required
                autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex justify-end mt-4">
            <x-primary-button>
                {{ __('Potvrdi') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
