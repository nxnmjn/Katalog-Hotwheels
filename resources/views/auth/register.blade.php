<x-guest-layout>
    @if ($errors->any())
        <div class="mb-4 p-3 rounded bg-red-100 border border-red-400 text-red-700 text-sm">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif    

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name Kolektor -->
        <div>
            <x-input-label for="NamaKolektor" :value="__('Nama Kolektor')" />
            <x-text-input id="NamaKolektor" class="block mt-1 w-full" type="text" name="NamaKolektor" :value="old('NamaKolektor')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('NamaKolektor')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="Email" :value="__('Email')" />
            <x-text-input id="Email" class="block mt-1 w-full" type="email" name="Email" :value="old('Email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('Email')" class="mt-2" />
        </div>

        <!-- No HP -->
        <div class="mt-4">
            <x-input-label for="NoHp" :value="__('No Hp (opsional)')" />
            <x-text-input id="NoHp" class="block mt-1 w-full" type="text" name="NoHp" :value="old('NoHp')" autocomplete="tel" />
            <x-input-error :messages="$errors->get('NoHp')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="Password" :value="__('Password')" />

            <x-text-input id="Password" class="block mt-1 w-full"
                            type="Password"
                            name="Password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('Password')" class="mt-2" />
        </div>
        
        <!-- Confirm Password -->
        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="Password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="Password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="Password_confirmation"
                            required autocomplete="new-password" />
                            
            <x-input-error :messages="$errors->get('Password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
